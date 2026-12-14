<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ActivityLog;
use App\Services\NeocitiesStorage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function buyer()
    {
        $products = Product::where('is_active', true)->latest()->limit(6)->get();
        $ordersCount = Order::where('buyer_id', auth()->id())->count();
        $totalSpent = Order::where('buyer_id', auth()->id())
            ->whereIn('status', ['delivered', 'completed'])
            ->sum('total');
        $recentOrders = Order::with('items')->where('buyer_id', auth()->id())->latest()->limit(5)->get();
        $recentLogs = ActivityLog::where('user_id', auth()->id())->latest()->limit(10)->get();
        return view('dashboards.buyer', compact('products', 'ordersCount', 'totalSpent', 'recentOrders', 'recentLogs'));
    }

    public function seller()
    {
        $sellerId = auth()->id();
        $analyticsStart = now()->startOfMonth()->subMonths(5);
        $sellerMonths = [];
        for ($offset = 0; $offset < 6; $offset++) {
            $month = $analyticsStart->copy()->addMonths($offset);
            $sellerMonths[$month->format('Y-m')] = [
                'label' => $month->format('M'),
                'sales' => 0.0,
                'delivered' => 0,
                'cancelled' => 0,
                'orders' => 0,
            ];
        }

        $sellerOrders = Order::whereHas('items', fn ($query) => $query->where('seller_id', $sellerId))
            ->where('created_at', '>=', $analyticsStart)
            ->with(['items' => fn ($query) => $query->where('seller_id', $sellerId)])
            ->get(['id', 'status', 'created_at']);
        foreach ($sellerOrders as $order) {
            $monthKey = $order->created_at->format('Y-m');
            if (! isset($sellerMonths[$monthKey])) {
                continue;
            }

            $status = strtolower((string) $order->status);
            $sellerMonths[$monthKey]['orders']++;
            if (in_array($status, ['delivered', 'completed'], true)) {
                $sellerMonths[$monthKey]['sales'] += (float) $order->items->sum('line_total');
                $sellerMonths[$monthKey]['delivered']++;
            } elseif (in_array($status, ['cancelled', 'canceled'], true)) {
                $sellerMonths[$monthKey]['cancelled']++;
            }
        }

        $sellerMonths = array_values($sellerMonths);
        $sellerSummary = [
            'revenue' => array_sum(array_column($sellerMonths, 'sales')),
            'delivered' => array_sum(array_column($sellerMonths, 'delivered')),
            'cancelled' => array_sum(array_column($sellerMonths, 'cancelled')),
            'orders' => array_sum(array_column($sellerMonths, 'orders')),
        ];
        $sellerSummary['cancellation_rate'] = $sellerSummary['orders'] > 0
            ? ($sellerSummary['cancelled'] / $sellerSummary['orders']) * 100
            : 0;

        $products = Product::where('seller_id', auth()->id())->latest()->limit(6)->get();
        $productCount = Product::where('seller_id', $sellerId)->count();
        $orderCount = Order::whereHas('items', fn ($q) => $q->where('seller_id', $sellerId))->count();
        $topProducts = Product::where('seller_id', $sellerId)->withCount('orderItems')->orderByDesc('order_items_count')->limit(5)->get();
        $recentLogs = ActivityLog::where('user_id', $sellerId)->latest()->limit(10)->get();
        return view('dashboards.seller', compact('products', 'productCount', 'orderCount', 'topProducts', 'recentLogs', 'sellerMonths', 'sellerSummary'));
    }

    public function delivery()
    {
        $recentLogs = ActivityLog::where('user_id', auth()->id())->latest()->limit(10)->get();
        $orders = Order::with(['buyer', 'items'])
            ->where('delivery_user_id', auth()->id())
            ->latest()->paginate(15);
        $activeCount = Order::where('delivery_user_id', auth()->id())
            ->whereIn('status', ['processing', 'shipped', 'out_for_delivery'])->count();
        return view('dashboards.delivery', compact('orders', 'activeCount', 'recentLogs'));
    }

    public function submitDeliveryRequirements(Request $request, NeocitiesStorage $files)
    {
        $user = $request->user();
        abort_unless(
            in_array($user->delivery_requirements_status, [null, 'not_submitted', 'rejected'], true),
            422,
            'Hindi maaaring magpasa muli habang pending o approved na ang requirements.'
        );
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'delivery_id_document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'delivery_license_document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $idPath = $files->upload($request->file('delivery_id_document'), 'delivery-requirements/' . $user->id);
        $licensePath = $files->upload($request->file('delivery_license_document'), 'delivery-requirements/' . $user->id);
        $oldDocuments = [$user->delivery_id_document_path, $user->delivery_license_document_path];

        $user->update([
            'phone' => $data['phone'],
            'address' => $data['address'],
            'delivery_id_document_path' => $idPath,
            'delivery_license_document_path' => $licensePath,
            'delivery_requirements_status' => 'pending',
            'delivery_requirements_note' => null,
        ]);
        foreach ($oldDocuments as $oldPath) {
            if ($oldPath) $files->delete($oldPath);
        }
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'delivery_requirements_submitted',
            'details' => 'Submitted ID and license documents for admin review',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Naipasa ang ID at lisensya. Hintayin ang approval ng admin bago ma-assign sa delivery.');
    }

    public function updateDeliveryLocation(Request $request)
    {
        $user = $request->user();
        abort_unless($user->delivery_requirements_status === 'approved', 403, 'Kailangan munang aprubahan ng admin ang iyong requirements.');
        $data = $request->validate([
            'action' => ['required', 'in:update,stop'],
            'latitude' => ['required_if:action,update', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['required_if:action,update', 'nullable', 'numeric', 'between:-180,180'],
        ]);

        if ($data['action'] === 'stop') {
            $user->update([
                'delivery_latitude' => null,
                'delivery_longitude' => null,
                'delivery_location_updated_at' => null,
            ]);
            return response()->json(['message' => 'Location sharing stopped.']);
        }

        $user->update([
            'delivery_latitude' => $data['latitude'],
            'delivery_longitude' => $data['longitude'],
            'delivery_location_updated_at' => now(),
        ]);

        return response()->json(['message' => 'Location updated.']);
    }

    public function profile()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request, NeocitiesStorage $files)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $user = auth()->user();
        $oldPhoto = $user->profile_photo_path;
        $photo = $request->file('profile_photo');
        unset($data['profile_photo']);
        if ($photo) {
            $data['profile_photo_path'] = $files->upload($photo, 'profile-photos', true);
        }
        $user->update($data);
        if ($photo && $oldPhoto) {
            $files->delete($oldPhoto);
        }
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'profile_updated',
            'details' => 'Updated profile information',
            'ip_address' => $request->ip(),
        ]);
        return redirect()->route('profile.edit')->with('success', 'Na-update ang iyong impormasyon.');
    }

    public function deleteAccount(Request $request)
    {
        $user = $request->user();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'account_deactivated',
            'details' => 'User deactivated their account. Account data was retained.',
            'ip_address' => $request->ip(),
        ]);

        $user->delete();
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Na-deactivate ang account mo. Nananatili sa database ang iyong account at kaugnay na data.');
    }
}
