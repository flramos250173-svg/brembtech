@extends('layouts.app-shop')

@section('title', 'User Management')

@section('content')
<style>
    .user-management { max-width: 1500px; margin: 24px auto; padding: 0 18px 40px; }
    .um-heading { margin-bottom: 22px; }
    .um-heading h1 { margin: 0 0 6px; color: #172033; font-size: 30px; }
    .um-heading p { margin: 0; color: #64748b; }
    .um-alert { margin-bottom: 16px; padding: 12px 15px; border-radius: 9px; }
    .um-success { border: 1px solid #bbf7d0; background: #f0fdf4; color: #166534; }
    .um-error { border: 1px solid #fecaca; background: #fef2f2; color: #991b1b; }
    .um-section { margin: 20px 0; padding: 20px; border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; box-shadow: 0 4px 16px rgba(15,23,42,.04); }
    .um-section-heading { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .um-section-heading h2 { margin: 0; color: #172033; font-size: 20px; }
    .um-count { color: #64748b; font-size: 13px; }
    .um-table-wrap { overflow-x: auto; }
    .um-table { width: 100%; min-width: 1080px; border-collapse: collapse; text-align: left; }
    .um-table th { padding: 11px 12px; background: #f8fafc; color: #64748b; font-size: 11px; text-transform: uppercase; letter-spacing: .05em; }
    .um-table td { padding: 13px 12px; border-top: 1px solid #e2e8f0; vertical-align: top; color: #334155; font-size: 13px; }
    .um-person { display: flex; min-width: 170px; align-items: center; gap: 10px; }
    .um-avatar { display: grid; place-items: center; width: 42px; height: 42px; flex: 0 0 42px; overflow: hidden; border-radius: 50%; background: #e0e7ff; color: #3730a3; font-weight: 700; object-fit: cover; }
    .um-name { color: #172033; font-weight: 700; }
    .um-email { margin-top: 3px; color: #64748b; overflow-wrap: anywhere; }
    .um-address { max-width: 220px; white-space: pre-line; overflow-wrap: anywhere; }
    .um-presence { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; font-weight: 700; }
    .um-dot { width: 8px; height: 8px; border-radius: 50%; background: #94a3b8; }
    .um-online { color: #15803d; }
    .um-online .um-dot { background: #22c55e; }
    .um-offline { color: #64748b; }
    .um-password-form { display: grid; gap: 7px; min-width: 190px; }
    .um-password-form input { width: 100%; padding: 8px 9px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 12px; }
    .um-password-form button { padding: 8px 10px; border: 0; border-radius: 7px; background: #4f46e5; color: white; font-size: 12px; font-weight: 700; cursor: pointer; }
    .um-password-form button:hover { background: #4338ca; }
    .um-empty { padding: 22px !important; color: #64748b !important; text-align: center; }
    .um-pagination { margin-top: 14px; }
    @media (max-width: 650px) { .user-management { padding: 0 12px 28px; } .um-section { padding: 14px; } .um-heading h1 { font-size: 25px; } }
</style>

<div class="user-management">
    <header class="um-heading">
        <h1>User Management</h1>
        <p>Mga detalye, online status, at password management ng buyers, delivery users, at sellers.</p>
    </header>

    @if(session('success'))
        <div class="um-alert um-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="um-alert um-error">
            <strong>May hindi na-update:</strong>
            <ul style="margin:6px 0 0;padding-left:20px">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    @foreach([
        ['title' => 'Buyers', 'users' => $buyers, 'page' => 'buyers_page'],
        ['title' => 'Delivery Users', 'users' => $deliveryUsers, 'page' => 'delivery_page'],
        ['title' => 'Sellers', 'users' => $sellers, 'page' => 'sellers_page'],
    ] as $group)
        <section class="um-section" id="{{ \Illuminate\Support\Str::slug($group['title']) }}">
            <div class="um-section-heading">
                <h2>{{ $group['title'] }}</h2>
                <span class="um-count">{{ $group['users']->total() }} accounts</span>
            </div>

            <div class="um-table-wrap">
                <table class="um-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Last Active</th>
                            <th>Joined</th>
                            @if($group['title'] === 'Delivery Users')<th>Delivery Requirements</th>@endif
                            <th>Set New Password</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($group['users'] as $managedUser)
                            <tr>
                                <td>
                                    <div class="um-person">
                                        @if($managedUser->profile_photo_path)
                                            <img class="um-avatar" src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($managedUser->profile_photo_path) }}" alt="">
                                        @else
                                            <span class="um-avatar" aria-hidden="true">{{ strtoupper(substr($managedUser->name, 0, 1)) }}</span>
                                        @endif
                                        <div>
                                            <div class="um-name">{{ $managedUser->name }}</div>
                                            <div class="um-email">{{ $managedUser->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $managedUser->phone ?: '—' }}</td>
                                <td><div class="um-address">{{ $managedUser->address ?: '—' }}</div></td>
                                <td>
                                    <span class="um-presence {{ $managedUser->isOnline() ? 'um-online' : 'um-offline' }}">
                                        <span class="um-dot"></span>{{ $managedUser->isOnline() ? 'Active' : 'Offline' }}
                                    </span>
                                </td>
                                <td>{{ $managedUser->last_seen_at?->diffForHumans() ?? 'Never' }}</td>
                                <td>{{ $managedUser->created_at?->format('M d, Y') ?? '—' }}</td>
                                @if($group['title'] === 'Delivery Users')
                                    <td style="min-width:240px">
                                        @php($requirementsStatus = $managedUser->delivery_requirements_status ?: 'not_submitted')
                                        <strong>{{ ucwords(str_replace('_', ' ', $requirementsStatus)) }}</strong>
                                        @if($managedUser->delivery_id_document_path && $managedUser->delivery_license_document_path)
                                            <div style="display:flex;gap:8px;margin:8px 0">
                                                <a href="{{ route('admin.users.delivery-document', [$managedUser, 'id']) }}" target="_blank" rel="noopener">View ID</a>
                                                <a href="{{ route('admin.users.delivery-document', [$managedUser, 'license']) }}" target="_blank" rel="noopener">View License</a>
                                            </div>
                                        @endif
                                        @if($requirementsStatus === 'pending')
                                            <form method="POST" action="{{ route('admin.users.delivery-requirements', $managedUser) }}" style="display:grid;gap:6px">
                                                @csrf @method('PUT')
                                                <button type="submit" name="decision" value="approve" style="padding:7px;border:0;border-radius:6px;background:#15803d;color:#fff;cursor:pointer">Approve Requirements</button>
                                                <textarea name="note" rows="2" minlength="3" maxlength="1000" placeholder="Reason if rejected"></textarea>
                                                <button type="submit" name="decision" value="reject" style="padding:7px;border:0;border-radius:6px;background:#b91c1c;color:#fff;cursor:pointer">Reject Requirements</button>
                                            </form>
                                        @elseif($managedUser->delivery_requirements_note)
                                            <small style="display:block;margin-top:6px;color:#991b1b">{{ $managedUser->delivery_requirements_note }}</small>
                                        @endif
                                    </td>
                                @endif
                                <td>
                                    <form class="um-password-form" method="POST" action="{{ route('admin.users.password', $managedUser) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="password" name="password" minlength="8" placeholder="New password" autocomplete="new-password" required>
                                        <input type="password" name="password_confirmation" minlength="8" placeholder="Confirm password" autocomplete="new-password" required>
                                        <button type="submit">Update Password</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ $group['title'] === 'Delivery Users' ? 8 : 7 }}" class="um-empty">Wala pang {{ strtolower($group['title']) }} account.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($group['users']->hasPages())
                <div class="um-pagination">{{ $group['users']->links() }}</div>
            @endif
        </section>
    @endforeach
</div>
@endsection
