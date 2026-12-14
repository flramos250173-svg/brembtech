@extends('layouts.app-shop')

@section('title', 'Sales & Cancellation Report')

@section('content')
@php
    $metrics = [
        'orders' => 'Orders placed',
        'buyers' => 'Unique buyers',
        'cancelled' => 'Cancelled orders',
    ];
    $changeText = fn ($value) => $value === null ? 'Bago (mula 0)' : (($value > 0 ? '+' : '') . number_format($value, 1) . '%');
    $changeColor = fn ($value) => $value === null || $value > 0 ? '#15803d' : ($value < 0 ? '#b91c1c' : '#475569');
    $dailyMax = max(1, (int) max(array_merge(
        array_column($dailyActivity, 'orders'),
        array_column($dailyActivity, 'cancelled')
    )));
    $salesLinePoints = [];
    $cancelledLinePoints = [];
    foreach ($dailyActivity as $index => $day) {
        $x = 48 + ($index * 27.7);
        $salesY = 195 - (($day['orders'] / $dailyMax) * 145);
        $cancelledY = 195 - (($day['cancelled'] / $dailyMax) * 145);
        $salesLinePoints[] = round($x, 1) . ',' . round($salesY, 1);
        $cancelledLinePoints[] = round($x, 1) . ',' . round($cancelledY, 1);
    }
@endphp
<style>
    .trend-report{max-width:1100px;margin:28px auto;padding:0 18px 40px;color:#172033}.trend-report header{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px}.trend-report h1{margin:0 0 5px}.trend-report p{color:#64748b}.trend-panel{padding:20px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;margin-bottom:18px;overflow-x:auto}.trend-table{width:100%;border-collapse:collapse;min-width:600px}.trend-table th,.trend-table td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left}.trend-table th{background:#f8fafc;color:#64748b}.trend-print{padding:10px 16px;border:0;border-radius:8px;background:#4f46e5;color:white;font-weight:700;cursor:pointer}
    .trend-chart-title{margin:0 0 5px;color:#172033;font-size:19px}.trend-chart-note{margin:0 0 14px;font-size:13px}.trend-chart-legend{display:flex;gap:18px;flex-wrap:wrap;margin-bottom:8px;color:#475569;font-size:12px}.trend-chart-legend span{display:inline-flex;align-items:center;gap:7px}.trend-legend-mark{width:18px;height:3px;border-radius:4px;background:#16834b}.trend-legend-mark.cancelled{background:#dc3545}.trend-chart{display:block;width:100%;min-width:700px;height:300px}.trend-chart-grid{stroke:#e5e7eb;stroke-width:1}.trend-chart-label{fill:#718096;font-size:11px;font-family:inherit}.trend-chart-sales{fill:none;stroke:#16834b;stroke-width:3;stroke-linecap:round;stroke-linejoin:round}.trend-chart-cancelled{fill:none;stroke:#dc3545;stroke-width:3;stroke-linecap:round;stroke-linejoin:round}.trend-chart-sales-dot{fill:#fff;stroke:#16834b;stroke-width:2}.trend-chart-cancelled-dot{fill:#fff;stroke:#dc3545;stroke-width:2}
    @media(max-width:650px){.trend-report{margin-top:20px;padding:0 12px 28px}.trend-report header{align-items:flex-start;flex-direction:column}.trend-print{width:100%}.trend-panel{padding:15px}}
    @media print{.sidebar,.site-header,.trend-print{display:none!important}.trend-report{margin:0;max-width:none}.trend-panel{break-inside:avoid;box-shadow:none}}
</style>
<main class="trend-report">
    <header>
        <div><h1>Sales &amp; Cancellation Report</h1><p>Ikumpara ang huling 30 araw sa naunang 30 araw. Saklaw: {{ $periodLabels['current'] }} laban sa {{ $periodLabels['previous'] }} (PHT).</p></div>
        <button class="trend-print" onclick="window.print()">Print Report</button>
    </header>
    <section class="trend-panel" aria-labelledby="trend-chart-heading">
        <h2 class="trend-chart-title" id="trend-chart-heading">Sales &amp; Cancellation Trend</h2>
        <p class="trend-chart-note">Bilang ng orders na nailagay at nakansela bawat araw sa huling 30 araw.</p>
        <div class="trend-chart-legend" aria-label="Chart legend">
            <span><i class="trend-legend-mark"></i>Sales / orders placed</span>
            <span><i class="trend-legend-mark cancelled"></i>Cancelled orders</span>
        </div>
        <div style="overflow-x:auto">
            <svg class="trend-chart" viewBox="0 0 900 260" role="img" aria-label="Green line shows daily sales orders; red line shows daily cancelled orders over the last thirty days">
                @foreach([50, 98, 147, 195] as $gridY)
                    <line class="trend-chart-grid" x1="40" y1="{{ $gridY }}" x2="870" y2="{{ $gridY }}" />
                @endforeach
                <polyline class="trend-chart-sales" points="{{ implode(' ', $salesLinePoints) }}" />
                <polyline class="trend-chart-cancelled" points="{{ implode(' ', $cancelledLinePoints) }}" />
                @foreach($dailyActivity as $index => $day)
                    @php
                        $x = 48 + ($index * 27.7);
                        $salesY = 195 - (($day['orders'] / $dailyMax) * 145);
                        $cancelledY = 195 - (($day['cancelled'] / $dailyMax) * 145);
                    @endphp
                    <circle class="trend-chart-sales-dot" cx="{{ $x }}" cy="{{ $salesY }}" r="2.7"><title>{{ $day['label'] }}: {{ $day['orders'] }} sales orders</title></circle>
                    <circle class="trend-chart-cancelled-dot" cx="{{ $x }}" cy="{{ $cancelledY }}" r="2.7"><title>{{ $day['label'] }}: {{ $day['cancelled'] }} cancelled orders</title></circle>
                    @if($index % 5 === 0 || $index === count($dailyActivity) - 1)
                        <text class="trend-chart-label" x="{{ $x }}" y="222" text-anchor="middle">{{ $day['tick'] }}</text>
                    @endif
                @endforeach
            </svg>
        </div>
    </section>
    <section class="trend-panel">
        <table class="trend-table">
            <thead><tr><th>Metric</th><th>Naunang 30 araw</th><th>Huling 30 araw</th><th>Pagtaas / pagbaba</th></tr></thead>
            <tbody>
            @foreach($metrics as $key => $label)
                @php($change = $report['change'][$key])
                <tr><td><strong>{{ $label }}</strong></td><td>{{ number_format($report['previous'][$key]) }}</td><td>{{ number_format($report['current'][$key]) }}</td><td style="color:{{ $changeColor($change) }};font-weight:700">{{ $changeText($change) }}</td></tr>
            @endforeach
                <tr><td><strong>Cancellation rate</strong></td><td>{{ number_format($report['previous']['cancellation_rate'], 1) }}%</td><td>{{ number_format($report['current']['cancellation_rate'], 1) }}%</td><td>{{ number_format($report['current']['cancellation_rate'] - $report['previous']['cancellation_rate'], 1) }} percentage points</td></tr>
            </tbody>
        </table>
        <p style="margin:14px 0 0;font-size:13px">Ang pagbabago ay porsiyento kumpara sa naunang 30 araw. Kapag walang order sa naunang panahon, ipinapakita ang bilang bilang bagong activity.</p>
        <small>Generated {{ now()->timezone('Asia/Manila')->format('M d, Y h:i A') }} PHT</small>
    </section>
</main>
@endsection
