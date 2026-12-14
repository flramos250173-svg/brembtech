
@extends('layouts.app-shop')

@section('title', 'Seller Orders')

@section('content')
<div class="container py-4">
    <div class="seller-orders-panel">

        <div class="seller-orders-header">
            <div>
                <p class="eyebrow">SELLER CENTER</p>
                <h1>Orders</h1>
                <p class="subtitle">
                    Tingnan at subaybayan ang mga order na naglalaman ng iyong mga produkto.
                </p>
            </div>
        </div>

        <div class="seller-orders-toolbar">
            <form method="GET" action="{{ route('seller.orders') }}" class="orders-filter-form">
                <label for="order-status-filter">Filter orders</label>
                <select id="order-status-filter" name="status">
                    <option value="all" @selected($filter === 'all')>All orders</option>
                    <option value="completed" @selected($filter === 'completed')>Completed</option>
                    <option value="cancelled" @selected($filter === 'cancelled')>Cancelled</option>
                    <option value="not_approved" @selected($filter === 'not_approved')>Not approved</option>
                    <option value="pending_approval" @selected($filter === 'pending_approval')>Pending approval</option>
                    <option value="active" @selected($filter === 'active')>Active / in delivery</option>
                </select>
                <button type="submit" class="seller-order-approve">Apply</button>
            </form>
            <a class="orders-export-btn" href="{{ route('seller.orders.export', ['status' => $filter]) }}">Export to Excel</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($pendingApprovalCount > 0 || $pendingCancellationCount > 0)
            <div class="seller-order-queue-alert">
                @if($pendingApprovalCount > 0)
                    <strong>{{ $pendingApprovalCount }} order{{ $pendingApprovalCount === 1 ? '' : 's' }}</strong> waiting for your approval.
                @endif
                @if($pendingCancellationCount > 0)
                    <strong>{{ $pendingCancellationCount }} cancellation request{{ $pendingCancellationCount === 1 ? '' : 's' }}</strong> need your decision.
                @endif
            </div>
        @endif

        <div class="orders-table-wrapper">
            <table class="seller-orders-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Buyer</th>
                        <th>Products</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Delivery User</th>
                        <th>Order / Cancellation</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td data-label="Order Number">
                                <strong>
                                    {{ $order->order_number }}
                                </strong>
                                @if($order->delivery_proof_path)
                                    <div style="margin-top:8px"><a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->delivery_proof_path) }}" target="_blank" rel="noopener"><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->delivery_proof_path) }}" alt="Delivery proof for {{ $order->order_number }}" style="width:90px;height:70px;object-fit:cover;border-radius:6px"></a><br><small>Delivery proof</small></div>
                                @endif
                            </td>

                            <td data-label="Buyer">
                                {{ $order->buyer?->name ?? 'Unknown buyer' }}
                            </td>

                            <td data-label="Products">
                                <div class="order-products">
                                    @foreach ($order->items->where('seller_id', auth()->id()) as $item)
                                        <div class="order-product">
                                            <span class="product-name">
                                                {{ $item->product_name }}
                                            </span>
                                            <span class="product-quantity">
                                                × {{ $item->quantity }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td data-label="Total">
                                <strong class="order-total">
                                    ₱{{ number_format($order->total, 2) }}
                                </strong>
                            </td>

                            <td data-label="Status">
                                @php
                                    $statusKey = strtolower($order->status ?? 'pending');
                                    $status = str_replace('_', ' ', $statusKey);

                                    $statusClass = match ($statusKey) {
                                        'completed', 'delivered' => 'status-completed',
                                        'pending', 'pending_payment', 'pending_seller_approval', 'pending_payment_approved' => 'status-pending',
                                        'processing' => 'status-processing',
                                        'shipped' => 'status-shipped',
                                        'cancelled', 'canceled', 'seller_rejected' => 'status-cancelled',
                                        'paid' => 'status-paid',
                                        default => 'status-default',
                                    };
                                @endphp

                                <span class="status-badge {{ $statusClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td data-label="Delivery User">
                                @if(in_array($statusKey, ['processing', 'shipped']) && $order->cancellation_status !== 'pending')
                                    @if($deliveryUsers->isNotEmpty())
                                        <form class="delivery-assignment-form" method="POST" action="{{ route('seller.orders.delivery', $order) }}">
                                            @csrf @method('PUT')
                                            <select name="delivery_user_id" aria-label="Delivery user for {{ $order->order_number }}">
                                                <option value="">Unassigned</option>
                                                @foreach($deliveryUsers as $deliveryUser)
                                                    <option value="{{ $deliveryUser->id }}" @selected((int) $order->delivery_user_id === (int) $deliveryUser->id)>{{ $deliveryUser->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="seller-order-approve">Assign</button>
                                        </form>
                                    @else
                                        <span>Wala pang delivery user na approved ng admin</span>
                                    @endif
                                @else
                                    {{ $order->deliveryUser?->name ?? 'Not assigned' }}
                                @endif
                                @if($order->deliveryUser?->delivery_latitude !== null && $order->deliveryUser?->delivery_longitude !== null)
                                    @php($locationIsCurrent = $order->deliveryUser->delivery_location_updated_at?->greaterThan(now()->subMinutes(3)) ?? false)
                                    <div style="margin-top:6px"><a href="https://www.google.com/maps?q={{ $order->deliveryUser->delivery_latitude }},{{ $order->deliveryUser->delivery_longitude }}" target="_blank" rel="noopener">{{ $locationIsCurrent ? 'Live location' : 'Last known location' }} · {{ $order->deliveryUser->delivery_location_updated_at?->timezone('Asia/Manila')->format('M d, h:i:s A') ?? '' }}</a></div>
                                @endif
                            </td>

                            <td data-label="Order / Cancellation">
                                <div class="seller-order-actions">
                                    @if($order->cancellation_status === 'pending')
                                        <p><strong>Buyer requested cancellation</strong></p>
                                        <p>Reason: {{ $order->cancellation_reason }}</p>
                                        <form method="POST" action="{{ route('seller.orders.cancellation', $order) }}">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="decision" value="approve">
                                            <button type="submit" class="seller-order-approve" onclick="return confirm('Approve the buyer cancellation and restore the stock?');">Approve Cancellation</button>
                                        </form>
                                        <form method="POST" action="{{ route('seller.orders.cancellation', $order) }}">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="decision" value="reject">
                                            <label for="cancel-response-{{ $order->id }}">Reason for declining</label>
                                            <textarea id="cancel-response-{{ $order->id }}" name="response" rows="2" minlength="3" maxlength="1000" required></textarea>
                                            <button type="submit" class="seller-order-reject">Decline Cancellation</button>
                                        </form>
                                    @elseif(in_array($statusKey, ['pending_seller_approval', 'pending_payment']))
                                        <p><strong>Waiting for your decision</strong></p>
                                        <form method="POST" action="{{ route('seller.orders.approve', $order) }}">
                                            @csrf @method('PUT')
                                            <button type="submit" class="seller-order-approve">Approve Order</button>
                                        </form>
                                        @if(in_array($order->payment_status, ['paid', 'under_review'], true))
                                            <p class="seller-order-hint">May payment o proof nang sinusuri. Kapag tinanggihan, lalabas ang refund review para ma-check ang transaction at maibalik ang bayad kung natanggap na.</p>
                                        @endif
                                        <form method="POST" action="{{ route('seller.orders.reject', $order) }}">
                                            @csrf @method('PUT')
                                            <label for="reject-reason-{{ $order->id }}">Reason for declining</label>
                                            <textarea id="reject-reason-{{ $order->id }}" name="reason" rows="2" minlength="3" maxlength="1000" required></textarea>
                                            <button type="submit" class="seller-order-reject" onclick="return confirm('Decline this order and restore its stock?');">Decline Order</button>
                                        </form>
                                    @elseif($order->cancellation_status === 'rejected')
                                        <p><strong>Cancellation declined</strong></p>
                                        <p>{{ $order->cancellation_response }}</p>
                                    @elseif($order->cancellation_status === 'approved')
                                        <p><strong>Cancellation approved</strong></p>
                                        @if($order->payment_status === 'refund_pending')
                                            <p>Check the payment receipt and arrange a manual refund if the funds were received.</p>
                                        @endif
                                    @elseif($order->cancellation_status === 'delivery_cancelled')
                                        <p><strong>COD order cancelled by delivery user at location.</strong></p>
                                        <p>Reason: {{ $order->cancellation_reason }}</p>
                                    @elseif($order->cancellation_status === 'buyer_cancelled')
                                        <p><strong>Buyer cancelled before seller approval.</strong></p>
                                        @if($order->payment_status === 'refund_pending')
                                            <p>Check the payment receipt and arrange a manual refund if the funds were received.</p>
                                        @endif
                                    @elseif($order->status === 'seller_rejected' && $order->payment_status === 'refund_pending')
                                        <p><strong>Order declined.</strong></p>
                                        <p>Check the payment receipt and arrange a manual refund if the funds were received.</p>
                                    @else
                                        <span>—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-orders">
                                <div class="empty-orders-content">
                                    <h3>Wala pang orders</h3>
                                    <p>
                                        Lalabas dito ang mga order na naglalaman
                                        ng iyong mga produkto.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="orders-pagination">
                {{ $orders->links() }}
            </div>
        @endif

    </div>
</div>

<style>
    .seller-orders-toolbar { display: flex; align-items: end; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin: 0 0 18px; }
    .orders-filter-form { display: flex; align-items: end; flex-wrap: wrap; gap: 8px; }
    .orders-filter-form label { color: #475569; font-size: 12px; font-weight: 700; }
    .orders-filter-form select { min-width: 180px; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; }
    .orders-filter-form button { padding: 9px 13px; border: 0; border-radius: 8px; color: #fff; font-weight: 700; cursor: pointer; }
    .orders-export-btn { display: inline-flex; align-items: center; min-height: 38px; padding: 8px 13px; border-radius: 8px; background: #166534; color: #fff; font-size: 13px; font-weight: 700; text-decoration: none; }
    .orders-export-btn:hover { background: #14532d; color: #fff; }
    .seller-order-queue-alert { margin: 0 0 18px; padding: 12px 15px; border: 1px solid #fed7aa; border-radius: 9px; background: #fff7ed; color: #9a3412; font-size: 13px; }
    .seller-order-actions { min-width: 220px; display: grid; gap: 8px; }
    .seller-order-actions p { margin: 2px 0; font-size: 12px; }
    .seller-order-actions form { display: grid; gap: 6px; margin: 0; }
    .seller-order-actions label { font-size: 11px; font-weight: 700; }
    .seller-order-actions textarea { width: 100%; padding: 7px; border: 1px solid #cbd5e1; border-radius: 6px; resize: vertical; font-size: 12px; }
    .seller-order-actions button { padding: 8px 10px; border: 0; border-radius: 7px; color: #fff; font-size: 12px; font-weight: 700; cursor: pointer; }
    .seller-order-approve { background: #15803d; }
    .seller-order-reject { background: #b91c1c; }
    .seller-order-hint { color: #92400e; }
    .delivery-assignment-form { min-width: 165px; display: grid; gap: 7px; }
    .delivery-assignment-form select { width: 100%; padding: 7px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 12px; }

    .seller-orders-panel {
        width: 100%;
        padding: 28px;
        margin: 12px auto;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 6px 22px rgba(0, 0, 0, 0.04);
        box-sizing: border-box;
    }

    .seller-orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 26px;
    }

    .seller-orders-header .eyebrow {
        margin: 0 0 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .seller-orders-header h1 {
        margin: 0 0 8px;
        color: #111827;
        font-size: 28px;
        font-weight: 700;
    }

    .seller-orders-header .subtitle {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .orders-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
    }

    .seller-orders-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .seller-orders-table thead {
        background: #f8fafc;
    }

    .seller-orders-table th {
        padding: 15px 16px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
        border-bottom: 1px solid #e5e7eb;
    }

    .seller-orders-table td {
        padding: 17px 16px;
        color: #374151;
        font-size: 14px;
        vertical-align: top;
        border-bottom: 1px solid #f1f5f9;
    }

    .seller-orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    .seller-orders-table tbody tr:hover {
        background: #fafafa;
    }

    .order-products {
        min-width: 150px;
    }

    .order-product {
        margin-bottom: 7px;
        line-height: 1.5;
    }

    .order-product:last-child {
        margin-bottom: 0;
    }

    .product-name {
        color: #111827;
        font-weight: 500;
    }

    .product-quantity {
        color: #64748b;
        white-space: nowrap;
    }

    .order-total {
        color: #111827;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pending {
        color: #92400e;
        background: #fef3c7;
    }

    .status-processing {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .status-shipped {
        color: #6d28d9;
        background: #ede9fe;
    }

    .status-completed,
    .status-paid {
        color: #166534;
        background: #dcfce7;
    }

    .status-cancelled {
        color: #991b1b;
        background: #fee2e2;
    }

    .status-default {
        color: #374151;
        background: #f3f4f6;
    }

    .empty-orders {
        padding: 45px 20px !important;
        text-align: center;
    }

    .empty-orders-content h3 {
        margin: 0 0 8px;
        color: #111827;
        font-size: 18px;
    }

    .empty-orders-content p {
        margin: 0;
        color: #6b7280;
        line-height: 1.6;
    }

    .orders-pagination {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    @media (max-width: 768px) {
        .seller-orders-panel {
            padding: 18px;
        }

        .seller-orders-header h1 {
            font-size: 24px;
        }

        .orders-table-wrapper {
            overflow: visible;
            border: none;
        }

        .seller-orders-table,
        .seller-orders-table tbody {
            display: block;
            width: 100%;
        }

        .seller-orders-table thead {
            display: none;
        }

        .seller-orders-table tbody tr {
            display: block;
            margin-bottom: 16px;
            padding: 8px 14px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
        }

        .seller-orders-table tbody tr:hover {
            background: #fff;
        }

        .seller-orders-table td {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            overflow-wrap: anywhere;
        }

        .seller-orders-table td::before {
            content: attr(data-label);
            flex: 0 0 100px;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
        }

        .seller-orders-table td.empty-orders {
            display: block;
            padding: 28px 12px !important;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .seller-orders-table td.empty-orders::before {
            display: none;
        }

        .order-products {
            min-width: 0;
            text-align: right;
        }

        .orders-pagination {
            justify-content: center;
            overflow-x: auto;
        }
    }
</style>
@endsection
