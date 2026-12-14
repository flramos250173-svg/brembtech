
@extends('layouts.app-shop')

@section('title', 'Buyer Dashboard')

@section('content')
<div class="buyer-dashboard">

    {{-- Dashboard Heading --}}
    <div class="dashboard-heading">
        <p class="eyebrow">BUYER PORTAL</p>
        <h1>My Dashboard</h1>
        <p>Welcome back, {{ auth()->user()->name }}! Manage your orders and explore our products.</p>
    </div>

    {{-- Statistics --}}
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon">🛍️</div>
            <span>Available Products</span>
            <strong>
                {{ \App\Models\Product::where('is_active', true)->count() }}
            </strong>
            <a href="{{ route('home') }}">Browse products →</a>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <span>My Orders</span>
            <strong>{{ $ordersCount }}</strong>
            <a href="{{ route('buyer.orders') }}">View my orders →</a>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👤</div>
            <span>Total Spent</span>
            <strong class="account-role">&#8369;{{ number_format((float) $totalSpent, 2) }}</strong>
            <a href="{{ route('buyer.orders') }}">View order history &rarr;</a>
        </div>

        <div class="stat-card">
            <div class="stat-icon" aria-hidden="true">&#8369;</div>
            <span>Account Type</span>
            <strong class="account-role">
                {{ ucfirst(auth()->user()->role) }}
            </strong>
            <a href="{{ route('profile.edit') }}">Edit my information →</a>
        </div>

    </div>

    {{-- Products --}}
    <section class="section-panel">

        <div class="section-head">
            <div>
                <h2>Available Products</h2>
                <p>Discover products available in our store.</p>
            </div>

            <a href="{{ route('home') }}" class="view-all">
                View all products →
            </a>
        </div>

        <div class="product-grid">

            @forelse($products as $product)
                <article class="product-card">

                    <div class="product-image">
                        @if($product->image_path)
                            <img
                                src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($product->image_path) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                            >
                        @else
                            <div class="product-placeholder">
                                <span>🛍️</span>
                                <p>No image available</p>
                            </div>
                        @endif

                        @if((int) $product->stock > 0)
                            <span class="stock-badge in-stock">
                                In Stock
                            </span>
                        @else
                            <span class="stock-badge out-stock">
                                Out of Stock
                            </span>
                        @endif
                    </div>

                    <div class="product-info">

                        <p class="product-category">
                            {{ $product->category ?: 'General Product' }}
                        </p>

                        <h3>{{ $product->name }}</h3>

                        @if($product->model)
                            <p class="product-model">
                                Model: {{ $product->model }}
                            </p>
                        @endif

                        <div class="product-bottom">
                            <strong class="product-price">
                                ₱{{ number_format((float) $product->price, 2) }}
                            </strong>
                        </div>

                        <div class="action-row">
                            <a
                                class="btn btn-outline"
                                href="{{ route('products.show', $product) }}"
                            >
                                View Details
                            </a>

                            @if((int) $product->stock > 0)
                                <a
                                    class="btn btn-dark"
                                    href="{{ route('checkout.create', $product) }}"
                                >
                                    Buy Now
                                </a>
                            @else
                                <button class="btn btn-disabled" disabled>
                                    Sold Out
                                </button>
                            @endif
                        </div>

                    </div>
                </article>

            @empty
                <div class="empty-state">
                    <div class="empty-icon">🛍️</div>
                    <h3>No Products Available</h3>
                    <p>Wala pang available products sa ngayon. Bumalik na lang mamaya.</p>
                    <a href="{{ route('home') }}" class="btn btn-dark">
                        Go to Store
                    </a>
                </div>
            @endforelse

        </div>
    </section>

    {{-- Recent Orders --}}
    <section class="section-panel">

        <div class="section-head">
            <div>
                <h2>Recent Orders</h2>
                <p>Check your purchases and payment status.</p>
            </div>

            <a href="{{ route('buyer.orders') }}" class="view-all">
                View all orders →
            </a>
        </div>

        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Product</th>
                        <th>Order Status</th>
                        <th>Total Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="order-number">
                                {{ $order->order_number }}
                            </td>

                            <td>
                                {{ $order->items->pluck('product_name')->join(', ') ?: 'Product details unavailable' }}
                            </td>

                            <td>
                                @php
                                    $status = strtolower($order->status ?? 'pending');
                                    $statusClass = match ($status) {
                                        'completed', 'delivered' => 'status-success',
                                        'cancelled', 'rejected' => 'status-danger',
                                        'processing', 'shipped', 'to_ship' => 'status-info',
                                        default => 'status-warning',
                                    };
                                @endphp

                                <span class="status-badge {{ $statusClass }}">
                                    {{ str_replace('_', ' ', ucfirst($status)) }}
                                </span>
                            </td>

                            <td class="order-total">
                                ₱{{ number_format((float) $order->total, 2) }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('orders.payment', $order) }}"
                                    class="table-action"
                                >
                                    View Order
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty-table">
                                <span>📦</span>
                                <p>Wala ka pang orders.</p>
                                <a href="{{ route('home') }}">Start shopping →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    {{-- Recent Activity Logs --}}
    <section class="section-panel" id="activity">

        <div class="section-head">
            <div>
                <h2>Recent Activity</h2>
                <p>Your recent account activities.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Details</th>
                        <th>Date and Time</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentLogs as $log)
                        <tr>
                            <td>
                                <span class="activity-action">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td>
                                {{ $log->details ?: 'No additional details' }}
                            </td>

                            <td class="activity-date">
                                {{ optional($log->created_at)->timezone('Asia/Manila')->format('M d, Y h:i:s A') ?? 'N/A' }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="3" class="empty-table">
                                <span>📋</span>
                                <p>Wala pang recorded activity.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</div>

<style>
.buyer-dashboard {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 28px 24px 45px;
    color: #202938;
}

.dashboard-heading {
    margin-bottom: 28px;
}

.dashboard-heading .eyebrow {
    margin: 0 0 8px;
    color: #64748b;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}

.dashboard-heading h1 {
    margin: 0 0 10px;
    font-size: clamp(26px, 3vw, 36px);
    font-weight: 800;
    letter-spacing: -1px;
}

.dashboard-heading > p:last-child {
    margin: 0;
    color: #64748b;
    line-height: 1.7;
}

.stat-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    min-width: 0;
    padding: 24px;
    background: #fff;
    border: 1px solid #e5eaf0;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
}

.stat-icon {
    margin-bottom: 14px;
    font-size: 25px;
}

.stat-card > span {
    display: block;
    margin-bottom: 8px;
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
}

.stat-card strong {
    display: block;
    margin-bottom: 15px;
    color: #172033;
    font-size: 30px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.stat-card strong.account-role {
    font-size: 24px;
}

.stat-card a,
.view-all {
    color: #2563eb;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.stat-card a:hover,
.view-all:hover,
.table-action:hover {
    text-decoration: underline;
}

.section-panel {
    min-width: 0;
    margin-bottom: 28px;
    padding: 24px;
    background: #fff;
    border: 1px solid #e5eaf0;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
}

.section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 22px;
}

.section-head h2 {
    margin: 0 0 7px;
    color: #172033;
    font-size: 21px;
    font-weight: 800;
}

.section-head p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.product-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e5eaf0;
    border-radius: 12px;
    background: #fff;
    transition: box-shadow .2s ease, transform .2s ease;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, .09);
}

.product-image {
    position: relative;
    height: 215px;
    overflow: hidden;
    background: #f8fafc;
}

.product-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: contain;
    padding: 12px;
}

.product-placeholder {
    display: flex;
    height: 100%;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: #94a3b8;
}

.product-placeholder span {
    font-size: 35px;
}

.product-placeholder p {
    margin: 8px 0 0;
    font-size: 12px;
}

.stock-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 5px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
}

.in-stock {
    background: #dcfce7;
    color: #166534;
}

.out-stock {
    background: #fee2e2;
    color: #991b1b;
}

.product-info {
    padding: 18px;
}

.product-category {
    margin: 0 0 7px;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .7px;
}

.product-info h3 {
    margin: 0 0 8px;
    color: #172033;
    font-size: 16px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.product-model {
    margin: 0 0 12px;
    color: #64748b;
    font-size: 12px;
}

.product-bottom {
    margin: 15px 0;
}

.product-price {
    color: #15803d;
    font-size: 22px;
    font-weight: 800;
}

.action-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.btn {
    display: inline-flex;
    min-height: 38px;
    align-items: center;
    justify-content: center;
    padding: 9px 13px;
    border: 1px solid transparent;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: opacity .2s ease;
}

.btn:hover {
    opacity: .85;
}

.btn-outline {
    color: #334155;
    border-color: #cbd5e1;
    background: #fff;
}

.btn-dark {
    color: #fff;
    background: #172033;
}

.btn-disabled {
    color: #64748b;
    background: #e2e8f0;
    cursor: not-allowed;
}

.empty-state {
    grid-column: 1 / -1;
    padding: 45px 20px;
    text-align: center;
    color: #64748b;
}

.empty-icon {
    margin-bottom: 12px;
    font-size: 38px;
}

.empty-state h3 {
    margin: 0 0 10px;
    color: #172033;
}

.empty-state p {
    margin-bottom: 20px;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.dashboard-table {
    width: 100%;
    min-width: 680px;
    border-collapse: collapse;
    text-align: left;
}

.dashboard-table th {
    padding: 14px 16px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    color: #64748b;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

.dashboard-table td {
    padding: 16px;
    border-bottom: 1px solid #edf0f4;
    color: #475569;
    font-size: 13px;
    vertical-align: middle;
}

.dashboard-table tbody tr:last-child td {
    border-bottom: 0;
}

.dashboard-table tbody tr:hover {
    background: #fafcff;
}

.order-number {
    color: #172033 !important;
    font-weight: 750;
}

.order-total {
    color: #15803d !important;
    font-weight: 800;
    white-space: nowrap;
}

.status-badge {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
}

.status-success {
    color: #166534;
    background: #dcfce7;
}

.status-danger {
    color: #991b1b;
    background: #fee2e2;
}

.status-warning {
    color: #92400e;
    background: #fef3c7;
}

.status-info {
    color: #1d4ed8;
    background: #dbeafe;
}

.table-action {
    color: #2563eb;
    font-size: 12px;
    font-weight: 750;
    text-decoration: none;
    white-space: nowrap;
}

.activity-action {
    color: #172033;
    font-weight: 700;
}

.activity-date {
    white-space: nowrap;
}

.empty-table {
    padding: 32px 15px !important;
    text-align: center;
    color: #64748b !important;
}

.empty-table span {
    font-size: 25px;
}

.empty-table p {
    margin: 8px 0;
}

.empty-table a {
    color: #2563eb;
    font-weight: 700;
    text-decoration: none;
}

@media (max-width: 1000px) {
    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .stat-grid {
        gap: 14px;
    }

    .stat-card {
        padding: 18px;
    }
}

@media (max-width: 650px) {
    .buyer-dashboard {
        padding: 20px 12px 30px;
    }

    .stat-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .stat-card {
        padding: 20px;
    }

    .section-panel {
        padding: 16px;
        margin-bottom: 20px;
    }

    .section-head {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
    }

    .product-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .product-image {
        height: 230px;
    }

    .action-row .btn {
        flex: 1;
    }

    .dashboard-heading h1 {
        font-size: 27px;
    }
}

/* Tech Market dashboard theme */
.buyer-dashboard { max-width:1500px; padding:26px 28px 48px; }
.buyer-dashboard > .dashboard-heading { position:relative; overflow:hidden; margin:4px 0 24px; padding:30px 34px; border:1px solid #dce6ff; border-radius:22px; background:linear-gradient(110deg,#e3f5ff 0%,#e5e8ff 55%,#c5baff 100%); box-shadow:0 14px 36px rgba(39,75,163,.10); }
.buyer-dashboard > .dashboard-heading:after { content:""; position:absolute; width:230px; height:230px; right:8%; top:-145px; border:28px solid rgba(255,255,255,.42); border-radius:50%; pointer-events:none; }
.buyer-dashboard .dashboard-heading > *, .buyer-dashboard .dashboard-heading > * > * { position:relative; z-index:1; }
.buyer-dashboard .dashboard-heading .eyebrow { color:#5144ca; }
.buyer-dashboard .stat-card, .buyer-dashboard .section-panel, .buyer-dashboard .product-card { border-color:#e1e7f3; border-radius:18px; box-shadow:0 8px 24px rgba(24,39,75,.055); }
.buyer-dashboard .stat-card { transition:transform .18s ease, box-shadow .18s ease; }
.buyer-dashboard .stat-card:hover { transform:translateY(-3px); box-shadow:0 14px 28px rgba(24,39,75,.10); }
.buyer-dashboard .stat-icon { display:grid; place-items:center; width:46px; height:46px; border-radius:15px; background:#e7edff; color:#4c55df; }
.buyer-dashboard .stat-card a, .buyer-dashboard .view-all, .buyer-dashboard .table-action { color:#4f46e5; }
.buyer-dashboard .product-card img { background:linear-gradient(145deg,#f4f7ff,#eef0ff); }
.buyer-dashboard .product-price { color:#3f4fd7; }
.buyer-dashboard .btn-dark { background:#111d3d; }
.buyer-dashboard .section-head h2 { color:#17213e; }
.buyer-dashboard .stat-grid { grid-template-columns:repeat(4,minmax(0,1fr)); }
.buyer-dashboard .stat-grid .stat-card:nth-child(3) .stat-icon { font-size:0; }
.buyer-dashboard .stat-grid .stat-card:nth-child(3) .stat-icon:before { content:"\\20B1"; font-size:22px; }
.buyer-dashboard .stat-grid .stat-card:nth-child(4) .stat-icon { font-size:0; }
.buyer-dashboard .stat-grid .stat-card:nth-child(4) .stat-icon:before { content:"ID"; font-size:13px; font-weight:800; }
.buyer-dashboard .stat-card strong.account-role { font-size:20px; }
@media(max-width:1000px){.buyer-dashboard .stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){.buyer-dashboard{padding:18px 12px 32px}.buyer-dashboard>.dashboard-heading{padding:24px 20px;border-radius:18px}.buyer-dashboard .stat-grid{grid-template-columns:1fr}}
</style>
@endsection

