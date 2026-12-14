
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create account &middot; Tech Market</title>
<style>
    * { box-sizing: border-box; }
    body { margin: 0; min-height: 100vh; font-family: Arial, Helvetica, sans-serif; color: #101b3c; background: radial-gradient(ellipse at 12% 28%, #dce8ff 0, transparent 34%), radial-gradient(ellipse at 90% 75%, #e6dcff 0, transparent 33%), #f6f7ff; }
    .auth-nav { height: 76px; padding: 0 clamp(20px,5vw,76px); display:flex; align-items:center; justify-content:space-between; background:#101a3a; color:white; }
    .brand { display:inline-flex; align-items:center; gap:11px; color:white; text-decoration:none; font-size:20px; font-weight:800; letter-spacing:.4px; }
    .brand img { width:46px; height:46px; object-fit:cover; border-radius:12px; }
    .brand small { display:block; color:#a6eaff; font-size:9px; font-weight:700; letter-spacing:3px; margin-top:2px; }
    .nav-links { display:flex; align-items:center; gap:25px; }
    .nav-links a { color:#e5eaff; text-decoration:none; font-size:14px; font-weight:700; }
    .nav-links a.active { padding:10px 18px; border-radius:24px; background:linear-gradient(100deg,#623bff,#148df5); color:white; }
    .register-wrapper { min-height:calc(100vh - 76px); display:grid; place-items:center; padding:28px 20px; }
    .auth-panel { width:min(1100px,100%); min-height:620px; display:grid; grid-template-columns: .9fr 1.1fr; overflow:hidden; border:1px solid white; border-radius:28px; background:#ffffffed; box-shadow:0 24px 70px #26387820; }
    .visual { position:relative; display:flex; flex-direction:column; justify-content:center; align-items:center; overflow:hidden; padding:40px; background:linear-gradient(145deg,#e3f5ff,#eef0ff 52%,#e8e4ff); }
    .visual img { width:min(280px,80%); aspect-ratio:1; object-fit:cover; border-radius:32px; box-shadow:0 20px 50px #17378330; }
    .visual h2 { margin:24px 0 8px; text-align:center; font-size:27px; }
    .visual p { max-width:320px; margin:0; text-align:center; color:#5b6684; line-height:1.6; }
    .register-card { width:100%; max-width:490px; margin:auto; padding:clamp(28px,4vw,50px); }
    .register-card h1 { margin:0 0 8px; font-size:32px; letter-spacing:-.7px; color:#101b3c; }
    .register-subtitle { margin:0 0 23px; color:#69738e; font-size:14px; }

    .register-card .form-group {
        margin-bottom: 13px;
    }

    .register-card label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    .register-card input,
    .register-card select {
        display: block;
        width: 100%;
        min-height: 45px;
        padding: 12px 13px;
        border: 1px solid #d0d0d0;
        border-radius: 11px;
        background: #fff;
        color: #17213e;
        font-size: 14px;
        box-sizing: border-box;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .register-card input:focus,
    .register-card select:focus {
        border-color: #5362ed;
        box-shadow: 0 0 0 4px #5362ed18;
    }

    .register-card .password-field { position: relative; }
    .register-card .password-field input { padding-right: 68px; }
    .register-card .password-toggle {
        position: absolute;
        top: 50%;
        right: 8px;
        transform: translateY(-50%);
        min-height: 32px;
        padding: 5px 8px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #5145e5;
        font-size: 13px;
        cursor: pointer;
    }
    .register-card .password-toggle:hover { background: #f2f1ff; }

    .register-card .field-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 13px;
    }

    .register-card .register-button {
        display: block;
        width: 100%;
        min-height: 46px;
        margin-top: 8px;
        padding: 12px;
        border: none;
        border-radius: 13px;
        background: linear-gradient(100deg,#7140ed,#0b9df1);
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: filter 0.2s;
    }

    .register-card .register-button:hover {
        filter: brightness(1.05);
    }

    .register-card .login-text {
        margin: 18px 0 0;
        text-align: center;
        color: #666;
        font-size: 14px;
    }

    .register-card .login-text a {
        color: #5046dc;
        font-weight: 600;
        text-decoration: none;
    }

    .register-card .login-text a:hover {
        text-decoration: underline;
    }

    @media (max-width: 760px) {
        .auth-nav { height:68px; padding:0 18px; }
        .brand { font-size:17px; }
        .brand img { width:40px; height:40px; }
        .nav-links { gap:14px; }
        .nav-links a { font-size:13px; }
        .register-wrapper {
            min-height:calc(100vh - 68px); padding:20px 14px;
        }
        .auth-panel { max-width:540px; min-height:0; grid-template-columns:1fr; }
        .visual { display:none; }
        .register-card {
            padding: 32px 24px;
        }

        .register-card h1 { font-size:28px; }
    }
</style>
<style>
    .auth-nav { position:sticky; z-index:1100; top:0; inset:auto; width:100%; height:68px; min-height:68px; padding:0 24px; flex-direction:row; align-items:center; justify-content:flex-start; gap:16px; box-shadow:0 1px 0 #ffffff20; }
    .auth-menu-toggle { display:grid; place-items:center; width:42px; height:42px; flex:0 0 42px; border:0; border-radius:11px; background:#ffffff18; color:#fff; cursor:pointer; }
    .auth-menu-toggle:hover { background:#ffffff2b; }
    .auth-menu-toggle span,.auth-menu-toggle span:before,.auth-menu-toggle span:after { display:block; position:relative; width:18px; height:2px; border-radius:2px; background:currentColor; content:""; }
    .auth-menu-toggle span:before { position:absolute; top:-6px; }
    .auth-menu-toggle span:after { position:absolute; top:6px; }
    .nav-links { position:fixed; z-index:1102; inset:0 auto 0 0; width:min(280px,88vw); height:100vh; height:100dvh; margin:0; padding:24px 18px; display:flex; flex-direction:column; align-items:stretch; gap:8px; background:#101a3a; box-shadow:12px 0 36px #111d3d45; transform:translateX(-105%); transition:transform .24s ease; }
    .nav-links.is-open { transform:translateX(0); }
    .nav-links:before { content:"TECH MARKET  ·  BUY & SELL"; display:block; margin:6px 8px 25px; padding:4px 2px 20px; border-bottom:1px solid #ffffff25; color:#a6eaff; font-size:12px; font-weight:800; letter-spacing:1.5px; }
    .nav-links a { display:flex; align-items:center; min-height:46px; padding:0 14px; border-radius:11px; color:#e5eaff; }
    .nav-links a.active { border-radius:11px; }
    .auth-menu-backdrop { position:fixed; z-index:1101; inset:0; background:#09102680; opacity:0; visibility:hidden; transition:opacity .2s ease,visibility .2s ease; }
    .auth-menu-backdrop.is-open { opacity:1; visibility:visible; }
    .register-wrapper { min-height:calc(100vh - 68px); margin:0; }
    .visual img { width:min(390px,100%); height:300px; aspect-ratio:auto; object-fit:contain; border-radius:20px; mix-blend-mode:multiply; box-shadow:none; filter:drop-shadow(0 18px 28px #17378324); }
    .visual h2 { margin-top:20px; }
</style>

<header class="auth-nav">
    <button class="auth-menu-toggle" type="button" aria-controls="auth-menu" aria-expanded="false" aria-label="Open menu"><span aria-hidden="true"></span></button>
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/tmk-logo.png') }}" alt="Tech Market logo"><span>TECH MARKET<small>BUY &amp; SELL</small></span></a>
    <nav class="nav-links" id="auth-menu" aria-label="Account navigation"><a href="{{ route('login') }}">Login</a><a class="active" href="{{ route('register') }}" aria-current="page">Register</a></nav>
</header>
<div class="auth-menu-backdrop" aria-hidden="true"></div>
<main class="register-wrapper">
  <section class="auth-panel" aria-label="Create account">
    <aside class="visual"><img src="{{ asset('images/tech-market-showcase.jpg') }}" alt="Tech Market smartphone collection"><h2>Everything tech, in one place.</h2><p>Create your account and start discovering gadgets, deals, and a better way to shop.</p></aside>
    <div class="register-card">

        <h1>Create account</h1>

        <p class="register-subtitle">
            Create your account to get started.
        </p>

        <form method="POST" action="{{ route('register') }}" data-firebase-register data-register-url="{{ route('firebase.register') }}">
            @csrf

            {{-- Name --}}
            <div class="form-group">
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    maxlength="100"
                    autocomplete="name"
                    required
                >

                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    autocomplete="email"
                    required
                >

                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Account Type --}}
            <div class="form-group">
                <label for="role">Account Type</label>

                <select id="role" name="role" required>
                    <option value="buyer"
                        {{ old('role', 'buyer') === 'buyer' ? 'selected' : '' }}>
                        Buyer
                    </option>

                    <option value="seller"
                        {{ old('role') === 'seller' ? 'selected' : '' }}>
                        Seller
                    </option>
                    <option value="delivery"
                        {{ old('role') === 'delivery' ? 'selected' : '' }}>
                        Delivery User
                    </option>
                </select>

                @error('role')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" id="delivery-contact-fields" style="display: {{ old('role') === 'delivery' ? 'block' : 'none' }}">
                <label for="phone">Contact Number <span aria-hidden="true">*</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" placeholder="09xx xxx xxxx" {{ old('role') === 'delivery' ? 'required' : '' }}>
                @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                <label for="address" style="margin-top:12px">Complete Address <span aria-hidden="true">*</span></label>
                <textarea id="address" name="address" maxlength="2000" autocomplete="street-address" placeholder="House no., street, barangay, city/municipality" style="width:100%;min-height:78px;padding:12px;border:1px solid #d1d5db;border-radius:8px;font:inherit" {{ old('role') === 'delivery' ? 'required' : '' }}>{{ old('address') }}</textarea>
                @error('address')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-field">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="At least 8 characters"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Show password" aria-pressed="false">Show</button>
                </div>

                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="form-group">
                <label for="password_confirmation">
                    Confirm Password
                </label>

                <div class="password-field">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Re-enter your password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Show confirm password" aria-pressed="false">Show</button>
                </div>
            </div>

            {{-- Register Button --}}
            <button type="submit" class="register-button">
                Create Account
            </button>
        </form>
        <div id="firebase-auth-status" class="field-error" role="status" aria-live="polite" hidden></div>

        <p class="login-text">
            Already have an account?
            <a href="{{ route('login') }}">Login here</a>
        </p>

    </div>
  </section>
</main>

<script>
    const authMenu=document.getElementById('auth-menu');const authToggle=document.querySelector('.auth-menu-toggle');const authBackdrop=document.querySelector('.auth-menu-backdrop');const closeAuthMenu=()=>{authMenu.classList.remove('is-open');authBackdrop.classList.remove('is-open');authToggle.setAttribute('aria-expanded','false');authToggle.setAttribute('aria-label','Open menu');};authToggle.addEventListener('click',()=>{const open=!authMenu.classList.contains('is-open');authMenu.classList.toggle('is-open',open);authBackdrop.classList.toggle('is-open',open);authToggle.setAttribute('aria-expanded',String(open));authToggle.setAttribute('aria-label',open?'Close menu':'Open menu');});authBackdrop.addEventListener('click',closeAuthMenu);authMenu.querySelectorAll('a').forEach(link=>link.addEventListener('click',closeAuthMenu));document.addEventListener('keydown',event=>{if(event.key==='Escape')closeAuthMenu();});
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            const showing = input.type === 'password';
            input.type = showing ? 'text' : 'password';
            button.textContent = showing ? 'Hide' : 'Show';
            button.setAttribute('aria-label', `${showing ? 'Hide' : 'Show'} ${input.id === 'password_confirmation' ? 'confirm password' : 'password'}`);
            button.setAttribute('aria-pressed', String(showing));
        });
    });

    const roleSelect = document.getElementById('role');
    const deliveryContactFields = document.getElementById('delivery-contact-fields');
    const deliveryPhone = document.getElementById('phone');
    const deliveryAddress = document.getElementById('address');
    const updateDeliveryContactFields = () => {
        const isDelivery = roleSelect.value === 'delivery';
        deliveryContactFields.style.display = isDelivery ? 'block' : 'none';
        deliveryPhone.required = isDelivery;
        deliveryAddress.required = isDelivery;
    };
    roleSelect.addEventListener('change', updateDeliveryContactFields);
    updateDeliveryContactFields();
</script>
<script>window.firebaseConfig = @js(config('firebase.web'));</script>
<script type="module" src="{{ asset('js/firebase-auth.js?v=2') }}"></script>
</body>
</html>
