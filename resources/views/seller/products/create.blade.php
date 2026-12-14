
@extends('layouts.app-shop')

@section('title', 'Add Product')

@section('content')
@php($isEditing = isset($product))
<div class="container py-4">
    <div class="add-product-panel">

        <div class="add-product-header">
            <p class="eyebrow">SELLER CENTER</p>
            <h1>{{ $isEditing ? 'Edit Product' : 'Add New Product' }}</h1>
            <p>{{ $isEditing ? 'I-update ang detalye ng produktong ito. Mananatili ang kasalukuyang larawan kung walang bagong ia-upload.' : 'Puwedeng magkapareho ang pangalan at model kung magkaiba ang specs o presyo. Hindi papayagan ang eksaktong duplicate.' }}</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Pakisuri ang mga sumusunod:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ $isEditing ? route('seller.products.update', $product) : route('seller.products.store') }}"
            enctype="multipart/form-data"
        >
            @csrf
            @if($isEditing)
                @method('PUT')
            @endif

            <div class="form-section">
                <h2>Product Information</h2>
                <p class="section-description">
                    Ilagay ang pangunahing detalye ng iyong produkto.
                </p>

                <div class="form-group">
                    <label for="name">Product Name <span class="required">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $product->name ?? '') }}"
                        maxlength="150"
                        placeholder="Enter product name"
                        class="@error('name') is-invalid @enderror"
                        required
                    >
                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="model">Model</label>
                        <input
                            type="text"
                            id="model"
                            name="model"
                            value="{{ old('model', $product->model ?? '') }}"
                            maxlength="150"
                            placeholder="Product model"
                        >
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <input
                            type="text"
                            id="category"
                            name="category"
                            value="{{ old('category', $product->category ?? '') }}"
                            maxlength="100"
                            placeholder="e.g. Electronics"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="specs">Specifications</label>
                    <textarea
                        id="specs"
                        name="specs"
                        rows="3"
                        placeholder="Brand, size, color, technical specifications..."
                    >{{ old('specs', $product->specs ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="description">Product Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe your product..."
                    >{{ old('description', $product->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="form-section">
                <h2>Pricing and Inventory</h2>
                <p class="section-description">
                    Itakda ang presyo at dami ng available na stock.
                </p>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="price">
                            Price (PHP) <span class="required">*</span>
                        </label>
                        <div class="price-input">
                            <span>₱</span>
                            <input
                                type="number"
                                id="price"
                                name="price"
                                min="0.01"
                                step="0.01"
                                value="{{ old('price', $product->price ?? '') }}"
                                placeholder="0.00"
                                required
                            >
                        </div>
                        @error('price')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="stock">
                            Stock Quantity <span class="required">*</span>
                        </label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            min="0"
                            step="1"
                            value="{{ old('stock', $product->stock ?? 1) }}"
                            placeholder="Available quantity"
                            required
                        >
                        @error('stock')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2>Product Image</h2>
                <p class="section-description">
                    Mag-upload ng malinaw na larawan ng iyong produkto. Maximum file size: 2MB.
                </p>

                <div class="image-upload-box">
                    @if($isEditing && $product->image_path)
                        <div class="current-product-image">
                            <p>Kasalukuyang larawan</p>
                            <img src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl($product->image_path) }}" alt="{{ $product->name }}">
                        </div>
                    @endif
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp,image/gif"
                    >

                    <label for="image" class="upload-label">
                        <span class="upload-icon">＋</span>
                    <strong>{{ $isEditing ? 'Choose a replacement image (optional)' : 'Choose Product Image' }}</strong>
                        <span>JPG, PNG, WEBP o GIF · Maximum 2MB</span>
                    </label>

                    <div id="image-preview-container" hidden>
                        <img id="image-preview" src="" alt="Product image preview">
                        <button type="button" id="remove-image" class="remove-image-btn">
                            Remove Image
                        </button>
                    </div>
                </div>

                @error('image')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="save-product-btn">
                    {{ $isEditing ? 'Save Changes' : 'Save Product' }}
                </button>

                <a href="{{ route('seller.products.index') }}" class="cancel-product-btn">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .add-product-panel {
        width: 100%;
        max-width: 850px;
        margin: 12px auto;
        padding: 32px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, .05);
        box-sizing: border-box;
    }

    .add-product-header {
        margin-bottom: 30px;
    }

    .add-product-header .eyebrow {
        margin: 0 0 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .add-product-header h1 {
        margin: 0 0 10px;
        color: #111827;
        font-size: 29px;
        font-weight: 700;
    }

    .add-product-header > p:last-child {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.7;
    }

    .form-section {
        margin-bottom: 28px;
        padding-bottom: 26px;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-section h2 {
        margin: 0 0 6px;
        color: #111827;
        font-size: 18px;
        font-weight: 700;
    }

    .section-description {
        margin: 0 0 22px;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.6;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        min-width: 0;
        margin-bottom: 20px;
    }

    .form-section > .form-group:last-child,
    .form-grid .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #374151;
        font-size: 14px;
        font-weight: 600;
    }

    .required {
        color: #dc2626;
    }

    .form-group input,
    .form-group textarea,
    .price-input input {
        width: 100%;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #fff;
        color: #111827;
        font: inherit;
        font-size: 14px;
        box-sizing: border-box;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .price-input input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .form-group textarea {
        resize: vertical;
        line-height: 1.6;
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #9ca3af;
    }

    .field-error {
        display: block;
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .form-group input.is-invalid,
    .form-group textarea.is-invalid {
        border-color: #dc2626;
    }

    .price-input {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-left: 12px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
    }

    .price-input > span {
        color: #64748b;
        font-weight: 700;
    }

    .price-input input {
        border: none;
        box-shadow: none !important;
    }

    .image-upload-box {
        padding: 22px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        text-align: center;
    }

    .current-product-image { margin-bottom: 16px; }
    .current-product-image p { margin: 0 0 8px; color: #475569; font-size: 13px; font-weight: 600; }
    .current-product-image img { display: block; max-width: 100%; max-height: 180px; margin: 0 auto; object-fit: contain; border-radius: 8px; }

    .image-upload-box input[type="file"] {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip-path: inset(50%);
    }

    .upload-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 9px;
        cursor: pointer;
    }

    .upload-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #e5e7eb;
        color: #374151;
        font-size: 28px;
    }

    .upload-label strong {
        color: #111827;
        font-size: 14px;
    }

    .upload-label > span:last-child {
        color: #6b7280;
        font-size: 12px;
    }

    #image-preview-container {
        margin-top: 18px;
    }

    #image-preview-container[hidden] {
        display: none;
    }

    #image-preview {
        display: block;
        width: auto;
        max-width: 100%;
        max-height: 240px;
        margin: 0 auto 14px;
        object-fit: contain;
        border-radius: 8px;
    }

    .remove-image-btn {
        padding: 8px 14px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fff;
        color: #b91c1c;
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 8px;
    }

    .save-product-btn,
    .cancel-product-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 45px;
        padding: 12px 22px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
    }

    .save-product-btn {
        background: #111827;
        color: #fff;
    }

    .save-product-btn:hover {
        background: #374151;
    }

    .cancel-product-btn {
        border-color: #d1d5db;
        background: #fff;
        color: #374151;
    }

    .cancel-product-btn:hover {
        background: #f3f4f6;
    }

    @media (max-width: 600px) {
        .add-product-panel {
            padding: 22px 17px;
        }

        .add-product-header h1 {
            font-size: 25px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-actions {
            flex-direction: column;
        }

        .save-product-btn,
        .cancel-product-btn {
            width: 100%;
        }

        .image-upload-box {
            padding: 18px 10px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image');
        const previewContainer = document.getElementById('image-preview-container');
        const preview = document.getElementById('image-preview');
        const removeButton = document.getElementById('remove-image');

        let previewUrl = null;

        imageInput.addEventListener('change', function () {
            const file = this.files[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (!file) {
                previewContainer.hidden = true;
                preview.removeAttribute('src');
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Pumili ng valid na image file.');
                this.value = '';
                previewContainer.hidden = true;
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ang image ay dapat hindi lalampas sa 2MB.');
                this.value = '';
                previewContainer.hidden = true;
                return;
            }

            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
            previewContainer.hidden = false;
        });

        removeButton.addEventListener('click', function () {
            imageInput.value = '';

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            preview.removeAttribute('src');
            previewContainer.hidden = true;
        });
    });
</script>
@endsection
