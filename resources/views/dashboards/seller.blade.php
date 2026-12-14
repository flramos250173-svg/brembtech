
@extends('layouts.app-shop')

@section('title', 'Seller Dashboard')

@section('content')
<div class="seller-dashboard">

    {{-- Dashboard Header --}}
    <div class="dashboard-heading">
        <div>
            <p class="eyebrow">SELLER PORTAL</p>
            <h1>Seller Dashboard</h1>
            <p>
                Welcome back, {{ auth()->user()->name }}!
                Manage your products, monitor stock, and review sales.
            </p>
        </div>

        <a href="{{ route('seller.products.create') }}"
           class="seller-primary-btn">
            + Add New Product
        </a>
    </div>

    {{-- Dashboard Statistics --}}
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span>My Products</span>
                <span class="stat-icon">📦</span>
            </div>

            <strong>{{ $productCount }}</strong>

            <p>Products in your inventory</p>

            <a href="{{ route('seller.products.index') }}">
                Manage products →
            </a>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Customer Orders</span>
                <span class="stat-icon">🛒</span>
            </div>

            <strong>{{ $orderCount }}</strong>

            <p>Orders containing your products</p>

            <a href="{{ route('seller.orders') }}">
                View orders →
            </a>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Top Selling Products</span>
                <span class="stat-icon">🏆</span>
            </div>

            <strong>{{ $topProducts->count() }}</strong>

            <p>Products in the sales leaderboard</p>

            <a href="#leaderboard">
                View ranking →
            </a>
        </div>

    </div>

    @php
        $maxSellerSales = max(1, (float) max(array_column($sellerMonths, 'sales')));
        $maxSellerCancelled = max(1, (int) max(array_column($sellerMonths, 'cancelled')));
        $sellerSalesPoints = [];
        $sellerCancelledPoints = [];
        foreach ($sellerMonths as $index => $monthData) {
            $x = 48 + ($index * 108);
            $y = 145 - (($monthData['sales'] / $maxSellerSales) * 112);
            $sellerSalesPoints[] = round($x, 1) . ',' . round($y, 1);
            $cancelledY = 145 - (($monthData['cancelled'] / $maxSellerCancelled) * 112);
            $sellerCancelledPoints[] = round($x, 1) . ',' . round($cancelledY, 1);
        }
    @endphp

    <section class="seller-analytics-summary" aria-label="Six month seller sales and cancellation summary">
        <div class="seller-analytics-metric">
            <div class="seller-analytics-icon sales-icon" aria-hidden="true">₱</div>
            <span>Sales Revenue · Last 6 Months</span>
            <strong>₱{{ number_format($sellerSummary['revenue'], 2) }}</strong>
        </div>
        <div class="seller-analytics-metric">
            <div class="seller-analytics-icon sales-icon" aria-hidden="true">✓</div>
            <span>Delivered Orders · Last 6 Months</span>
            <strong>{{ number_format($sellerSummary['delivered']) }}</strong>
        </div>
        <div class="seller-analytics-metric">
            <div class="seller-analytics-icon cancelled-icon" aria-hidden="true">×</div>
            <span>Cancelled Orders · Last 6 Months</span>
            <strong>{{ number_format($sellerSummary['cancelled']) }}</strong>
        </div>
        <div class="seller-analytics-metric">
            <div class="seller-analytics-icon cancelled-icon" aria-hidden="true">%</div>
            <span>Cancellation Rate · Last 6 Months</span>
            <strong>{{ number_format($sellerSummary['cancellation_rate'], 1) }}%</strong>
        </div>
    </section>

    <div class="seller-analytics-grid">
        <section class="section-panel seller-analytics-panel">
            <h2>Sales Revenue</h2>
            <p class="seller-analytics-subtitle">Your delivered product sales by month · Last 6 months</p>
            <div class="seller-analytics-legend"><span class="seller-analytics-dot"></span>Your sales revenue</div>
            <svg class="seller-analytics-chart" viewBox="0 0 640 205" role="img" aria-label="Seller sales revenue for the last six months">
                @foreach([33, 70, 107, 145] as $gridY)
                    <line class="seller-analytics-gridline" x1="42" y1="{{ $gridY }}" x2="620" y2="{{ $gridY }}" />
                @endforeach
                <polyline class="seller-analytics-line" points="{{ implode(' ', $sellerSalesPoints) }}" />
                @foreach($sellerMonths as $index => $monthData)
                    @php
                        $x = 48 + ($index * 108);
                        $y = 145 - (($monthData['sales'] / $maxSellerSales) * 112);
                    @endphp
                    <circle class="seller-analytics-sales-dot" cx="{{ $x }}" cy="{{ $y }}" r="4" />
                    <text class="seller-analytics-axis-label" x="{{ $x }}" y="177" text-anchor="middle">{{ $monthData['label'] }}</text>
                    <text class="seller-analytics-axis-label" x="{{ $x }}" y="{{ max(20, $y - 10) }}" text-anchor="middle">₱{{ number_format($monthData['sales'] / 1000, 1) }}k</text>
                @endforeach
            </svg>
        </section>

        <section class="section-panel seller-analytics-panel">
            <h2>Cancelled Orders</h2>
            <p class="seller-analytics-subtitle">Orders containing your products · Last 6 months</p>
            <div class="seller-analytics-legend"><span class="seller-analytics-dot cancelled-dot"></span>Cancelled orders</div>
            <svg class="seller-analytics-chart" viewBox="0 0 640 205" role="img" aria-label="Seller cancelled orders for the last six months">
                @foreach([33, 70, 107, 145] as $gridY)
                    <line class="seller-analytics-gridline" x1="42" y1="{{ $gridY }}" x2="620" y2="{{ $gridY }}" />
                @endforeach
                <polyline class="seller-analytics-cancelled-line" points="{{ implode(' ', $sellerCancelledPoints) }}" />
                @foreach($sellerMonths as $index => $monthData)
                    @php
                        $x = 48 + ($index * 108);
                        $y = 145 - (($monthData['cancelled'] / $maxSellerCancelled) * 112);
                    @endphp
                    <circle class="seller-analytics-cancelled-dot" cx="{{ $x }}" cy="{{ $y }}" r="4" />
                    <text class="seller-analytics-axis-label" x="{{ $x }}" y="{{ max(20, $y - 9) }}" text-anchor="middle">{{ $monthData['cancelled'] }}</text>
                    <text class="seller-analytics-axis-label" x="{{ $x }}" y="177" text-anchor="middle">{{ $monthData['label'] }}</text>
                @endforeach
            </svg>
        </section>
    </div>

    {{-- My Products --}}
    <section class="section-panel">

        <div class="section-head">
            <div>
                <h2>My Products</h2>
                <p>Manage your inventory and product availability.</p>
            </div>

            <a href="{{ route('seller.products.create') }}"
               class="seller-primary-btn">
                + Add Product
            </a>
        </div>

        <div class="seller-product-grid">

            @forelse($products as $product)
                <article class="seller-product-card">

                    <div class="seller-product-image">

                        @if($product->image_path)
                            <img
                                src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($product->image_path) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                            >
                        @else
                            <div class="seller-product-placeholder">
                                <span>📦</span>
                                <p>No product image</p>
                            </div>
                        @endif

                        <span class="product-status
                            {{ $product->is_active ? 'product-active' : 'product-inactive' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>

                    </div>

                    <div class="seller-product-info">

                        <p class="seller-product-category">
                            {{ $product->category ?: 'General Product' }}
                        </p>

                        <h3>{{ $product->name }}</h3>

                        @if($product->model)
                            <p class="seller-product-model">
                                Model: {{ $product->model }}
                            </p>
                        @endif

                        <div class="seller-product-price">
                            ₱{{ number_format((float) $product->price, 2) }}
                        </div>

                        <div class="stock-information">
                            <span>Available stock</span>

                            <strong class="{{ (int) $product->stock > 0 ? 'stock-available' : 'stock-empty' }}">
                                {{ $product->stock }} units
                            </strong>
                        </div>

                        @if((int) $product->stock <= 0)
                            <p class="stock-warning">
                                Out of stock — restock this product.
                            </p>
                        @elseif((int) $product->stock <= 5)
                            <p class="stock-warning">
                                Low stock — consider restocking.
                            </p>
                        @endif

                        <div class="seller-product-actions">

                            <a
                                href="{{ route('products.show', $product) }}"
                                class="seller-view-btn"
                            >
                                View Product
                            </a>

                            <a
                                href="{{ route('seller.products.index') }}"
                                class="seller-manage-btn"
                            >
                                Manage
                            </a>

                        </div>

                    </div>
                </article>

            @empty
                <div class="seller-empty-state">
                    <div class="empty-icon">📦</div>
                    <h3>No Products Yet</h3>
                    <p>
                        Wala ka pang products. Magdagdag ng produkto
                        para makita ito sa iyong inventory.
                    </p>

                    <a
                        href="{{ route('seller.products.create') }}"
                        class="seller-primary-btn"
                    >
                        + Add Your First Product
                    </a>
                </div>
            @endforelse

        </div>

    </section>

    {{-- Product Sales Leaderboard --}}
    <section class="section-panel" id="leaderboard">

        <div class="section-head">
            <div>
                <h2>Product Sales Leaderboard</h2>
                <p>Products ranked by the number of order lines.</p>
            </div>
        </div>

        <div class="seller-table-wrapper">
            <table class="seller-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Product</th>
                        <th>Order Lines</th>
                        <th>Unit Price</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($topProducts as $i => $product)
                        <tr>
                            <td>
                                <span class="rank-badge {{ $i === 0 ? 'rank-first' : '' }}">
                                    @if($i === 0)
                                        🥇
                                    @elseif($i === 1)
                                        🥈
                                    @elseif($i === 2)
                                        🥉
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </span>
                            </td>

                            <td class="leaderboard-product">
                                {{ $product->name }}
                            </td>

                            <td>
                                <span class="order-count-badge">
                                    {{ $product->order_items_count }}
                                </span>
                            </td>

                            <td class="leaderboard-price">
                                ₱{{ number_format((float) $product->price, 2) }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="seller-empty-table">
                                <span>🏆</span>
                                <p>Wala pang sales data.</p>
                                <small>
                                    Lalabas dito ang ranking kapag may available
                                    nang order data.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    {{-- Recent Activity --}}
    <section class="section-panel" id="activity">

        <div class="section-head">
            <div>
                <h2>Recent Activity</h2>
                <p>Review your recent seller account activities.</p>
            </div>
        </div>

        <div class="seller-table-wrapper">
            <table class="seller-table">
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
                                <span class="activity-label">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td>
                                {{ $log->details ?: 'No additional details' }}
                            </td>

                            <td class="activity-timestamp">
                                {{ optional($log->created_at)->timezone('Asia/Manila')->format('M d, Y h:i:s A') ?? 'N/A' }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="3" class="seller-empty-table">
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
.seller-dashboard {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 28px 24px 45px;
    color: #1e293b;
}

.dashboard-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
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
    color: #172033;
    font-size: clamp(26px, 3vw, 36px);
    font-weight: 800;
    letter-spacing: -1px;
}

.dashboard-heading p:last-child {
    margin: 0;
    color: #64748b;
    font-size: 14px;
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

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 16px;
}

.stat-top > span:first-child {
    color: #64748b;
    font-size: 13px;
    font-weight: 650;
}

.stat-icon {
    font-size: 24px;
}

.stat-card > strong {
    display: block;
    margin-bottom: 8px;
    color: #172033;
    font-size: 32px;
    font-weight: 800;
}

.stat-card > p {
    margin: 0 0 17px;
    color: #64748b;
    font-size: 12px;
}

.stat-card > a {
    color: #2563eb;
    font-size: 13px;
    font-weight: 750;
    text-decoration: none;
}

.stat-card > a:hover {
    text-decoration: underline;
}

.seller-analytics-summary {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.seller-analytics-metric {
    min-width: 0;
    padding: 16px 18px;
    border: 1px solid #e5eaf0;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
}

.seller-analytics-icon {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    margin-bottom: 12px;
    border-radius: 10px;
    font-size: 17px;
    font-weight: 800;
}

.seller-analytics-icon.sales-icon { background: #ecfdf3; color: #16834b; }
.seller-analytics-icon.cancelled-icon { background: #fff1f2; color: #dc3545; }

.seller-analytics-metric > span {
    display: block;
    margin-bottom: 8px;
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
}

.seller-analytics-metric > strong {
    display: block;
    overflow-wrap: anywhere;
    color: #172033;
    font-size: 23px;
    font-weight: 800;
}

.seller-analytics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.seller-analytics-panel { min-width: 0; padding: 20px; }
.seller-analytics-panel h2 { margin: 0 0 4px; color: #172033; font-size: 19px; }
.seller-analytics-subtitle { margin: 0 0 12px; color: #64748b; font-size: 12px; }
.seller-analytics-legend { display: flex; align-items: center; gap: 7px; color: #64748b; font-size: 11px; }
.seller-analytics-dot { width: 8px; height: 8px; border-radius: 50%; background: #16834b; }
.seller-analytics-dot.cancelled-dot { background: #dc3545; }
.seller-analytics-chart { display: block; width: 100%; height: 245px; overflow: visible; }
.seller-analytics-gridline { stroke: #e5e7eb; stroke-width: 1; }
.seller-analytics-axis-label { fill: #7b8490; font-size: 11px; font-family: inherit; }
.seller-analytics-line { fill: none; stroke: #16834b; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; }
.seller-analytics-sales-dot { fill: #fff; stroke: #16834b; stroke-width: 3; }
.seller-analytics-cancelled-line { fill: none; stroke: #dc3545; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; }
.seller-analytics-cancelled-dot { fill: #fff; stroke: #dc3545; stroke-width: 3; }

.seller-primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 16px;
    border: 1px solid #172033;
    border-radius: 8px;
    background: #172033;
    color: #fff;
    font-size: 13px;
    font-weight: 750;
    text-decoration: none;
    white-space: nowrap;
    transition: background .2s ease;
}

.seller-primary-btn:hover {
    background: #334155;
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
    margin-bottom: 24px;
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
    line-height: 1.6;
}

.seller-product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.seller-product-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e5eaf0;
    border-radius: 12px;
    background: #fff;
    transition: box-shadow .2s ease, transform .2s ease;
}

.seller-product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, .08);
}

.seller-product-image {
    position: relative;
    height: 210px;
    overflow: hidden;
    background: #f8fafc;
}

.seller-product-image > img {
    display: block;
    width: 100%;
    height: 100%;
    padding: 12px;
    object-fit: contain;
}

.seller-product-placeholder {
    display: flex;
    height: 100%;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: #94a3b8;
}

.seller-product-placeholder span {
    font-size: 38px;
}

.seller-product-placeholder p {
    margin: 8px 0 0;
    font-size: 12px;
}

.product-status {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 750;
}

.product-active {
    background: #dcfce7;
    color: #166534;
}

.product-inactive {
    background: #fee2e2;
    color: #991b1b;
}

.seller-product-info {
    padding: 18px;
}

.seller-product-category {
    margin: 0 0 7px;
    color: #64748b;
    font-size: 11px;
    font-weight: 750;
    letter-spacing: .6px;
    text-transform: uppercase;
}

.seller-product-info h3 {
    margin: 0 0 8px;
    color: #172033;
    font-size: 17px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.seller-product-model {
    margin: 0 0 14px;
    color: #64748b;
    font-size: 12px;
}

.seller-product-price {
    margin: 15px 0;
    color: #15803d;
    font-size: 23px;
    font-weight: 800;
}

.stock-information {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 0;
    border-top: 1px solid #edf0f4;
    color: #64748b;
    font-size: 12px;
}

.stock-information strong {
    font-weight: 750;
}

.stock-available {
    color: #15803d;
}

.stock-empty {
    color: #dc2626;
}

.stock-warning {
    margin: 0 0 12px;
    color: #b45309;
    font-size: 11px;
    line-height: 1.5;
}

.seller-product-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
}

.seller-view-btn,
.seller-manage-btn {
    display: inline-flex;
    flex: 1;
    min-height: 38px;
    align-items: center;
    justify-content: center;
    padding: 9px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 750;
    text-align: center;
    text-decoration: none;
}

.seller-view-btn {
    background: #fff;
    color: #334155;
}

.seller-manage-btn {
    border-color: #172033;
    background: #172033;
    color: #fff;
}

.seller-view-btn:hover {
    background: #f8fafc;
}

.seller-manage-btn:hover {
    background: #334155;
}

.seller-empty-state {
    grid-column: 1 / -1;
    padding: 45px 20px;
    color: #64748b;
    text-align: center;
}

.empty-icon {
    margin-bottom: 12px;
    font-size: 40px;
}

.seller-empty-state h3 {
    margin: 0 0 10px;
    color: #172033;
}

.seller-empty-state p {
    margin: 0 0 20px;
    font-size: 13px;
    line-height: 1.7;
}

.seller-table-wrapper {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.seller-table {
    width: 100%;
    min-width: 600px;
    border-collapse: collapse;
    text-align: left;
}

.seller-table th {
    padding: 14px 16px;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #64748b;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .5px;
    text-transform: uppercase;
    white-space: nowrap;
}

.seller-table td {
    padding: 16px;
    border-bottom: 1px solid #edf0f4;
    color: #475569;
    font-size: 13px;
    vertical-align: middle;
}

.seller-table tbody tr:last-child td {
    border-bottom: 0;
}

.seller-table tbody tr:hover {
    background: #fafcff;
}

.rank-badge {
    display: inline-flex;
    min-width: 30px;
    min-height: 30px;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #f1f5f9;
    color: #334155;
    font-size: 13px;
    font-weight: 800;
}

.rank-first {
    background: #fef3c7;
}

.leaderboard-product {
    color: #172033 !important;
    font-weight: 750;
}

.order-count-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 6px;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 750;
}

.leaderboard-price {
    color: #15803d !important;
    font-weight: 800;
    white-space: nowrap;
}

.activity-label {
    color: #172033;
    font-weight: 750;
}

.activity-timestamp {
    white-space: nowrap;
}

.seller-empty-table {
    padding: 32px 15px !important;
    color: #64748b !important;
    text-align: center;
}

.seller-empty-table span {
    font-size: 25px;
}

.seller-empty-table p {
    margin: 8px 0;
}

.seller-empty-table small {
    font-size: 12px;
}

@media (max-width: 1050px) {
    .seller-analytics-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .seller-analytics-grid { grid-template-columns: 1fr; }
    .seller-product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .stat-grid {
        gap: 14px;
    }

    .stat-card {
        padding: 19px;
    }
}

@media (max-width: 650px) {
    .seller-analytics-summary { grid-template-columns: 1fr; }
    .seller-analytics-chart { height: 220px; }
    .seller-dashboard {
        padding: 20px 12px 30px;
    }

    .dashboard-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .dashboard-heading h1 {
        font-size: 28px;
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
        gap: 12px;
    }

    .seller-product-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .seller-product-image {
        height: 230px;
    }

    .seller-product-actions > a {
        min-width: 0;
    }

    .seller-primary-btn {
        max-width: 100%;
    }
}

/* Tech Market dashboard theme */
.seller-dashboard { max-width: 1500px; padding: 26px 28px 48px; }
.seller-dashboard > .dashboard-heading { position:relative; overflow:hidden; padding:30px 34px; border:1px solid #dce6ff; border-radius:22px; background:linear-gradient(110deg,#e3f5ff 0%,#e5e8ff 55%,#c5baff 100%); box-shadow:0 14px 36px rgba(39,75,163,.10); }
.seller-dashboard > .dashboard-heading:after { content:""; position:absolute; width:230px; height:230px; right:8%; top:-145px; border:28px solid rgba(255,255,255,.42); border-radius:50%; pointer-events:none; }
.seller-dashboard > .dashboard-heading > div, .seller-dashboard > .dashboard-heading > a { position:relative; z-index:1; }
.seller-dashboard .dashboard-heading .eyebrow { color:#5144ca; }
.seller-dashboard .stat-card, .seller-dashboard .seller-analytics-metric, .seller-dashboard .seller-analytics-panel, .seller-dashboard .section-panel { border-color:#e1e7f3; border-radius:18px; box-shadow:0 8px 24px rgba(24,39,75,.055); }
.seller-dashboard .stat-card { transition:transform .18s ease, box-shadow .18s ease; }
.seller-dashboard .stat-card:hover { transform:translateY(-3px); box-shadow:0 14px 28px rgba(24,39,75,.10); }
.seller-dashboard .stat-icon { display:grid; place-items:center; width:44px; height:44px; border-radius:14px; background:#e7edff; color:#385de6; }
.seller-dashboard .stat-card > a, .seller-dashboard .seller-view-btn { color:#4f46e5; }
.seller-dashboard .seller-primary-btn { border:0; border-radius:12px; background:linear-gradient(100deg,#653fe8,#128fe8); box-shadow:0 7px 18px #5160dc32; }
.seller-dashboard .seller-primary-btn:hover { filter:brightness(1.06); }
.seller-dashboard .seller-analytics-line { stroke:#4661ed; }
.seller-dashboard .seller-analytics-cancelled-line { stroke:#f05b84; }
.seller-dashboard .seller-analytics-icon.sales-icon { background:#e8edff; color:#4c55df; }
.seller-dashboard .seller-analytics-icon.cancelled-icon { background:#fff0f4; color:#d94670; }
.seller-dashboard .section-head h2 { color:#17213e; }
@media(max-width:650px){.seller-dashboard{padding:18px 12px 32px}.seller-dashboard>.dashboard-heading{padding:24px 20px;border-radius:18px}}
</style>
@endsection

