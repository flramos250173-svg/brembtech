@extends('layouts.app-shop')

@section('title', 'My Information')

@section('content')
<style>
    .information-page { max-width: 1080px; margin: 32px auto; padding: 0 20px 40px; }
    .information-heading { margin-bottom: 24px; }
    .information-heading .eyebrow { margin: 0 0 7px; color: #5145e5; font-size: 12px; font-weight: 700; letter-spacing: .12em; }
    .information-heading h1 { margin: 0 0 8px; color: #171717; font-size: clamp(26px, 4vw, 34px); }
    .information-heading p { margin: 0; color: #666; }
    .information-grid { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(260px, .8fr); gap: 20px; align-items: start; }
    .information-card { padding: 24px; border: 1px solid #e5e7eb; border-radius: 14px; background: #fff; box-shadow: 0 5px 18px rgba(15, 23, 42, .04); }
    .information-card h2 { margin: 0 0 6px; color: #222; font-size: 19px; }
    .information-card .card-help { margin: 0 0 22px; color: #737373; font-size: 14px; }
    .information-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 17px; }
    .information-field { min-width: 0; }
    .information-field.full { grid-column: 1 / -1; }
    .information-field label { display: block; margin-bottom: 7px; color: #333; font-size: 14px; font-weight: 600; }
    .information-field input, .information-field textarea { width: 100%; padding: 11px 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box; font: inherit; }
    .information-field textarea { min-height: 105px; resize: vertical; }
    .information-field input:focus, .information-field textarea:focus { outline: 0; border-color: #5145e5; box-shadow: 0 0 0 3px rgba(81, 69, 229, .12); }
    .information-error { margin-top: 5px; color: #dc2626; font-size: 13px; }
    .information-submit { margin-top: 20px; padding: 11px 18px; border: 0; border-radius: 8px; background: #5145e5; color: #fff; font-weight: 600; cursor: pointer; }
    .information-submit:hover { background: #4035c7; }
    .account-delete-card { margin-top: 20px; border-color: #fecaca; }
    .account-delete-card h2 { color: #991b1b; }
    .account-delete-card .card-help { margin-bottom: 16px; }
    .account-delete-button { padding: 10px 15px; border: 0; border-radius: 8px; background: #dc2626; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
    .account-delete-button:hover { background: #b91c1c; }
    .account-details { margin: 0; }
    .account-details div { padding: 13px 0; border-bottom: 1px solid #eee; }
    .account-details div:last-child { border-bottom: 0; }
    .account-details dt { margin-bottom: 4px; color: #777; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; }
    .account-details dd { margin: 0; color: #222; font-weight: 600; overflow-wrap: anywhere; }
    .account-role { display: inline-block; padding: 4px 10px; border-radius: 999px; background: #f1efff; color: #5145e5; font-size: 13px; }
    .profile-photo-row { display: flex; align-items: center; gap: 18px; margin: 0 0 22px; }
    .profile-photo { width: 92px; height: 92px; flex: 0 0 92px; border: 1px solid #e5e7eb; border-radius: 50%; background: #f3f4f6; object-fit: cover; }
    .profile-photo-placeholder { display: grid; place-items: center; color: #5145e5; font-size: 30px; font-weight: 700; }
    .profile-photo-help { margin: 6px 0 0; color: #737373; font-size: 13px; }
    @media (max-width: 700px) { .information-grid { grid-template-columns: 1fr; } }
    @media (max-width: 480px) { .information-page { margin-top: 22px; padding: 0 14px 30px; } .information-card { padding: 18px; } .information-form-grid { grid-template-columns: 1fr; } .information-field.full { grid-column: auto; } }
</style>

<div class="information-page">
    <header class="information-heading">
        <p class="eyebrow">ACCOUNT SETTINGS</p>
        <h1>My Information</h1>
        <p>I-edit ang iyong pangalan, email, telepono, at address. Pareho ang page na ito para sa lahat ng uri ng account.</p>
    </header>

    <div class="information-grid">
        <section class="information-card" aria-labelledby="edit-information-title">
            <h2 id="edit-information-title">Personal Information</h2>
            <p class="card-help">Gamitin ang email na maa-access mo para sa mga update sa account at order.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="profile-photo-row">
                    @if($user->profile_photo_path)
                        <img class="profile-photo" src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($user->profile_photo_path) }}" alt="Profile photo of {{ $user->name }}">
                    @else
                        <div class="profile-photo profile-photo-placeholder" aria-label="No profile photo">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                    @endif
                    <div class="information-field">
                        <label for="profile_photo">Profile picture</label>
                        <input id="profile_photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <p class="profile-photo-help">JPG, PNG, o WebP; hanggang 2 MB.</p>
                        @error('profile_photo')<div class="information-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="information-form-grid">
                    <div class="information-field">
                        <label for="name">Buong pangalan</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" maxlength="100" autocomplete="name" required>
                        @error('name')<div class="information-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="information-field">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" autocomplete="email" required>
                        @error('email')<div class="information-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="information-field full">
                        <label for="phone">Numero ng telepono</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" maxlength="30" autocomplete="tel" placeholder="Hal. 09xx xxx xxxx">
                        @error('phone')<div class="information-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="information-field full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" maxlength="2000" autocomplete="street-address" placeholder="Ilagay ang iyong kumpletong address">{{ old('address', $user->address) }}</textarea>
                        @error('address')<div class="information-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="information-submit">I-save ang impormasyon</button>
            </form>
        </section>

        <aside class="information-card" aria-labelledby="account-details-title">
            <h2 id="account-details-title">Account Details</h2>
            <p class="card-help">Mga detalye ng iyong account sa bremb1.</p>
            <dl class="account-details">
                <div><dt>Uri ng account</dt><dd><span class="account-role">{{ ucfirst($user->role) }}</span></dd></div>
                <div><dt>Account name</dt><dd>{{ $user->name }}</dd></div>
                <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                <div><dt>Member since</dt><dd>{{ $user->created_at?->format('F j, Y') ?? '—' }}</dd></div>
            </dl>
        </aside>
    </div>

    <section class="information-card account-delete-card" aria-labelledby="delete-account-title">
        <h2 id="delete-account-title">I-delete ang account</h2>
        <p class="card-help">Mala-log out ka at hindi ka na makakapag-sign in. Hindi buburahin ang account record, orders, o kaugnay na data sa database.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Sigurado ka bang ide-deactivate ang account mo? Hindi ka na makakapag-sign in. Nananatili ang data mo sa database.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="account-delete-button">I-delete ang account ko</button>
        </form>
    </section>
</div>
@endsection
