
@extends('layouts.app-shop')

@section('title', $tabs[$tab]['label'])

@section('content')

<style>
    .orders-wrapper {
        max-width: 1250px;
        margin: 30px auto;
        padding: 0 15px;
    }

    .orders-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .orders-header h1 {
        margin: 0 0 7px;
        color: #222;
        font-size: 27px;
    }

    .orders-header p {
        margin: 0;
        color: #777;
        font-size: 14px;
    }

    .orders-count {
        padding: 10px 15px;
        border-radius: 8px;
        background: #eaf7ee;
        color: #198754;
        font-size: 14px;
        font-weight: 600;
    }

    .orders-status-tabs {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        margin: 0 0 20px;
        padding-bottom: 4px;
    }

    .orders-status-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 13px;
        border: 1px solid #e2e7e4;
        border-radius: 9px;
        background: #fff;
        color: #435047;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .orders-status-tab:hover,
    .orders-status-tab.active {
        border-color: #198754;
        background: #eaf7ee;
        color: #146c43;
    }

    .orders-status-tab-count {
        min-width: 22px;
        padding: 2px 6px;
        border-radius: 20px;
        background: #f0f2f1;
        text-align: center;
        font-size: 11px;
    }

    .orders-search {
        display: flex;
        gap: 10px;
        margin-bottom: 22px;
    }

    .orders-search input {
        flex: 1;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #d8dce2;
        border-radius: 8px;
        font-size: 14px;
    }

    .orders-search input:focus {
        outline: none;
        border-color: #198754;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, .1);
    }

    .orders-btn {
        display: inline-block;
        padding: 12px 17px;
        background: #198754;
        color: #fff;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-align: center;
    }

    .orders-btn:hover {
        background: #146c43;
        color: #fff;
    }

    .orders-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #eee;
        border-radius: 10px;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
        text-align: left;
    }

    .orders-table thead {
        background: #f7f9fb;
    }

    .orders-table th {
        padding: 15px 16px;
        color: #555;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 16px;
        border-top: 1px solid #eee;
        color: #444;
        font-size: 14px;
        vertical-align: middle;
    }

    .orders-table tbody tr:hover {
        background: #fafcfb;
    }

    .order-number {
        color: #198754;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .buyer-name {
        color: #222;
        font-weight: 600;
    }

    .order-amount {
        white-space: nowrap;
        font-weight: 700;
        color: #222;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-processing {
        background: #cfe2ff;
        color: #084298;
    }

    .status-completed {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #842029;
    }

    .status-default {
        background: #e9ecef;
        color: #495057;
    }

    .payment-method {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #333;
    }

    .orders-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #777 !important;
    }

    .orders-empty strong {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-size: 17px;
    }

    .orders-pagination {
        margin-top: 22px;
    }

    .orders-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
        color: #777;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .orders-wrapper {
            margin: 15px auto;
            padding: 0 10px;
        }

        .orders-card {
            padding: 16px 12px;
        }

        .orders-header h1 {
            font-size: 23px;
        }

        .orders-search {
            flex-direction: column;
        }

        .orders-search .orders-btn {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="orders-wrapper">

    <div class="orders-card">

        {{-- HEADER --}}
        <div class="orders-header">
            <div>
                <h1>{{ $tabs[$tab]['label'] }}</h1>
                <p>Manage customer orders grouped by their current status.</p>
            </div>

            <div class="orders-count">
                Orders: {{ $orders->total() }}
            </div>
        </div>

        <nav class="orders-status-tabs" aria-label="Filter orders by status">
            @foreach($tabs as $key => $config)
                <a class="orders-status-tab {{ $tab === $key ? 'active' : '' }}"
                   href="{{ route('admin.orders', ['status' => $key, 'search' => $search]) }}"
                   @if($tab === $key) aria-current="page" @endif>
                    {{ $config['label'] }}
                    <span class="orders-status-tab-count">{{ $tabCounts[$key] }}</span>
                </a>
            @endforeach
        </nav>

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('admin.orders') }}" class="orders-search">
            <input type="hidden" name="status" value="{{ $tab }}">
            <input
                type="search"
                name="search"
                placeholder="Search order number or buyer name..."
                value="{{ $search }}"
                maxlength="100"
            >

            <button type="submit" class="orders-btn">
                Search Orders
            </button>

            @if($search !== '')
                <a href="{{ route('admin.orders', ['status' => $tab]) }}" class="orders-btn"
                   style="background:#6c757d;">
                    Clear
                </a>
            @endif
        </form>

        {{-- ORDERS TABLE --}}
        <div class="orders-table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Buyer</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)

                        @php
                            $orderStatus = strtolower($order->status ?? 'unknown');

                            $orderStatusClass = match ($orderStatus) {
                                'pending', 'pending_payment', 'pending_seller_approval' => 'status-pending',
                                'processing', 'confirmed', 'shipped', 'out_for_delivery' => 'status-processing',
                                'completed', 'delivered' => 'status-completed',
                                'cancelled', 'canceled', 'rejected' => 'status-cancelled',
                                default => 'status-default',
                            };

                            $paymentStatus = strtolower(
                                $order->payment?->status
                                ?? $order->payment_status
                                ?? 'unavailable'
                            );

                            $paymentStatusClass = match ($paymentStatus) {
                                'paid', 'completed', 'verified' => 'status-completed',
                                'pending', 'unpaid' => 'status-pending',
                                'failed', 'rejected', 'cancelled' => 'status-cancelled',
                                default => 'status-default',
                            };
                        @endphp

                        <tr>
                            <td>
                                <span class="order-number">
                                    {{ $order->order_number }}
                                </span>
                            </td>

                            <td>
                                <span class="buyer-name">
                                    {{ $order->buyer?->name ?? 'Unknown Buyer' }}
                                </span>
                                <br>
                                <small style="color:#888;">
                                    {{ $order->buyer?->email ?? '' }}
                                </small>
                            </td>

                            <td>
                                <span class="order-amount">
                                    ₱{{ number_format($order->total, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-method">
                                    {{ strtoupper(str_replace(
                                        '_',
                                        ' ',
                                        $order->payment?->method
                                        ?? $order->payment_method
                                        ?? 'N/A'
                                    )) }}
                                </span>

                                <span class="status-badge {{ $paymentStatusClass }}">
                                    {{ str_replace('_', ' ', ucfirst($paymentStatus)) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $orderStatusClass }}">
                                    {{ str_replace('_', ' ', ucfirst($orderStatus)) }}
                                </span>
                                @if($order->delivery_proof_path)
                                    <div style="margin-top:8px"><a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->delivery_proof_path) }}" target="_blank" rel="noopener"><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($order->delivery_proof_path) }}" alt="Delivery proof for {{ $order->order_number }}" style="width:90px;height:70px;object-fit:cover;border-radius:6px"></a><br><small>Delivery proof</small></div>
                                @endif
                                @if($order->cancellation_status === 'delivery_cancelled')
                                    <div style="margin-top:8px"><strong>Delivery cancellation reason:</strong> {{ $order->cancellation_reason }}</div>
                                @endif
                                @if($order->deliveryUser?->delivery_latitude !== null && $order->deliveryUser?->delivery_longitude !== null)
                                    @php($locationIsCurrent = $order->deliveryUser->delivery_location_updated_at?->greaterThan(now()->subMinutes(3)) ?? false)
                                    <div style="margin-top:8px"><a href="https://www.google.com/maps?q={{ $order->deliveryUser->delivery_latitude }},{{ $order->deliveryUser->delivery_longitude }}" target="_blank" rel="noopener">{{ $locationIsCurrent ? 'Live delivery location' : 'Last known location' }}: {{ $order->deliveryUser->name }} · {{ $order->deliveryUser->delivery_location_updated_at?->timezone('Asia/Manila')->format('M d, h:i:s A') ?? '' }}</a></div>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="orders-empty">
                                <strong>
                                    {{ $search !== ''
                                        ? 'No matching orders found.'
                                        : 'Walang ' . strtolower($tabs[$tab]['label']) . ' orders sa ngayon.' }}
                                </strong>

                                <span>
                                    {{ $search !== ''
                                        ? 'Try another order number or buyer name.'
                                        : 'Lalabas dito ang mga order kapag nasa status na ito.' }}
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FOOTER AND PAGINATION --}}
        <div class="orders-footer">
            <span>
                Showing {{ $orders->count() }} of {{ $orders->total() }} orders
            </span>
        </div>

        <div class="orders-pagination">
            {{ $orders->withQueryString()->links() }}
        </div>

    </div>
</div>

@endsection
