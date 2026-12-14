<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login &middot; Tech Market</title>
    <style>
        :root{font-family:Arial,Helvetica,sans-serif;color:#101b3c;background:#f3f5ff;font-synthesis:none}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 12% 28%,#dce8ff 0,transparent 34%),radial-gradient(ellipse at 90% 75%,#e6dcff 0,transparent 33%),#f6f7ff}.auth-nav{height:76px;padding:0 clamp(20px,5vw,76px);display:flex;align-items:center;justify-content:space-between;background:#101a3a;color:#fff}.brand{display:inline-flex;align-items:center;gap:11px;color:#fff;text-decoration:none;font-size:20px;font-weight:800;letter-spacing:.4px}.brand img{width:46px;height:46px;object-fit:cover;border-radius:12px}.brand small{display:block;color:#a6eaff;font-size:9px;font-weight:700;letter-spacing:3px;margin-top:2px}.nav-links{display:flex;align-items:center;gap:25px}.nav-links a{color:#e5eaff;text-decoration:none;font-size:14px;font-weight:700}.nav-links a.active{padding:10px 18px;border-radius:24px;background:linear-gradient(100deg,#623bff,#148df5);color:#fff}.auth-wrap{min-height:calc(100vh - 76px);display:grid;place-items:center;padding:34px 22px}.auth-panel{width:min(1050px,100%);min-height:560px;display:grid;grid-template-columns:1fr 1fr;overflow:hidden;border:1px solid #fff;border-radius:28px;background:#ffffffed;box-shadow:0 24px 70px #26387820}.visual{position:relative;display:flex;flex-direction:column;justify-content:center;align-items:center;overflow:hidden;padding:44px;background:linear-gradient(145deg,#e3f5ff,#eef0ff 52%,#e8e4ff)}.visual:before,.visual:after{content:"";position:absolute;border-radius:50%;background:#fff8;filter:blur(2px)}.visual:before{width:320px;height:320px;top:-130px;left:-140px}.visual:after{width:260px;height:260px;right:-105px;bottom:-80px}.visual img{position:relative;z-index:1;width:min(290px,80%);aspect-ratio:1;object-fit:cover;border-radius:34px;box-shadow:0 20px 50px #17378330}.visual h2{position:relative;z-index:1;margin:24px 0 8px;text-align:center;font-size:27px}.visual p{position:relative;z-index:1;max-width:320px;margin:0;text-align:center;color:#5b6684;line-height:1.6}.form-side{display:flex;align-items:center;padding:clamp(28px,5vw,62px)}.auth-card{width:100%;max-width:410px;margin:auto}.eyebrow{margin:0 0 8px;color:#5546e8;font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase}.auth-card h1{margin:0;font-size:34px;letter-spacing:-1px}.subtitle{margin:9px 0 27px;color:#69738e;line-height:1.55}.field{margin-bottom:17px}.field label{display:block;margin-bottom:7px;color:#263252;font-size:13px;font-weight:700}.field input{width:100%;height:49px;padding:0 15px;border:1px solid #dce1ef;border-radius:13px;background:#fbfcff;color:#17213e;font-size:14px;outline:none;transition:.2s}.field input:focus{border-color:#5362ed;box-shadow:0 0 0 4px #5362ed18}.password{position:relative}.password input{padding-right:68px}.password-toggle{position:absolute;right:7px;top:8px;height:33px;padding:0 9px;border:0;border-radius:8px;background:transparent;color:#574de0;font-size:12px;font-weight:700;cursor:pointer}.password-toggle:hover{background:#f0efff}.options{display:flex;justify-content:space-between;align-items:center;gap:12px;margin:4px 0 21px;color:#56617c;font-size:13px}.remember{display:flex;align-items:center;gap:8px}.remember input{accent-color:#5649ed}.options a,.foot a{color:#5046dc;text-decoration:none;font-weight:700}.submit{width:100%;height:49px;border:0;border-radius:14px;background:linear-gradient(100deg,#7140ed,#0b9df1);box-shadow:0 9px 20px #5964df35;color:#fff;font-size:15px;font-weight:800;cursor:pointer}.submit:hover{filter:brightness(1.05)}.foot{margin:20px 0 0;text-align:center;color:#69738e;font-size:13px}.error{margin:0 0 15px;padding:10px 12px;border-radius:10px;background:#fff1f2;color:#be123c;font-size:13px}@media(max-width:760px){.auth-nav{height:68px;padding:0 18px}.brand{font-size:17px}.brand img{width:40px;height:40px}.nav-links{gap:14px}.nav-links a{font-size:13px}.auth-wrap{min-height:calc(100vh - 68px);padding:22px 14px}.auth-panel{max-width:520px;min-height:0;grid-template-columns:1fr}.visual{display:none}.form-side{padding:34px 25px}}@media(max-width:390px){.brand small{letter-spacing:2px}.nav-links{gap:10px}.nav-links a.active{padding:9px 12px}}
    </style>
    <style>
        .auth-nav{position:sticky;z-index:1100;top:0;inset:auto;width:100%;height:68px;min-height:68px;padding:0 24px;flex-direction:row;align-items:center;justify-content:flex-start;gap:16px;box-shadow:0 1px 0 #ffffff20}
        .auth-menu-toggle{display:grid;place-items:center;width:42px;height:42px;flex:0 0 42px;border:0;border-radius:11px;background:#ffffff18;color:#fff;cursor:pointer}
        .auth-menu-toggle:hover{background:#ffffff2b}
        .auth-menu-toggle span,.auth-menu-toggle span:before,.auth-menu-toggle span:after{display:block;width:18px;height:2px;border-radius:2px;background:currentColor;content:"";position:relative}
        .auth-menu-toggle span:before{position:absolute;top:-6px}.auth-menu-toggle span:after{position:absolute;top:6px}
        .nav-links{position:fixed;z-index:1102;inset:0 auto 0 0;width:min(280px,88vw);height:100vh;height:100dvh;margin:0;padding:24px 18px;display:flex;flex-direction:column;align-items:stretch;gap:8px;background:#101a3a;box-shadow:12px 0 36px #111d3d45;transform:translateX(-105%);transition:transform .24s ease}
        .nav-links.is-open{transform:translateX(0)}
        .nav-links:before{content:"TECH MARKET  ·  BUY & SELL";display:block;margin:6px 8px 25px;padding:4px 2px 20px;border-bottom:1px solid #ffffff25;color:#a6eaff;font-size:12px;font-weight:800;letter-spacing:1.5px}
        .nav-links a{display:flex;align-items:center;min-height:46px;padding:0 14px;border-radius:11px;color:#e5eaff}
        .nav-links a.active{border-radius:11px}
        .auth-menu-backdrop{position:fixed;z-index:1101;inset:0;background:#09102680;opacity:0;visibility:hidden;transition:opacity .2s ease,visibility .2s ease}
        .auth-menu-backdrop.is-open{opacity:1;visibility:visible}
        .auth-wrap{min-height:calc(100vh - 68px);margin:0}
        .visual img{width:min(390px,100%);height:300px;aspect-ratio:auto;object-fit:contain;border-radius:20px;mix-blend-mode:multiply;box-shadow:none;filter:drop-shadow(0 18px 28px #17378324)}
        .visual h2{margin-top:20px}
    </style>
</head>
<body>
<header class="auth-nav">
    <button class="auth-menu-toggle" type="button" aria-controls="auth-menu" aria-expanded="false" aria-label="Open menu"><span aria-hidden="true"></span></button>
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/tmk-logo.png') }}" alt="Tech Market logo"><span>TECH MARKET<small>BUY &amp; SELL</small></span></a>
    <nav class="nav-links" id="auth-menu" aria-label="Account navigation"><a class="active" href="{{ route('login') }}" aria-current="page">Login</a><a href="{{ route('register') }}">Register</a></nav>
</header>
<div class="auth-menu-backdrop" aria-hidden="true"></div>
<main class="auth-wrap">
    <section class="auth-panel" aria-label="Login form">
        <aside class="visual"><img src="{{ asset('images/tech-market-showcase.jpg') }}" alt="Tech Market smartphone collection"><h2>Your next tech find starts here.</h2><p>Sign in to explore great gadgets, manage your orders, and stay connected with Tech Market.</p></aside>
        <div class="form-side"><div class="auth-card">
            <p class="eyebrow">Welcome back</p><h1>Sign in</h1><p class="subtitle">Enter your account details to continue shopping.</p>
            @if($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('login') }}" data-firebase-login data-session-url="{{ route('firebase.session') }}" data-link-url="{{ route('firebase.link') }}">
                @csrf
                <div class="field"><label for="email">Email address</label><input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email" autofocus></div>
                <div class="field"><label for="password">Password</label><div class="password"><input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password"><button type="button" class="password-toggle" data-password-toggle="password" aria-label="Show password" aria-pressed="false">Show</button></div></div>
                <div class="options"><label class="remember"><input type="checkbox" name="remember" value="1"> Remember me</label><a href="{{ route('password.request') }}">Forgot password?</a></div>
                <button class="submit" type="submit">Login <span aria-hidden="true">→</span></button>
            </form>
            <div id="firebase-auth-status" class="error" role="status" aria-live="polite" hidden></div>
            <button class="submit" type="button" data-firebase-google data-session-url="{{ route('firebase.session') }}" style="margin-top:12px;background:#fff;color:#263252;border:1px solid #dce1ef;box-shadow:none">Continue with Google</button>
            <p class="foot">New to Tech Market? <a href="{{ route('register') }}">Create an account</a></p>
        </div></div>
    </section>
</main>
<script>
document.querySelectorAll('[data-password-toggle]').forEach((button)=>button.addEventListener('click',()=>{const input=document.getElementById(button.dataset.passwordToggle);const showing=input.type==='password';input.type=showing?'text':'password';button.textContent=showing?'Hide':'Show';button.setAttribute('aria-label',`${showing?'Hide':'Show'} password`);button.setAttribute('aria-pressed',String(showing));}));
const authMenu=document.getElementById('auth-menu');const authToggle=document.querySelector('.auth-menu-toggle');const authBackdrop=document.querySelector('.auth-menu-backdrop');const closeAuthMenu=()=>{authMenu.classList.remove('is-open');authBackdrop.classList.remove('is-open');authToggle.setAttribute('aria-expanded','false');authToggle.setAttribute('aria-label','Open menu');};authToggle.addEventListener('click',()=>{const open=!authMenu.classList.contains('is-open');authMenu.classList.toggle('is-open',open);authBackdrop.classList.toggle('is-open',open);authToggle.setAttribute('aria-expanded',String(open));authToggle.setAttribute('aria-label',open?'Close menu':'Open menu');});authBackdrop.addEventListener('click',closeAuthMenu);authMenu.querySelectorAll('a').forEach(link=>link.addEventListener('click',closeAuthMenu));document.addEventListener('keydown',event=>{if(event.key==='Escape')closeAuthMenu();});
</script>
<script>window.firebaseConfig = @js(config('firebase.web'));</script>
<script type="module" src="{{ asset('js/firebase-auth.js?v=2') }}"></script>
</body>
</html>
