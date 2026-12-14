
@extends('layouts.app-shop')

@section('title', 'Seller Payment Verification')

@section('content')

<style>
    .payment-wrapper {
        max-width: 1350px;
        margin: 30px auto;
        padding: 0 15px;
    }

    .payment-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .05);
    }

    .payment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 12px;
    }

    .payment-header h1 {
        margin: 0 0 8px;
        color: #222;
        font-size: 27px;
    }

    .payment-header p {
        margin: 0;
        color: #777;
        font-size: 14px;
        line-height: 1.7;
    }

    .pending-count {
        padding: 11px 15px;
        border-radius: 9px;
        background: #fff3cd;
        color: #856404;
        font-size: 13px;
        font-weight: 700;
    }

    .payment-notice {
        margin: 22px 0;
        padding: 16px;
        border: 1px solid #ffe2a3;
        border-radius: 9px;
        background: #fff8e6;
        color: #795b16;
        font-size: 14px;
        line-height: 1.7;
    }

    .payment-alert {
        margin: 18px 0;
        padding: 13px 16px;
        border-radius: 8px;
        font-size: 14px;
        line-height: 1.6;
    }

    .payment-alert-success {
        background: #eaf7ee;
        border: 1px solid #c7e8d0;
        color: #246b3b;
    }

    .payment-alert-danger {
        background: #fff0f0;
        border: 1px solid #f1b8b8;
        color: #b42318;
    }

    .payment-alert ul {
        margin-bottom: 0;
    }

    .payment-table-wrapper {
        overflow-x: auto;
        border: 1px solid #eee;
        border-radius: 10px;
    }

    .payment-table {
        width: 100%;
        min-width: 1100px;
        border-collapse: collapse;
        text-align: left;
    }

    .payment-table thead {
        background: #f7f9fb;
    }

    .payment-table th {
        padding: 15px;
        color: #555;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 16px 15px;
        border-top: 1px solid #eee;
        color: #444;
        font-size: 13px;
        vertical-align: top;
    }

    .payment-table tbody tr:hover {
        background: #fafcfb;
    }

    .payment-order {
        color: #198754;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .payment-buyer {
        font-weight: 600;
        color: #222;
    }

    .payment-amount {
        color: #198754;
        font-weight: 700;
        white-space: nowrap;
    }

    .payment-reference {
        overflow-wrap: anywhere;
        max-width: 180px;
    }

    .payment-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .badge-pending {
        background: #fff3cd;
        color: #856404;
    }

    .badge-paid {
        background: #d1e7dd;
        color: #0f5132;
    }

    .badge-rejected {
        background: #f8d7da;
        color: #842029;
    }

    .badge-default {
        background: #e9ecef;
        color: #495057;
    }

    .verify-form {
        min-width: 205px;
        margin-bottom: 12px;
        padding: 12px;
        border: 1px solid #eee;
        border-radius: 9px;
        background: #fff;
    }

    .verify-form:last-child {
        margin-bottom: 0;
    }

    .verify-form label {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 700;
        color: #444;
    }

    .verify-form input[type="text"] {
        box-sizing: border-box;
        width: 100%;
        padding: 10px;
        margin-bottom: 9px;
        border: 1px solid #d8dce2;
        border-radius: 7px;
        font-size: 13px;
    }

    .verify-form input:focus {
        outline: none;
        border-color: #198754;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, .1);
    }

    .verify-btn {
        display: block;
        width: 100%;
        padding: 10px 12px;
        border: none;
        border-radius: 7px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .verify-btn-paid {
        background: #198754;
    }

    .verify-btn-paid:hover {
        background: #146c43;
    }

    .verify-btn-reject {
        background: #dc3545;
    }

    .verify-btn-reject:hover {
        background: #bb2d3b;
    }

    .verify-empty {
        padding: 40px 20px !important;
        text-align: center;
        color: #777 !important;
    }

    .verify-empty strong {
        display: block;
        margin-bottom: 7px;
        color: #333;
        font-size: 16px;
    }

    .payment-footer {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
        color: #777;
        font-size: 13px;
    }

    .payment-pagination {
        margin-top: 18px;
    }

    @media (max-width: 600px) {
        .payment-wrapper {
            margin: 15px auto;
            padding: 0 10px;
        }

        .payment-card {
            padding: 16px 12px;
        }

        .payment-header h1 {
            font-size: 23px;
        }
    }
</style>

<div class="payment-wrapper">
    <div class="payment-card">

        {{-- HEADER --}}
        <div class="payment-header">
            <div>
                <h1>Payment Verification</h1>
                <p>
                    Suriin ang bayad sa mga order na may produkto mo bago aprubahan o tanggihan.
                </p>
            </div>

            <div class="pending-count">
                Pending Payments:
                {{ $payments->where('status', 'pending')->count() }}
            </div>
        </div>

        {{-- IMPORTANT NOTICE --}}
        <div class="payment-notice">
            <strong>Mahalaga:</strong>
            Manu-manong i-check ang transaction sa opisyal na GCash
            o bank account bago pindutin ang <strong>Mark as Paid</strong>.
            Ang reference number o screenshot lamang ay hindi sapat
            na patunay na matagumpay ang bayad.
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="payment-alert payment-alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="payment-alert payment-alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="payment-alert payment-alert-danger">
                <strong>May kailangang ayusin:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PAYMENTS TABLE --}}
        <div class="payment-table-wrapper">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Buyer</th>
                        <th>Payment Method</th>
                        <th>Amount</th>
                        <th>Reference Number</th>
                        <th>Payment Status</th>
                        <th>Verification Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($payments as $payment)

                        @php
                            $status = strtolower($payment->status ?? 'unknown');

                            $badgeClass = match ($status) {
                                'pending' => 'badge-pending',
                                'paid', 'completed', 'verified' => 'badge-paid',
                                'rejected', 'failed', 'cancelled' => 'badge-rejected',
                                default => 'badge-default',
                            };
                        @endphp

                        <tr>
                            {{-- ORDER --}}
                            <td>
                                <span class="payment-order">
                                    {{ $payment->order?->order_number ?? 'N/A' }}
                                </span>
                            </td>

                            {{-- BUYER --}}
                            <td>
                                <span class="payment-buyer">
                                    {{ $payment->order?->buyer?->name ?? 'Unknown Buyer' }}
                                </span>
                                <br>
                                <small style="color:#888;">
                                    {{ $payment->order?->buyer?->email ?? '' }}
                                </small>
                            </td>

                            {{-- METHOD --}}
                            <td>
                                {{ strtoupper(str_replace(
                                    '_',
                                    ' ',
                                    $payment->method ?? 'N/A'
                                )) }}
                            </td>

                            {{-- AMOUNT --}}
                            <td>
                                <span class="payment-amount">
                                    ₱{{ number_format($payment->amount, 2) }}
                                </span>
                            </td>

                            {{-- REFERENCE --}}
                            <td>
                                <div class="payment-reference">
                                    {{ $payment->reference_number ?: '—' }}
                                </div>

                                @if ($payment->order?->payment_proof)
                                    <div style="margin-top:8px;">
                                        <a
                                            href="{{ route('files.show', ['path' => $payment->order->payment_proof]) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            style="color:#198754;font-weight:600;"
                                        >
                                            View Receipt
                                        </a>
                                    </div>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="payment-badge {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', ucfirst($status)) }}
                                </span>
                            </td>

                            {{-- ACTIONS --}}
                            <td>
                                @if ($status === 'pending')

                                    {{-- APPROVE PAYMENT --}}
                                    <form
                                        class="verify-form"
                                        method="POST"
                                        action="{{ route('seller.payments.verify', $payment) }}"
                                        onsubmit="return confirm('Na-verify mo na ba sa official payment account ang transaksyon? Mark as Paid?');"
                                    >
                                        @csrf

                                        <input
                                            type="hidden"
                                            name="decision"
                                            value="paid"
                                        >

                                        <label for="paid-notes-{{ $payment->id }}">
                                            Verification Notes
                                        </label>

                                        <input
                                            type="text"
                                            id="paid-notes-{{ $payment->id }}"
                                            name="notes"
                                            maxlength="1000"
                                            placeholder="Optional verification note"
                                        >

                                        <button
                                            type="submit"
                                            class="verify-btn verify-btn-paid"
                                        >
                                            Mark as Paid
                                        </button>
                                    </form>

                                    {{-- REJECT PAYMENT --}}
                                    <form
                                        class="verify-form"
                                        method="POST"
                                        action="{{ route('seller.payments.verify', $payment) }}"
                                        onsubmit="return confirm('Sigurado ka bang tatanggihan ang payment na ito?');"
                                    >
                                        @csrf

                                        <input
                                            type="hidden"
                                            name="decision"
                                            value="rejected"
                                        >

                                        <label for="reject-notes-{{ $payment->id }}">
                                            Rejection Reason
                                        </label>

                                        <input
                                            type="text"
                                            id="reject-notes-{{ $payment->id }}"
                                            name="notes"
                                            maxlength="1000"
                                            placeholder="Enter reason for rejection"
                                            required
                                        >

                                        <button
                                            type="submit"
                                            class="verify-btn verify-btn-reject"
                                        >
                                            Reject Payment
                                        </button>
                                    </form>

                                @else

                                    <span style="color:#888;">
                                        No action required
                                    </span>

                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="verify-empty">
                                <strong>Walang payments.</strong>
                                Wala pang payment records na maipapakita.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FOOTER --}}
        <div class="payment-footer">
            <span>
                Showing {{ $payments->count() }}
                of {{ $payments->total() }} payments
            </span>
        </div>

        {{-- PAGINATION --}}
        <div class="payment-pagination">
            {{ $payments->withQueryString()->links() }}
        </div>

    </div>
</div>

@endsection
