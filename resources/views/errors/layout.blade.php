<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Tech Market') · Tech Market</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f2f5ff; color: #142044; font: 16px/1.6 system-ui, -apple-system, Segoe UI, sans-serif; }
        main { width: min(100%, 560px); padding: 48px 32px; border: 1px solid #e1e7fb; border-radius: 24px; background: white; text-align: center; box-shadow: 0 24px 70px #152d6512; }
        .brand { margin: 0 0 24px; color: #5261eb; font-size: 13px; font-weight: 800; letter-spacing: .18em; }
        .code { margin: 0; color: #dfe5ff; font-size: clamp(64px, 18vw, 112px); font-weight: 900; letter-spacing: -.08em; line-height: 1; }
        h1 { margin: 18px 0 8px; font-size: clamp(24px, 5vw, 32px); }
        .message { margin: 0 auto 28px; max-width: 390px; color: #61708f; }
        a { display: inline-flex; min-height: 48px; align-items: center; justify-content: center; padding: 0 22px; border-radius: 12px; background: #4f46e5; color: white; font-weight: 750; text-decoration: none; }
        a:hover { background: #3f38c8; }
    </style>
</head>
<body>
<main>
    <p class="brand">TECH MARKET · BUY &amp; SELL</p>
    <p class="code" aria-hidden="true">@yield('code')</p>
    <h1>@yield('heading')</h1>
    <p class="message">@yield('message')</p>
    <a href="{{ route('home') }}">Return to shop</a>
</main>
</body>
</html>
