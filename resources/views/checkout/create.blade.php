
@extends('layouts.app-shop')

@section('title', 'Checkout')

@section('content')
<style>
    .checkout-wrapper {
        max-width: 850px;
        margin: 35px auto;
        padding: 0 15px;
    }

    .checkout-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        border: 1px solid #eaeaea;
    }

    .checkout-header {
        margin-bottom: 25px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eeeeee;
    }

    .checkout-header h1 {
        font-size: 28px;
        margin: 0 0 8px;
        color: #222;
    }

    .checkout-header p {
        margin: 0;
        color: #777;
        font-size: 14px;
    }

    .checkout-product {
        background: #f8f9fb;
        border: 1px solid #eeeeee;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .checkout-product h2 {
        margin: 0 0 10px;
        font-size: 21px;
        color: #222;
    }

    .checkout-price {
        color: #198754;
        font-size: 22px;
        font-weight: bold;
        margin: 0 0 8px;
    }

    .checkout-stock {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    .checkout-form label {
        display: block;
        margin: 18px 0 8px;
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    .checkout-form input,
    .checkout-form textarea,
    .checkout-form select {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #d8dce2;
        border-radius: 8px;
        background: #fff;
        font-size: 15px;
        color: #333;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .checkout-form input:focus,
    .checkout-form textarea:focus,
    .checkout-form select:focus {
        border-color: #198754;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
    }

    .checkout-form textarea {
        min-height: 100px;
        resize: vertical;
    }

    .checkout-form input[type="number"] {
        max-width: 180px;
    }

    .checkout-section-title {
        font-size: 18px;
        margin: 28px 0 5px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eeeeee;
        color: #222;
    }

    .checkout-note {
        margin-top: 20px;
        padding: 14px 16px;
        background: #fff8e6;
        border: 1px solid #ffe3a3;
        border-radius: 8px;
        color: #795b16;
        font-size: 13px;
        line-height: 1.7;
    }

    .checkout-error {
        padding: 12px 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        background: #fff0f0;
        border: 1px solid #f1b8b8;
        color: #b42318;
        font-size: 14px;
    }

    .checkout-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-top: 25px;
    }

    .checkout-submit {
        flex: 1;
        display: inline-block;
        padding: 14px 20px;
        border: none;
        border-radius: 8px;
        background: #198754;
        color: white;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        text-align: center;
        transition: background 0.2s;
    }

    .checkout-submit:hover {
        background: #146c43;
    }

    .checkout-cancel {
        display: inline-block;
        padding: 13px 20px;
        border: 1px solid #d8dce2;
        border-radius: 8px;
        text-decoration: none;
        color: #444;
        font-size: 14px;
        text-align: center;
    }

    .checkout-cancel:hover {
        background: #f5f5f5;
    }

    .checkout-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px dashed #ddd;
        font-size: 16px;
        font-weight: bold;
    }

    .checkout-total span:last-child {
        color: #198754;
        font-size: 22px;
    }

    @media (max-width: 600px) {
        .checkout-wrapper {
            margin: 15px auto;
            padding: 0 10px;
        }

        .checkout-card {
            padding: 20px 16px;
        }

        .checkout-header h1 {
            font-size: 24px;
        }

        .checkout-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .checkout-submit,
        .checkout-cancel {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="checkout-wrapper">
    <div class="checkout-card">

        <div class="checkout-header">
            <h1>Checkout</h1>
            <p>Review your product and complete your order.</p>
        </div>

        @if ($errors->any())
            <div class="checkout-error">
                <strong>Please check the following:</strong>
                <ul style="margin: 8px 0 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="checkout-product">
            <h2>{{ $product->name }}</h2>

            <p class="checkout-price">
                ₱{{ number_format($product->price, 2) }}
            </p>

            <p class="checkout-stock">
                Available stock: {{ $product->stock }} units
            </p>

            <div class="checkout-total">
                <span>Price per item</span>
                <span>₱{{ number_format($product->price, 2) }}</span>
            </div>
        </div>

        <form
            class="checkout-form"
            method="POST"
            action="{{ route('checkout.store', $product) }}"
        >
            @csrf

            <h3 class="checkout-section-title">Order Details</h3>

            <label for="quantity">Quantity</label>
            <input
                type="number"
                id="quantity"
                name="quantity"
                min="1"
                max="{{ min(20, $product->stock) }}"
                value="{{ old('quantity', 1) }}"
                required
                {{ $product->stock < 1 ? 'disabled' : '' }}
            >

            <div class="checkout-total">
                <span>Subtotal</span>
                <span id="checkout-subtotal">
                    ₱{{ number_format($product->price * (int) old('quantity', 1), 2) }}
                </span>
            </div>

            <h3 class="checkout-section-title">Shipping Information</h3>

            <label for="shipping_address">Complete Shipping Address</label>
            <textarea
                id="shipping_address"
                name="shipping_address"
                placeholder="House number, street, barangay, city, province, and postal code"
                maxlength="2000"
                required
            >{{ old('shipping_address', auth()->user()->address) }}</textarea>

            <h3 class="checkout-section-title">Payment Information</h3>

            <label for="payment_method">Select Payment Method</label>
            <select id="payment_method" name="payment_method" required>
                <option
                    value="cod"
                    {{ old('payment_method', 'cod') === 'cod' ? 'selected' : '' }}
                >
                    Cash on Delivery (COD)
                </option>

                <option
                    value="gcash"
                    {{ old('payment_method') === 'gcash' ? 'selected' : '' }}
                >
                    GCash (Manual Transfer)
                </option>

                <option
                    value="bank_transfer"
                    {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}
                >
                    Bank Transfer (Manual Verification)
                </option>
            </select>

            <div class="checkout-note" id="payment-note">
                <strong>Payment Reminder</strong><br>
                Cash on Delivery: Pay when your order arrives.
                For GCash or bank transfer, follow the seller's official
                payment instructions. If proof of payment is required,
                submit it using the website's designated upload feature.
                Payments are not automatically deducted by this form.
            </div>

            <label for="buyer_note">Note for Seller (Optional)</label>
            <textarea
                id="buyer_note"
                name="buyer_note"
                placeholder="Add delivery instructions or other requests..."
                maxlength="1000"
            >{{ old('buyer_note') }}</textarea>

            <div class="checkout-actions">
                <button
                    type="submit"
                    class="checkout-submit"
                    {{ $product->stock < 1 ? 'disabled' : '' }}
                >
                    Place Order
                </button>

                <a
                    class="checkout-cancel"
                    href="{{ route('products.show', $product) }}"
                >
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const quantityInput = document.getElementById('quantity');
        const subtotalDisplay = document.getElementById('checkout-subtotal');
        const paymentSelect = document.getElementById('payment_method');
        const paymentNote = document.getElementById('payment-note');

        const price = Number(@json((float) $product->price));
        const maxStock = Number(@json(min(20, $product->stock)));

        function updateSubtotal() {
            let quantity = Number(quantityInput.value) || 1;

            quantity = Math.max(1, Math.min(quantity, maxStock || 1));

            subtotalDisplay.textContent = (price * quantity).toLocaleString(
                'en-PH',
                {
                    style: 'currency',
                    currency: 'PHP'
                }
            );
        }

        function updatePaymentNote() {
            const method = paymentSelect.value;

            if (method === 'cod') {
                paymentNote.innerHTML =
                    '<strong>Cash on Delivery</strong><br>' +
                    'Pay for your order when it arrives.';
            } else if (method === 'gcash') {
                paymentNote.innerHTML =
                    '<strong>GCash Payment</strong><br>' +
                    'Use the seller’s official GCash payment instructions. ' +
                    'Do not transfer money until you have verified the recipient. ' +
                    'Submit proof of payment if the website or seller requires it.';
            } else {
                paymentNote.innerHTML =
                    '<strong>Bank Transfer</strong><br>' +
                    'Follow the seller’s verified bank payment instructions. ' +
                    'Keep your transaction receipt and submit proof if required.';
            }
        }

        quantityInput.addEventListener('input', updateSubtotal);
        paymentSelect.addEventListener('change', updatePaymentNote);

        updateSubtotal();
        updatePaymentNote();
    });
</script>
@endsection
