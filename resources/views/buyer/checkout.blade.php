@extends('layouts.buyer')

@section('title', 'Checkout — SARI')
@section('page-title', 'Checkout')

@section('content')

@include('components.buyer.header')

@php

    /*
    |--------------------------------------------------------------------------
    | STATIC PROMOTION CATALOG
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | - No voucher codes are displayed.
    | - minimum = minimum product subtotal required.
    | - Only ONE promotion may be selected at checkout.
    |--------------------------------------------------------------------------
    */

    $promotionCatalog = [

        /*
        |--------------------------------------------------------------------------
        | SHIPPING VOUCHERS
        |--------------------------------------------------------------------------
        */

        'shipping-50' => [
            'id' => 'shipping-50',
            'type' => 'voucher',
            'benefit_type' => 'shipping',
            'value' => 50,
            'minimum' => 100,
            'label' => '₱50 OFF Shipping',
            'condition' => 'Minimum spend ₱100',
            'source' => 'SARI Marketplace',
        ],

        'shipping-25' => [
            'id' => 'shipping-25',
            'type' => 'voucher',
            'benefit_type' => 'shipping',
            'value' => 25,
            'minimum' => 50,
            'label' => '₱25 OFF Shipping',
            'condition' => 'Minimum spend ₱50',
            'source' => 'SARI Marketplace',
        ],


        /*
        |--------------------------------------------------------------------------
        | SHOP DISCOUNTS
        |--------------------------------------------------------------------------
        */

        'discount-8' => [
            'id' => 'discount-8',
            'type' => 'discount',
            'benefit_type' => 'subtotal',
            'value' => 8,
            'minimum' => 100,
            'label' => '8% OFF',
            'condition' => 'Minimum spend ₱100',
            'source' => 'SARI Marketplace',
        ],

        'discount-10' => [
            'id' => 'discount-10',
            'type' => 'discount',
            'benefit_type' => 'subtotal',
            'value' => 10,
            'minimum' => 150,
            'label' => '10% OFF',
            'condition' => 'Minimum spend ₱150',
            'source' => 'SARI Marketplace',
        ],

        'discount-15' => [
            'id' => 'discount-15',
            'type' => 'discount',
            'benefit_type' => 'subtotal',
            'value' => 15,
            'minimum' => 250,
            'label' => '15% OFF',
            'condition' => 'Minimum spend ₱250',
            'source' => 'SARI Marketplace',
        ],

        'discount-20' => [
            'id' => 'discount-20',
            'type' => 'discount',
            'benefit_type' => 'subtotal',
            'value' => 20,
            'minimum' => 500,
            'label' => '20% OFF',
            'condition' => 'Minimum spend ₱500',
            'source' => 'SARI Marketplace',
        ],

    ];


    /*
    |--------------------------------------------------------------------------
    | CURRENT BUYER ADDRESS
    |--------------------------------------------------------------------------
    */

    $currentAddress = [
        'name' => 'Buyer Account',
        'phone' => '+63 9********47',
        'address' => 'Sitio Cubao, Pagsanjan, Laguna, Philippines',
    ];

@endphp


<main class="mx-auto w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">

    {{-- =========================================================
         CHECKOUT HEADER
    ========================================================== --}}
    <section class="rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <div class="inline-flex items-center gap-2 rounded-full border border-[#eadfc9] bg-[#fbf5e9] px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#a8731f]">
                    Checkout
                </div>

                <h1 class="mt-3 text-[24px] font-bold tracking-[-0.035em] text-[#28221b] sm:text-[28px]">
                    Complete Your Order
                </h1>

                <p class="mt-2 max-w-[720px] text-[10px] leading-5 text-[#91887d] sm:text-[11px]">
                    Review your selected items, choose your delivery address,
                    apply one eligible discount or voucher, and place your order.
                </p>

            </div>


            <a
                href="{{ route('buyer.cart') }}"
                class="inline-flex h-10 items-center justify-center rounded-xl border border-[#e1d7c8] bg-white px-4 text-[9px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
            >
                ← Back to Cart
            </a>

        </div>

    </section>


    {{-- =========================================================
         MAIN CHECKOUT
    ========================================================== --}}
    <section class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[1fr_390px]">

        {{-- =====================================================
             LEFT SIDE
        ====================================================== --}}
        <div class="space-y-5">


            {{-- =================================================
                 DELIVERY ADDRESS
            ================================================== --}}
            <section class="overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">

                <div class="border-b border-[#eee8df] p-5 sm:p-6">

                    <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                        Delivery
                    </p>

                    <h2 class="mt-1 text-[15px] font-bold text-[#28221b]">
                        Delivery Address
                    </h2>

                </div>


                <div class="p-5 sm:p-6">

                    <div class="rounded-[17px] border border-[#e8dfd0] bg-[#fcfbf8] p-4">

                        <div class="flex items-start gap-3">

                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#fbf5e9] text-[#a8731f]">

                                <svg
                                    viewBox="0 0 24 24"
                                    class="h-5 w-5"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z"></path>
                                    <circle cx="12" cy="9" r="2.2"></circle>
                                </svg>

                            </div>


                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">

                                    <p class="text-[11px] font-bold text-[#302a24]">
                                        {{ $currentAddress['name'] }}
                                    </p>

                                    <span class="text-[9px] text-[#958c80]">
                                        {{ $currentAddress['phone'] }}
                                    </span>

                                </div>


                                <p
                                    id="checkoutAddressText"
                                    class="mt-2 text-[9px] leading-5 text-[#766d62]"
                                >
                                    {{ $currentAddress['address'] }}
                                </p>

                            </div>

                        </div>

                    </div>


                    <button
                        id="useAnotherAddressButton"
                        type="button"
                        class="mt-4 h-10 w-full rounded-xl border border-[#e1d6c6] bg-white text-[9px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
                    >
                        + Use Another Address
                    </button>

                </div>

            </section>


            {{-- =================================================
                 SELECTED PRODUCTS
            ================================================== --}}
            <section class="overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">

                <div class="border-b border-[#eee8df] p-5 sm:p-6">

                    <div class="flex items-center justify-between gap-3">

                        <div>

                            <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                                Order Items
                            </p>

                            <h2 class="mt-1 text-[15px] font-bold text-[#28221b]">
                                Products to Purchase
                            </h2>

                        </div>


                        <span
                            id="checkoutItemCount"
                            class="rounded-full bg-[#fbf5e9] px-2.5 py-1 text-[8px] font-semibold text-[#a8731f]"
                        >
                            0 items
                        </span>

                    </div>

                </div>


                <div
                    id="checkoutItems"
                    class="divide-y divide-[#eee8df]"
                ></div>


                <div
                    id="checkoutEmpty"
                    class="hidden px-6 py-12 text-center"
                >

                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#fbf5e9] text-[#a8731f]">
                        🛒
                    </div>

                    <p class="mt-4 text-[11px] font-bold text-[#403930]">
                        No selected items
                    </p>

                    <p class="mt-1 text-[9px] text-[#958c80]">
                        Return to your cart and select the products you want to buy.
                    </p>


                    <a
                        href="{{ route('buyer.cart') }}"
                        class="mt-4 inline-flex h-10 items-center justify-center rounded-xl bg-[#c99128] px-4 text-[9px] font-semibold text-white"
                    >
                        Return to Cart
                    </a>

                </div>

            </section>


            {{-- =================================================
                 DISCOUNT / VOUCHER
            ================================================== --}}
            <section class="overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">

                <button
                    id="openPromotionSelector"
                    type="button"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 p-5 text-left transition hover:bg-[#fffdf8] sm:p-6"
                >

                    <div class="flex min-w-0 items-center gap-3">

                        <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#fbf5e9] text-[#a8731f]">

                            <svg
                                viewBox="0 0 24 24"
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M20 12v7H4v-7"></path>
                                <path d="M2 7h20v5H2z"></path>
                                <path d="M12 7v12"></path>
                                <path d="M12 7H8a2.5 2.5 0 1 1 2.5-2.5C10.5 6 12 7 12 7Z"></path>
                                <path d="M12 7h4a2.5 2.5 0 1 0-2.5-2.5C13.5 6 12 7 12 7Z"></path>
                            </svg>

                        </div>


                        <div class="min-w-0">

                            <p class="text-[10px] font-bold text-[#3d362d]">
                                SARI Discounts & Vouchers
                            </p>

                            <p
                                id="selectedPromotionLabel"
                                class="mt-1 truncate text-[8px] text-[#958c80]"
                            >
                                Choose one eligible promotion to save more.
                            </p>

                        </div>

                    </div>


                    <div class="flex shrink-0 items-center gap-2">

                        <span
                            id="selectedPromotionSaving"
                            class="hidden rounded-full bg-[#f3f8f5] px-2.5 py-1 text-[8px] font-semibold text-[#56816a]"
                        >
                            -₱0.00
                        </span>


                        <div class="grid h-8 w-8 place-items-center rounded-lg border border-[#e8dfd0] bg-white text-[#756d63]">

                            <svg
                                viewBox="0 0 24 24"
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="m9 18 6-6-6-6"></path>
                            </svg>

                        </div>

                    </div>

                </button>

            </section>


            {{-- =================================================
                 PAYMENT
            ================================================== --}}
            <section class="overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">

                <div class="border-b border-[#eee8df] p-5 sm:p-6">

                    <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                        Payment
                    </p>

                    <h2 class="mt-1 text-[15px] font-bold text-[#28221b]">
                        Payment Method
                    </h2>

                </div>


                <div class="p-5 sm:p-6">

                    <div class="rounded-[17px] border border-[#c99128] bg-[#fbf5e9] p-4">

                        <div class="flex items-center justify-between gap-4">

                            <div>

                                <p class="text-[10px] font-bold text-[#403930]">
                                    Cash on Delivery
                                </p>

                                <p class="mt-1 text-[8px] text-[#91887d]">
                                    Pay when your order arrives.
                                </p>

                            </div>


                            <div class="grid h-9 w-9 place-items-center rounded-full bg-white text-[#a8731f]">
                                ✓
                            </div>

                        </div>

                    </div>

                </div>

            </section>

        </div>


        {{-- =====================================================
             RIGHT SUMMARY
        ====================================================== --}}
        <aside class="h-fit xl:sticky xl:top-24">

            <div class="rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

                <div class="flex items-center justify-between gap-3">

                    <h2 class="text-[16px] font-bold text-[#28221b]">
                        Order Summary
                    </h2>

                    <span class="rounded-full bg-[#fbf5e9] px-2.5 py-1 text-[7px] font-semibold text-[#a8731f]">
                        COD
                    </span>

                </div>


                {{-- SAVINGS --}}
                <div
                    id="checkoutSavingsBanner"
                    class="mt-5 hidden rounded-[15px] border border-[#eadfc9] bg-[#fbf5e9] p-3"
                >

                    <div class="flex items-center gap-2">

                        <div class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-white text-[#a8731f]">
                            ✓
                        </div>

                        <p
                            id="checkoutSavingsText"
                            class="text-[8px] font-semibold text-[#7f6335]"
                        ></p>

                    </div>

                </div>


                <div class="mt-6 space-y-3">

                    <div class="flex items-center justify-between gap-4">

                        <span class="text-[9px] text-[#91887d]">
                            Original Price
                        </span>

                        <span
                            id="summaryOriginalPrice"
                            class="text-[10px] text-[#82796e]"
                        >
                            ₱0.00
                        </span>

                    </div>


                    <div class="flex items-center justify-between gap-4">

                        <span class="text-[9px] text-[#91887d]">
                            Product Discount
                        </span>

                        <span
                            id="summaryProductDiscount"
                            class="text-[10px] font-semibold text-[#56816a]"
                        >
                            -₱0.00
                        </span>

                    </div>


                    <div class="flex items-center justify-between gap-4">

                        <span class="text-[9px] text-[#91887d]">
                            Product Subtotal
                        </span>

                        <span
                            id="summaryProductSubtotal"
                            class="text-[10px] font-semibold text-[#4d463e]"
                        >
                            ₱0.00
                        </span>

                    </div>


                    <div class="flex items-center justify-between gap-4">

                        <span class="text-[9px] text-[#91887d]">
                            Shipping
                        </span>

                        <span
                            id="summaryShipping"
                            class="text-[10px] font-semibold text-[#4d463e]"
                        >
                            ₱85.00
                        </span>

                    </div>


                    {{-- PROMOTION DISCOUNT --}}
                    <div
                        id="summaryPromotionRow"
                        class="hidden flex items-center justify-between gap-4"
                    >

                        <span
                            id="summaryPromotionLabel"
                            class="text-[9px] text-[#91887d]"
                        >
                            Promotion
                        </span>

                        <span
                            id="summaryPromotionDiscount"
                            class="text-[10px] font-semibold text-[#56816a]"
                        >
                            -₱0.00
                        </span>

                    </div>

                </div>


                <div class="my-5 border-t border-dashed border-[#dfd5c7]"></div>


                <div class="flex items-end justify-between gap-4">

                    <div>

                        <p class="text-[9px] text-[#91887d]">
                            Total
                        </p>

                        <p class="mt-1 text-[8px] text-[#a1988d]">
                            After applicable discounts
                        </p>

                    </div>


                    <p
                        id="summaryTotal"
                        class="text-[24px] font-bold text-[#a8731f]"
                    >
                        ₱0.00
                    </p>

                </div>


                <button
                    id="placeOrderButton"
                    type="button"
                    disabled
                    class="mt-6 flex h-12 w-full items-center justify-center rounded-xl bg-[#c99128] text-[10px] font-semibold text-white shadow-[0_10px_24px_rgba(201,145,40,0.18)] transition hover:-translate-y-0.5 hover:bg-[#b47e1e] disabled:cursor-not-allowed disabled:opacity-40"
                >
                    Place Order
                </button>


                <p class="mt-3 text-center text-[8px] leading-4 text-[#a1988d]">
                    Only one discount or voucher may be used per order.
                </p>

            </div>

        </aside>

    </section>

</main>


{{-- =========================================================
     PROMOTION MODAL
========================================================= --}}
<div
    id="promotionSelectorModal"
    class="fixed inset-0 z-[999] hidden items-end justify-center bg-black/40 p-0 backdrop-blur-[2px] sm:items-center sm:p-4"
>

    <div
        id="promotionSelectorBackdrop"
        class="absolute inset-0"
    ></div>


    <div class="relative z-10 flex max-h-[88vh] w-full flex-col overflow-hidden rounded-t-[26px] border border-[#e9dfcf] bg-white shadow-[0_30px_90px_rgba(38,30,18,0.24)] sm:max-w-[720px] sm:rounded-[24px]">

        {{-- HEADER --}}
        <div class="flex shrink-0 items-center justify-between border-b border-[#eee7dc] bg-white px-5 py-4 sm:px-6">

            <div>

                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                    SARI Promotions
                </p>

                <h2 class="mt-1 text-[17px] font-bold text-[#28221b]">
                    Choose One Discount
                </h2>

                <p class="mt-1 text-[8px] text-[#91887d]">
                    You may apply only one discount or voucher to this order.
                </p>

            </div>


            <button
                id="closePromotionSelector"
                type="button"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-[#e8dfd0] bg-white text-[#6e6558] transition hover:bg-[#f7eedf] hover:text-[#b97805]"
                aria-label="Close promotion selector"
            >

                <svg
                    viewBox="0 0 24 24"
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M6 6l12 12"></path>
                    <path d="M18 6 6 18"></path>
                </svg>

            </button>

        </div>


        {{-- STATUS --}}
        <div class="shrink-0 border-b border-[#eee8df] bg-[#fcfaf7] px-5 py-3 sm:px-6">

            <div class="flex items-center gap-2">

                <div class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-[#fbf5e9] text-[#a8731f]">
                    ✓
                </div>

                <p
                    id="promotionEligibilityMessage"
                    class="text-[8px] font-semibold text-[#5b534b]"
                >
                    Checking eligible promotions...
                </p>

            </div>

        </div>


        {{-- PROMOTIONS --}}
        <div class="min-h-0 flex-1 overflow-y-auto p-5 sm:p-6">

            {{-- VOUCHERS --}}
            <section>

                <div class="flex items-end justify-between gap-3">

                    <div>

                        <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#56816a]">
                            Vouchers
                        </p>

                        <h3 class="mt-1 text-[14px] font-bold text-[#302a24]">
                            Shipping Vouchers
                        </h3>

                    </div>

                    <span class="text-[8px] text-[#9a9186]">
                        Choose one
                    </span>

                </div>


                <div
                    id="voucherList"
                    class="mt-3 space-y-3"
                ></div>

            </section>


            {{-- DISCOUNTS --}}
            <section class="mt-7">

                <div class="flex items-end justify-between gap-3">

                    <div>

                        <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                            Discounts
                        </p>

                        <h3 class="mt-1 text-[14px] font-bold text-[#302a24]">
                            SARI Shop Discounts
                        </h3>

                    </div>

                    <span class="text-[8px] text-[#9a9186]">
                        Choose one
                    </span>

                </div>


                <div
                    id="discountList"
                    class="mt-3 space-y-3"
                ></div>

            </section>

        </div>


        {{-- FOOTER --}}
        <div class="shrink-0 border-t border-[#eee4d3] bg-[#fffdf8] p-4 sm:p-5">

            <div
                id="selectedPromotionFooter"
                class="mb-3 hidden rounded-xl bg-[#f3f8f5] px-3 py-2"
            >

                <p
                    id="selectedPromotionFooterText"
                    class="text-center text-[8px] font-semibold text-[#56816a]"
                ></p>

            </div>


            <button
                id="confirmPromotionSelection"
                type="button"
                class="h-11 w-full rounded-xl bg-[#c99128] text-[9px] font-semibold text-white transition hover:bg-[#b47e1e]"
            >
                Confirm Selection
            </button>

        </div>

    </div>

</div>


{{-- =========================================================
     ADDRESS MODAL
========================================================= --}}
<div
    id="addressModal"
    class="fixed inset-0 z-[1000] hidden items-center justify-center bg-black/30 p-4 backdrop-blur-[2px]"
>

    <div class="w-full max-w-[480px] rounded-[24px] border border-[#e9dfcf] bg-white p-6 shadow-[0_30px_90px_rgba(38,30,18,0.20)]">

        <h2 class="text-[16px] font-bold text-[#28221b]">
            Use Another Address
        </h2>

        <p class="mt-1 text-[9px] text-[#91887d]">
            Enter the complete delivery address for this order.
        </p>


        <textarea
            id="addressModalInput"
            rows="4"
            class="mt-5 w-full resize-none rounded-xl border border-[#e6dfd5] bg-[#fcfbf9] px-4 py-3 text-[9px] leading-5 outline-none placeholder:text-[#a89f92] focus:border-[#c99a3d]"
            placeholder="House number, street, barangay, municipality, province..."
        ></textarea>


        <div class="mt-5 grid grid-cols-2 gap-2">

            <button
                id="cancelAddressModal"
                type="button"
                class="h-11 rounded-xl border border-[#e1d6c6] bg-white text-[9px] font-semibold text-[#62594e]"
            >
                Cancel
            </button>


            <button
                id="confirmAddressModal"
                type="button"
                class="h-11 rounded-xl bg-[#c99128] text-[9px] font-semibold text-white"
            >
                Use Address
            </button>

        </div>

    </div>

</div>


{{-- =========================================================
     ORDER CONFIRMATION
========================================================= --}}
<div
    id="orderConfirmationModal"
    class="fixed inset-0 z-[1001] hidden items-center justify-center bg-black/30 p-4 backdrop-blur-[2px]"
>

    <div class="w-full max-w-[440px] rounded-[24px] border border-[#e9dfcf] bg-white p-6 shadow-[0_30px_90px_rgba(38,30,18,0.20)]">

        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#f3f8f5] text-[#56816a]">
            ✓
        </div>


        <div class="mt-4 text-center">

            <h2 class="text-[17px] font-bold text-[#302a24]">
                Place this order?
            </h2>

            <p class="mt-2 text-[9px] leading-5 text-[#91887d]">
                Payment method: Cash on Delivery
            </p>

        </div>


        <div class="mt-5 rounded-[16px] border border-[#ece6dd] bg-[#fcfbf8] p-4">

            <div class="flex items-center justify-between gap-4">

                <span class="text-[9px] text-[#91887d]">
                    Applied promotion
                </span>

                <span
                    id="confirmOrderPromotion"
                    class="text-[9px] font-semibold text-[#56816a]"
                >
                    None
                </span>

            </div>


            <div class="mt-2 flex items-center justify-between gap-4">

                <span class="text-[9px] text-[#91887d]">
                    Total
                </span>

                <span
                    id="confirmOrderTotal"
                    class="text-[16px] font-bold text-[#a8731f]"
                >
                    ₱0.00
                </span>

            </div>

        </div>


        <div class="mt-6 grid grid-cols-2 gap-2">

            <button
                id="cancelOrderButton"
                type="button"
                class="h-11 rounded-xl border border-[#e1d6c6] bg-white text-[9px] font-semibold text-[#62594e]"
            >
                Go Back
            </button>


            <button
                id="confirmOrderButton"
                type="button"
                class="h-11 rounded-xl bg-[#c99128] text-[9px] font-semibold text-white"
            >
                Place Order
            </button>

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | DATA
    |--------------------------------------------------------------------------
    */

    const promotionCatalog =
        @json($promotionCatalog);


    /*
    |--------------------------------------------------------------------------
    | STATE
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | There is ONE selected promotion only.
    |
    | This prevents:
    |
    | discount + discount
    | voucher + voucher
    | discount + voucher
    |--------------------------------------------------------------------------
    */

    let selectedPromotion =
        null;


    let selectedAddress =
        @json($currentAddress['address']);


    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const checkoutItemsContainer =
        document.getElementById(
            'checkoutItems'
        );


    const checkoutEmpty =
        document.getElementById(
            'checkoutEmpty'
        );


    const checkoutItemCount =
        document.getElementById(
            'checkoutItemCount'
        );


    const summaryOriginalPrice =
        document.getElementById(
            'summaryOriginalPrice'
        );


    const summaryProductDiscount =
        document.getElementById(
            'summaryProductDiscount'
        );


    const summaryProductSubtotal =
        document.getElementById(
            'summaryProductSubtotal'
        );


    const summaryShipping =
        document.getElementById(
            'summaryShipping'
        );


    const summaryPromotionRow =
        document.getElementById(
            'summaryPromotionRow'
        );


    const summaryPromotionLabel =
        document.getElementById(
            'summaryPromotionLabel'
        );


    const summaryPromotionDiscount =
        document.getElementById(
            'summaryPromotionDiscount'
        );


    const summaryTotal =
        document.getElementById(
            'summaryTotal'
        );


    const placeOrderButton =
        document.getElementById(
            'placeOrderButton'
        );


    const promotionModal =
        document.getElementById(
            'promotionSelectorModal'
        );


    const promotionBackdrop =
        document.getElementById(
            'promotionSelectorBackdrop'
        );


    const openPromotionButton =
        document.getElementById(
            'openPromotionSelector'
        );


    const closePromotionButton =
        document.getElementById(
            'closePromotionSelector'
        );


    const confirmPromotionButton =
        document.getElementById(
            'confirmPromotionSelection'
        );


    /*
    |--------------------------------------------------------------------------
    | CART / CHECKOUT DATA
    |--------------------------------------------------------------------------
    */

    function getCheckoutItems() {

        try {

            const saved =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerCheckoutItems'
                    ) || '[]'
                );


            if (
                Array.isArray(
                    saved
                ) &&
                saved.length > 0
            ) {

                return saved;

            }

        } catch (
            error
        ) {}


        try {

            const cart =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerCart'
                    ) || '[]'
                );


            return Array.isArray(
                cart
            )
                ? cart.filter(
                    function (
                        item
                    ) {

                        return item.selected !== false;

                    }
                )
                : [];

        } catch (
            error
        ) {

            return [];

        }

    }


    function getClaimedPromotions() {

        try {

            const saved =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerClaimedCoupons'
                    ) || '[]'
                );


            return Array.isArray(
                saved
            )
                ? saved
                : [];

        } catch (
            error
        ) {

            return [];

        }

    }


    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    function formatMoney(
        value
    ) {

        return Number(
            value || 0
        ).toLocaleString(
            'en-PH',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }
        );

    }


    function escapeHtml(
        value
    ) {

        return String(
            value ?? ''
        )
        .replace(
            /&/g,
            '&amp;'
        )
        .replace(
            /</g,
            '&lt;'
        )
        .replace(
            />/g,
            '&gt;'
        )
        .replace(
            /"/g,
            '&quot;'
        )
        .replace(
            /'/g,
            '&#039;'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | ORDER CALCULATION
    |--------------------------------------------------------------------------
    */

    function calculateOrder() {

        const items =
            getCheckoutItems();


        let originalPrice =
            0;


        let productSubtotal =
            0;


        items.forEach(
            function (
                item
            ) {

                const quantity =
                    Number(
                        item.quantity ||
                        0
                    );


                const original =
                    Number(
                        item.original_price ??
                        item.price ??
                        0
                    );


                const current =
                    Number(
                        item.price ??
                        0
                    );


                originalPrice +=
                    original *
                    quantity;


                productSubtotal +=
                    current *
                    quantity;

            }
        );


        const productDiscount =
            Math.max(
                0,
                originalPrice -
                productSubtotal
            );


        /*
        |--------------------------------------------------------------------------
        | SHIPPING
        |--------------------------------------------------------------------------
        */

        const allFreeShipping =
            items.length > 0 &&
            items.every(
                function (
                    item
                ) {

                    return item.free_shipping === true;

                }
            );


        const baseShipping =
            items.length === 0
                ? 0
                : allFreeShipping
                    ? 0
                    : 85;


        /*
        |--------------------------------------------------------------------------
        | ONE PROMOTION ONLY
        |--------------------------------------------------------------------------
        */

        let promotionDiscount =
            0;


        let finalShipping =
            baseShipping;


        if (
            selectedPromotion
        ) {

            /*
            |--------------------------------------------------------------------------
            | STRICT CONDITION CHECK
            |--------------------------------------------------------------------------
            */

            if (
                productSubtotal <
                Number(
                    selectedPromotion.minimum || 0
                )
            ) {

                /*
                | Promotion is no longer eligible.
                | Remove it automatically.
                */

                selectedPromotion =
                    null;

            }

        }


        if (
            selectedPromotion
        ) {

            if (
                selectedPromotion.type ===
                'voucher'
            ) {

                /*
                |--------------------------------------------------------------------------
                | Shipping voucher
                |--------------------------------------------------------------------------
                */

                promotionDiscount =
                    Math.min(
                        baseShipping,
                        Number(
                            selectedPromotion.value ||
                            0
                        )
                    );


                finalShipping =
                    Math.max(
                        0,
                        baseShipping -
                        promotionDiscount
                    );

            }


            if (
                selectedPromotion.type ===
                'discount'
            ) {

                /*
                |--------------------------------------------------------------------------
                | Shop discount
                |--------------------------------------------------------------------------
                */

                promotionDiscount =
                    Number(
                        (
                            productSubtotal *
                            (
                                Number(
                                    selectedPromotion.value ||
                                    0
                                ) /
                                100
                            )
                        ).toFixed(2)
                    );

            }

        }


        const total =
            Math.max(
                0,
                productSubtotal +
                finalShipping -
                (
                    selectedPromotion?.type === 'discount'
                        ? promotionDiscount
                        : 0
                )
            );


        /*
        |--------------------------------------------------------------------------
        | Total savings
        |--------------------------------------------------------------------------
        */

        const totalSavings =
            productDiscount +
            promotionDiscount;


        return {

            items,

            originalPrice,

            productDiscount,

            productSubtotal,

            baseShipping,

            finalShipping,

            promotionDiscount,

            total,

            totalSavings,

        };

    }


    /*
    |--------------------------------------------------------------------------
    | FIND ELIGIBLE PROMOTIONS
    |--------------------------------------------------------------------------
    */

    function getEligiblePromotions() {

        const claimed =
            getClaimedPromotions();


        const order =
            calculateOrderWithoutPromotion();


        const eligible =
            [];


        claimed.forEach(
            function (
                claimedPromotion
            ) {

                const catalogPromotion =
                    promotionCatalog[
                        claimedPromotion.id
                    ];


                /*
                |--------------------------------------------------------------------------
                | Use catalog information when available.
                |--------------------------------------------------------------------------
                */

                const promotion =
                    catalogPromotion
                        ? {
                            ...catalogPromotion
                        }
                        : {
                            id:
                                claimedPromotion.id,

                            type:
                                claimedPromotion.type,

                            benefit_type:
                                claimedPromotion.benefit_type ||
                                'subtotal',

                            value:
                                Number(
                                    claimedPromotion.value ||
                                    0
                                ),

                            minimum:
                                Number(
                                    claimedPromotion.minimum ||
                                    0
                                ),

                            label:
                                claimedPromotion.label ||
                                'Promotion',

                            condition:
                                claimedPromotion.condition ||
                                'Eligible order',

                            source:
                                'SARI Marketplace',

                        };


                /*
                |--------------------------------------------------------------------------
                | MINIMUM SPEND
                |--------------------------------------------------------------------------
                */

                if (
                    order.productSubtotal <
                    Number(
                        promotion.minimum ||
                        0
                    )
                ) {

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | PRODUCT-SPECIFIC PROMOTION
                |--------------------------------------------------------------------------
                */

                if (
                    claimedPromotion.product_id
                ) {

                    const matchingProduct =
                        order.items.some(
                            function (
                                item
                            ) {

                                return String(
                                    item.product_id
                                ) ===
                                String(
                                    claimedPromotion.product_id
                                );

                            }
                        );


                    if (
                        !matchingProduct
                    ) {

                        return;

                    }

                }


                /*
                |--------------------------------------------------------------------------
                | SHIPPING PROMOTION MUST ACTUALLY HELP
                |--------------------------------------------------------------------------
                */

                if (
                    promotion.type ===
                    'voucher' &&
                    order.baseShipping <= 0
                ) {

                    return;

                }


                eligible.push(
                    promotion
                );

            }
        );


        return eligible;

    }


    /*
    |--------------------------------------------------------------------------
    | CALCULATE WITHOUT SELECTED PROMOTION
    |--------------------------------------------------------------------------
    */

    function calculateOrderWithoutPromotion() {

        const items =
            getCheckoutItems();


        let originalPrice =
            0;


        let productSubtotal =
            0;


        items.forEach(
            function (
                item
            ) {

                const quantity =
                    Number(
                        item.quantity ||
                        0
                    );


                const original =
                    Number(
                        item.original_price ??
                        item.price ??
                        0
                    );


                const current =
                    Number(
                        item.price ??
                        0
                    );


                originalPrice +=
                    original *
                    quantity;


                productSubtotal +=
                    current *
                    quantity;

            }
        );


        const allFreeShipping =
            items.length > 0 &&
            items.every(
                function (
                    item
                ) {

                    return item.free_shipping === true;

                }
            );


        const baseShipping =
            items.length === 0
                ? 0
                : allFreeShipping
                    ? 0
                    : 85;


        return {

            items,

            originalPrice,

            productSubtotal,

            baseShipping,

        };

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER ITEMS
    |--------------------------------------------------------------------------
    */

    function renderItems() {

        const order =
            calculateOrder();


        checkoutItemsContainer.innerHTML =
            '';


        if (
            order.items.length ===
            0
        ) {

            checkoutEmpty.classList.remove(
                'hidden'
            );


            checkoutItemCount.textContent =
                '0 items';


            placeOrderButton.disabled =
                true;


            return;

        }


        checkoutEmpty.classList.add(
            'hidden'
        );


        placeOrderButton.disabled =
            false;


        const quantity =
            order.items.reduce(
                function (
                    sum,
                    item
                ) {

                    return sum +
                        Number(
                            item.quantity ||
                            0
                        );

                },
                0
            );


        checkoutItemCount.textContent =
            `${quantity} item${quantity === 1 ? '' : 's'}`;


        order.items.forEach(
            function (
                item
            ) {

                const row =
                    document.createElement(
                        'div'
                    );


                const price =
                    Number(
                        item.price ||
                        0
                    );


                const original =
                    Number(
                        item.original_price ??
                        item.price ??
                        0
                    );


                const quantity =
                    Number(
                        item.quantity ||
                        1
                    );


                row.className =
                    'p-5 sm:p-6';


                row.innerHTML =
                    `
                        <div class="flex gap-4">

                            <div class="h-20 w-20 shrink-0 overflow-hidden rounded-[15px] border border-[#ece6dd] bg-[#f5f1e8]">

                                <img
                                    src="/${escapeHtml(item.image || '')}"
                                    alt=""
                                    class="h-full w-full object-cover"
                                >

                            </div>


                            <div class="min-w-0 flex-1">

                                <div class="flex items-start justify-between gap-4">

                                    <div class="min-w-0">

                                        <p class="truncate text-[11px] font-bold text-[#312b25]">
                                            ${escapeHtml(item.name || '')}
                                        </p>

                                        <p class="mt-1 text-[8px] text-[#958c80]">
                                            Variation:
                                            ${escapeHtml(item.variation || 'Standard')}
                                        </p>

                                    </div>


                                    <p class="shrink-0 text-[14px] font-bold text-[#a8731f]">
                                        ₱${formatMoney(
                                            price * quantity
                                        )}
                                    </p>

                                </div>


                                <div class="mt-3 flex flex-wrap gap-1.5">

                                    ${
                                        Number(
                                            item.discount_percent ||
                                            0
                                        ) > 0
                                            ? `
                                                <span class="rounded-full bg-[#f3f8f5] px-2 py-1 text-[7px] font-semibold text-[#56816a]">
                                                    ${Number(
                                                        item.discount_percent
                                                    )}% OFF
                                                </span>
                                            `
                                            : ''
                                    }


                                    ${
                                        item.voucher_id
                                            ? `
                                                <span class="rounded-full border border-[#eadfc9] bg-white px-2 py-1 text-[7px] font-semibold text-[#8c7448]">
                                                    Voucher Available
                                                </span>
                                            `
                                            : ''
                                    }

                                </div>


                                <p class="mt-2 text-[8px] text-[#a1988d]">

                                    Qty ${quantity}

                                    •

                                    ₱${formatMoney(
                                        price
                                    )} each

                                    ${
                                        original > price
                                            ? `
                                                <span class="ml-1 line-through">
                                                    ₱${formatMoney(
                                                        original
                                                    )}
                                                </span>
                                            `
                                            : ''
                                    }

                                </p>

                            </div>

                        </div>
                    `;


                checkoutItemsContainer.appendChild(
                    row
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER SUMMARY
    |--------------------------------------------------------------------------
    */

    function renderSummary() {

        const order =
            calculateOrder();


        summaryOriginalPrice.textContent =
            `₱${formatMoney(
                order.originalPrice
            )}`;


        summaryProductDiscount.textContent =
            order.productDiscount > 0
                ? `-₱${formatMoney(
                    order.productDiscount
                )}`
                : '-₱0.00';


        summaryProductSubtotal.textContent =
            `₱${formatMoney(
                order.productSubtotal
            )}`;


        summaryShipping.textContent =
            order.finalShipping > 0
                ? `₱${formatMoney(
                    order.finalShipping
                )}`
                : 'FREE';


        /*
        |--------------------------------------------------------------------------
        | ONE PROMOTION ROW
        |--------------------------------------------------------------------------
        */

        if (
            selectedPromotion &&
            order.promotionDiscount > 0
        ) {

            summaryPromotionRow.classList.remove(
                'hidden'
            );


            summaryPromotionRow.classList.add(
                'flex'
            );


            summaryPromotionLabel.textContent =
                selectedPromotion.label;


            summaryPromotionDiscount.textContent =
                `-₱${formatMoney(
                    order.promotionDiscount
                )}`;

        } else {

            summaryPromotionRow.classList.add(
                'hidden'
            );


            summaryPromotionRow.classList.remove(
                'flex'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | TOTAL
        |--------------------------------------------------------------------------
        */

        summaryTotal.textContent =
            `₱${formatMoney(
                order.total
            )}`;


        /*
        |--------------------------------------------------------------------------
        | SAVINGS BANNER
        |--------------------------------------------------------------------------
        */

        const savingsBanner =
            document.getElementById(
                'checkoutSavingsBanner'
            );


        if (
            order.totalSavings > 0
        ) {

            savingsBanner.classList.remove(
                'hidden'
            );


            document.getElementById(
                'checkoutSavingsText'
            ).textContent =
                `Congrats! You're saving ₱${formatMoney(
                    order.totalSavings
                )} on this order.`;

        } else {

            savingsBanner.classList.add(
                'hidden'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | PROMOTION LABEL
        |--------------------------------------------------------------------------
        */

        const selectedLabel =
            document.getElementById(
                'selectedPromotionLabel'
            );


        const selectedSaving =
            document.getElementById(
                'selectedPromotionSaving'
            );


        if (
            selectedPromotion &&
            order.promotionDiscount > 0
        ) {

            selectedLabel.textContent =
                `${selectedPromotion.label} applied to this order.`;


            selectedSaving.textContent =
                `-₱${formatMoney(
                    order.promotionDiscount
                )}`;


            selectedSaving.classList.remove(
                'hidden'
            );

        } else {

            selectedLabel.textContent =
                'Choose one eligible promotion to save more.';


            selectedSaving.classList.add(
                'hidden'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | PROMOTION ELIGIBILITY
    |--------------------------------------------------------------------------
    */

    function isPromotionEligible(
        promotion
    ) {

        const order =
            calculateOrderWithoutPromotion();


        /*
        |--------------------------------------------------------------------------
        | Minimum spend
        |--------------------------------------------------------------------------
        */

        if (
            order.productSubtotal <
            Number(
                promotion.minimum ||
                0
            )
        ) {

            return false;

        }


        /*
        |--------------------------------------------------------------------------
        | Shipping promotion cannot be used
        | when shipping is already free.
        |--------------------------------------------------------------------------
        */

        if (
            promotion.type ===
            'voucher' &&
            order.baseShipping <= 0
        ) {

            return false;

        }


        return true;

    }


    /*
    |--------------------------------------------------------------------------
    | CREATE PROMOTION CARD
    |--------------------------------------------------------------------------
    */

    function createPromotionCard(
        promotion,
        selected
    ) {

        const button =
            document.createElement(
                'button'
            );


        button.type =
            'button';


        const isVoucher =
            promotion.type ===
            'voucher';


        button.className =
            selected
                ? `
                    flex w-full items-stretch
                    overflow-hidden
                    rounded-[17px]
                    border border-[#c99128]
                    bg-[#fbf5e9]
                    text-left
                    ring-2 ring-[#c99128]/10
                `
                : `
                    flex w-full items-stretch
                    overflow-hidden
                    rounded-[17px]
                    border border-[#e8dfcf]
                    bg-white
                    text-left
                    transition
                    hover:border-[#d7c49e]
                `;


        button.innerHTML =
            `
                <div
                    class="
                        flex w-[125px] shrink-0
                        flex-col justify-center
                        border-r border-dashed
                        ${
                            isVoucher
                                ? 'border-[#d6e2de] bg-[#f3f8f5]'
                                : 'border-[#e5dccb] bg-[#fbf5e9]'
                        }
                        px-4 py-5
                    "
                >

                    <p
                        class="
                            text-[7px]
                            font-semibold
                            uppercase
                            tracking-[0.08em]
                            ${
                                isVoucher
                                    ? 'text-[#56816a]'
                                    : 'text-[#a8731f]'
                            }
                        "
                    >
                        ${
                            isVoucher
                                ? 'Voucher'
                                : 'Discount'
                        }
                    </p>


                    <p
                        class="
                            mt-1
                            text-[18px]
                            font-bold
                            ${
                                isVoucher
                                    ? 'text-[#4d7560]'
                                    : 'text-[#a8731f]'
                            }
                        "
                    >
                        ${escapeHtml(
                            promotion.label
                        )}
                    </p>

                </div>


                <div class="flex min-w-0 flex-1 items-center justify-between gap-3 p-4">

                    <div class="min-w-0">

                        <div class="flex items-center gap-2">

                            <span class="text-[9px] font-semibold text-[#3f3831]">
                                ${escapeHtml(
                                    promotion.source ||
                                    'SARI Marketplace'
                                )}
                            </span>

                            <span class="rounded-md bg-[#f7f3ec] px-1.5 py-0.5 text-[6px] font-semibold text-[#8b8175]">
                                ${isVoucher ? 'VOUCHER' : 'DISCOUNT'}
                            </span>

                        </div>


                        <p class="mt-2 text-[10px] text-[#504a43]">
                            ${escapeHtml(
                                promotion.condition ||
                                `Minimum spend ₱${formatMoney(
                                    promotion.minimum
                                )}`
                            )}
                        </p>


                        <p class="mt-1 text-[8px] text-[#998f83]">
                            ${
                                isVoucher
                                    ? 'Claimed voucher • One-use'
                                    : 'One promotion per order'
                            }
                        </p>

                    </div>


                    <div
                        class="
                            grid h-8 w-8 shrink-0
                            place-items-center
                            rounded-full
                            ${
                                selected
                                    ? isVoucher
                                        ? 'bg-[#56816a] text-white'
                                        : 'bg-[#d9930a] text-white'
                                    : 'border border-[#d8d0c5] bg-white text-transparent'
                            }
                        "
                    >
                        ✓
                    </div>

                </div>
            `;


        button.addEventListener(
            'click',
            function () {

                /*
                |--------------------------------------------------------------------------
                | STRICT SINGLE-PROMOTION RULE
                |--------------------------------------------------------------------------
                |
                | Clicking another promotion simply replaces the previous one.
                |
                | So:
                | discount + voucher = impossible
                | discount + discount = impossible
                | voucher + voucher = impossible
                |--------------------------------------------------------------------------
                */

                if (
                    selectedPromotion &&
                    selectedPromotion.id ===
                    promotion.id
                ) {

                    selectedPromotion =
                        null;

                } else {

                    selectedPromotion =
                        promotion;

                }


                renderPromotionModal();

                renderSummary();

            }
        );


        return button;

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER PROMOTIONS
    |--------------------------------------------------------------------------
    */

    function renderPromotionModal() {

        const voucherList =
            document.getElementById(
                'voucherList'
            );


        const discountList =
            document.getElementById(
                'discountList'
            );


        const eligibilityMessage =
            document.getElementById(
                'promotionEligibilityMessage'
            );


        const footer =
            document.getElementById(
                'selectedPromotionFooter'
            );


        const footerText =
            document.getElementById(
                'selectedPromotionFooterText'
            );


        voucherList.innerHTML =
            '';


        discountList.innerHTML =
            '';


        const eligible =
            getEligiblePromotions();


        const allClaimed =
            getClaimedPromotions();


        /*
        |--------------------------------------------------------------------------
        | CLAIMED VOUCHERS
        |--------------------------------------------------------------------------
        */

        const claimedVoucherIds =
            new Set(
                allClaimed.map(
                    function (
                        item
                    ) {

                        return String(
                            item.id
                        );

                    }
                )
            );


        const eligibleVouchers =
            eligible.filter(
                function (
                    promotion
                ) {

                    return (
                        promotion.type ===
                        'voucher'
                    );

                }
            );


        const eligibleDiscounts =
            eligible.filter(
                function (
                    promotion
                ) {

                    return (
                        promotion.type ===
                        'discount'
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | SHIPPING VOUCHERS
        |--------------------------------------------------------------------------
        */

        if (
            eligibleVouchers.length ===
            0
        ) {

            voucherList.innerHTML =
                `
                    <div class="rounded-[16px] border border-dashed border-[#ded6ca] bg-[#fcfaf7] p-4 text-center">

                        <p class="text-[9px] font-semibold text-[#5a534b]">
                            No eligible vouchers
                        </p>

                        <p class="mt-1 text-[8px] leading-4 text-[#978d82]">
                            Your order must meet the voucher's minimum-spend requirement.
                        </p>

                    </div>
                `;

        } else {

            eligibleVouchers.forEach(
                function (
                    promotion
                ) {

                    voucherList.appendChild(
                        createPromotionCard(
                            promotion,
                            Boolean(
                                selectedPromotion &&
                                selectedPromotion.id ===
                                promotion.id
                            )
                        )
                    );

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | DISCOUNTS
        |--------------------------------------------------------------------------
        */

        if (
            eligibleDiscounts.length ===
            0
        ) {

            discountList.innerHTML =
                `
                    <div class="rounded-[16px] border border-dashed border-[#ded6ca] bg-[#fcfaf7] p-4 text-center">

                        <p class="text-[9px] font-semibold text-[#5a534b]">
                            No eligible discounts
                        </p>

                        <p class="mt-1 text-[8px] leading-4 text-[#978d82]">
                            Increase your order subtotal to unlock more discounts.
                        </p>

                    </div>
                `;

        } else {

            eligibleDiscounts.forEach(
                function (
                    promotion
                ) {

                    discountList.appendChild(
                        createPromotionCard(
                            promotion,
                            Boolean(
                                selectedPromotion &&
                                selectedPromotion.id ===
                                promotion.id
                            )
                        )
                    );

                }
            );

        }


        /*
        |--------------------------------------------------------------------------
        | GENERAL MESSAGE
        |--------------------------------------------------------------------------
        */

        if (
            eligible.length ===
            0
        ) {

            eligibilityMessage.textContent =
                'No promotions are currently eligible for this order.';

        } else {

            eligibilityMessage.textContent =
                `${eligible.length} eligible promotion${eligible.length === 1 ? '' : 's'} found. Choose one only.`;

        }


        /*
        |--------------------------------------------------------------------------
        | FOOTER SELECTION
        |--------------------------------------------------------------------------
        */

        if (
            selectedPromotion
        ) {

            footer.classList.remove(
                'hidden'
            );


            footerText.textContent =
                `${selectedPromotion.label} selected. Only this promotion will be applied.`;

        } else {

            footer.classList.add(
                'hidden'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | OPEN PROMOTION MODAL
    |--------------------------------------------------------------------------
    */

    openPromotionButton?.addEventListener(
        'click',
        function (
            event
        ) {

            event.preventDefault();

            event.stopPropagation();


            renderPromotionModal();


            promotionModal.classList.remove(
                'hidden'
            );


            promotionModal.classList.add(
                'flex'
            );


            document.body.classList.add(
                'overflow-hidden'
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CLOSE
    |--------------------------------------------------------------------------
    */

    function closePromotionModal() {

        promotionModal.classList.remove(
            'flex'
        );


        promotionModal.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    closePromotionButton?.addEventListener(
        'click',
        closePromotionModal
    );


    promotionBackdrop?.addEventListener(
        'click',
        closePromotionModal
    );


    confirmPromotionButton?.addEventListener(
        'click',
        function () {

            /*
            |--------------------------------------------------------------------------
            | Re-check condition before closing.
            |--------------------------------------------------------------------------
            */

            if (
                selectedPromotion &&
                !isPromotionEligible(
                    selectedPromotion
                )
            ) {

                selectedPromotion =
                    null;


                renderPromotionModal();

                renderSummary();

                return;

            }


            renderSummary();

            closePromotionModal();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | ADDRESS
    |--------------------------------------------------------------------------
    */

    const addressModal =
        document.getElementById(
            'addressModal'
        );


    document
        .getElementById(
            'useAnotherAddressButton'
        )
        ?.addEventListener(
            'click',
            function () {

                document.getElementById(
                    'addressModalInput'
                ).value =
                    '';


                addressModal.classList.remove(
                    'hidden'
                );


                addressModal.classList.add(
                    'flex'
                );


                document.body.classList.add(
                    'overflow-hidden'
                );

            }
        );


    function closeAddressModal() {

        addressModal.classList.remove(
            'flex'
        );


        addressModal.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    document
        .getElementById(
            'cancelAddressModal'
        )
        ?.addEventListener(
            'click',
            closeAddressModal
        );


    document
        .getElementById(
            'confirmAddressModal'
        )
        ?.addEventListener(
            'click',
            function () {

                const value =
                    document.getElementById(
                        'addressModalInput'
                    ).value.trim();


                if (
                    !value
                ) {

                    return;

                }


                selectedAddress =
                    value;


                document.getElementById(
                    'checkoutAddressText'
                ).textContent =
                    value;


                closeAddressModal();

            }
        );


    /*
    |--------------------------------------------------------------------------
    | PLACE ORDER
    |--------------------------------------------------------------------------
    */

    const orderConfirmationModal =
        document.getElementById(
            'orderConfirmationModal'
        );


    document
        .getElementById(
            'placeOrderButton'
        )
        ?.addEventListener(
            'click',
            function () {

                const order =
                    calculateOrder();


                if (
                    order.items.length ===
                    0
                ) {

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | FINAL ELIGIBILITY CHECK
                |--------------------------------------------------------------------------
                |
                | Important:
                | the promotion is checked again immediately before
                | order placement.
                |--------------------------------------------------------------------------
                */

                if (
                    selectedPromotion &&
                    !isPromotionEligible(
                        selectedPromotion
                    )
                ) {

                    selectedPromotion =
                        null;


                    renderSummary();


                    return;

                }


                document.getElementById(
                    'confirmOrderTotal'
                ).textContent =
                    `₱${formatMoney(
                        order.total
                    )}`;


                document.getElementById(
                    'confirmOrderPromotion'
                ).textContent =
                    selectedPromotion
                        ? selectedPromotion.label
                        : 'None';


                orderConfirmationModal.classList.remove(
                    'hidden'
                );


                orderConfirmationModal.classList.add(
                    'flex'
                );


                document.body.classList.add(
                    'overflow-hidden'
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | CLOSE ORDER MODAL
    |--------------------------------------------------------------------------
    */

    function closeOrderModal() {

        orderConfirmationModal.classList.remove(
            'flex'
        );


        orderConfirmationModal.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    document
        .getElementById(
            'cancelOrderButton'
        )
        ?.addEventListener(
            'click',
            closeOrderModal
        );


    /*
    |--------------------------------------------------------------------------
    | CONFIRM ORDER
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'confirmOrderButton'
        )
        ?.addEventListener(
            'click',
            function () {

                const order =
                    calculateOrder();


                if (
                    order.items.length ===
                    0
                ) {

                    closeOrderModal();

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | FINAL SINGLE-PROMOTION CHECK
                |--------------------------------------------------------------------------
                */

                if (
                    selectedPromotion &&
                    !isPromotionEligible(
                        selectedPromotion
                    )
                ) {

                    selectedPromotion =
                        null;


                    renderSummary();

                    closeOrderModal();

                    return;

                }


                let orders =
                    [];


                try {

                    orders =
                        JSON.parse(
                            localStorage.getItem(
                                'sariBuyerOrders'
                            ) || '[]'
                        );


                    if (
                        !Array.isArray(
                            orders
                        )
                    ) {

                        orders =
                            [];

                    }

                } catch (
                    error
                ) {

                    orders =
                        [];

                }


                const timestamp =
                    Date.now();


                /*
                |--------------------------------------------------------------------------
                | ORDER OBJECT
                |--------------------------------------------------------------------------
                */

                const newOrder = {

                    id:
                        `order-${timestamp}`,

                    order_number:
                        `SARI-${String(
                            timestamp
                        ).slice(-8)}`,

                    created_at:
                        new Date().toISOString(),

                    status:
                        'To Ship',

                    payment_method:
                        'Cash on Delivery',

                    address:
                        selectedAddress,


                    /*
                    |--------------------------------------------------------------------------
                    | PRICE BREAKDOWN
                    |--------------------------------------------------------------------------
                    */

                    original_price:
                        order.originalPrice,

                    product_subtotal:
                        order.productSubtotal,

                    product_discount:
                        order.productDiscount,

                    shipping_fee:
                        order.baseShipping,

                    shipping_after_discount:
                        order.finalShipping,

                    promotion_discount:
                        order.promotionDiscount,

                    total_savings:
                        order.totalSavings,

                    total:
                        order.total,


                    /*
                    |--------------------------------------------------------------------------
                    | ONLY ONE PROMOTION STORED
                    |--------------------------------------------------------------------------
                    */

                    promotion:
                        selectedPromotion
                            ? {

                                id:
                                    selectedPromotion.id,

                                type:
                                    selectedPromotion.type,

                                label:
                                    selectedPromotion.label,

                                value:
                                    selectedPromotion.value,

                                minimum:
                                    selectedPromotion.minimum,

                                discount:
                                    order.promotionDiscount,

                            }
                            : null,


                    /*
                    |--------------------------------------------------------------------------
                    | ITEMS
                    |--------------------------------------------------------------------------
                    */

                    items:
                        order.items.map(
                            function (
                                item
                            ) {

                                return {

                                    product_id:
                                        item.product_id,

                                    name:
                                        item.name,

                                    image:
                                        item.image,

                                    variation:
                                        item.variation ||
                                        'Standard',

                                    quantity:
                                        Number(
                                            item.quantity ||
                                            1
                                        ),

                                    original_price:
                                        Number(
                                            item.original_price ??
                                            item.price ??
                                            0
                                        ),

                                    price:
                                        Number(
                                            item.price ||
                                            0
                                        ),

                                    discount_percent:
                                        Number(
                                            item.discount_percent ||
                                            0
                                        ),

                                };

                            }
                        ),

                };


                orders.unshift(
                    newOrder
                );


                localStorage.setItem(
                    'sariBuyerOrders',
                    JSON.stringify(
                        orders
                    )
                );


                /*
                |--------------------------------------------------------------------------
                | REMOVE CHECKED-OUT ITEMS FROM CART
                |--------------------------------------------------------------------------
                */

                let cart =
                    [];


                try {

                    cart =
                        JSON.parse(
                            localStorage.getItem(
                                'sariBuyerCart'
                            ) || '[]'
                        );


                    if (
                        !Array.isArray(
                            cart
                        )
                    ) {

                        cart =
                            [];

                    }

                } catch (
                    error
                ) {

                    cart =
                        [];

                }


                const checkoutKeys =
                    new Set(
                        order.items.map(
                            function (
                                item
                            ) {

                                return (
                                    `${item.product_id}::${item.variation || 'Standard'}`
                                );

                            }
                        )
                    );


                cart =
                    cart.filter(
                        function (
                            item
                        ) {

                            const key =
                                `${item.product_id}::${item.variation || 'Standard'}`;


                            return !checkoutKeys.has(
                                key
                            );

                        }
                    );


                localStorage.setItem(
                    'sariBuyerCart',
                    JSON.stringify(
                        cart
                    )
                );


                /*
                |--------------------------------------------------------------------------
                | REMOVE USED PROMOTION
                |--------------------------------------------------------------------------
                |
                | Since the promotion can be used only once, it is removed
                | after successful checkout.
                |--------------------------------------------------------------------------
                */

                if (
                    selectedPromotion
                ) {

                    const remainingClaims =
                        getClaimedPromotions()
                            .filter(
                                function (
                                    promotion
                                ) {

                                    return String(
                                        promotion.id
                                    ) !==
                                    String(
                                        selectedPromotion.id
                                    );

                                }
                            );


                    localStorage.setItem(
                        'sariBuyerClaimedCoupons',
                        JSON.stringify(
                            remainingClaims
                        )
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | CLEAN CHECKOUT STORAGE
                |--------------------------------------------------------------------------
                */

                localStorage.removeItem(
                    'sariBuyerCheckoutItems'
                );


                window.dispatchEvent(
                    new Event(
                        'sariBuyerCartUpdated'
                    )
                );


                window.dispatchEvent(
                    new Event(
                        'sariBuyerCouponsUpdated'
                    )
                );


                closeOrderModal();


                window.location.href =
                    "{{ route('buyer.orders') }}";

            }
        );


    /*
    |--------------------------------------------------------------------------
    | ESCAPE KEY
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function (
            event
        ) {

            if (
                event.key ===
                'Escape'
            ) {

                closePromotionModal();

                closeAddressModal();

                closeOrderModal();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | LIVE STORAGE SYNC
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'storage',
        function (
            event
        ) {

            if (
                event.key ===
                'sariBuyerCart'
            ) {

                renderItems();

                renderSummary();

            }


            if (
                event.key ===
                'sariBuyerClaimedCoupons'
            ) {

                /*
                |--------------------------------------------------------------------------
                | Previously selected promotion may no longer exist.
                |--------------------------------------------------------------------------
                */

                const claimed =
                    getClaimedPromotions();


                if (
                    selectedPromotion &&
                    !claimed.some(
                        function (
                            item
                        ) {

                            return String(
                                item.id
                            ) ===
                            String(
                                selectedPromotion.id
                            );

                        }
                    )
                ) {

                    selectedPromotion =
                        null;

                }


                renderPromotionModal();

                renderSummary();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    renderItems();

    renderSummary();

});
</script>

@endsection