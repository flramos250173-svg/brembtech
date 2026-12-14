<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Services\FirestoreMirror;
use App\Services\NeocitiesStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function create(Product $product)
    {
        abort_unless($product->is_active && $product->stock > 0, 404);
        return view('checkout.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $data = $request->validate([
            'quantity' => ['required','integer','min:1','max:20'],
            'payment_method' => ['required', Rule::in(['cod','gcash','bank_transfer'])],
            'shipping_address' => ['required','string','max:2000'],
            'buyer_note' => ['nullable','string','max:1000'],
        ]);

        $order = DB::transaction(function () use ($request, $product, $data) {
            $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            if ($locked->stock < (int)$data['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages(['quantity' => 'Hindi sapat ang stock.']);
            }
            $subtotal = (float)$locked->price * (int)$data['quantity'];
            $order = Order::create([
                'buyer_id' => $request->user()->id,
                'order_number' => 'BR-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(6)),
                'subtotal' => $subtotal, 'shipping_fee' => 0, 'total' => $subtotal,
                'status' => 'pending_seller_approval',
                'shipping_address' => $data['shipping_address'],
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'buyer_note' => $data['buyer_note'] ?? null,
            ]);
            OrderItem::create([
                'order_id' => $order->id, 'product_id' => $locked->id, 'seller_id' => $locked->seller_id,
                'product_name' => $locked->name, 'quantity' => (int)$data['quantity'],
                'unit_price' => $locked->price, 'line_total' => $subtotal,
            ]);
            Payment::create([
                'order_id' => $order->id, 'method' => $data['payment_method'],
                'amount' => $subtotal, 'status' => 'pending',
            ]);
            $stockUpdated = Product::whereKey($locked->id)
                ->where('stock', '>=', (int) $data['quantity'])
                ->decrement('stock', (int) $data['quantity']);
            if (! $stockUpdated) {
                throw \Illuminate\Validation\ValidationException::withMessages(['quantity' => 'Hindi sapat ang stock.']);
            }
            app(FirestoreMirror::class)->syncAfterCommit('products', $locked->id);
            return $order;
        });

        return redirect()->route('orders.payment', $order)->with('success', 'Naitala ang order. Hintayin ang seller approval at sundin ang payment instructions kung hindi COD ang pinili mo.');
    }

    public function paymentInstructions(Request $request, Order $order)
    {
        $this->authorizeOrderOwnerOrAdmin($request, $order);
        $order->load('items.product', 'payment');
        return view('checkout.payment-instructions', compact('order'));
    }

    public function uploadPaymentProof(Request $request, Order $order, NeocitiesStorage $files)
    {
        $this->authorizeOrderOwnerOrAdmin($request, $order);
        abort_if($order->payment_method === 'cod', 422, 'Hindi kailangan ng receipt para sa COD.');
        abort_if($order->payment_status === 'paid', 422, 'Verified na ang payment na ito.');
        abort_if(in_array($order->status, ['seller_rejected', 'cancelled'], true), 422, 'Hindi na puwedeng magbayad para sa order na ito.');
        abort_if($order->cancellation_status === 'pending', 422, 'Hintayin muna ang desisyon ng seller sa cancellation request.');
        $data = $request->validate([
            'payment_reference' => ['required','string','max:120'],
            'payment_proof' => ['required','image','mimes:jpg,jpeg,png,webp','max:5120'],
        ]);
        $path = $files->upload($request->file('payment_proof'), 'payment-proofs');
        $oldProof = $order->payment_proof;
        DB::transaction(function () use ($order, $data, $path) {
            $order->update(['payment_reference' => $data['payment_reference'], 'payment_proof' => $path, 'payment_status' => 'under_review']);
            $order->payment()->update([
                'reference_number' => $data['payment_reference'], 'proof_path' => $path, 'status' => 'pending',
            ]);
            $paymentId = $order->payment()->value('id');
            if ($paymentId) app(FirestoreMirror::class)->syncAfterCommit('payments', $paymentId);
        });
        if ($oldProof) $files->delete($oldProof);
        return redirect()->route('orders.payment', $order)->with('success', 'Na-upload ang proof. Hintayin ang seller verification.');
    }

    private function authorizeOrderOwnerOrAdmin(Request $request, Order $order): void
    {
        abort_unless($request->user() && ((int)$order->buyer_id === (int)$request->user()->id || $request->user()->role === 'admin'), 403);
    }
}
