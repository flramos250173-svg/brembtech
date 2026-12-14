
@extends('layouts.app-shop')

@section('title', 'My Products')

@section('content')
<div class="container py-4">
    <div class="my-products-panel">

        <div class="products-header">
            <div>
                <p class="eyebrow">SELLER CENTER</p>
                <h1>My Products</h1>
                <p class="subtitle">
                    Pamahalaan at tingnan ang lahat ng produktong inilagay mo sa shop.
                </p>
            </div>

            <a class="add-product-btn" href="{{ route('seller.products.create') }}">
                <span>+</span> Add Product
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p class="mb-1">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="products-summary">
            <div>
                <span class="summary-label">Total Products</span>
                <strong>{{ $products->total() }}</strong>
            </div>
            <p class="summary-note">Products listed in your seller account</p>
        </div>

        <div class="products-grid">
            @forelse ($products as $product)
                <div class="product-card">

                    <div class="product-image-wrapper">
                        @if ($product->image_path)
                            <img
                                class="product-image"
                                src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($product->image_path) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                            >
                        @else
                            <div class="product-image-placeholder">
                                <span>No Image</span>
                            </div>
                        @endif

                        <span class="product-status {{ $product->is_active ? 'active' : 'inactive' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <div class="product-card-body">
                        @if ($product->category)
                            <p class="product-category">
                                {{ $product->category }}
                            </p>
                        @endif

                        <h2 class="product-name">{{ $product->name }}</h2>

                        @if ($product->model)
                            <p class="product-model">
                                Model: {{ $product->model }}
                            </p>
                        @endif

                        <div class="product-price">
                            ₱{{ number_format($product->price, 2) }}
                        </div>

                        <div class="product-stock">
                            <span>Available Stock</span>
                            <strong class="{{ $product->stock < 1 ? 'out-of-stock' : '' }}">
                                {{ $product->stock }}
                            </strong>
                        </div>

                        <div class="product-card-footer">
                            <span class="stock-label {{ $product->stock < 1 ? 'out-of-stock' : ($product->stock <= 5 ? 'low-stock' : 'in-stock') }}">
                                @if ($product->stock < 1)
                                    Out of Stock
                                @elseif ($product->stock <= 5)
                                    Low Stock
                                @else
                                    In Stock
                                @endif
                            </span>
                            <div class="product-card-actions">
                                <a class="view-product-link" href="{{ route('seller.products.view', $product) }}">View</a>
                                <a class="edit-product-link" href="{{ route('seller.products.edit', $product) }}">Edit</a>
                                <form method="POST" action="{{ route('seller.products.destroy', $product) }}" onsubmit="return confirm('Sigurado ka bang i-delete ang product na ito? Mawawala ito sa shop, pero mapapanatili sa mga dating order.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-product-link">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                <div class="empty-products">
                    <div class="empty-products-icon">+</div>
                    <h2>Wala ka pang products</h2>
                    <p>
                        Magsimula sa pagdaragdag ng iyong unang produkto sa shop.
                    </p>
                    <a class="add-product-btn" href="{{ route('seller.products.create') }}">
                        Add Your First Product
                    </a>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="products-pagination">
                {{ $products->links() }}
            </div>
        @endif

    </div>
</div>

<style>
    .my-products-panel {
        width: 100%;
        margin: 12px auto;
        padding: 28px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, .04);
        box-sizing: border-box;
    }

    .products-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 26px;
    }

    .products-header .eyebrow {
        margin: 0 0 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .products-header h1 {
        margin: 0 0 8px;
        color: #111827;
        font-size: 28px;
        font-weight: 700;
    }

    .products-header .subtitle {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .add-product-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 11px 18px;
        border: 1px solid #111827;
        border-radius: 9px;
        background: #111827;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background .2s;
    }

    .add-product-btn:hover {
        background: #374151;
        color: #fff;
    }

    .add-product-btn span {
        font-size: 20px;
        line-height: 1;
    }

    .products-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 26px;
        padding: 18px 20px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #f9fafb;
    }

    .products-summary > div {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .summary-label {
        color: #6b7280;
        font-size: 13px;
    }

    .products-summary strong {
        color: #111827;
        font-size: 25px;
    }

    .summary-note {
        margin: 0;
        color: #6b7280;
        font-size: 12px;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .product-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        border-radius: 13px;
        background: #fff;
        transition: transform .2s, box-shadow .2s;
    }

    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .07);
    }

    .product-image-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 210px;
        padding: 15px;
        background: #f8fafc;
        box-sizing: border-box;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .product-image-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        border: 1px dashed #d1d5db;
        border-radius: 8px;
        color: #9ca3af;
        font-size: 13px;
    }

    .product-status {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .product-status.active {
        background: #dcfce7;
        color: #166534;
    }

    .product-status.inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .product-card-body {
        padding: 18px;
    }

    .product-category {
        margin: 0 0 7px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .product-name {
        margin: 0 0 8px;
        color: #111827;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .product-model {
        margin: 0 0 12px;
        color: #6b7280;
        font-size: 12px;
    }

    .product-price {
        margin: 12px 0 18px;
        color: #111827;
        font-size: 23px;
        font-weight: 700;
    }

    .product-stock {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 0;
        border-top: 1px solid #f1f5f9;
        color: #6b7280;
        font-size: 13px;
    }

    .product-stock strong {
        color: #111827;
        font-size: 14px;
    }

    .product-stock strong.out-of-stock {
        color: #dc2626;
    }

    .product-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .edit-product-link { color: #4f46e5; font-size: 12px; font-weight: 700; text-decoration: none; }
    .edit-product-link:hover { text-decoration: underline; }
    .product-card-actions { display: inline-flex; align-items: center; gap: 12px; }
    .product-card-actions form { margin: 0; }
    .view-product-link { color: #334155; font-size: 12px; font-weight: 700; text-decoration: none; }
    .view-product-link:hover { text-decoration: underline; }
    .delete-product-link { padding: 0; border: 0; background: transparent; color: #dc2626; font-size: 12px; font-weight: 700; cursor: pointer; }
    .delete-product-link:hover { text-decoration: underline; }

    .stock-label {
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .in-stock {
        background: #f0fdf4;
        color: #166534;
    }

    .low-stock {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-label.out-of-stock {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-products {
        grid-column: 1 / -1;
        padding: 55px 20px;
        border: 1px dashed #d1d5db;
        border-radius: 12px;
        text-align: center;
    }

    .empty-products-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: #f3f4f6;
        color: #374151;
        font-size: 30px;
    }

    .empty-products h2 {
        margin: 0 0 9px;
        color: #111827;
        font-size: 20px;
    }

    .empty-products p {
        margin: 0 0 20px;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .products-pagination {
        display: flex;
        justify-content: flex-end;
        margin-top: 26px;
        overflow-x: auto;
    }

    @media (max-width: 1000px) {
        .products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .my-products-panel {
            padding: 18px;
        }

        .products-header {
            align-items: stretch;
            flex-direction: column;
        }

        .products-header h1 {
            font-size: 25px;
        }

        .products-header .add-product-btn {
            width: 100%;
            box-sizing: border-box;
        }

        .products-summary {
            align-items: flex-start;
            flex-direction: column;
        }

        .products-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .product-image-wrapper {
            height: 230px;
        }

        .products-pagination {
            justify-content: center;
        }
    }
</style>
@endsection
