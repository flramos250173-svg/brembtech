
@extends('layouts.app-shop')

@section('title', $product->name)

@section('content')
<style>
    .product-detail-page {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
    }

    .product-detail-card {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 30px;
        min-width: 0;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 26px;
        margin-bottom: 24px;
    }

    .detail-image {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 320px;
        padding: 20px;
        border-radius: 14px;
        background: #f8fafc;
    }

    .detail-image img {
        display: block;
        width: 100%;
        max-width: 100%;
        max-height: 390px;
        object-fit: contain;
    }

    .detail-no-image {
        color: #9ca3af;
        text-align: center;
        font-size: 14px;
    }

    .detail-info {
        min-width: 0;
    }

    .detail-info h1 {
        font-size: 30px;
        line-height: 1.25;
        margin: 0 0 14px;
        overflow-wrap: anywhere;
    }

    .detail-description {
        color: #555;
        line-height: 1.7;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .detail-meta {
        display: grid;
        gap: 12px;
        margin: 20px 0;
    }

    .detail-meta p {
        margin: 0;
        color: #444;
        line-height: 1.5;
    }

    .detail-price {
        color: #4f46e5;
        font-size: 30px;
        font-weight: 800;
        margin: 22px 0 10px;
    }

    .detail-stock {
        font-size: 14px;
        margin-bottom: 20px;
    }

    .stock-good {
        color: #15803d;
        font-weight: 700;
    }

    .stock-low {
        color: #b45309;
        font-weight: 700;
    }

    .stock-empty {
        color: #b91c1c;
        font-weight: 700;
    }

    .detail-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .detail-actions .btn {
        display: inline-block;
        padding: 12px 22px;
        border-radius: 9px;
        text-align: center;
        text-decoration: none;
        font-weight: 600;
    }

    .buy-btn {
        background: #4f46e5;
        color: #fff;
    }

    .buy-btn:hover {
        background: #4338ca;
        color: #fff;
    }

    .back-btn {
        background: #f3f4f6;
        color: #222;
    }

    .reviews-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 24px;
    }

    .reviews-heading {
        margin: 0 0 6px;
        font-size: 24px;
    }

    .reviews-subtitle {
        color: #666;
        margin: 0 0 20px;
        font-size: 14px;
    }

    .review-form {
        padding: 20px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        margin-bottom: 24px;
    }

    .review-form label {
        display: block;
        margin: 10px 0 6px;
        font-size: 14px;
        font-weight: 600;
    }

    .review-form select,
    .review-form textarea {
        min-width: 0;
        width: 100%;
        padding: 12px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #fff;
    }

    .review-form textarea {
        min-height: 120px;
        resize: vertical;
    }

    .review-form button,
    .delete-review-btn {
        padding: 10px 16px;
        border: 0;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .review-form button {
        margin-top: 14px;
        background: #4f46e5;
        color: #fff;
    }

    .review-item {
        padding: 20px 0;
        border-top: 1px solid #e5e7eb;
    }

    .review-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .review-author {
        font-weight: 700;
        color: #171717;
    }

    .review-rating {
        color: #b45309;
        font-weight: 700;
    }

    .review-comment {
        margin: 12px 0;
        color: #444;
        line-height: 1.7;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .review-date {
        color: #888;
        font-size: 12px;
    }

    .delete-review-btn {
        margin-top: 10px;
        background: #fee2e2;
        color: #991b1b;
    }

    .no-reviews {
        padding: 24px 10px;
        text-align: center;
        color: #666;
        background: #f9fafb;
        border-radius: 12px;
    }

    @media (max-width: 750px) {
        .product-detail-page {
            padding: 0 2px;
        }

        .product-detail-card {
            grid-template-columns: 1fr;
            padding: clamp(14px, 4vw, 22px);
            gap: clamp(16px, 4vw, 24px);
        }

        .detail-image {
            min-height: 240px;
        }

        .detail-info h1 {
            font-size: 25px;
        }

        .detail-price {
            font-size: 26px;
        }

        .reviews-card {
            padding: 16px;
        }

        .detail-actions .btn {
            flex: 1 1 100%;
        }
    }

    @media (max-width: 380px) {
        .detail-image {
            min-height: 190px;
            padding: 12px;
        }

        .reviews-card {
            padding: 14px;
        }
    }
</style>

<div class="product-detail-page">

    @if($sellerPreview)
        <div class="seller-preview-notice">
            Seller preview — only you can view this page. {{ $product->is_active ? '' : 'This product is inactive and hidden from the shop.' }}
        </div>
    @endif

    {{-- PRODUCT INFORMATION --}}
    <section class="product-detail-card">

        <div class="detail-image">
            @if ($product->image_path)
                <img
                    src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($product->image_path) }}"
                    alt="{{ $product->name }}"
                >
            @else
                <div class="detail-no-image">
                    <p>No product image available</p>
                </div>
            @endif
        </div>

        <div class="detail-info">
            <p class="eyebrow">PRODUCT DETAILS</p>

            <h1>{{ $product->name }}</h1>

            <div class="detail-meta">
                <p>
                    <strong>Model:</strong>
                    {{ $product->model ?: 'N/A' }}
                </p>

                <p>
                    <strong>Specifications:</strong><br>
                    {{ $product->specs ?: 'N/A' }}
                </p>

                <p>
                    <strong>Seller:</strong>
                    {{ $product->seller?->name ?? 'Seller' }}
                </p>
            </div>

            @if ($product->description)
                <p class="detail-description">
                    {{ $product->description }}
                </p>
            @endif

            <div class="detail-price">
                ₱{{ number_format($product->price, 2) }}
            </div>

            <p class="detail-stock">
                <strong>Available stock:</strong>

                @if ($product->stock <= 0)
                    <span class="stock-empty">Out of stock</span>
                @elseif ($product->stock <= 5)
                    <span class="stock-low">
                        {{ $product->stock }} left
                    </span>
                @else
                    <span class="stock-good">
                        {{ $product->stock }} available
                    </span>
                @endif
            </p>

            <div class="detail-actions">
                @if($sellerPreview)
                    <a class="btn buy-btn" href="{{ route('seller.products.edit', $product) }}">Edit Product</a>
                    <a href="{{ route('seller.products.index') }}" class="btn back-btn">Back to My Products</a>
                @else
                @auth
                    @if (auth()->user()->role === 'buyer' && $product->stock > 0)
                        <a
                            class="btn buy-btn"
                            href="{{ route('checkout.create', $product) }}"
                        >
                            Buy Now
                        </a>
                    @elseif (auth()->user()->role === 'buyer')
                        <span class="btn" style="background:#e5e7eb;color:#777;cursor:not-allowed">
                            Out of Stock
                        </span>
                    @endif
                @else
                    <a
                        class="btn buy-btn"
                        href="{{ route('login') }}"
                    >
                        Login to Buy
                    </a>
                @endauth

                <a href="{{ route('home') }}" class="btn back-btn">
                    Back to Products
                </a>
                @endif
            </div>
        </div>

    </section>

    {{-- RATINGS AND COMMENTS --}}
    <section class="reviews-card">

        <h2 class="reviews-heading">Ratings and Comments</h2>

        <p class="reviews-subtitle">
            Read customer feedback or share your experience with this product.
        </p>

        @auth
            @if (auth()->user()->role === 'buyer')
                <form
                    class="review-form"
                    method="POST"
                    action="{{ route('products.comments.store', $product) }}"
                >
                    @csrf

                    <label for="rating">Your Rating</label>

                    <select id="rating" name="rating" required>
                        <option value="">Choose a rating</option>

                        @for ($i = 5; $i >= 1; $i--)
                            <option
                                value="{{ $i }}"
                                @selected((string) old('rating') === (string) $i)
                            >
                                {{ $i }} Star{{ $i === 1 ? '' : 's' }}
                            </option>
                        @endfor
                    </select>

                    @error('rating')
                        <p class="error">{{ $message }}</p>
                    @enderror

                    <label for="comment">Your Comment</label>

                    <textarea
                        id="comment"
                        name="comment"
                        minlength="2"
                        maxlength="2000"
                        required
                        placeholder="Share your experience with this product..."
                    >{{ old('comment') }}</textarea>

                    @error('comment')
                        <p class="error">{{ $message }}</p>
                    @enderror

                    <button type="submit">
                        Post / Update Review
                    </button>
                </form>
            @endif
        @else
            <p>
                <a href="{{ route('login') }}">Login</a>
                to rate and comment on this product.
            </p>
        @endauth

        <div class="reviews-list">
            @forelse ($product->comments as $comment)
                <article class="review-item">

                    <div class="review-top">
                        <span class="review-author">
                            {{ $comment->user?->name ?? 'User' }}
                        </span>

                        <span class="review-rating">
                            {{ $comment->rating }}/5 ★
                        </span>
                    </div>

                    <p class="review-comment">{{ $comment->comment }}</p>

                    <small class="review-date">
                        {{ $comment->created_at?->format('M d, Y h:i A') }}
                    </small>

                    @auth
                        @if (
                            (int) $comment->user_id === (int) auth()->id()
                            || auth()->user()->role === 'admin'
                        )
                            <form
                                method="POST"
                                action="{{ route('comments.destroy', $comment) }}"
                                onsubmit="return confirm('Delete this comment?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="delete-review-btn"
                                >
                                    Delete Comment
                                </button>
                            </form>
                        @endif
                    @endauth

                </article>
            @empty
                <div class="no-reviews">
                    <p>Wala pang reviews para sa product na ito.</p>
                </div>
            @endforelse
        </div>

    </section>

</div>

<style>
    .seller-preview-notice { margin-bottom: 16px; padding: 12px 15px; border: 1px solid #c7d2fe; border-radius: 10px; background: #eef2ff; color: #3730a3; font-size: 13px; font-weight: 600; }
</style>
@endsection
