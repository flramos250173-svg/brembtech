@extends('layouts.app-shop')

@section('title', 'Seller Sales Reports')

@section('content')
@php
    $changeText = fn ($value) => $value === null ? 'Bago' : (($value > 0 ? '+' : '') . number_format($value, 1) . '%');
    $changeColor = fn ($value) => $value === null || $value > 0 ? '#15803d' : ($value < 0 ? '#b91c1c' : '#475569');
@endphp
<style>
    .admin-trend{max-width:1500px;margin:28px auto;padding:0 18px 40px;color:#172033}.admin-trend header{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px}.admin-trend h1{margin:0 0 5px}.admin-trend p{color:#64748b}.admin-trend-panel{padding:18px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;overflow-x:auto}.admin-trend-table{width:100%;border-collapse:collapse;min-width:1050px}.admin-trend-table th,.admin-trend-table td{padding:11px;border-bottom:1px solid #e2e8f0;text-align:left;white-space:nowrap}.admin-trend-table th{background:#f8fafc;color:#64748b}.admin-trend-print{padding:10px 16px;border:0;border-radius:8px;background:#4f46e5;color:white;font-weight:700;cursor:pointer}@media print{.sidebar,.site-header,.admin-trend-print{display:none!important}.admin-trend{margin:0;max-width:none}.admin-trend-panel{border:0;padding:0}}
</style>
<main class="admin-trend">
    <header>
        <div><h1>Seller Sales &amp; Cancellation Reports</h1><p>Seller-by-seller comparison: huling 30 araw laban sa naunang 30 araw. {{ $periodLabels['current'] }} vs {{ $periodLabels['previous'] }} (PHT).</p></div>
        <button class="admin-trend-print" onclick="window.print()">Print Report</button>
    </header>
    <section class="admin-trend-panel">
        <table class="admin-trend-table">
            <thead><tr><th>Seller</th><th>Buyers (prev → current)</th><th>Buyer change</th><th>Orders (prev → current)</th><th>Order change</th><th>Cancelled (prev → current)</th><th>Cancellation change</th><th>Cancel rate (prev → current)</th></tr></thead>
            <tbody>
            @forelse($reports as $row)
                @php($report = $row['report'])
                <tr>
                    <td><strong>{{ $row['seller']->name }}</strong><br><small>{{ $row['seller']->email }}</small></td>
                    <td>{{ $report['previous']['buyers'] }} → {{ $report['current']['buyers'] }}</td>
                    <td style="color:{{ $changeColor($report['change']['buyers']) }};font-weight:700">{{ $changeText($report['change']['buyers']) }}</td>
                    <td>{{ $report['previous']['orders'] }} → {{ $report['current']['orders'] }}</td>
                    <td style="color:{{ $changeColor($report['change']['orders']) }};font-weight:700">{{ $changeText($report['change']['orders']) }}</td>
                    <td>{{ $report['previous']['cancelled'] }} → {{ $report['current']['cancelled'] }}</td>
                    <td style="color:{{ $changeColor($report['change']['cancelled']) }};font-weight:700">{{ $changeText($report['change']['cancelled']) }}</td>
                    <td>{{ number_format($report['previous']['cancellation_rate'], 1) }}% → {{ number_format($report['current']['cancellation_rate'], 1) }}%</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;padding:24px">Wala pang seller accounts.</td></tr>
            @endforelse
            </tbody>
        </table>
        <p style="margin:14px 0 0;font-size:13px">Ang porsiyento ay pagbabago kumpara sa naunang panahon. Kapag walang naunang activity, lalabas ang “Bago”. Generated {{ now()->timezone('Asia/Manila')->format('M d, Y h:i A') }} PHT.</p>
    </section>
</main>
@endsection
