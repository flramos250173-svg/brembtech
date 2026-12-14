
@extends('layouts.app-shop')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    .admin-dashboard {
        max-width: 1400px;
        margin: 0 auto;
        padding: 24px;
        color: #1f2937;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .admin-header h1 {
        margin: 0 0 6px;
        font-size: 30px;
        font-weight: 800;
    }

    .admin-header p {
        margin: 0;
        color: #6b7280;
    }

    .admin-layout {
        display: grid;
        grid-template-columns: 240px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    .admin-sidebar {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 4px 16px rgba(0,0,0,.04);
    }

    .admin-sidebar h3 {
        margin: 0 0 14px;
        font-size: 14px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .admin-nav {
        display: grid;
        gap: 8px;
    }

    .admin-nav a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        color: #374151;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 600;
        transition: .2s;
    }

    .admin-nav a:hover,
    .admin-nav a.active {
        background: #eef2ff;
        color: #4338ca;
    }

    .admin-main {
        min-width: 0;
    }

    .admin-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .analytics-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .analytics-metric {
        min-width: 0;
        padding: 16px 18px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(0,0,0,.04);
    }

    .analytics-metric-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        margin-bottom: 12px;
        border-radius: 10px;
        background: #ecfdf3;
        color: #16834b;
        font-size: 17px;
        font-weight: 800;
    }

    .analytics-metric:nth-child(3) .analytics-metric-icon,
    .analytics-metric:nth-child(4) .analytics-metric-icon {
        background: #fff1f2;
        color: #dc3545;
    }

    .analytics-metric span {
        display: block;
        margin-bottom: 8px;
        color: #6b7280;
        font-size: 12px;
        font-weight: 600;
    }

    .analytics-metric strong {
        display: block;
        overflow-wrap: anywhere;
        color: #1f2937;
        font-size: 23px;
        font-weight: 800;
    }

    .analytics-panel {
        padding: 20px 20px 14px;
    }

    .analytics-panel h2 {
        margin-bottom: 4px;
    }

    .analytics-subtitle {
        margin: 0 0 12px;
        color: #6b7280;
        font-size: 12px;
    }

    .analytics-chart {
        display: block;
        width: 100%;
        height: 245px;
        overflow: visible;
    }

    .analytics-gridline {
        stroke: #e5e7eb;
        stroke-width: 1;
    }

    .analytics-axis-label {
        fill: #7b8490;
        font-size: 11px;
        font-family: inherit;
    }

    .analytics-line {
        fill: none;
        stroke: #16834b;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .analytics-line-cancelled {
        fill: none;
        stroke: #dc3545;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .analytics-dot {
        fill: #fff;
        stroke: #16834b;
        stroke-width: 3;
    }

    .analytics-dot-cancelled {
        fill: #fff;
        stroke: #dc3545;
        stroke-width: 3;
    }

    .analytics-legend {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0 0 2px;
        color: #64748b;
        font-size: 11px;
    }

    .analytics-legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #16834b;
    }

    .analytics-legend-dot.cancelled {
        background: #dc3545;
    }

    .admin-stat {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,.04);
    }

    .admin-stat-label {
        color: #6b7280;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .admin-stat-value {
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .admin-stat-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        margin-bottom: 14px;
        font-size: 21px;
        background: #eef2ff;
    }

    .admin-panels {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .admin-panel {
        min-width: 0;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,.04);
    }

    .admin-panel h2 {
        font-size: 18px;
        margin: 0 0 18px;
        font-weight: 800;
    }

    .admin-panel p {
        color: #6b7280;
    }

    .admin-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 14px;
    }

    .admin-table th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
    }

    .admin-table th,
    .admin-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .admin-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-table tbody tr:hover {
        background: #fafafa;
    }

    .admin-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        background: #eef2ff;
        color: #4338ca;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-empty {
        padding: 24px 12px;
        text-align: center;
        color: #6b7280;
    }

    .admin-links {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .admin-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 11px 15px;
        border-radius: 10px;
        text-decoration: none;
        background: #4f46e5;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        transition: .2s;
    }

    .admin-btn:hover {
        background: #4338ca;
        color: #fff;
    }

    .admin-btn.secondary {
        background: #f3f4f6;
        color: #374151;
    }

    .admin-btn.secondary:hover {
        background: #e5e7eb;
    }

    .admin-process-list {
        display: grid;
        gap: 12px;
    }

    .admin-process-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 13px 14px;
        background: #f9fafb;
        border-radius: 10px;
    }

    .admin-process-item span:first-child {
        color: #4b5563;
        font-weight: 600;
    }

    .admin-process-item strong {
        font-size: 16px;
    }

    .admin-activity {
        display: grid;
        gap: 14px;
    }

    .admin-activity-item {
        padding: 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow-wrap: anywhere;
    }

    .admin-activity-item p {
        margin: 5px 0 0;
        font-size: 13px;
    }

    @media (max-width: 1100px) {
        .admin-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .analytics-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .admin-layout {
            grid-template-columns: 210px minmax(0, 1fr);
        }
    }

    @media (max-width: 760px) {
        .admin-dashboard {
            padding: 14px;
        }

        .admin-layout {
            grid-template-columns: 1fr;
        }

        .admin-sidebar {
            padding: 14px;
        }

        .admin-nav {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .admin-panels {
            grid-template-columns: 1fr;
        }

        .analytics-chart {
            height: 220px;
        }

        .admin-header h1 {
            font-size: 25px;
        }
    }

    @media (max-width: 440px) {
        .admin-grid {
            grid-template-columns: 1fr;
        }

        .analytics-summary {
            grid-template-columns: 1fr;
        }

        .admin-nav {
            grid-template-columns: 1fr;
        }

        .admin-stat-value {
            font-size: 25px;
        }
    }

    /* Tech Market admin dashboard theme */
    .admin-dashboard { max-width:1600px; padding:22px 10px 46px; color:#17213e; }
    .admin-header { position:relative; overflow:hidden; min-height:150px; padding:28px 32px; border:1px solid #dce6ff; border-radius:22px; background:linear-gradient(110deg,#e3f5ff 0%,#e5e8ff 55%,#c5baff 100%); box-shadow:0 14px 36px rgba(39,75,163,.10); }
    .admin-header:after { content:""; position:absolute; width:230px; height:230px; right:10%; top:-150px; border:28px solid rgba(255,255,255,.42); border-radius:50%; pointer-events:none; }
    .admin-header > div, .admin-header > a { position:relative; z-index:1; }
    .admin-hero-product { position:absolute; z-index:1; right:5%; bottom:-28px; width:190px; height:180px; object-fit:contain; mix-blend-mode:multiply; filter:drop-shadow(0 12px 20px #24377b25); }
    .admin-header h1 { color:#111b43; font-size:clamp(28px,3vw,38px); letter-spacing:-1px; }
    .admin-header p { color:#4e5d7e; }
    .admin-header > div { max-width:65%; }
    .admin-layout { grid-template-columns:minmax(0,1fr); gap:18px; }
    .admin-sidebar { display:none; }
    .admin-stat, .analytics-metric, .analytics-panel, .admin-panel { border-color:#e1e7f3; border-radius:17px; box-shadow:0 8px 24px rgba(24,39,75,.055); }
    .admin-stat { transition:transform .18s ease,box-shadow .18s ease; }
    .admin-stat:hover { transform:translateY(-3px); box-shadow:0 14px 28px rgba(24,39,75,.10); }
    .admin-stat-icon { background:#e7edff; color:#4c55df; }
    .admin-stat-value { color:#17213e; }
    .analytics-panel { padding:22px; }
    .analytics-line { stroke:#4d5ff0; }
    .analytics-line-cancelled { stroke:#f05b84; }
    .analytics-dot { stroke:#4d5ff0; }
    .analytics-dot-cancelled { stroke:#f05b84; }
    .admin-btn { border-radius:11px; background:linear-gradient(100deg,#653fe8,#128fe8); box-shadow:0 7px 18px #5160dc32; }
    .admin-btn.secondary { background:#fff; color:#46516d; border:1px solid #dce3f1; box-shadow:none; }
    .admin-table th { background:#f1f4ff; color:#53617e; }
    .admin-table tbody tr:hover { background:#fafbff; }
    @media(max-width:760px){.admin-dashboard{padding:14px 2px 32px}.admin-header{min-height:0;padding:24px 20px;border-radius:18px}.admin-layout{grid-template-columns:1fr}.admin-hero-product{right:2%;width:125px;height:130px;opacity:.72}}
</style>

<div class="admin-dashboard">

    {{-- PAGE HEADER --}}
    <div class="admin-header">
        <div>
            <h1>Admin Dashboard</h1>
            <p>Welcome back! Narito ang overview ng iyong shop.</p>
        </div>

        <a href="{{ route('home') }}" class="admin-btn secondary">
            ← View Shop
        </a>
        <img class="admin-hero-product" src="{{ asset('images/tech-market-showcase.jpg') }}" alt="Tech Market smartphone collection">
    </div>

    <div class="admin-layout">

        {{-- SIDEBAR --}}
        <aside class="admin-sidebar">
            <h3>Administration</h3>

            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="active">
                    📊 Dashboard
                </a>

                <a href="{{ route('admin.orders') }}">
                    📦 Orders
                </a>

                <a href="{{ route('home') }}">
                    🛍️ View Products
                </a>
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="admin-main">

            {{-- STATISTICS --}}
            <div class="admin-grid">

                <div class="admin-stat">
                    <div class="admin-stat-icon">👥</div>
                    <div class="admin-stat-label">Total Buyers</div>
                    <div class="admin-stat-value">
                        {{ $stats['buyers'] ?? 0 }}
                    </div>
                </div>

                <div class="admin-stat">
                    <div class="admin-stat-icon">🏪</div>
                    <div class="admin-stat-label">Total Sellers</div>
                    <div class="admin-stat-value">
                        {{ $stats['sellers'] ?? 0 }}
                    </div>
                </div>

                <div class="admin-stat">
                    <div class="admin-stat-icon">🛵</div>
                    <div class="admin-stat-label">Delivery Users</div>
                    <div class="admin-stat-value">
                        {{ $stats['delivery_users'] ?? 0 }}
                    </div>
                </div>

                <div class="admin-stat">
                    <div class="admin-stat-icon">🛍️</div>
                    <div class="admin-stat-label">Total Products</div>
                    <div class="admin-stat-value">
                        {{ $stats['products'] ?? 0 }}
                    </div>
                </div>

                <div class="admin-stat">
                    <div class="admin-stat-icon">📋</div>
                    <div class="admin-stat-label">Total Orders</div>
                    <div class="admin-stat-value">
                        {{ $stats['orders'] ?? 0 }}
                    </div>
                </div>

            </div>

            @php
                $maxSales = max(1, (float) max(array_column($salesMonths, 'sales')));
                $maxCancelled = max(1, (int) max(array_column($salesMonths, 'cancelled')));
                $salesPoints = [];
                $cancelledPoints = [];
                foreach ($salesMonths as $index => $monthData) {
                    $x = 48 + ($index * 108);
                    $y = 145 - (($monthData['sales'] / $maxSales) * 112);
                    $salesPoints[] = round($x, 1) . ',' . round($y, 1);
                    $cancelledY = 145 - (($monthData['cancelled'] / $maxCancelled) * 112);
                    $cancelledPoints[] = round($x, 1) . ',' . round($cancelledY, 1);
                }
            @endphp

            <section class="analytics-summary" aria-label="Six month sales and cancellation summary">
                <div class="analytics-metric">
                    <div class="analytics-metric-icon" aria-hidden="true">₱</div>
                    <span>Sales Revenue · Last 6 Months</span>
                    <strong>₱{{ number_format($salesSummary['revenue'], 2) }}</strong>
                </div>
                <div class="analytics-metric">
                    <div class="analytics-metric-icon" aria-hidden="true">✓</div>
                    <span>Delivered Orders · Last 6 Months</span>
                    <strong>{{ number_format($salesSummary['delivered']) }}</strong>
                </div>
                <div class="analytics-metric">
                    <div class="analytics-metric-icon" aria-hidden="true">×</div>
                    <span>Cancelled Orders · Last 6 Months</span>
                    <strong>{{ number_format($salesSummary['cancelled']) }}</strong>
                </div>
                <div class="analytics-metric">
                    <div class="analytics-metric-icon" aria-hidden="true">%</div>
                    <span>Cancellation Rate · Last 6 Months</span>
                    <strong>{{ number_format($salesSummary['cancellation_rate'], 1) }}%</strong>
                </div>
            </section>

            <div class="admin-panels">
                <section class="admin-panel analytics-panel">
                    <h2>Sales Revenue</h2>
                    <p class="analytics-subtitle">Delivered orders by month · Last 6 months</p>
                    <div class="analytics-legend"><span class="analytics-legend-dot"></span>Sales revenue</div>
                    <svg class="analytics-chart" viewBox="0 0 640 205" role="img" aria-label="Monthly sales revenue for the last six months">
                        @foreach([33, 70, 107, 145] as $gridY)
                            <line class="analytics-gridline" x1="42" y1="{{ $gridY }}" x2="620" y2="{{ $gridY }}" />
                        @endforeach
                        <polyline class="analytics-line" points="{{ implode(' ', $salesPoints) }}" />
                        @foreach($salesMonths as $index => $monthData)
                            @php
                                $x = 48 + ($index * 108);
                                $y = 145 - (($monthData['sales'] / $maxSales) * 112);
                            @endphp
                            <circle class="analytics-dot" cx="{{ $x }}" cy="{{ $y }}" r="4" />
                            <text class="analytics-axis-label" x="{{ $x }}" y="177" text-anchor="middle">{{ $monthData['label'] }}</text>
                            <text class="analytics-axis-label" x="{{ $x }}" y="{{ max(20, $y - 10) }}" text-anchor="middle">₱{{ number_format($monthData['sales'] / 1000, 1) }}k</text>
                        @endforeach
                    </svg>
                </section>

                <section class="admin-panel analytics-panel">
                    <h2>Cancelled Orders</h2>
                    <p class="analytics-subtitle">Number of cancelled orders by month · Last 6 months</p>
                    <div class="analytics-legend"><span class="analytics-legend-dot cancelled"></span>Cancelled orders</div>
                    <svg class="analytics-chart" viewBox="0 0 640 205" role="img" aria-label="Monthly cancelled orders for the last six months">
                        @foreach([33, 70, 107, 145] as $gridY)
                            <line class="analytics-gridline" x1="42" y1="{{ $gridY }}" x2="620" y2="{{ $gridY }}" />
                        @endforeach
                        <polyline class="analytics-line-cancelled" points="{{ implode(' ', $cancelledPoints) }}" />
                        @foreach($salesMonths as $index => $monthData)
                            @php
                                $x = 48 + ($index * 108);
                                $y = 145 - (($monthData['cancelled'] / $maxCancelled) * 112);
                            @endphp
                            <circle class="analytics-dot-cancelled" cx="{{ $x }}" cy="{{ $y }}" r="4" />
                            <text class="analytics-axis-label" x="{{ $x }}" y="{{ max(20, $y - 9) }}" text-anchor="middle">{{ $monthData['cancelled'] }}</text>
                            <text class="analytics-axis-label" x="{{ $x }}" y="177" text-anchor="middle">{{ $monthData['label'] }}</text>
                        @endforeach
                    </svg>
                </section>
            </div>

            <div class="admin-panels">

                {{-- TOP PRODUCTS --}}
                <section class="admin-panel">
                    <h2>🏆 Top Products</h2>

                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Units Sold</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($topProducts as $product)
                                    <tr>
                                        <td>
                                            {{ $product->name ?? 'Unnamed Product' }}
                                        </td>
                                        <td>
                                            <span class="admin-badge">
                                                {{ $product->order_items_count ?? 0 }} sold
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="admin-empty">
                                            Wala pang product sales data.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- ORDER / PROCESS COUNTS --}}
                <section class="admin-panel">
                    <h2>📈 Order Process Summary</h2>

                    <div class="admin-process-list">
                        @forelse ($processCounts as $status => $count)
                            <div class="admin-process-item">
                                <span>
                                    {{ ucwords(str_replace(['_', '-'], ' ', $status)) }}
                                </span>

                                <strong>{{ $count }}</strong>
                            </div>
                        @empty
                            <div class="admin-empty">
                                Wala pang process summary.
                            </div>
                        @endforelse
                    </div>

                    <div class="admin-links">
                        <a href="{{ route('admin.orders') }}" class="admin-btn">
                            Manage Orders →
                        </a>
                    </div>
                </section>

            </div>

            {{-- BUYERS --}}
            <section class="admin-panel" id="users">
                <h2>👥 Recent Buyers</h2>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($buyers as $buyer)
                                <tr>
                                    <td>{{ $buyer->name ?? 'N/A' }}</td>
                                    <td>{{ $buyer->email ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="admin-empty">
                                        Wala pang buyer na ipapakita.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- SELLERS --}}
            <section class="admin-panel">
                <h2>🏪 Recent Sellers</h2>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($sellers as $seller)
                                <tr>
                                    <td>{{ $seller->name ?? 'N/A' }}</td>
                                    <td>{{ $seller->email ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="admin-empty">
                                        Wala pang seller na ipapakita.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- DELIVERY USERS --}}
            <section class="admin-panel">
                <h2>🛵 Recent Delivery Users</h2>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($deliveryUsers as $deliveryUser)
                                <tr>
                                    <td>{{ $deliveryUser->name ?? 'N/A' }}</td>
                                    <td>{{ $deliveryUser->email ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="admin-empty">
                                        Wala pang delivery user na ipapakita.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- RECENT ACTIVITY LOGS --}}
            <section class="admin-panel">
                <h2>🕒 Recent Activity Logs</h2>

                <div class="admin-activity">
                    @forelse ($recentLogs as $log)
                        <div class="admin-activity-item">
                            <strong>
                                {{ $log->action ?? $log->description ?? 'Activity recorded' }}
                            </strong>

                            <p>
                                @if (!empty($log->created_at))
                                    {{ $log->created_at->format('M d, Y h:i A') }}
                                @else
                                    Date unavailable
                                @endif
                            </p>
                        </div>
                    @empty
                        <div class="admin-empty">
                            Wala pang recent activity logs.
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- QUICK ACTIONS --}}
            <section class="admin-panel">
                <h2>⚡ Quick Actions</h2>

                <p>
                    Piliin ang section na gusto mong pamahalaan.
                </p>

                <div class="admin-links">
                    <a href="{{ route('admin.orders') }}" class="admin-btn">
                        📦 View Orders
                    </a>

                    <a href="{{ route('home') }}" class="admin-btn secondary">
                        🛍️ Open Shop
                    </a>
                </div>
            </section>

        </main>
    </div>
</div>
@endsection
