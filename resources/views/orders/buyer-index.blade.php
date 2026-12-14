
@extends('layouts.app-shop')

@section('title', 'My Orders')

@section('content')
<style>
    .orders-page {
        max-width: 1100px;
        margin: 0 auto;
    }

    .orders-heading {
        margin-bottom: 24px;
    }

    .orders-heading h1 {
        margin: 0 0 8px;
        font-size: 30px;
        color: #171717;
    }

    .orders-heading p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }

    .order-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 16px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
    }

    .order-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        padding-bottom: 16px;
        border-bottom: 1px solid #eee;
    }

    .order-number {
        font-size: 18px;
        font-weight: 700;
        color: #171717;
        margin: 0 0 6px;
        overflow-wrap: anywhere;
    }

    .order-items {
        color: #666;
        font-size: 14px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .order-details {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        padding: 18px 0;
    }

    .detail-label {
        display: block;
        font-size: 12px;
        color: #777;
        margin-bottom: 7px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        color: #222;
        overflow-wrap: anywhere;
    }

    .status-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 6px 11px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
        background: #f3f4f6;
        color: #374151;
    }

    .status-paid,
    .status-completed,
    .status-delivered,
    .status-verified {
        background: #dcfce7;
        color: #166534;
    }

    .status-pending,
    .status-processing,
    .status-awaiting-payment,
    .status-pending-seller-approval,
    .status-pending-payment-approved {
        background: #fef3c7;
        color: #92400e;
    }

    .status-failed,
    .status-rejected,
    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-refund-pending { background: #ffedd5; color: #9a3412; }

    .order-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .order-actions .btn {
        display: inline-block;
        text-decoration: none;
        text-align: center;
        border-radius: 9px;
        padding: 11px 16px;
        font-size: 13px;
        font-weight: 600;
    }

    .buyer-order-note { margin: 14px 0; padding: 12px 14px; border-radius: 9px; background: #f8fafc; color: #334155; font-size: 13px; }
    .cancel-request-form { margin-top: 14px; padding: 14px; border: 1px solid #fed7aa; border-radius: 10px; background: #fff7ed; }
    .cancel-request-form label { display: block; margin-bottom: 7px; font-weight: 700; font-size: 13px; }
    .cancel-request-form textarea { width: 100%; min-height: 82px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; resize: vertical; }
    .cancel-request-form button { margin-top: 9px; padding: 9px 13px; border: 0; border-radius: 8px; background: #b91c1c; color: #fff; font-weight: 700; cursor: pointer; }

    .orders-empty {
        text-align: center;
        padding: 42px 20px;
        background: #fff;
        border: 1px dashed #d1d5db;
        border-radius: 16px;
    }

    .orders-empty h3 {
        margin: 0 0 8px;
    }

    .orders-empty p {
        color: #666;
        margin-bottom: 18px;
    }

    .orders-pagination {
        margin-top: 20px;
    }

    @media (max-width: 700px) {
        .orders-heading h1 {
            font-size: 25px;
        }

        .order-card {
            padding: 16px;
        }

        .order-details {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .order-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="orders-page">

    <div class="orders-heading">
        <p class="eyebrow">MY ACCOUNT</p>
        <h1>My Orders</h1>
        <p>View your purchases, order status, and payment information.</p>
    </div>

    @forelse ($orders as $order)
        <div class="order-card">

            <div class="order-top">
                <div>
                    <h3 class="order-number">
                        Order #{{ $order->order_number }}
                    </h3>

                    <p class="order-items">
                        {{ $order->items->pluck('product_name')->join(', ') ?: 'Order items' }}
                    </p>
                </div>

                <span class="status-badge status-{{ str_replace('_', '-', strtolower($order->status)) }}">
                    {{ str_replace('_', ' ', $order->status) }}
                </span>
            </div>

            <div class="order-details">
                <div>
                    <span class="detail-label">Order Total</span>
                    <span class="detail-value">
                        ₱{{ number_format($order->total, 2) }}
                    </span>
                </div>

                <div>
                    <span class="detail-label">Order Status</span>
                    <span class="detail-value">
                        {{ ucwords(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>

                <div>
                    <span class="detail-label">Payment Status</span>
                    <span class="status-badge status-{{ str_replace('_', '-', strtolower($order->payment_status)) }}">
                        {{ ucwords(str_replace('_', ' ', $order->payment_status)) }}
                    </span>
                </div>
            </div>

            @if($order->delivery_proof_path)
                <div class="buyer-order-note">
                    <strong>Delivery proof photo</strong><br>
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->delivery_proof_path) }}" target="_blank" rel="noopener">
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->delivery_proof_path) }}" alt="Proof of delivery for order {{ $order->order_number }}" style="display:block;max-width:260px;max-height:220px;object-fit:contain;margin-top:8px;border-radius:8px">
                    </a>
                </div>
            @endif

            @if($order->deliveryUser?->delivery_latitude !== null && $order->deliveryUser?->delivery_longitude !== null)
                @php($locationIsCurrent = $order->deliveryUser->delivery_location_updated_at?->greaterThan(now()->subMinutes(3)) ?? false)
                <div class="buyer-order-note">
                    <strong>{{ $locationIsCurrent ? 'Live delivery location' : 'Last known delivery location' }} — {{ $order->deliveryUser->name }}</strong>
                    <p style="margin:5px 0"><small>Updated {{ $order->deliveryUser->delivery_location_updated_at?->timezone('Asia/Manila')->format('M d, Y h:i:s A') ?? 'time unavailable' }} PHT</small></p>
                    <a href="https://www.google.com/maps?q={{ $order->deliveryUser->delivery_latitude }},{{ $order->deliveryUser->delivery_longitude }}" target="_blank" rel="noopener">View on map</a>
                </div>
            @endif

            @if($order->seller_rejection_reason)
                <div class="buyer-order-note"><strong>Seller's reason:</strong> {{ $order->seller_rejection_reason }}</div>
            @endif

            @if($order->cancellation_status === 'delivery_cancelled')
                <div class="buyer-order-note">
                    <strong>Kinansela ng delivery user ang COD order sa delivery location.</strong>
                    <p style="margin:7px 0 0"><strong>Dahilan:</strong> {{ $order->cancellation_reason }}</p>
                </div>
            @elseif($order->cancellation_status === 'buyer_cancelled')
                <div class="buyer-order-note">
                    <strong>Kinansela mo ang order na ito bago ito maaprubahan ng seller.</strong>
                    @if($order->payment_status === 'refund_pending')
                        <p style="margin:7px 0 0;color:#9a3412"><strong>Refund pending:</strong> Kailangang i-check ng seller ang transaction at i-process nang mano-mano ang refund kung natanggap na ang bayad.</p>
                    @endif
                </div>
            @elseif($order->cancellation_status)
                <div class="buyer-order-note">
                    <strong>Cancellation request: {{ ucfirst($order->cancellation_status) }}</strong>
                    <p style="margin:7px 0 0"><strong>Your reason:</strong> {{ $order->cancellation_reason }}</p>
                    @if($order->cancellation_response)
                        <p style="margin:7px 0 0"><strong>Seller response:</strong> {{ $order->cancellation_response }}</p>
                    @endif
                    @if($order->payment_status === 'refund_pending')
                        <p style="margin:7px 0 0;color:#9a3412"><strong>Refund pending:</strong> The seller needs to process your refund manually.</p>
                    @endif
                </div>
            @endif

            <div class="order-actions">
                <a class="btn" href="{{ route('orders.payment', $order) }}">
                    View Order / Payment
                </a>
            </div>

            @if(in_array($order->status, ['pending_seller_approval', 'pending_payment']))
                <div class="buyer-order-note">Waiting for the seller to approve or decline this order.</div>
                <form class="cancel-request-form" method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Kanselahin agad ang order bago ito maaprubahan ng seller?');">
                    @csrf
                    <button type="submit">Cancel Order</button>
                </form>
            @endif

            @if(in_array($order->status, ['processing', 'pending_payment_approved']) && $order->cancellation_status !== 'pending')
                <form class="cancel-request-form" method="POST" action="{{ route('orders.cancel-request', $order) }}">
                    @csrf
                    <label for="cancellation_reason_{{ $order->id }}">{{ in_array($order->status, ['pending_seller_approval', 'pending_payment']) ? 'Request to cancel before seller approval' : 'Request to cancel this order' }}</label>
                    <textarea id="cancellation_reason_{{ $order->id }}" name="cancellation_reason" minlength="3" maxlength="1000" placeholder="Tell the seller why you want to cancel." required></textarea>
                    <button type="submit" onclick="return confirm('Ipadala ang cancellation request sa seller?');">Send Cancellation Request</button>
                </form>
            @elseif($order->cancellation_status === 'pending')
                <div class="buyer-order-note">Your cancellation request was sent to the seller and is waiting for review.</div>
            @endif

        </div>
    @empty
        <div class="orders-empty">
            <h3>No orders yet</h3>
            <p>You haven't placed any orders. Browse our products to get started.</p>

            <a href="{{ route('home') }}" class="btn">
                Browse Products
            </a>
        </div>
    @endforelse

    @if ($orders->hasPages())
        <div class="orders-pagination">
            {{ $orders->links() }}
        </div>
    @endif

</div>
@endsection
