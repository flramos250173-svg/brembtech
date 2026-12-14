<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentVerificationController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order.buyer', 'order.items'])
            ->whereIn('method', ['gcash', 'bank_transfer'])
            ->whereHas('order', fn ($query) => $query
                ->where(function ($query) {
                    $query->whereNotIn('status', ['seller_rejected', 'cancelled'])
                        ->orWhere('payment_status', 'refund_pending');
                })
                ->where(function ($query) {
                    $query->whereNull('cancellation_status')->orWhere('cancellation_status', '!=', 'pending');
                }))
            ->whereHas('order.items', fn ($query) => $query->where('seller_id', auth()->id()))
            ->latest()
            ->paginate(20);

        return view('seller.payments', compact('payments'));
    }

    public function verify(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:paid,rejected'],
            'notes' => ['nullable', 'required_if:decision,rejected', 'string', 'max:1000'],
        ]);

        abort_unless(
            in_array($payment->method, ['gcash', 'bank_transfer'], true)
                && $payment->order()->whereHas('items', fn ($query) => $query->where('seller_id', auth()->id()))->exists(),
            404
        );
        abort_if(
            in_array($payment->order->status, ['seller_rejected', 'cancelled'], true)
                || $payment->order->cancellation_status === 'pending',
            422,
            'Hindi puwedeng mag-verify ng payment habang rejected, cancelled, o may pending cancellation request ang order.'
        );

        if ($data['decision'] === 'paid' && (!$payment->proof_path || !$payment->reference_number)) {
            return back()->withErrors(['decision' => 'Kailangan munang may receipt at reference number bago i-verify.']);
        }

        DB::transaction(function () use ($data, $payment, $request) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedPayment->status === 'pending', 422, 'Na-proseso na ang payment na ito.');

            $order = $lockedPayment->order()->lockForUpdate()->firstOrFail();
            abort_unless(
                $order->items()->where('seller_id', auth()->id())->exists(),
                404
            );
            abort_if(
                in_array($order->status, ['seller_rejected', 'cancelled'], true)
                    || $order->cancellation_status === 'pending',
                422,
                'Hindi puwedeng mag-verify ng payment para sa order na rejected, cancelled, o may pending cancellation.'
            );

            $lockedPayment->update([
                'status' => $data['decision'],
                'notes' => $data['notes'] ?? null,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);
            $nextOrderStatus = $order->status;
            if ($data['decision'] === 'paid' && $order->status === 'pending_payment_approved') {
                $nextOrderStatus = 'processing';
            }
            $order->update([
                'payment_status' => $data['decision'] === 'paid' ? 'paid' : 'rejected',
                'status' => $nextOrderStatus,
                'payment_rejection_reason' => $data['decision'] === 'rejected' ? $data['notes'] : null,
            ]);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'payment_' . $data['decision'],
                'details' => 'Payment #' . $lockedPayment->id . ' for order ' . $order->order_number,
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', $data['decision'] === 'paid'
            ? 'Na-verify ang payment at minarkahang paid.'
            : 'Na-reject ang payment. Ipinadala ang dahilan sa order record.');
    }
}
