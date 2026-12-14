<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\User;
use App\Services\FirestoreMirror;
use App\Services\NeocitiesStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\SellerOrderTrendReport;

class OrderController extends Controller
{
    public function buyerIndex()
    {
        $orders = Order::with(['items','payment','deliveryUser'])->where('buyer_id', auth()->id())->latest()->paginate(15);
        return view('orders.buyer-index', compact('orders'));
    }

    public function sellerIndex()
    {
        $filter = $this->sellerOrderFilter(request()->query('status'));
        $allSellerOrders = $this->sellerOrdersQuery(auth()->id());
        $sellerOrders = $this->applySellerOrderFilter(clone $allSellerOrders, $filter);
        $pendingApprovalCount = (clone $allSellerOrders)
            ->whereIn('status', ['pending_seller_approval', 'pending_payment'])->count();
        $pendingCancellationCount = (clone $allSellerOrders)
            ->where('cancellation_status', 'pending')->count();
        $orders = $sellerOrders
            ->with(['items','payment','buyer','deliveryUser'])->latest()->paginate(15)->withQueryString();
        $deliveryUsers = User::where('role', 'delivery')
            ->where('delivery_requirements_status', 'approved')
            ->orderBy('name')->get();
        return view('seller.orders.index', compact('orders', 'pendingApprovalCount', 'pendingCancellationCount', 'deliveryUsers', 'filter'));
    }

    public function sellerReports()
    {
        $periods = SellerOrderTrendReport::periods();
        $report = SellerOrderTrendReport::forSeller((int) auth()->id(), $periods);
        $periodLabels = SellerOrderTrendReport::periodLabels($periods);

        $chartEnd = \Carbon\CarbonImmutable::now('Asia/Manila');
        $chartStart = $chartEnd->startOfDay()->subDays(29);
        $dailyActivity = [];
        for ($offset = 0; $offset < 30; $offset++) {
            $day = $chartStart->addDays($offset);
            $dailyActivity[$day->format('Y-m-d')] = [
                'label' => $day->format('M d'),
                'tick' => $day->format('M d'),
                'orders' => 0,
                'cancelled' => 0,
            ];
        }

        $dailyOrders = Order::whereHas('items', fn ($items) => $items->where('seller_id', auth()->id()))
            ->where('created_at', '>=', $chartStart->utc()->toDateTimeString())
            ->where('created_at', '<=', $chartEnd->utc()->toDateTimeString())
            ->get(['status', 'created_at']);
        foreach ($dailyOrders as $order) {
            $dayKey = $order->created_at->timezone('Asia/Manila')->format('Y-m-d');
            if (! isset($dailyActivity[$dayKey])) {
                continue;
            }

            $dailyActivity[$dayKey]['orders']++;
            if (in_array(strtolower((string) $order->status), ['cancelled', 'canceled'], true)) {
                $dailyActivity[$dayKey]['cancelled']++;
            }
        }

        $dailyActivity = array_values($dailyActivity);
        return view('seller.reports.orders', compact('report', 'periodLabels', 'dailyActivity'));
    }

    public function exportSellerOrders(Request $request)
    {
        $filter = $this->sellerOrderFilter($request->query('status'));
        $orders = $this->applySellerOrderFilter($this->sellerOrdersQuery(auth()->id()), $filter)
            ->with(['items', 'buyer', 'deliveryUser', 'payment'])
            ->latest()
            ->get();

        $filename = 'seller-orders-' . $filter . '-' . now()->format('Ymd-His') . '.csv';
        $sellerId = auth()->id();

        return response()->streamDownload(function () use ($orders, $sellerId) {
            $output = fopen('php://output', 'w');
            // UTF-8 BOM helps Excel recognize Filipino and other non-ASCII text.
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'Order Number', 'Order Date', 'Buyer', 'Buyer Email', 'Products', 'Quantities',
                'Total', 'Payment Method', 'Payment Status', 'Order Status', 'Delivery User',
                'Cancellation Status', 'Cancellation Reason', 'Seller Rejection Reason',
            ]);

            foreach ($orders as $order) {
                $items = $order->items->where('seller_id', $sellerId);
                $values = [
                    $order->order_number,
                    $order->created_at?->format('Y-m-d H:i:s'),
                    $order->buyer?->name,
                    $order->buyer?->email,
                    $items->pluck('product_name')->implode('; '),
                    $items->map(fn ($item) => $item->quantity)->implode('; '),
                    number_format((float) $order->total, 2, '.', ''),
                    $order->payment?->method ?? $order->payment_method,
                    $order->payment_status,
                    $order->status,
                    $order->deliveryUser?->name,
                    $order->cancellation_status,
                    $order->cancellation_reason,
                    $order->seller_rejection_reason,
                ];

                fputcsv($output, array_map(fn ($value) => $this->safeCsvCell($value), $values));
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function requestCancellation(Request $request, Order $order)
    {
        abort_unless((int) $order->buyer_id === (int) auth()->id(), 404);
        $data = $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        DB::transaction(function () use ($order, $data, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless(
                in_array($lockedOrder->status, ['processing', 'pending_payment_approved'], true)
                    && $lockedOrder->cancellation_status !== 'pending',
                422,
                'Hindi na puwedeng mag-request ng cancellation para sa order na ito.'
            );

            $lockedOrder->update([
                'cancellation_status' => 'pending',
                'cancellation_reason' => $data['cancellation_reason'],
                'cancellation_response' => null,
                'cancellation_requested_at' => now(),
                'cancellation_reviewed_at' => null,
            ]);
            $this->logOrderAction($lockedOrder, 'cancellation_requested', $data['cancellation_reason'], $request);
        });

        return back()->with('success', 'Naipadala sa seller ang cancellation request mo. Hintayin ang desisyon niya.');
    }

    public function cancelBeforeSellerApproval(Request $request, Order $order)
    {
        abort_unless((int) $order->buyer_id === (int) auth()->id(), 404);

        DB::transaction(function () use ($order, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless(
                in_array($lockedOrder->status, ['pending_seller_approval', 'pending_payment'], true),
                422,
                'Direktang cancellation ay available lang bago maaprubahan ng seller ang order.'
            );

            $refundReviewNeeded = in_array($lockedOrder->payment_status, ['paid', 'under_review'], true);
            $lockedOrder->update([
                'status' => 'cancelled',
                'cancellation_status' => 'buyer_cancelled',
                'cancellation_reason' => null,
                'cancellation_response' => 'Buyer cancelled before seller approval.',
                'cancellation_requested_at' => now(),
                'cancellation_reviewed_at' => now(),
                'payment_status' => $refundReviewNeeded ? 'refund_pending' : $lockedOrder->payment_status,
            ]);

            if ($refundReviewNeeded) {
                $lockedOrder->payment()->update([
                    'status' => 'refund_pending',
                    'notes' => 'Buyer cancelled before seller approval. Check the transaction and process a refund manually if funds were received.',
                ]);
                if ($paymentId = $lockedOrder->payment()->value('id')) app(FirestoreMirror::class)->syncAfterCommit('payments', $paymentId);
            }

            $this->restoreOrderStock($lockedOrder);
            $this->logOrderAction($lockedOrder, 'order_cancelled_before_approval', 'Buyer cancelled before seller approval', $request);
        });

        return back()->with('success', 'Nakansela agad ang order dahil hindi pa ito naaaprubahan ng seller.');
    }

    public function approveSellerOrder(Request $request, Order $order)
    {
        $this->ensureSellerOwnsOrder($order);

        $result = DB::transaction(function () use ($order, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! in_array($lockedOrder->status, ['pending_seller_approval', 'pending_payment'], true)) {
                return 'already_processed';
            }
            if ($lockedOrder->cancellation_status === 'pending') {
                return 'pending_cancellation';
            }

            $nextStatus = $lockedOrder->payment_method === 'cod' || $lockedOrder->payment_status === 'paid'
                ? 'processing'
                : 'pending_payment_approved';
            $lockedOrder->update(['status' => $nextStatus, 'seller_rejection_reason' => null]);
            $this->logOrderAction($lockedOrder, 'order_approved', 'Seller approved the order', $request);

            return 'approved';
        });

        if ($result === 'already_processed') {
            return back()->with('error', 'This order has already been updated. Refresh the page to see its current status.');
        }
        if ($result === 'pending_cancellation') {
            return back()->with('error', 'This order has a pending buyer cancellation request. Review it before approving the order.');
        }

        return back()->with('success', 'Inaprubahan ang order.');
    }

    public function rejectSellerOrder(Request $request, Order $order)
    {
        $this->ensureSellerOwnsOrder($order);
        $data = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $result = DB::transaction(function () use ($order, $data, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! in_array($lockedOrder->status, ['pending_seller_approval', 'pending_payment'], true)) {
                return 'already_processed';
            }
            if ($lockedOrder->cancellation_status === 'pending') {
                return 'pending_cancellation';
            }
            $refundReviewNeeded = in_array($lockedOrder->payment_status, ['paid', 'under_review'], true);

            $lockedOrder->update([
                'status' => 'seller_rejected',
                'seller_rejection_reason' => $data['reason'],
                'payment_status' => $refundReviewNeeded ? 'refund_pending' : $lockedOrder->payment_status,
            ]);
            if ($refundReviewNeeded) {
                $lockedOrder->payment()->update([
                    'status' => 'refund_pending',
                    'notes' => 'Seller declined the order. Check the transaction and process a refund manually if funds were received.',
                ]);
                if ($paymentId = $lockedOrder->payment()->value('id')) app(FirestoreMirror::class)->syncAfterCommit('payments', $paymentId);
            }
            $this->restoreOrderStock($lockedOrder);
            $this->logOrderAction($lockedOrder, 'order_rejected', $data['reason'], $request);

            return 'rejected';
        });

        if ($result === 'already_processed') {
            return back()->with('error', 'This order has already been updated. Refresh the page to see its current status.');
        }
        if ($result === 'pending_cancellation') {
            return back()->with('error', 'This order has a pending buyer cancellation request. Review it before rejecting the order.');
        }

        return back()->with('success', 'Tinanggihan ang order at ibinalik ang stock.');
    }

    public function decideCancellation(Request $request, Order $order)
    {
        $this->ensureSellerOwnsOrder($order);
        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'response' => ['nullable', 'required_if:decision,reject', 'string', 'min:3', 'max:1000'],
        ]);

        DB::transaction(function () use ($order, $data, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless(
                $lockedOrder->cancellation_status === 'pending'
                    && in_array($lockedOrder->status, ['processing', 'pending_payment_approved'], true),
                422,
                'Wala nang pending cancellation request para sa order na ito.'
            );

            $approved = $data['decision'] === 'approve';
            $response = $approved
                ? ($data['response'] ?? 'Cancellation approved by seller.')
                : $data['response'];

            $lockedOrder->update([
                'cancellation_status' => $approved ? 'approved' : 'rejected',
                'cancellation_response' => $response,
                'cancellation_reviewed_at' => now(),
                'status' => $approved ? 'cancelled' : $lockedOrder->status,
                'payment_status' => $approved && in_array($lockedOrder->payment_status, ['paid', 'under_review'], true)
                    ? 'refund_pending'
                    : $lockedOrder->payment_status,
            ]);

            if ($approved) {
                $this->restoreOrderStock($lockedOrder);
                if ($lockedOrder->payment_status === 'refund_pending') {
                    $lockedOrder->payment()->update([
                        'status' => 'refund_pending',
                        'notes' => 'Order cancellation approved. Refund must be handled manually.',
                    ]);
                    if ($paymentId = $lockedOrder->payment()->value('id')) app(FirestoreMirror::class)->syncAfterCommit('payments', $paymentId);
                }
            }

            $this->logOrderAction(
                $lockedOrder,
                $approved ? 'cancellation_approved' : 'cancellation_rejected',
                $response,
                $request
            );
        });

        return back()->with('success', $data['decision'] === 'approve'
            ? 'Inaprubahan ang cancellation request at ibinalik ang stock.'
            : 'Tinanggihan ang cancellation request; ipinadala ang dahilan sa buyer.');
    }

    public function assignDelivery(Request $request, Order $order)
    {
        $this->ensureSellerOwnsOrder($order);
        $data = $request->validate([
            'delivery_user_id' => ['nullable', 'exists:users,id'],
        ]);
        if (!empty($data['delivery_user_id'])) {
            abort_unless(
                User::whereKey($data['delivery_user_id'])
                    ->where('role', 'delivery')
                    ->where('delivery_requirements_status', 'approved')
                    ->exists(),
                422,
                'Delivery account lang ang puwedeng italaga.'
            );
        }

        DB::transaction(function () use ($order, $data, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless(
                $lockedOrder->items()->where('seller_id', auth()->id())->exists(),
                404
            );
            abort_unless(
                in_array($lockedOrder->status, ['processing', 'shipped'], true)
                    && $lockedOrder->cancellation_status !== 'pending',
                422,
                'Puwede lang magtalaga ng delivery user sa approved at hindi pa kinacancel na order.'
            );

            $lockedOrder->update(['delivery_user_id' => $data['delivery_user_id'] ?? null]);
            $this->logOrderAction(
                $lockedOrder,
                'delivery_assigned',
                'Delivery user ' . ($data['delivery_user_id'] ?? 'unassigned'),
                $request
            );
        });

        return back()->with('success', 'Na-update ang delivery assignment.');
    }

    public function updateDeliveryStatus(Request $request, Order $order, NeocitiesStorage $files)
    {
        $data = $request->validate([
            'status' => ['required', 'in:out_for_delivery,delivered'],
            'delivery_proof' => ['required_if:status,delivered', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        abort_unless((int) $order->delivery_user_id === (int) auth()->id(), 403);
        abort_unless(auth()->user()->delivery_requirements_status === 'approved', 403, 'Kailangan munang aprubahan ng admin ang iyong ID at lisensya.');

        $proofPath = $request->file('delivery_proof')
            ? $files->upload($request->file('delivery_proof'), 'delivery-proofs')
            : null;

        DB::transaction(function () use ($order, $data, $proofPath, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $allowed = $data['status'] === 'out_for_delivery'
                ? ['processing', 'shipped']
                : ['out_for_delivery'];
            abort_unless(in_array($lockedOrder->status, $allowed, true), 422, 'Hindi na puwedeng baguhin ang status ng order na ito.');
            abort_if($lockedOrder->cancellation_status === 'pending', 422, 'May pending cancellation request ang buyer. Hintayin muna ang desisyon ng seller.');
            $lockedOrder->update(array_filter([
                'status' => $data['status'],
                'delivery_proof_path' => $proofPath,
            ], fn ($value) => $value !== null));
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'delivery_status_updated',
                'details' => 'Order ' . $lockedOrder->order_number . ' marked ' . $data['status'] . ($proofPath ? ' with delivery proof photo' : ''),
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with('success', 'Na-update ang delivery status.');
    }

    public function cancelCodAtDelivery(Request $request, Order $order)
    {
        abort_unless((int) $order->delivery_user_id === (int) auth()->id(), 403);
        abort_unless(auth()->user()->delivery_requirements_status === 'approved', 403, 'Kailangan munang aprubahan ng admin ang iyong requirements.');
        $data = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        DB::transaction(function () use ($order, $data, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedOrder->payment_method === 'cod', 422, 'COD orders lang ang maaaring kanselahin ng delivery user.');
            abort_unless($lockedOrder->status === 'out_for_delivery', 422, 'Maaari lang kanselahin kapag nasa delivery location na ang order.');
            abort_unless($lockedOrder->cancellation_status !== 'pending', 422, 'May pending cancellation request na ang order.');

            $lockedOrder->update([
                'status' => 'cancelled',
                'cancellation_status' => 'delivery_cancelled',
                'cancellation_reason' => $data['reason'],
                'cancellation_response' => 'Order cancelled by delivery user at the delivery location.',
                'cancellation_requested_at' => now(),
                'cancellation_reviewed_at' => now(),
            ]);
            $this->restoreOrderStock($lockedOrder);
            $this->logOrderAction($lockedOrder, 'cod_order_cancelled_by_delivery', $data['reason'], $request);
        });

        return back()->with('success', 'Nakansela ang COD order at naitala ang dahilan.');
    }

    private function ensureSellerOwnsOrder(Order $order): void
    {
        abort_unless($order->items()->where('seller_id', auth()->id())->exists(), 404);
    }

    private function restoreOrderStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $product = Product::withTrashed()->whereKey($item->product_id)->lockForUpdate()->first();
            if ($product) {
                $product->increment('stock', $item->quantity);
                app(FirestoreMirror::class)->syncAfterCommit('products', $product->id);
            }
        }
    }

    private function logOrderAction(Order $order, string $action, string $details, Request $request): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'details' => 'Order ' . $order->order_number . ': ' . $details,
            'ip_address' => $request->ip(),
        ]);
    }

    private function sellerOrdersQuery(int $sellerId)
    {
        return Order::whereHas('items', fn ($query) => $query->where('seller_id', $sellerId));
    }

    private function sellerOrderFilter(?string $filter): string
    {
        return in_array($filter, ['all', 'completed', 'cancelled', 'not_approved', 'pending_approval', 'active'], true)
            ? $filter
            : 'all';
    }

    private function applySellerOrderFilter($query, string $filter)
    {
        return match ($filter) {
            'completed' => $query->whereIn('status', ['completed', 'delivered']),
            'cancelled' => $query->where('status', 'cancelled'),
            'not_approved' => $query->where('status', 'seller_rejected'),
            'pending_approval' => $query->whereIn('status', ['pending_seller_approval', 'pending_payment']),
            'active' => $query->whereIn('status', ['processing', 'shipped', 'out_for_delivery']),
            default => $query,
        };
    }

    private function safeCsvCell(mixed $value): string
    {
        $cell = (string) ($value ?? '');
        if ($cell !== '' && preg_match('/^[\s]*[=+@\-]/u', $cell)) {
            return "'" . $cell;
        }
        return $cell;
    }
}
