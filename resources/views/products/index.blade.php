
@extends('layouts.app-shop')

@section('title', 'Products')

@section('content')
<style>
    .products-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 14px 32px 48px;
        box-sizing: border-box;
    }

    .shop-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 260px;
        margin: 0 0 30px;
        padding: 34px 42px;
        overflow: hidden;
        border-radius: 24px;
        background: linear-gradient(110deg, #d9eaff 0%, #dedbff 48%, #9782ff 100%);
        box-shadow: 0 18px 42px rgba(58, 75, 164, .13);
    }

    .shop-hero:after { content:""; position:absolute; width:320px; height:320px; right:12%; top:-180px; border:36px solid rgba(255,255,255,.38); border-radius:50%; }
    .shop-hero-copy { position:relative; z-index:1; max-width:570px; }
    .shop-hero .hero-kicker { margin:0 0 10px; color:#5144ca; font-size:12px; font-weight:800; letter-spacing:2px; text-transform:uppercase; }
    .shop-hero h1 { margin:0 0 10px; color:#111b43; font-size:clamp(30px,4vw,48px); line-height:1.08; letter-spacing:-1.6px; }
    .shop-hero p { max-width:480px; margin:0; color:#445275; font-size:15px; line-height:1.6; }
    .shop-hero-art { position:relative; z-index:1; width:270px; height:230px; flex:0 0 270px; border:0; border-radius:20px; background:transparent; object-fit:contain; mix-blend-mode:multiply; filter:drop-shadow(0 18px 24px #26387835); transform:rotate(-4deg); }
    .shop-hero-action { display:inline-flex; align-items:center; gap:9px; margin-top:19px; padding:12px 20px; border-radius:999px; background:linear-gradient(100deg,#603fe9,#147fe9); box-shadow:0 8px 18px #4338ca35; color:#fff; font-size:14px; font-weight:800; text-decoration:none; }
    .shop-categories { display:flex; align-items:stretch; gap:12px; margin:0 0 28px; padding:12px; overflow-x:auto; border:1px solid #e1e7f3; border-radius:20px; background:#ffffffdc; box-shadow:0 8px 24px rgba(24,39,75,.045); }
    .shop-category { display:flex; min-width:112px; flex:1; flex-direction:column; align-items:center; justify-content:center; gap:8px; padding:13px 12px; border-radius:14px; background:#f3f4ff; color:#263252; font-size:12px; font-weight:700; text-align:center; text-decoration:none; transition:transform .18s ease,background .18s ease; }
    .shop-category:hover { transform:translateY(-2px); background:#e7e9ff; color:#4338ca; }
    .shop-category-icon { display:grid; place-items:center; width:38px; height:38px; border-radius:12px; background:#fff; color:#5749dc; font-size:19px; }
    .catalog-layout { display:grid; grid-template-columns:minmax(0,1fr) 255px; align-items:start; gap:22px; }
    .catalog-main { min-width:0; }
    .store-benefits { display:grid; gap:12px; }
    .store-benefit-list { display:grid; gap:12px; padding:18px; border:1px solid #e1e7f3; border-radius:18px; background:#fff; box-shadow:0 8px 24px rgba(24,39,75,.045); }
    .store-benefit { display:flex; align-items:center; gap:12px; color:#25314f; font-size:13px; font-weight:800; }
    .store-benefit small { display:block; margin-top:3px; color:#7a849c; font-size:11px; font-weight:400; }
    .store-benefit-icon { display:grid; place-items:center; width:38px; height:38px; flex:0 0 38px; border-radius:13px; background:#e9edff; color:#4f46e5; font-size:18px; }
    .store-promo { position:relative; min-height:210px; overflow:hidden; padding:21px; border-radius:18px; background:linear-gradient(145deg,#151b49,#4935c8 65%,#168ce9); color:#fff; box-shadow:0 12px 28px #3425a533; }
    .store-promo:after { content:""; position:absolute; width:150px; height:150px; right:-45px; bottom:-50px; border:18px solid #ffffff35; border-radius:50%; }
    .store-promo h3 { position:relative; z-index:1; max-width:150px; margin:0 0 8px; font-size:21px; line-height:1.15; }
    .store-promo p { position:relative; z-index:1; max-width:170px; margin:0 0 16px; color:#e0e7ff; font-size:12px; }
    .store-promo a { position:relative; z-index:1; display:inline-flex; padding:9px 13px; border-radius:999px; background:#fff; color:#312e81; font-size:12px; font-weight:800; text-decoration:none; }

    .products-page *,
    .products-page *::before,
    .products-page *::after {
        box-sizing: border-box;
    }

    .products-heading {
        display:flex;
        align-items:end;
        justify-content:space-between;
        gap:16px;
        margin-bottom: 24px;
    }

    .products-all { flex:0 0 auto; padding:9px 0 4px; color:#243877; font-size:13px; font-weight:800; text-decoration:none; }

    .products-heading .eyebrow {
        margin: 0 0 6px;
        color: #64748b;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .products-heading h1 {
        margin: 0 0 10px;
        color: #171717;
        font-size: 32px;
        line-height: 1.25;
    }

    .products-heading p:last-child {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .products-search {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        max-width: 520px;
        margin: 0 0 28px;
        padding: 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
    }

    .products-search input {
        display: block;
        flex: 1;
        width: 100%;
        min-width: 0;
        height: 46px;
        margin: 0;
        padding: 0 14px;
        color: #171717;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 14px;
        outline: none;
    }

    .products-search input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
    }

    .products-search button {
        flex-shrink: 0;
        height: 46px;
        padding: 0 22px;
        color: #fff;
        background: #4f46e5;
        border: none;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .products-search button:hover {
        background: #4338ca;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        align-items: stretch;
        gap: 24px;
        width: 100%;
    }

    .products-page .product-item {
        display: flex;
        flex-direction: column;
        width: 100%;
        min-width: 0;
        min-height: 390px;
        margin: 0;
        padding: 0;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .products-page .product-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, .09);
    }

    .products-page .product-image {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 240px;
        min-height: 240px;
        margin: 0;
        padding: 20px;
        overflow: hidden;
        background: #f8fafc;
    }

    .products-page .product-image img {
        display: block;
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 200px;
        margin: 0;
        padding: 0;
        object-fit: contain;
        object-position: center;
    }

    .products-page .product-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        color: #94a3b8;
        font-size: 12px;
        text-align: center;
    }

    .products-page .product-info {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: stretch;
        min-width: 0;
        padding: 20px;
    }

    .products-page .product-info h3 {
        display: -webkit-box;
        margin: 0 0 8px;
        overflow: hidden;
        color: #171717;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.4;
        overflow-wrap: break-word;
        word-break: normal;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .products-page .product-model {
        margin: 0 0 14px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .products-page .product-price {
        margin: 0 0 12px;
        color: #4f46e5;
        font-size: 23px;
        font-weight: 800;
        line-height: 1.3;
    }

    .products-page .product-stock {
        margin: 0 0 18px;
        color: #64748b;
        font-size: 13px;
    }

    .products-page .stock-available {
        color: #15803d;
        font-weight: 700;
    }

    .products-page .stock-low {
        color: #b45309;
        font-weight: 700;
    }

    .products-page .stock-out {
        color: #b91c1c;
        font-weight: 700;
    }

    .products-page .product-view {
        display: block;
        width: 100%;
        margin-top: auto;
        padding: 12px 16px;
        color: #fff;
        background: #171717;
        border-radius: 9px;
        text-decoration: none;
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        transition: background .2s ease;
    }

    .products-page .product-view:hover {
        color: #fff;
        background: #4f46e5;
    }

    .products-page .products-empty {
        grid-column: 1 / -1;
        padding: 48px 20px;
        color: #64748b;
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        text-align: center;
    }

    .products-page .products-empty h3 {
        margin: 0 0 8px;
        color: #171717;
    }

    .products-page .products-empty p {
        margin: 0 0 16px;
    }

    .products-page .products-pagination {
        margin-top: 28px;
    }

    @media (min-width: 1200px) {
        .products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 950px) {
        .catalog-layout { grid-template-columns:minmax(0,1fr); }
        .shop-hero-art { width:200px; height:180px; flex-basis:200px; }
        .store-benefits { grid-template-columns:1fr 1fr; }
        .store-benefit-list { grid-row:span 2; }
        .products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .products-page .product-image {
            height: 220px;
            min-height: 220px;
        }
    }

    @media (max-width: 600px) {
        .products-page { padding: 8px 14px 28px; }
        .products-heading { align-items:flex-start; flex-direction:column; gap:0; }
        .shop-hero { min-height:175px; margin-bottom:22px; padding:25px 22px; border-radius:19px; }
        .shop-hero-art { width:88px; height:88px; flex-basis:88px; border-radius:18px; }
        .shop-hero p { font-size:13px; }
        .shop-hero-action { margin-top:13px; padding:10px 15px; font-size:12px; }
        .shop-categories { gap:8px; margin-bottom:22px; padding:8px; }
        .shop-category { min-width:90px; padding:10px 8px; font-size:11px; }
        .shop-category-icon { width:33px; height:33px; font-size:16px; }
        .store-benefits { grid-template-columns:1fr; }
        .store-benefit-list { grid-row:auto; }
        .products-heading h1 {
            font-size: 27px;
        }

        .products-search {
            gap: 8px;
            padding: 10px;
        }

        .products-search button {
            padding: 0 14px;
        }

        .products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .products-page .product-item {
            min-height: 0;
            border-radius: 12px;
        }

        .products-page .product-image {
            height: 155px;
            min-height: 155px;
            padding: 12px;
        }

        .products-page .product-image img {
            max-height: 135px;
        }

        .products-page .product-info {
            padding: 12px;
        }

        .products-page .product-info h3 {
            font-size: 15px;
        }

        .products-page .product-model {
            font-size: 12px;
        }

        .products-page .product-price {
            font-size: 18px;
        }

        .products-page .product-stock {
            font-size: 12px;
        }

        .products-page .product-view {
            padding: 10px 8px;
            font-size: 12px;
        }
    }

    @media (max-width: 360px) {
        .products-grid {
            grid-template-columns: 1fr;
        }

        .products-page .product-image {
            height: 220px;
            min-height: 220px;
        }
    }
</style>

<div class="products-page">
    @php($featuredProduct = $products->first())

    <section class="shop-hero">
        <div class="shop-hero-copy">
            <p class="hero-kicker">Tech Market · Buy &amp; Sell</p>
            <h1>Find your next favorite tech.</h1>
            <p>Discover phones, gadgets, and everyday tech picks from our marketplace.</p>
            @if($featuredProduct)
                <a class="shop-hero-action" href="{{ route('products.show', $featuredProduct) }}">Shop now <span aria-hidden="true">&rarr;</span></a>
            @endif
        </div>
        @if($featuredProduct && $featuredProduct->image_path)
            <img class="shop-hero-art" src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($featuredProduct->image_path) }}" alt="{{ $featuredProduct->name }}">
        @else
            <img class="shop-hero-art" src="{{ asset('images/tmk-logo.png') }}" alt="Tech Market logo">
        @endif
    </section>

    <section id="categories" aria-label="Shop by category">
        <div class="shop-categories">
            @forelse($categories as $category)
                <a class="shop-category" href="{{ route('home', ['q' => $category]) }}">
                    <span class="shop-category-icon" aria-hidden="true">{{ ['📱','💻','🎧','⌚','🎮','📷','🏠','🔌'][$loop->index % 8] }}</span>
                    <span>{{ $category }}</span>
                </a>
            @empty
                @foreach(['Smartphones','Laptops','Audio','Wearables','Gaming','Accessories'] as $category)
                    <a class="shop-category" href="{{ route('home', ['q' => $category]) }}">
                        <span class="shop-category-icon" aria-hidden="true">{{ ['📱','💻','🎧','⌚','🎮','🔌'][$loop->index] }}</span>
                        <span>{{ $category }}</span>
                    </a>
                @endforeach
            @endforelse
        </div>
    </section>

    <div class="products-heading">
      <div>
        <p class="eyebrow">SHOP THE MARKETPLACE</p>
        <h1 id="popular-products">Popular products</h1>
        <p>Browse available tech and find the right pick for you.</p>
      </div>
      <a class="products-all" href="{{ route('home') }}">View all <span aria-hidden="true">&rarr;</span></a>
    </div>

    <div class="catalog-layout">
      <div class="catalog-main">
       <div class="products-grid">
        @forelse ($products as $product)
            <article class="product-item">

                <div class="product-image">
                    @if ($product->image_path)
                        <img
                            src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($product->image_path) }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="product-placeholder" style="display:none;">
                            IMAGE NOT FOUND
                        </div>
                    @else
                        <div class="product-placeholder">
                            NO IMAGE AVAILABLE
                        </div>
                    @endif
                </div>

                <div class="product-info">
                    <h3>{{ $product->name }}</h3>

                    <p class="product-model">
                        Model: {{ $product->model ?: 'Not specified' }}
                    </p>

                    <p class="product-price">
                        ₱{{ number_format($product->price, 2) }}
                    </p>

                    <p class="product-stock">
                        Stock:
                        @if ($product->stock <= 0)
                            <span class="stock-out">Out of stock</span>
                        @elseif ($product->stock <= 5)
                            <span class="stock-low">
                                {{ $product->stock }} left
                            </span>
                        @else
                            <span class="stock-available">
                                {{ $product->stock }} available
                            </span>
                        @endif
                    </p>

                    <a
                        class="product-view"
                        href="{{ route('products.show', $product) }}"
                    >
                        View Product
                    </a>
                </div>

            </article>
        @empty
            <div class="products-empty">
                <h3>No products found</h3>
                <p>Try another search term or browse all available products.</p>

                @if (request()->filled('q'))
                    <a class="product-view" href="{{ route('home') }}">
                        Clear Search
                    </a>
                @endif
            </div>
        @endforelse
       </div>
      </div>

      <aside class="store-benefits" aria-label="Shopping benefits">
        <div class="store-benefit-list">
            <div class="store-benefit"><span class="store-benefit-icon" aria-hidden="true">▣</span><span>Easy shopping<small>Browse tech products in one place</small></span></div>
            <div class="store-benefit"><span class="store-benefit-icon" aria-hidden="true">✓</span><span>Secure account<small>Your orders stay connected to your account</small></span></div>
            <div class="store-benefit"><span class="store-benefit-icon" aria-hidden="true">↗</span><span>Order updates<small>Track purchases from your dashboard</small></span></div>
        </div>
        <div class="store-promo"><h3>Upgrade your tech</h3><p>Find a device that fits your everyday.</p><a href="#categories">Explore categories &rarr;</a></div>
      </aside>
    </div>

    @if ($products->hasPages())
        <div class="products-pagination">
            {{ $products->appends(request()->query())->links() }}
        </div>
    @endif

</div>
@endsection
