
@extends('layouts.app')

@section('title', 'Checkout — BooksVy')

@section('content')
<section class="section checkout-section">
    <div class="container">

        {{-- HEADER --}}
        <div class="checkout-header">
            <span class="section-kicker">ORDER PROCESS</span>
            <h1 class="section-title">Checkout Pesanan</h1>
            <p>Lengkapi informasi penerima sebelum menyelesaikan pesananmu.</p>
        </div>

        {{-- PROGRESS --}}
        <div class="checkout-breadcrumb">
            <span class="breadcrumb-done">Keranjang</span>
            <span class="breadcrumb-arrow">→</span>
            <strong>Checkout</strong>
            <span class="breadcrumb-arrow">→</span>
            <span>Pesanan Selesai</span>
        </div>

        {{-- CHECKOUT FORM --}}
        <form
            action="{{ !empty($buyNow) && $buyNow
                ? route('checkout.buy-now.store', $buyNowBook)
                : route('checkout.store') }}"
            method="POST"
        >
            @csrf

            <div class="checkout-layout">

                {{-- LEFT CONTENT --}}
                <div class="checkout-main">

                    {{-- INFORMASI PENERIMA --}}
                    <div class="card checkout-card">

                        <div class="checkout-card-heading">
                            <div class="checkout-heading-icon">
                                <span>01</span>
                            </div>

                            <div>
                                <h2>Informasi Penerima</h2>
                                <p>Masukkan detail pengiriman pesananmu.</p>
                            </div>
                        </div>

                        <div class="checkout-fields">

                            {{-- NAMA --}}
                            <div class="checkout-field">
                                <label for="recipient_name">
                                    Nama Lengkap Penerima
                                </label>

                                <input
                                    type="text"
                                    id="recipient_name"
                                    name="recipient_name"
                                    value="{{ old('recipient_name', auth()->user()->name) }}"
                                    placeholder="Masukkan nama penerima"
                                    maxlength="255"
                                    required
                                >

                                @error('recipient_name')
                                    <small class="checkout-error">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- TELEPON --}}
                            <div class="checkout-field">
                                <label for="phone">Nomor Telepon</label>

                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="30"
                                    required
                                >

                                @error('phone')
                                    <small class="checkout-error">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- ALAMAT --}}
                            <div class="checkout-field">
                                <label for="shipping_address">
                                    Alamat Pengiriman
                                </label>

                                <textarea
                                    id="shipping_address"
                                    name="shipping_address"
                                    rows="4"
                                    placeholder="Masukkan alamat lengkap, termasuk nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, dan kode pos."
                                    required
                                >{{ old('shipping_address') }}</textarea>

                                @error('shipping_address')
                                    <small class="checkout-error">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div class="card checkout-card">

                        <div class="checkout-card-heading">
                            <div class="checkout-heading-icon">
                                <span>02</span>
                            </div>

                            <div>
                                <h2>Metode Pembayaran</h2>
                                <p>Pilih metode pembayaran yang kamu inginkan.</p>
                            </div>
                        </div>

                        <div class="payment-section-label">
                            <span>TRANSFER BANK</span>
                            <div></div>
                        </div>

                        <div class="payment-options">

                            {{-- BCA --}}
                            <label class="payment-option">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="BCA"
                                    {{ old('payment_method') === 'BCA' ? 'checked' : '' }}
                                    required
                                >

                                <span class="payment-icon payment-bca">BCA</span>

                                <span class="payment-option-info">
                                    <strong>Bank BCA</strong>
                                    <small>Transfer Bank</small>
                                </span>

                                <span class="payment-check">✓</span>
                            </label>

                            {{-- BRI --}}
                            <label class="payment-option">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="BRI"
                                    {{ old('payment_method') === 'BRI' ? 'checked' : '' }}
                                >

                                <span class="payment-icon payment-bri">BRI</span>

                                <span class="payment-option-info">
                                    <strong>Bank BRI</strong>
                                    <small>Transfer Bank</small>
                                </span>

                                <span class="payment-check">✓</span>
                            </label>

                            {{-- BNI --}}
                            <label class="payment-option">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="BNI"
                                    {{ old('payment_method') === 'BNI' ? 'checked' : '' }}
                                >

                                <span class="payment-icon payment-bni">BNI</span>

                                <span class="payment-option-info">
                                    <strong>Bank BNI</strong>
                                    <small>Transfer Bank</small>
                                </span>

                                <span class="payment-check">✓</span>
                            </label>

                            {{-- MANDIRI --}}
                            <label class="payment-option">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="Mandiri"
                                    {{ old('payment_method') === 'Mandiri' ? 'checked' : '' }}
                                >

                                <span class="payment-icon payment-mandiri">MDR</span>

                                <span class="payment-option-info">
                                    <strong>Bank Mandiri</strong>
                                    <small>Transfer Bank</small>
                                </span>

                                <span class="payment-check">✓</span>
                            </label>

                        </div>


                        @error('payment_method')
                            <small class="checkout-error">{{ $message }}</small>
                        @enderror

                        {{-- PAYMENT INFO --}}
                        <div class="checkout-payment-info">
                            <div class="payment-info-icon">i</div>

                            <div>
                                <strong>Informasi Pembayaran</strong>
                                <p>
                                    Pembayaran transfer bank pada website ini bersifat simulasi
                                    dan otomatis ditandai Paid setelah checkout.
                                    Pesanan selanjutnya menunggu persetujuan admin.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- RIGHT CONTENT --}}
                <aside class="card checkout-summary">

                    <div class="checkout-summary-heading">
                        <div>
                            <span class="summary-kicker">YOUR ORDER</span>
                            <h2>Ringkasan Pesanan</h2>
                        </div>

                        <span class="summary-count">
                            {{ $totalQuantity }} Item
                        </span>
                    </div>

                    {{-- BOOK LIST --}}
                    <div class="checkout-items">

                        @foreach ($items as $item)
                            <div class="checkout-item">

                                <div class="checkout-item-cover">
                                    <x-book-cover :book="$item->book" />
                                </div>

                                <div class="checkout-item-info">
                                    <strong>{{ $item->book->title }}</strong>

                                    <span>
                                        {{ $item->quantity }} ×
                                        Rp{{ number_format((float) $item->book->price, 0, ',', '.') }}
                                    </span>
                                </div>

                                <strong class="checkout-item-price">
                                    Rp{{ number_format((float) $item->book->price * $item->quantity, 0, ',', '.') }}
                                </strong>

                            </div>
                        @endforeach

                    </div>

                    <div class="checkout-divider"></div>

                    {{-- TOTAL --}}
                    <div class="checkout-total-row">
                        <span>Total Buku</span>
                        <span>{{ $totalQuantity }} item</span>
                    </div>

                    <div class="checkout-grand-total">
                        <strong>Total Pembayaran</strong>

                        <strong>
                            Rp{{ number_format((float) $totalPrice, 0, ',', '.') }}
                        </strong>
                    </div>

                    {{-- BUTTONS --}}
                    <button
                        type="submit"
                        class="btn btn-primary btn-block checkout-submit"
                    >
                        Buat Pesanan Sekarang
                        <span>→</span>
                    </button>

                    <a
                        href="{{ !empty($buyNow) && $buyNow
                            ? route('books.index')
                            : route('cart.index') }}"
                        class="btn btn-outline btn-block checkout-back"
                    >
                        {{ !empty($buyNow) && $buyNow
                            ? 'Kembali ke Katalog'
                            : 'Kembali ke Keranjang' }}
                    </a>

                    <div class="checkout-security-note">
                        <span>✓</span>
                        <p>
                            Pastikan informasi penerima dan pesanan sudah benar
                            sebelum melanjutkan.
                        </p>
                    </div>

                </aside>

            </div>
        </form>

    </div>
</section>

<style>
/* =========================================
   CHECKOUT PAGE
========================================= */

.checkout-section {
    background: #f7f9fc;
}

.checkout-header {
    margin-bottom: 25px;
}

.checkout-header .section-title {
    margin-top: 8px;
}

.checkout-header p {
    color: var(--ink-500);
    margin-top: 8px;
    font-size: 0.94rem;
}

/* BREADCRUMB */

.checkout-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 11px;
    margin-bottom: 30px;
    font-size: 0.88rem;
    color: #8993a4;
}

.checkout-breadcrumb strong {
    color: var(--navy-900);
}

.breadcrumb-done {
    color: #a47c35;
}

.breadcrumb-arrow {
    color: #bdc4cf;
}

/* MAIN LAYOUT */

.checkout-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(300px, 0.82fr);
    gap: 25px;
    align-items: start;
}

.checkout-main {
    display: grid;
    gap: 22px;
}

.checkout-card {
    padding: 28px;
    border: 1px solid #e9edf3;
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 3px 12px rgba(20, 40, 73, 0.035);
}

/* CARD HEADING */

.checkout-card-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 25px;
}

.checkout-heading-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    background: #f5f0e6;
    color: #a47c35;
    font-weight: 800;
    font-size: 0.86rem;
}

.checkout-card-heading h2 {
    color: var(--navy-900);
    font-size: 1.12rem;
    margin: 0 0 4px;
}

.checkout-card-heading p {
    color: var(--ink-500);
    font-size: 0.82rem;
    margin: 0;
}

/* FORM FIELDS */

.checkout-fields {
    display: grid;
    gap: 21px;
}

.checkout-field label {
    display: block;
    color: var(--navy-900);
    font-size: 0.9rem;
    font-weight: 650;
    margin-bottom: 9px;
}

.checkout-field input,
.checkout-field textarea,
.checkout-field select {
    display: block;
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #dfe5ed !important;
    border-radius: 9px;
    background: #fbfcfe !important;
    color: #142849;
    font-family: inherit;
    font-size: 0.9rem;
    outline: none;
    box-shadow: none !important;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
}

.checkout-field input {
    min-height: 48px;
}

.checkout-field textarea {
    min-height: 125px;
    line-height: 1.6;
    resize: vertical;
}

.checkout-field input::placeholder,
.checkout-field textarea::placeholder {
    color: #a1aab8;
}

.checkout-field input:focus,
.checkout-field textarea:focus,
.checkout-field select:focus {
    border-color: #b58b45 !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(181, 139, 69, 0.11) !important;
}

.checkout-error {
    display: block;
    color: #c0392b;
    font-size: 0.8rem;
    margin-top: 7px;
}

/* PAYMENT SECTION */

.payment-section-label {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 13px;
}

.payment-section-label span {
    color: #8b95a5;
    font-size: 0.72rem;
    font-weight: 750;
    letter-spacing: 1px;
    white-space: nowrap;
}

.payment-section-label div {
    flex: 1;
    height: 1px;
    background: #e9edf2;
}

.payment-cod-label {
    margin-top: 23px;
}

.payment-options {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

/* PAYMENT CARD */

.payment-option {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 78px;
    padding: 14px;
    border: 1px solid #e2e7ee;
    border-radius: 11px;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.2s ease;
}

.payment-option:hover {
    border-color: #c5a46b;
    background: #fdfcf9;
    transform: translateY(-2px);
}

.payment-option:has(input:checked) {
    border: 1.5px solid #b58b45;
    background: #fcfaf5;
    box-shadow: 0 3px 12px rgba(164, 124, 53, 0.07);
}

.payment-option input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
}

.payment-option:has(input:focus-visible) {
    outline: 3px solid rgba(181, 139, 69, 0.2);
}

.payment-icon {
    width: 45px;
    height: 43px;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 8px;
    background: #142849;
    color: #ffffff;
    font-size: 0.76rem;
    font-weight: 850;
    letter-spacing: 0.3px;
}

.payment-bca {
    background: #0759a5;
}

.payment-bri {
    background: #075c9e;
}

.payment-bni {
    background: #e87827;
}

.payment-mandiri {
    background: #0874a5;
}

.payment-option-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex: 1;
    min-width: 0;
}

.payment-option-info strong {
    color: var(--navy-900);
    font-size: 0.88rem;
    line-height: 1.3;
}

.payment-option-info small {
    color: #8993a4;
    font-size: 0.75rem;
}

.payment-check {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 21px;
    height: 21px;
    flex-shrink: 0;
    border: 1px solid #d5dce6;
    border-radius: 50%;
    color: transparent;
    font-size: 0.7rem;
    font-weight: 800;
    transition: all 0.2s;
}

.payment-option:has(input:checked) .payment-check {
    color: #ffffff;
    background: #a47c35;
    border-color: #a47c35;
}

.payment-option-cod {
    grid-column: auto;
}

/* PAYMENT INFO */

.checkout-payment-info {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-top: 22px;
    padding: 16px;
    border: 1px solid #eadfc9;
    border-radius: 11px;
    background: #fcfaf5;
}

.payment-info-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 23px;
    height: 23px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #a47c35;
    color: #ffffff;
    font-size: 0.8rem;
    font-weight: 800;
}

.checkout-payment-info strong {
    display: block;
    color: var(--navy-900);
    font-size: 0.87rem;
    margin-bottom: 5px;
}

.checkout-payment-info p {
    color: var(--ink-500);
    font-size: 0.81rem;
    line-height: 1.65;
    margin: 0;
}

/* =========================================
   ORDER SUMMARY
========================================= */

.checkout-summary {
    position: sticky;
    top: 20px;
    padding: 25px;
    border: 1px solid #e9edf3;
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 3px 12px rgba(20, 40, 73, 0.04);
}

.checkout-summary-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 22px;
}

.summary-kicker {
    display: block;
    color: #a47c35;
    font-size: 0.67rem;
    font-weight: 800;
    letter-spacing: 1.3px;
    margin-bottom: 5px;
}

.checkout-summary-heading h2 {
    color: var(--navy-900);
    font-size: 1.13rem;
    margin: 0;
}

.summary-count {
    padding: 6px 10px;
    border-radius: 20px;
    background: #f3f5f8;
    color: #6f7b8e;
    font-size: 0.75rem;
    font-weight: 650;
    white-space: nowrap;
}

/* BOOK ITEMS */

.checkout-items {
    display: grid;
    gap: 18px;
}

.checkout-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.checkout-item-cover {
    width: 58px;
    height: 76px;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 7px;
    background: #f2f0eb;
}

.checkout-item-info {
    flex: 1;
    min-width: 0;
}

.checkout-item-info strong {
    display: -webkit-box;
    overflow: hidden;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    color: var(--navy-900);
    font-size: 0.86rem;
    line-height: 1.45;
}

.checkout-item-info span {
    display: block;
    color: #8993a4;
    font-size: 0.77rem;
    margin-top: 6px;
}

.checkout-item-price {
    color: var(--navy-900);
    font-size: 0.82rem;
    white-space: nowrap;
}

.checkout-divider {
    height: 1px;
    background: #e9edf2;
    margin: 21px 0;
}

/* TOTAL */

.checkout-total-row {
    display: flex;
    justify-content: space-between;
    color: #788396;
    font-size: 0.88rem;
    margin-bottom: 15px;
}

.checkout-grand-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 22px;
}

.checkout-grand-total strong:first-child {
    color: var(--navy-900);
    font-size: 0.91rem;
}

.checkout-grand-total strong:last-child {
    color: #a47c35;
    font-size: 1.25rem;
    white-space: nowrap;
}

/* BUTTONS */

.checkout-submit,
.checkout-back {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    min-height: 49px;
    border-radius: 9px;
}

.checkout-submit {
    font-size: 0.91rem;
    font-weight: 700;
}

.checkout-submit span {
    font-size: 1.1rem;
    transition: transform 0.2s;
}

.checkout-submit:hover span {
    transform: translateX(4px);
}

.checkout-back {
    margin-top: 10px;
}

/* SECURITY NOTE */

.checkout-security-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-top: 17px;
    padding-top: 15px;
    border-top: 1px solid #edf0f4;
}

.checkout-security-note span {
    color: #a47c35;
    font-weight: 800;
}

.checkout-security-note p {
    color: #8993a4;
    font-size: 0.76rem;
    line-height: 1.6;
    margin: 0;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 900px) {
    .checkout-layout {
        grid-template-columns: minmax(0, 1fr) minmax(260px, 0.8fr);
        gap: 17px;
    }

    .checkout-card,
    .checkout-summary {
        padding: 20px;
    }

    .payment-options {
        grid-template-columns: 1fr;
    }

    .payment-option-cod {
        grid-column: auto;
    }
}

@media (max-width: 760px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }

    .checkout-summary {
        position: static;
    }

    .checkout-card,
    .checkout-summary {
        padding: 22px;
    }
}

@media (max-width: 480px) {
    .checkout-breadcrumb {
        gap: 7px;
        font-size: 0.8rem;
    }

    .checkout-card,
    .checkout-summary {
        padding: 17px;
        border-radius: 12px;
    }

    .checkout-card-heading h2,
    .checkout-summary-heading h2 {
        font-size: 1rem;
    }

    .checkout-item {
        gap: 9px;
    }

    .checkout-item-cover {
        width: 48px;
        height: 65px;
    }

    .checkout-item-info strong {
        font-size: 0.79rem;
    }

    .checkout-item-price {
        font-size: 0.75rem;
    }

    .checkout-grand-total strong:last-child {
        font-size: 1.05rem;
    }
}
</style>
@endsection
