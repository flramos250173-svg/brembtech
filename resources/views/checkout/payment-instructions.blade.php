
@extends('layouts.app-shop')

@section('title', 'Payment / Order Details')

@section('content')

<style>
    .order-wrapper {
        max-width: 900px;
        margin: 35px auto;
        padding: 0 15px;
    }

    .order-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 15px;
        padding-bottom: 22px;
        border-bottom: 1px solid #eee;
    }

    .order-header h1 {
        margin: 0 0 8px;
        font-size: 27px;
        color: #222;
        overflow-wrap: anywhere;
    }

    .order-header p {
        margin: 0;
        color: #777;
        font-size: 14px;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 13px;
        border-radius: 30px;
        background: #e8f5e9;
        color: #237342;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .section-title {
        margin: 28px 0 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        font-size: 19px;
        color: #222;
    }

    .order-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-top: 22px;
    }

    .info-box {
        padding: 17px;
        background: #f8f9fb;
        border: 1px solid #eee;
        border-radius: 10px;
        min-width: 0;
    }

    .info-label {
        display: block;
        margin-bottom: 8px;
        color: #777;
        font-size: 12px;
        text-transform: uppercase;
        font-weight: 600;
    }

    .info-value {
        color: #222;
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .order-total-box {
        margin-top: 18px;
        padding: 20px;
        background: #f0faf4;
        border: 1px solid #d4edda;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .order-total-box strong {
        color: #247744;
        font-size: 23px;
    }

    .order-items {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 16px;
        border: 1px solid #eee;
        border-radius: 10px;
    }

    .item-name {
        font-weight: 600;
        color: #333;
        overflow-wrap: anywhere;
    }

    .item-quantity {
        display: block;
        margin-top: 5px;
        color: #777;
        font-size: 13px;
    }

    .item-price {
        font-weight: bold;
        color: #198754;
        white-space: nowrap;
    }

    .payment-panel {
        margin-top: 25px;
        padding: 22px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
    }

    .payment-panel h3 {
        margin: 0 0 12px;
        font-size: 19px;
        color: #222;
    }

    .payment-description {
        color: #555;
        font-size: 14px;
        line-height: 1.8;
    }

    .payment-form label {
        display: block;
        margin: 18px 0 8px;
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    .payment-form input {
        display: block;
        box-sizing: border-box;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d5d9df;
        border-radius: 8px;
        background: #fff;
        font-size: 14px;
    }

    .payment-form input:focus {
        outline: none;
        border-color: #198754;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, .12);
    }

    .payment-form input[type="file"] {
        padding: 10px;
        background: #f8f9fb;
    }

    .payment-help {
        margin-top: 8px;
        color: #777;
        font-size: 12px;
        line-height: 1.6;
    }

    .alert-box {
        margin-top: 18px;
        padding: 14px 16px;
        border-radius: 8px;
        font-size: 14px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .alert-warning {
        background: #fff8e6;
        border: 1px solid #ffe2a3;
        color: #795b16;
    }

    .alert-success {
        background: #eaf7ee;
        border: 1px solid #c7e8d0;
        color: #246b3b;
    }

    .alert-danger {
        background: #fff0f0;
        border: 1px solid #f1b8b8;
        color: #b42318;
    }

    .order-btn {
        display: inline-block;
        padding: 12px 18px;
        border: none;
        border-radius: 8px;
        background: #198754;
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-align: center;
    }

    .order-btn:hover {
        background: #146c43;
        color: #fff;
    }

    .order-btn:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .order-btn-secondary {
        background: #fff;
        color: #333;
        border: 1px solid #ddd;
    }

    .order-btn-secondary:hover {
        background: #f5f5f5;
        color: #222;
    }

    .order-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .receipt-link {
        color: #198754;
        font-weight: 600;
        text-decoration: none;
    }

    .receipt-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 600px) {
        .order-wrapper {
            margin: 15px auto;
            padding: 0 10px;
        }

        .order-card {
            padding: 19px 15px;
        }

        .order-header h1 {
            font-size: 22px;
        }

        .order-info-grid {
            grid-template-columns: 1fr;
        }

        .order-item {
            align-items: flex-start;
        }

        .order-total-box strong {
            font-size: 19px;
        }

        .order-actions {
            flex-direction: column;
        }

        .order-actions .order-btn {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="order-wrapper">
    <div class="order-card">

        {{-- ORDER HEADER --}}
        <div class="order-header">
            <div>
                <h1>Order Details</h1>
                <p>Order Number: {{ $order->order_number }}</p>
            </div>

            <span class="status-badge">
                {{ str_replace('_', ' ', $order->status) }}
            </span>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert-box alert-danger">
                <strong>Please correct the following:</strong>
                <ul style="margin-bottom: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SESSION MESSAGES --}}
        @if (session('success'))
            <div class="alert-box alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert-box alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- ORDER INFORMATION --}}
        <h2 class="section-title">Order Information</h2>

        <div class="order-info-grid">
            <div class="info-box">
                <span class="info-label">Order Status</span>
                <span class="info-value">
                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                </span>
            </div>

            <div class="info-box">
                <span class="info-label">Payment Method</span>
                <span class="info-value">
                    {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}
                </span>
            </div>

            <div class="info-box">
                <span class="info-label">Payment Status</span>
                <span class="info-value">
                    {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                </span>
            </div>

            <div class="info-box">
                <span class="info-label">Shipping Address</span>
                <span class="info-value">
                    {{ $order->shipping_address }}
                </span>
            </div>
        </div>

        @if ($order->buyer_note)
            <div class="alert-box alert-warning">
                <strong>Note for Seller</strong><br>
                {{ $order->buyer_note }}
            </div>
        @endif

        {{-- ORDER ITEMS --}}
        <h2 class="section-title">Order Items</h2>

        <div class="order-items">
            @forelse ($order->items as $item)
                <div class="order-item">
                    <div>
                        <div class="item-name">
                            {{ $item->product_name }}
                        </div>

                        <span class="item-quantity">
                            Quantity: {{ $item->quantity }}
                        </span>
                    </div>

                    <div class="item-price">
                        ₱{{ number_format($item->line_total, 2) }}
                    </div>
                </div>
            @empty
                <p>No order items found.</p>
            @endforelse
        </div>

        <div class="order-total-box">
            <span>Total Amount</span>
            <strong>₱{{ number_format($order->total, 2) }}</strong>
        </div>

        {{-- PAYMENT DETAILS --}}
        <h2 class="section-title">Payment Details</h2>

        <div class="payment-panel">

            @if ($order->payment_method === 'cod')

                <h3>Cash on Delivery</h3>

                <div class="alert-box alert-warning">
                    Bayaran ang courier kapag natanggap mo na ang iyong order.
                </div>

            @elseif ($order->payment_status === 'paid')

                <h3>Payment Confirmed</h3>

                <div class="alert-box alert-success">
                    <strong>Verified na ang iyong payment.</strong><br>
                    Salamat sa iyong pagbabayad.
                </div>

            @else

                <h3>
                    {{ $order->payment_method === 'gcash'
                        ? 'GCash Payment'
                        : 'Bank Transfer Payment' }}
                </h3>

                <p class="payment-description">
                    @if ($order->payment_method === 'gcash')
                        Mag-transfer lamang sa opisyal at beripikadong
                        GCash details ng seller o administrator.
                    @else
                        Mag-transfer lamang sa opisyal at beripikadong
                        bank account details ng seller o administrator.
                    @endif

                    Itago ang iyong transaction receipt bilang patunay
                    ng pagbabayad.
                </p>

                <div class="alert-box alert-warning">
                    <strong>Important Reminder</strong><br>
                    Tiyaking tama ang recipient bago mag-transfer.
                    Ang pag-upload ng receipt ay hindi nangangahulugang
                    verified o paid na agad ang order.
                </div>

                @if ($order->payment_rejection_reason)
                    <div class="alert-box alert-danger">
                        <strong>Payment Proof Rejected</strong><br>
                        {{ $order->payment_rejection_reason }}
                    </div>
                @endif

                {{-- PAYMENT PROOF UPLOAD --}}
                <form
                    class="payment-form"
                    method="POST"
                    enctype="multipart/form-data"
                    action="{{ route('orders.payment-proof', $order) }}"
                >
                    @csrf

                    <label for="payment_reference">
                        Transaction / Reference Number
                    </label>

                    <input
                        type="text"
                        id="payment_reference"
                        name="payment_reference"
                        value="{{ old('payment_reference', $order->payment_reference) }}"
                        placeholder="Enter transaction reference number"
                        maxlength="120"
                        required
                    >

                    <label for="payment_proof">
                        Receipt Screenshot
                    </label>

                    <input
                        type="file"
                        id="payment_proof"
                        name="payment_proof"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        required
                    >

                    <p class="payment-help">
                        Accepted formats: JPG, JPEG, PNG, WebP.
                        Maximum file size: 5 MB.
                    </p>

                    <button
                        type="submit"
                        class="order-btn"
                        style="margin-top: 18px;"
                    >
                        Upload Payment Proof
                    </button>
                </form>

                @if ($order->payment_proof)
                    <div class="alert-box alert-success">
                        <strong>Payment proof uploaded.</strong><br>
                        Your receipt is awaiting verification if it has
                        not yet been reviewed by the administrator.
                        <p style="margin-bottom: 0; margin-top: 10px;">
                            <a
                                class="receipt-link"
                                href="{{ route('files.show', ['path' => $order->payment_proof]) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                View Uploaded Receipt
                            </a>
                        </p>
                    </div>
                @endif

            @endif

        </div>

        {{-- NAVIGATION --}}
        <div class="order-actions">
            <a
                href="{{ route('buyer.orders') }}"
                class="order-btn"
            >
                My Orders
            </a>

            <a
                href="{{ route('home') }}"
                class="order-btn order-btn-secondary"
            >
                Continue Shopping
            </a>
        </div>

    </div>
</div>

@endsection
