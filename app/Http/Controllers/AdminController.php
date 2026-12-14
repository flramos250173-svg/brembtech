<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\ActivityLog;
use App\Services\NeocitiesStorage;
use App\Services\FirebaseAdminAuth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password as PasswordRule;
use App\Support\SellerOrderTrendReport;

class AdminController extends Controller
{
    public function dashboard()
    {
        $analyticsStart = now()->startOfMonth()->subMonths(5);
        $salesMonths = [];
        for ($offset = 0; $offset < 6; $offset++) {
            $month = $analyticsStart->copy()->addMonths($offset);
            $salesMonths[$month->format('Y-m')] = [
                'label' => $month->format('M'),
                'sales' => 0.0,
                'delivered' => 0,
                'cancelled' => 0,
                'orders' => 0,
            ];
        }

        $analyticsOrders = Order::where('created_at', '>=', $analyticsStart)
            ->get(['status', 'total', 'created_at']);
        foreach ($analyticsOrders as $order) {
            $monthKey = $order->created_at->format('Y-m');
            if (! isset($salesMonths[$monthKey])) {
                continue;
            }

            $status = strtolower((string) $order->status);
            $salesMonths[$monthKey]['orders']++;
            if (in_array($status, ['delivered', 'completed'], true)) {
                $salesMonths[$monthKey]['sales'] += (float) $order->total;
                $salesMonths[$monthKey]['delivered']++;
            } elseif (in_array($status, ['cancelled', 'canceled'], true)) {
                $salesMonths[$monthKey]['cancelled']++;
            }
        }

        $salesMonths = array_values($salesMonths);
        $salesSummary = [
            'revenue' => array_sum(array_column($salesMonths, 'sales')),
            'delivered' => array_sum(array_column($salesMonths, 'delivered')),
            'cancelled' => array_sum(array_column($salesMonths, 'cancelled')),
            'orders' => array_sum(array_column($salesMonths, 'orders')),
        ];
        $salesSummary['cancellation_rate'] = $salesSummary['orders'] > 0
            ? ($salesSummary['cancelled'] / $salesSummary['orders']) * 100
            : 0;

        $stats = [
            'buyers' => User::where('role', 'buyer')->count(),
            'sellers' => User::where('role', 'seller')->count(),
            'delivery_users' => User::where('role', 'delivery')->count(),
            'admins' => User::where('role', 'admin')->count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
        ];

        $buyers = User::where('role', 'buyer')->latest()->limit(5)->get();
        $sellers = User::where('role', 'seller')->withCount('products')->latest()->limit(5)->get();
        $deliveryUsers = User::where('role', 'delivery')->latest()->limit(5)->get();
        $recentLogs = ActivityLog::with('user')->latest()->limit(10)->get();
        $topProducts = Product::with('seller')->withCount('orderItems')->orderByDesc('order_items_count')->limit(5)->get();
        $processCounts = [
            'pending_seller_approval' => Order::whereIn('status', ['pending_seller_approval', 'pending_payment', 'pending'])->count(),
            'pending_cancellations' => Order::where('cancellation_status', 'pending')->count(),
            'processing' => Order::whereIn('status', ['processing', 'confirmed'])->count(),
            'shipped' => Order::whereIn('status', ['shipped', 'out_for_delivery'])->count(),
        ];

        return view('admin.dashboard', compact('stats', 'recentLogs', 'topProducts', 'buyers', 'sellers', 'deliveryUsers', 'processCounts', 'salesMonths', 'salesSummary'));
    }

    public function orders()
    {
        $tabs = [
            'all' => ['label' => 'All Orders', 'statuses' => []],
            'processing' => ['label' => 'Processing', 'statuses' => ['processing', 'confirmed']],
            'out_for_delivery' => ['label' => 'Out for Delivery', 'statuses' => ['shipped', 'out_for_delivery']],
            'delivered' => ['label' => 'Delivered', 'statuses' => ['delivered', 'completed']],
            'cancelled' => ['label' => 'Cancelled', 'statuses' => ['cancelled', 'canceled']],
        ];
        $tab = request()->query('status', 'all');
        if (! array_key_exists($tab, $tabs)) {
            $tab = 'all';
        }

        $search = trim((string) request()->query('search', ''));
        $matchingOrders = Order::query();
        if ($search !== '') {
            $matchingOrders->where(function ($query) use ($search) {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('buyer', function ($buyerQuery) use ($search) {
                        $buyerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $tabCounts = [];
        foreach ($tabs as $key => $config) {
            $countQuery = clone $matchingOrders;
            if ($config['statuses']) {
                $countQuery->whereIn('status', $config['statuses']);
            }
            $tabCounts[$key] = $countQuery->count();
        }

        $ordersQuery = clone $matchingOrders;
        if ($tabs[$tab]['statuses']) {
            $ordersQuery->whereIn('status', $tabs[$tab]['statuses']);
        }
        $orders = $ordersQuery->with(['buyer', 'deliveryUser', 'payment', 'items'])
            ->latest()->paginate(20)->withQueryString();

        return view('admin.orders', compact('orders', 'tabs', 'tabCounts', 'tab', 'search'));
    }

    public function sellerReports()
    {
        $periods = SellerOrderTrendReport::periods();
        $periodLabels = SellerOrderTrendReport::periodLabels($periods);
        $sellers = User::where('role', 'seller')->orderBy('name')->get();
        $reports = $sellers->map(fn (User $seller) => [
            'seller' => $seller,
            'report' => SellerOrderTrendReport::forSeller((int) $seller->id, $periods),
        ]);

        return view('admin.seller-reports', compact('reports', 'periodLabels'));
    }

    public function activity()
    {
        $activityLogs = ActivityLog::with('user')->latest()->paginate(50);
        return view('admin.activity', compact('activityLogs'));
    }

    public function users()
    {
        $buyers = User::where('role', 'buyer')->latest()->paginate(10, ['*'], 'buyers_page')->withQueryString();
        $deliveryUsers = User::where('role', 'delivery')->latest()->paginate(10, ['*'], 'delivery_page')->withQueryString();
        $sellers = User::where('role', 'seller')->latest()->paginate(10, ['*'], 'sellers_page')->withQueryString();

        return view('admin.users', compact('buyers', 'deliveryUsers', 'sellers'));
    }

    public function deliveryDocument(User $user, string $type, NeocitiesStorage $files)
    {
        abort_unless($user->role === 'delivery', 404);
        $path = match ($type) {
            'id' => $user->delivery_id_document_path,
            'license' => $user->delivery_license_document_path,
            default => null,
        };
        abort_unless($path && $files->exists($path), 404);

        return response($files->read($path))->header('Content-Type', $files->mimeType($path))
            ->header('Content-Disposition', 'inline')->header('Cache-Control', 'private, no-store')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    public function reviewDeliveryRequirements(Request $request, User $user)
    {
        abort_unless($user->role === 'delivery', 404);
        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'note' => ['nullable', 'required_if:decision,reject', 'string', 'min:3', 'max:1000'],
        ]);
        abort_unless(
            $user->delivery_id_document_path && $user->delivery_license_document_path
                && $user->delivery_requirements_status === 'pending',
            422,
            'Pending at kumpletong delivery requirements lang ang maaaring suriin.'
        );

        $approved = $data['decision'] === 'approve';
        $user->update([
            'delivery_requirements_status' => $approved ? 'approved' : 'rejected',
            'delivery_requirements_note' => $approved ? null : $data['note'],
        ]);
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $approved ? 'delivery_requirements_approved' : 'delivery_requirements_rejected',
            'details' => 'Admin reviewed delivery requirements for user #' . $user->id . ($approved ? '' : ': ' . $data['note']),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', $approved
            ? 'Naaprubahan na ang delivery requirements ni ' . $user->name . '.'
            : 'Tinanggihan ang requirements ni ' . $user->name . '.');
    }

    public function updateUserPassword(Request $request, User $user, FirebaseAdminAuth $firebase)
    {
        abort_unless(in_array($user->role, ['buyer', 'delivery', 'seller'], true), 404);

        $data = $request->validate([
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        if (config('firebase.sync_enabled') && $user->firebase_uid) {
            $firebase->updatePassword($user->firebase_uid, $data['password']);
        }

        $user->password = $data['password'];
        $user->save();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'user_password_reset',
            'details' => 'Admin changed password for user #' . $user->id . ' (' . $user->role . ')',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.users')->with('success', 'Na-update ang password ni ' . $user->name . '.');
    }

}
