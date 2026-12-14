@extends('layouts.app-shop')

@section('title', 'Delivery Dashboard')

@section('content')
<div class="seller-dashboard">
    <div class="dashboard-heading">
        <div>
            <p class="eyebrow">DELIVERY PORTAL</p>
            <h1>Delivery Dashboard</h1>
            <p>Welcome, {{ auth()->user()->name }}. Tingnan at i-update ang mga order na naka-assign sa iyo.</p>
        </div>
    </div>

    @if(auth()->user()->delivery_requirements_status !== 'approved')
        <section class="section-panel" style="margin-bottom:20px;border:1px solid #f59e0b;background:#fffbeb">
            <h2>Requirements para ma-assign sa delivery</h2>
            @if(auth()->user()->delivery_requirements_status === 'pending')
                <p>Nasa admin review ang iyong ID at lisensya. Hindi ka muna makikita sa listahan ng delivery assignment hangga't hindi naaaprubahan.</p>
            @else
                @if(auth()->user()->delivery_requirements_status === 'rejected')
                    <p>Hindi naaprubahan ang ipinasa mong requirements. Dahilan: {{ auth()->user()->delivery_requirements_note ?: 'Pakisuri at magpasa muli.' }}</p>
                @else
                    <p>Kailangan mong magpasa ng valid ID at lisensya. Susuriin muna ito ng admin bago ka maitalaga sa order.</p>
                @endif
                <form method="POST" action="{{ route('delivery.requirements.submit') }}" enctype="multipart/form-data" style="display:grid;gap:10px;max-width:560px">
                    @csrf
                    <label>Contact Number
                        <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" maxlength="30" autocomplete="tel" placeholder="09xx xxx xxxx" required>
                    </label>
                    @error('phone')<p style="color:#b91c1c">{{ $message }}</p>@enderror
                    <label>Complete Address
                        <textarea name="address" maxlength="2000" autocomplete="street-address" placeholder="House no., street, barangay, city/municipality" required>{{ old('address', auth()->user()->address) }}</textarea>
                    </label>
                    @error('address')<p style="color:#b91c1c">{{ $message }}</p>@enderror
                    <label>Valid ID (JPG, PNG, WebP, o PDF; max 5 MB)
                        <input type="file" name="delivery_id_document" accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf" required>
                    </label>
                    @error('delivery_id_document')<p style="color:#b91c1c">{{ $message }}</p>@enderror
                    <label>Driver's license (JPG, PNG, WebP, o PDF; max 5 MB)
                        <input type="file" name="delivery_license_document" accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf" required>
                    </label>
                    @error('delivery_license_document')<p style="color:#b91c1c">{{ $message }}</p>@enderror
                    <button type="submit" class="seller-primary-btn">Ipasa sa Admin para ma-review</button>
                </form>
            @endif
        </section>
    @else
        <section class="section-panel" style="margin-bottom:20px;border:1px solid #86efac;background:#f0fdf4">
            <strong>Approved na ang ID at lisensya mo.</strong> Maaari ka nang ma-assign sa mga delivery order.
        </section>
        <section class="section-panel" style="margin-bottom:20px">
            <h2>I-share ang live location mo</h2>
            <p>Gagamitin ang GPS ng device mo habang naka-on ang sharing. Makikita ito ng buyer at seller ng assigned order at ng admin. Kailangan mong payagan ang location access sa browser.</p>
            <button type="button" id="delivery-location-start" class="seller-primary-btn">Start Location Sharing</button>
            <button type="button" id="delivery-location-stop" class="seller-order-reject" style="display:none">Stop Sharing</button>
            <p id="delivery-location-status" role="status" aria-live="polite">Hindi pa naka-share ang lokasyon mo.</p>
        </section>
    @endif

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top"><span>Active Deliveries</span><span class="stat-icon">📦</span></div>
            <strong>{{ $activeCount }}</strong>
            <p>Mga order na kailangan pang ihatid</p>
        </div>
        <div class="stat-card">
            <div class="stat-top"><span>Assigned Orders</span><span class="stat-icon">🛵</span></div>
            <strong>{{ $orders->total() }}</strong>
            <p>Lahat ng order na naka-assign sa iyo</p>
        </div>
    </div>

    <section class="section-panel">
        <div class="section-head"><div><h2>My Deliveries</h2><p>Markahang nasa biyahe o delivered ang order.</p></div></div>
        <div style="overflow-x:auto">
            <table class="orders-table">
                <thead><tr><th>Order</th><th>Buyer</th><th>Address</th><th>Status</th><th>Update</th></tr></thead>
                <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong><br><small>{{ $order->created_at->format('M d, Y') }}</small></td>
                        <td>{{ $order->buyer?->name ?? 'Buyer' }}<br><small>{{ $order->buyer?->phone }}</small></td>
                        <td>{{ $order->shipping_address }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($order->status)) }}</td>
                        <td>
                            @if(in_array($order->status, ['processing', 'shipped']))
                                <form method="POST" action="{{ route('delivery.orders.status', $order) }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="out_for_delivery">
                                    <button type="submit" class="seller-primary-btn">Start delivery</button>
                                </form>
                            @elseif($order->status === 'out_for_delivery')
                                <form method="POST" action="{{ route('delivery.orders.status', $order) }}" enctype="multipart/form-data">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="delivered">
                                    <label for="delivery-proof-{{ $order->id }}">Delivery proof photo</label>
                                    <input id="delivery-proof-{{ $order->id }}" type="file" name="delivery_proof" accept="image/jpeg,image/png,image/webp" required>
                                    <button type="submit" class="seller-primary-btn">Mark delivered</button>
                                </form>
                                @if($order->payment_method === 'cod')
                                    <form method="POST" action="{{ route('delivery.orders.cancel-cod', $order) }}" style="margin-top:10px">
                                        @csrf
                                        <label for="cod-cancel-reason-{{ $order->id }}">Reason for cancelling COD at location</label>
                                        <textarea id="cod-cancel-reason-{{ $order->id }}" name="reason" rows="2" minlength="3" maxlength="1000" placeholder="Hal. Tumanggi ang buyer na tanggapin ang order." required></textarea>
                                        <button type="submit" class="seller-order-reject" onclick="return confirm('Kanselahin ang COD order na ito?');">Cancel COD Order</button>
                                    </form>
                                @endif
                            @else
                                <span>Completed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="orders-empty"><strong>Wala ka pang assigned delivery.</strong><span>Makikita rito ang mga order kapag itinalaga ka ng admin.</span></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="orders-pagination">{{ $orders->links() }}</div>
    </section>

    <section class="section-panel" id="activity">
        <div class="section-head"><div><h2>Recent Activity</h2><p>Mga aksyon sa account mo mula login hanggang logout.</p></div></div>
        <div style="overflow-x:auto">
            <table class="orders-table">
                <thead><tr><th>Action</th><th>Details</th><th>Date and Time (PHT)</th></tr></thead>
                <tbody>
                @forelse($recentLogs as $log)
                    <tr><td>{{ $log->action }}</td><td>{{ $log->details ?: '—' }}</td><td>{{ $log->created_at?->timezone('Asia/Manila')->format('M d, Y h:i:s A') ?? 'N/A' }}</td></tr>
                @empty
                    <tr><td colspan="3" class="orders-empty">Wala pang recorded activity.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<style>
    .seller-dashboard { width:100%; max-width:1500px; margin:0 auto; padding:26px 28px 48px; color:#17213e; }
    .seller-dashboard > .dashboard-heading { position:relative; overflow:hidden; margin:4px 0 24px; padding:30px 34px; border:1px solid #dce6ff; border-radius:22px; background:linear-gradient(110deg,#e3f5ff 0%,#e5e8ff 55%,#c5baff 100%); box-shadow:0 14px 36px rgba(39,75,163,.10); }
    .seller-dashboard > .dashboard-heading:after { content:""; position:absolute; width:230px; height:230px; right:8%; top:-145px; border:28px solid rgba(255,255,255,.42); border-radius:50%; pointer-events:none; }
    .seller-dashboard .dashboard-heading > div { position:relative; z-index:1; }
    .seller-dashboard .dashboard-heading .eyebrow { color:#5144ca; }
    .seller-dashboard .stat-card, .seller-dashboard .section-panel { border:1px solid #e1e7f3; border-radius:18px; box-shadow:0 8px 24px rgba(24,39,75,.055); }
    .seller-dashboard .stat-icon { display:grid; place-items:center; width:44px; height:44px; border-radius:14px; background:#e7edff; color:#385de6; }
    .seller-dashboard .seller-primary-btn, .seller-dashboard .seller-order-reject { display:inline-flex; align-items:center; justify-content:center; min-height:40px; padding:9px 15px; border:0; border-radius:11px; background:linear-gradient(100deg,#653fe8,#128fe8); color:#fff; font:700 13px Arial, sans-serif; text-decoration:none; cursor:pointer; box-shadow:0 6px 16px #5160dc28; }
    .seller-dashboard .seller-order-reject { background:#fff0f4; color:#c0365d; box-shadow:none; }
    .seller-dashboard .seller-primary-btn:hover { filter:brightness(1.06); }
    .seller-dashboard .section-head h2 { color:#17213e; }
    .seller-dashboard .orders-table { border-collapse:separate; border-spacing:0; }
    .seller-dashboard .orders-table thead th { background:#f1f4ff; color:#53617e; }
    .seller-dashboard .orders-table tbody tr:hover td { background:#fafbff; }
    .seller-dashboard input:not([type=file]), .seller-dashboard textarea { width:100%; padding:11px 12px; border:1px solid #d6deed; border-radius:10px; background:#fff; font:inherit; }
    .seller-dashboard input[type=file] { display:block; max-width:100%; margin-top:6px; color:#64748b; }
    .seller-dashboard textarea { min-height:82px; }
    .seller-dashboard label { display:block; margin-top:10px; color:#334155; font-size:13px; font-weight:700; }
    @media(max-width:650px){.seller-dashboard{padding:18px 12px 32px}.seller-dashboard>.dashboard-heading{padding:24px 20px;border-radius:18px}}
</style>

@if(auth()->user()->delivery_requirements_status === 'approved')
<script>
(() => {
    const start = document.getElementById('delivery-location-start');
    const stop = document.getElementById('delivery-location-stop');
    const status = document.getElementById('delivery-location-status');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    let watchId = null;
    let lastSentAt = 0;

    const sendLocation = async (action, coords = {}) => {
        const response = await fetch(@json(route('delivery.location.update')), {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ action, ...coords })
        });
        if (!response.ok) throw new Error('Hindi na-save ang location. I-refresh ang page at subukan muli.');
    };

    start.addEventListener('click', () => {
        if (!navigator.geolocation) {
            status.textContent = 'Hindi suportado ng device o browser ang GPS location.';
            return;
        }
        status.textContent = 'Kinukuha ang lokasyon. Payagan ang GPS permission kung mag-prompt ang browser.';
        watchId = navigator.geolocation.watchPosition(async (position) => {
            const now = Date.now();
            if (now - lastSentAt < 20000) return;
            lastSentAt = now;
            try {
                await sendLocation('update', {
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude
                });
                status.textContent = 'Naka-share ang lokasyon mo. Huling update: ' + new Date().toLocaleTimeString();
                start.style.display = 'none';
                stop.style.display = 'inline-block';
            } catch (error) {
                status.textContent = error.message;
            }
        }, (error) => {
            status.textContent = error.code === 1 ? 'Hindi pinayagan ang location access. I-enable ito sa browser settings.' : 'Hindi makuha ang lokasyon. Tiyaking naka-on ang GPS at subukan muli.';
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }, { enableHighAccuracy: true, maximumAge: 10000, timeout: 20000 });
    });

    stop.addEventListener('click', async () => {
        if (watchId !== null) navigator.geolocation.clearWatch(watchId);
        watchId = null;
        try {
            await sendLocation('stop');
            status.textContent = 'Itinigil ang location sharing.';
            stop.style.display = 'none';
            start.style.display = 'inline-block';
        } catch (error) {
            status.textContent = error.message;
        }
    });
})();
</script>
@endif
@endsection
