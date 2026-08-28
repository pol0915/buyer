@extends('layouts.buyer')

@section('title', $product['name'] . ' — SARI')

@section('page-title', 'Product Details')

@section('content')

@include('components.buyer.header')

<main class="mx-auto w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">

    {{-- =========================================================
         BREADCRUMB
    ========================================================== --}}
    <div class="mb-5 flex flex-wrap items-center gap-2 text-[8px] text-[#958c80]">

        <a
            href="{{ route('buyer.home') }}"
            class="transition hover:text-[#a8731f]"
        >
            Home
        </a>


        <svg
            viewBox="0 0 24 24"
            class="h-3 w-3"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
        >
            <path d="m9 18 6-6-6-6"></path>
        </svg>


        <a
            href="{{ route('buyer.products') }}"
            class="transition hover:text-[#a8731f]"
        >
            Shop Products
        </a>


        <svg
            viewBox="0 0 24 24"
            class="h-3 w-3"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
        >
            <path d="m9 18 6-6-6-6"></path>
        </svg>


        <span class="font-medium text-[#5f574d]">
            {{ $product['name'] }}
        </span>

    </div>


    {{-- =========================================================
         PRODUCT DETAILS
    ========================================================== --}}
    <section class="overflow-hidden rounded-[26px] border border-[#ebe4da] bg-white">

        <div class="grid grid-cols-1 gap-0 lg:grid-cols-[.95fr_1.05fr]">

            {{-- PRODUCT IMAGE --}}
            <div class="bg-[#f7f2e9] p-5 sm:p-7 lg:p-10">

                <button
                    id="productMainImageButton"
                    type="button"
                    class="group block w-full cursor-zoom-in text-left"
                    aria-label="View product image"
                >

                    <div
                        class="relative flex min-h-[380px] items-center justify-center overflow-hidden rounded-[22px] border border-[#e9dfcf] bg-[#f5f1e8] p-4 sm:min-h-[500px] sm:p-6 lg:min-h-[620px]"
                    >

                        <img
                            id="productMainImage"
                            src="{{ asset($product['image']) }}"
                            alt="{{ $product['name'] }}"
                            class="max-h-[600px] max-w-full w-auto object-contain transition duration-300 group-hover:scale-[1.01]"
                        >

                        <span
                            class="pointer-events-none absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full border border-white/70 bg-black/45 px-3 py-1.5 text-[7px] font-semibold text-white opacity-0 backdrop-blur-sm transition group-hover:opacity-100"
                        >
                            Click to view full size
                        </span>


                        @if (!empty($product['badge']))

                            <span class="absolute left-4 top-4 rounded-full border border-[#eadfc9] bg-white/95 px-3 py-1.5 text-[8px] font-bold text-[#a8731f] shadow-sm">
                                {{ $product['badge'] }}
                            </span>

                        @endif

                    </div>

                </button>

                @if (!empty($product['variant_images']))

                    <div class="mt-4 grid grid-cols-3 gap-2">

                        @foreach ($product['variant_images'] as $variantName => $variantImage)

                            <button
                                type="button"
                                data-image-variant="{{ $variantName }}"
                                class="product-image-thumb group overflow-hidden rounded-xl border border-[#e5ded4] bg-white p-1.5 transition hover:border-[#c99128]"
                            >

                                <div class="aspect-square overflow-hidden rounded-lg bg-[#f5f1e8]">

                                    <img
                                        src="{{ asset($variantImage) }}"
                                        alt="{{ $product['name'] }} — {{ $variantName }}"
                                        class="h-full w-full object-contain"
                                    >

                                </div>

                                <span class="mt-1 block truncate text-center text-[7px] font-semibold text-[#675f55]">
                                    {{ $variantName }}
                                </span>

                            </button>

                        @endforeach

                    </div>

                @endif

            </div>


            {{-- PRODUCT INFORMATION --}}
            <div class="p-6 sm:p-8 lg:p-10">

                {{-- CATEGORY --}}
                <div class="flex flex-wrap items-center gap-2">

                    <span class="rounded-full bg-[#fbf5e9] px-3 py-1.5 text-[8px] font-semibold uppercase tracking-[0.08em] text-[#a8731f]">
                        {{ $product['category'] }}
                    </span>


                    @if (!empty($product['badge']))

                        <span class="rounded-full border border-[#e6dfd5] bg-white px-3 py-1.5 text-[8px] font-semibold text-[#746b60]">
                            {{ $product['badge'] }}
                        </span>

                    @endif

                </div>


                {{-- NAME --}}
                <h1 class="mt-4 text-[28px] font-bold leading-[1.15] tracking-[-0.04em] text-[#28221b] sm:text-[34px]">
                    {{ $product['name'] }}
                </h1>


                {{-- META --}}
                <div class="mt-4 flex flex-wrap items-center gap-2">

                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#fbf5e9] px-3 py-1.5 text-[8px] font-semibold text-[#a8731f]">
                        ★ {{ number_format($product['rating'], 1) }}
                    </span>


                    <button
                        id="scrollToReviews"
                        type="button"
                        class="text-[9px] font-semibold text-[#71675d] underline-offset-4 hover:underline"
                    >
                        <span id="detailReviewCount">
                            0
                        </span>
                        reviews
                    </button>


                    <span class="h-1 w-1 rounded-full bg-[#cfc5b7]"></span>


                    <span class="text-[9px] text-[#91887d]">
                        {{ $product['sold'] }} sold
                    </span>


                    <span class="h-1 w-1 rounded-full bg-[#cfc5b7]"></span>


                    <span class="text-[9px] {{ $product['stock'] <= 15 ? 'text-[#ad5f5f]' : 'text-[#56816a]' }}">
                        {{ $product['stock'] }} in stock
                    </span>

                </div>


                {{-- PRICE --}}
                @php

                    $discountPercent = 0;
                    $discountAmount = 0;
                    $finalPrice = $product['price'];

                    if (
                        !empty($product['old_price'])
                        &&
                        $product['old_price'] > $product['price']
                    ) {
                        $discountAmount =
                            $product['old_price'] -
                            $product['price'];

                        $discountPercent =
                            round(
                                (
                                    $discountAmount /
                                    $product['old_price']
                                ) * 100
                            );

                        $finalPrice =
                            $product['price'];
                    }

                @endphp


                <div class="mt-6 flex flex-wrap items-end gap-3">

                    <p class="text-[31px] font-bold text-[#a8731f]">
                        ₱{{ number_format($finalPrice, 2) }}
                    </p>


                    @if ($discountPercent > 0)

                        <p class="mb-1 text-[11px] text-[#aaa197] line-through">
                            ₱{{ number_format($product['old_price'], 2) }}
                        </p>


                        <span class="mb-1 rounded-full bg-[#d9930a] px-2.5 py-1 text-[7px] font-bold text-white">
                            {{ $discountPercent }}% OFF
                        </span>

                    @endif

                </div>


                @if ($discountPercent > 0)

                    <p class="mt-2 text-[8px] font-semibold text-[#56816a]">
                        Save ₱{{ number_format($discountAmount, 2) }} per item
                    </p>

                @endif


                <div class="my-6 border-t border-[#eee8df]"></div>


                {{-- DESCRIPTION --}}
                <div>

                    <h2 class="text-[11px] font-bold text-[#403930]">
                        Product Description
                    </h2>


                    <p class="mt-2 text-[10px] leading-6 text-[#766d62]">
                        {{ $product['description'] }}
                    </p>

                </div>


                {{-- VARIATION --}}
                <div class="mt-6">

                    <div class="flex items-center justify-between">

                        <p class="text-[10px] font-semibold text-[#514a41]">
                            Variation / Size
                        </p>


                        <p
                            id="selectedVariationLabel"
                            class="text-[8px] font-medium text-[#a8731f]"
                        >
                            {{ $product['variations'][0] ?? 'Standard' }}
                        </p>

                    </div>


                    <div
                        id="productVariationGroup"
                        class="mt-3 flex flex-wrap gap-2"
                    >

                        @foreach (
                            $product['variations']
                            as $index => $variation
                        )

                            @php
                                $variationImage =
                                    $product['variant_images'][$variation] ?? null;
                            @endphp

                            <button
                                type="button"
                                data-variation="{{ $variation }}"
                                class="product-variation inline-flex items-center gap-2 rounded-xl px-3 py-2.5 text-[9px] font-semibold transition {{ $index === 0 ? 'border border-[#c99128] bg-[#fbf5e9] text-[#a8731f]' : 'border border-[#e5ded4] bg-white text-[#675f55] hover:border-[#d4c29f] hover:bg-[#fcf8f1]' }}"
                            >

                                @if ($variationImage)

                                    <span class="grid h-7 w-7 shrink-0 place-items-center overflow-hidden rounded-lg border border-[#ddd4c8] bg-[#f5f1e8]">

                                        <img
                                            src="{{ asset($variationImage) }}"
                                            alt="{{ $variation }}"
                                            class="h-full w-full object-contain"
                                        >

                                    </span>

                                @endif

                                <span>
                                    {{ $variation }}
                                </span>

                            </button>

                        @endforeach

                    </div>

                </div>


                {{-- QUANTITY --}}
                <div class="mt-6">

                    <p class="text-[10px] font-semibold text-[#514a41]">
                        Quantity
                    </p>


                    <div class="mt-3 inline-flex items-center rounded-xl border border-[#e6dfd5] bg-white">

                        <button
                            id="productQtyMinus"
                            type="button"
                            class="grid h-11 w-11 place-items-center text-[#675f55] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                        >
                            −
                        </button>


                        <input
                            id="productQty"
                            type="number"
                            min="1"
                            max="{{ $product['stock'] }}"
                            value="1"
                            class="h-11 w-14 border-x border-[#e6dfd5] text-center text-[10px] font-semibold text-[#302a24] outline-none"
                        >


                        <button
                            id="productQtyPlus"
                            type="button"
                            class="grid h-11 w-11 place-items-center text-[#675f55] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                        >
                            +
                        </button>

                    </div>

                </div>


                {{-- ACTION BUTTONS --}}
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">

                    <button
                        id="productAddToCart"
                        type="button"
                        class="inline-flex h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-[#c99128] px-5 text-[10px] font-semibold text-white shadow-[0_10px_24px_rgba(201,145,40,0.18)] transition hover:-translate-y-0.5 hover:bg-[#b47e1e]"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path d="M3 4h2l2 12h10l2-8H7"></path>
                            <circle cx="9" cy="20" r="1.5"></circle>
                            <circle cx="17" cy="20" r="1.5"></circle>
                        </svg>

                        Add to Cart

                    </button>


                    <button
                        id="productBuyNow"
                        type="button"
                        class="inline-flex h-12 flex-1 items-center justify-center rounded-xl border border-[#dfd5c7] bg-white px-5 text-[10px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
                    >
                        Buy Now
                    </button>

                </div>


                <a
                    href="{{ route('buyer.products') }}"
                    class="mt-4 flex h-10 items-center justify-center rounded-xl text-[9px] font-semibold text-[#8f8578] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                >
                    ← Back to Products
                </a>

            </div>

        </div>

    </section>


    {{-- =========================================================
         FULL IMAGE VIEWER
    ========================================================== --}}
    <div
        id="productImageViewer"
        class="fixed inset-0 z-[220] hidden items-center justify-center bg-black/80 p-4 backdrop-blur-[3px]"
        role="dialog"
        aria-modal="true"
        aria-label="Full product image"
    >

        <button
            id="closeProductImageViewer"
            type="button"
            class="absolute right-4 top-4 z-10 grid h-11 w-11 place-items-center rounded-full border border-white/20 bg-black/40 text-white transition hover:bg-black/60 sm:right-6 sm:top-6"
            aria-label="Close image viewer"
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


        <div class="flex max-h-[92vh] max-w-[94vw] flex-col items-center justify-center gap-3">

            <div class="flex max-h-[82vh] max-w-[94vw] items-center justify-center overflow-hidden rounded-[18px] bg-black/20 p-2 sm:p-4">

                <img
                    id="productViewerImage"
                    src=""
                    alt=""
                    class="max-h-[80vh] max-w-[90vw] w-auto object-contain"
                >

            </div>


            <div
                id="productViewerCaption"
                class="max-w-[90vw] text-center text-[9px] font-medium text-white/90"
            ></div>

        </div>

    </div>


    {{-- =========================================================
         PRODUCT INFORMATION CARDS
    ========================================================== --}}
    <section class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

        <article class="rounded-[20px] border border-[#ebe4da] bg-white p-5">

            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#fbf5e9] text-[#a8731f]">

                <svg
                    viewBox="0 0 24 24"
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="m5 12 4 4L19 6"></path>
                </svg>

            </div>


            <h3 class="mt-3 text-[10px] font-bold text-[#403930]">
                Product Availability
            </h3>


            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                {{ $product['stock'] }} units currently available.
            </p>

        </article>


        <article class="rounded-[20px] border border-[#ebe4da] bg-white p-5">

            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#f3f8f5] text-[#56816a]">

                <svg
                    viewBox="0 0 24 24"
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M21 14a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v7Z"></path>
                </svg>

            </div>


            <h3 class="mt-3 text-[10px] font-bold text-[#403930]">
                Seller Communication
            </h3>


            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                Contact the seller through SARI messaging.
            </p>

        </article>


        <article class="rounded-[20px] border border-[#ebe4da] bg-white p-5">

            <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#eef3f7] text-[#647f97]">

                <svg
                    viewBox="0 0 24 24"
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M5 7h14l-1 13H6L5 7Z"></path>
                    <path d="M9 7a3 3 0 0 1 6 0"></path>
                </svg>

            </div>


            <h3 class="mt-3 text-[10px] font-bold text-[#403930]">
                Easy Ordering
            </h3>


            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                Select your preferred variation and quantity before adding to cart.
            </p>

        </article>

    </section>


    {{-- =========================================================
         BUYER REVIEWS
    ========================================================== --}}
    <section
        id="productReviews"
        class="mt-5 rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6"
    >

        <div class="flex flex-col gap-6 lg:flex-row">

            {{-- RATING SUMMARY --}}
            <div class="lg:w-[260px]">

                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                    Buyer Reviews
                </p>


                <h2 class="mt-2 text-[19px] font-bold text-[#28221b]">
                    Ratings & Reviews
                </h2>


                <div class="mt-4 rounded-[18px] bg-[#fbf5e9] p-4">

                    <div class="flex items-end gap-3">

                        <p
                            id="reviewAverage"
                            class="text-[34px] font-bold text-[#302a24]"
                        >
                            {{ number_format($product['rating'], 1) }}
                        </p>


                        <div>

                            <div
                                id="reviewAverageStars"
                                class="text-[14px] tracking-[0.1em]"
                            >
                                ★★★★★
                            </div>


                            <p class="mt-1 text-[8px] text-[#958c80]">

                                <span id="reviewTotal">
                                    0
                                </span>

                                buyer reviews

                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- BREAKDOWN --}}
            <div class="flex-1">

                <div
                    id="reviewBreakdown"
                    class="space-y-2"
                ></div>

            </div>

        </div>


        {{-- REVIEW LIST --}}
        <div class="mt-6 border-t border-[#eee8df] pt-6">

            <div
                id="reviewList"
                class="space-y-4"
            ></div>


            <div
                id="reviewEmpty"
                class="hidden rounded-[18px] border border-dashed border-[#ded6ca] bg-[#fcfaf7] p-8 text-center"
            >

                <p class="text-[10px] font-semibold text-[#4d463e]">
                    No buyer reviews yet.
                </p>


                <p class="mt-1 text-[8px] text-[#978d82]">
                    Be one of the first verified buyers to review this product.
                </p>

            </div>

        </div>

    </section>


    {{-- =========================================================
         SHOP / STORE
    ========================================================== --}}
    @php
        $shopSlug = $product['shop_slug'] ?? null;
        $shopName = $product['shop_name']
            ?? $product['store_name']
            ?? 'SARI Seller Store';
        $shopBadge = $product['shop_badge']
            ?? $product['badge']
            ?? null;
        $shopRating = $product['shop_rating']
            ?? $product['rating']
            ?? null;
        $shopFollowers = $product['shop_followers'] ?? null;
        $shopResponseRate = $product['shop_response_rate'] ?? null;
        $shopResponseTime = $product['shop_response_time'] ?? null;
    @endphp

    <section class="mt-5 overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">

        <div class="p-5 sm:p-6">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex min-w-0 items-center gap-4">

                    <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-full border border-[#e5dac7] bg-[#fbf5e9] text-[#a8731f]">

                        @if ($shopName === 'Huilishi store')

                            <img
                                src="{{ asset('images/huilishi/huilishi-logo.png') }}"
                                alt="{{ $shopName }}"
                                class="h-full w-full object-contain p-2"
                            >

                        @else

                            <svg
                                viewBox="0 0 24 24"
                                class="h-7 w-7"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                            >
                                <path d="M4 10.5 5.5 5h13l1.5 5.5"></path>
                                <path d="M5 10.5v8.5h14v-8.5"></path>
                                <path d="M8 19v-4h8v4"></path>
                                <path d="M4 10.5a3 3 0 0 0 5 0 3 3 0 0 0 5 0 3 3 0 0 0 5 0"></path>
                            </svg>

                        @endif

                    </div>


                    <div class="min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h2 class="truncate text-[15px] font-bold text-[#28221b]">
                                {{ $shopName }}
                            </h2>

                            @if ($shopBadge)

                                <span class="rounded-md bg-[#fbf5e9] px-2 py-1 text-[7px] font-semibold text-[#a8731f]">
                                    {{ $shopBadge }}
                                </span>

                            @endif

                        </div>


                        <p class="mt-1 text-[8px] text-[#91887d]">
                            Store / Seller
                        </p>


                        <div class="mt-2 flex flex-wrap items-center gap-3 text-[8px] text-[#786f64]">

                            @if ($shopRating !== null)

                                <span class="inline-flex items-center gap-1 font-semibold text-[#a8731f]">
                                    ★ {{ number_format((float) $shopRating, 1) }}
                                </span>

                            @endif

                            @if ($shopFollowers)

                                <span>
                                    {{ $shopFollowers }} followers
                                </span>

                            @endif

                            @if ($shopResponseRate)

                                <span>
                                    {{ $shopResponseRate }} response rate
                                </span>

                            @endif

                            @if ($shopResponseTime)

                                <span>
                                    {{ $shopResponseTime }} response
                                </span>

                            @endif

                        </div>

                    </div>

                </div>


                <div class="flex flex-wrap items-center gap-2">

                    @if ($shopSlug)

                        <a
                            href="{{ route('buyer.shop', ['shop' => $shopSlug]) }}"
                            class="inline-flex h-10 items-center justify-center rounded-xl border border-[#dfd5c7] bg-white px-5 text-[9px] font-semibold text-[#62594e] transition hover:border-[#c99128] hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                        >
                            View Shop
                        </a>

                    @endif

                    <a
                        href="{{ route('buyer.messages') }}"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#c99128] px-5 text-[9px] font-semibold text-white transition hover:bg-[#b47e1e]"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            class="h-3.5 w-3.5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path d="M21 11.5a8.4 8.4 0 0 1-8.7 8.2 9.5 9.5 0 0 1-4.4-1L3 20l1.4-4A8 8 0 0 1 3.5 12 8.5 8.5 0 0 1 12 4a8.5 8.5 0 0 1 9 7.5Z"></path>
                        </svg>

                        Chat Seller

                    </a>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         RECOMMENDED PRODUCTS
    ========================================================== --}}
    <section class="mt-5 rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

        <div>

            <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                You May Also Like
            </p>


            <h2 class="mt-1 text-[18px] font-bold text-[#28221b]">
                Recommended Products
            </h2>


            <p class="mt-1 text-[9px] text-[#91887d]">
                Other products you may be interested in.
            </p>

        </div>


        <div
            id="recommendedProducts"
            class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
        ></div>

    </section>

</main>


{{-- =========================================================
     TOAST
========================================================= --}}
<div
    id="productDetailsToast"
    class="pointer-events-none fixed right-4 top-24 z-[120] hidden w-[calc(100%-2rem)] max-w-[340px] translate-y-2 rounded-[16px] border border-[#e8ddca] bg-white p-4 opacity-0 shadow-[0_18px_45px_rgba(55,43,25,0.16)] transition-all duration-300 sm:right-6"
>

    <div class="flex gap-3">

        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#eef6f1] text-[#56816a]">

            <svg
                viewBox="0 0 24 24"
                class="h-4 w-4"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path d="m5 12 4 4L19 6"></path>
            </svg>

        </div>


        <div>

            <p
                id="productDetailsToastTitle"
                class="text-[9px] font-bold text-[#3d362d]"
            >
                Cart Updated
            </p>


            <p
                id="productDetailsToastText"
                class="mt-1 text-[8px] leading-4 text-[#7f766a]"
            ></p>

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | PRODUCT DATA
    |--------------------------------------------------------------------------
    */

    const product =
        @json($product);


    const products =
        @json($products);


    let selectedVariation =
        product.variations?.[0] ||
        'Standard';


    let toastTimer =
        null;


    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    function money(
        value
    ) {

        return Number(
            value || 0
        ).toLocaleString(
            'en-PH',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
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


    function getReviews() {

        try {

            const saved =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerReviews'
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


    function getProductReviews() {

        return getReviews().filter(
            function (
                review
            ) {

                return String(
                    review.product_id
                ) ===
                String(
                    product.id
                );

            }
        );

    }


    function stars(
        rating
    ) {

        const value =
            Number(
                rating || 0
            );


        return Array.from(
            {
                length: 5
            },
            function (
                _,
                index
            ) {

                return `
                    <span class="${
                        index < Math.round(value)
                            ? 'text-[#d19a32]'
                            : 'text-[#ddd4c6]'
                    }">
                        ★
                    </span>
                `;

            }
        ).join('');

    }


    /*
    |--------------------------------------------------------------------------
    | VARIATIONS
    |--------------------------------------------------------------------------
    */

    const variationButtons =
        document.querySelectorAll(
            '.product-variation'
        );


    const selectedVariationLabel =
        document.getElementById(
            'selectedVariationLabel'
        );


    const mainImage =
        document.getElementById(
            'productMainImage'
        );


    const mainImageButton =
        document.getElementById(
            'productMainImageButton'
        );


    const imageViewer =
        document.getElementById(
            'productImageViewer'
        );


    const viewerImage =
        document.getElementById(
            'productViewerImage'
        );


    const viewerCaption =
        document.getElementById(
            'productViewerCaption'
        );


    const closeImageViewerButton =
        document.getElementById(
            'closeProductImageViewer'
        );


    function getVariantImage(
        variation
    ) {

        return (
            product.variant_images?.[variation] ||
            product.image ||
            ''
        );

    }


    function updateMainProductImage(
        variation
    ) {

        if (!mainImage) {
            return;
        }


        const imagePath =
            getVariantImage(
                variation
            );


        mainImage.src =
            `/${imagePath}`;


        mainImage.alt =
            `${product.name} — ${variation}`;


        const thumbs =
            document.querySelectorAll(
                '[data-image-variant]'
            );


        thumbs.forEach(
            function (
                thumb
            ) {

                const active =
                    String(
                        thumb.dataset.imageVariant
                    ) ===
                    String(
                        variation
                    );


                thumb.classList.toggle(
                    'border-[#c99128]',
                    active
                );


                thumb.classList.toggle(
                    'bg-[#fbf5e9]',
                    active
                );

            }
        );

    }


    variationButtons.forEach(
        function (
            button
        ) {

            button.addEventListener(
                'click',
                function () {

                    selectedVariation =
                        button.dataset.variation;


                    selectedVariationLabel.textContent =
                        selectedVariation;


                    updateMainProductImage(
                        selectedVariation
                    );


                    variationButtons.forEach(
                        function (
                            item
                        ) {

                            item.className =
                                'product-variation rounded-xl border border-[#e5ded4] bg-white px-4 py-2.5 text-[9px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]';

                        }
                    );


                    button.className =
                        'product-variation rounded-xl border border-[#c99128] bg-[#fbf5e9] px-4 py-2.5 text-[9px] font-semibold text-[#a8731f]';

                }
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | PRODUCT IMAGE VARIANTS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-image-variant]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        const variation =
                            button.dataset.imageVariant;


                        selectedVariation =
                            variation;


                        if (selectedVariationLabel) {

                            selectedVariationLabel.textContent =
                                variation;

                        }


                        variationButtons.forEach(
                            function (
                                item
                            ) {

                                const active =
                                    String(
                                        item.dataset.variation
                                    ) ===
                                    String(
                                        variation
                                    );


                                item.className =
                                    active
                                        ? 'product-variation inline-flex items-center gap-2 rounded-xl border border-[#c99128] bg-[#fbf5e9] px-3 py-2.5 text-[9px] font-semibold text-[#a8731f]'
                                        : 'product-variation inline-flex items-center gap-2 rounded-xl border border-[#e5ded4] bg-white px-3 py-2.5 text-[9px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]';

                            }
                        );


                        updateMainProductImage(
                            variation
                        );

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | FULL IMAGE VIEWER
    |--------------------------------------------------------------------------
    */

    function openProductImageViewer() {

        if (
            !imageViewer ||
            !mainImage
        ) {
            return;
        }


        viewerImage.src =
            mainImage.src;


        viewerImage.alt =
            mainImage.alt;


        viewerCaption.textContent =
            `${product.name} — ${selectedVariation}`;


        imageViewer.classList.remove(
            'hidden'
        );


        imageViewer.classList.add(
            'flex'
        );


        document.body.classList.add(
            'overflow-hidden'
        );

    }


    function closeProductImageViewer() {

        if (!imageViewer) {
            return;
        }


        imageViewer.classList.remove(
            'flex'
        );


        imageViewer.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    mainImageButton?.addEventListener(
        'click',
        openProductImageViewer
    );


    closeImageViewerButton?.addEventListener(
        'click',
        closeProductImageViewer
    );


    imageViewer?.addEventListener(
        'click',
        function (
            event
        ) {

            if (
                event.target ===
                imageViewer
            ) {

                closeProductImageViewer();

            }

        }
    );


    updateMainProductImage(
        selectedVariation
    );


    /*
    |--------------------------------------------------------------------------
    | QUANTITY
    |--------------------------------------------------------------------------
    */

    const quantityInput =
        document.getElementById(
            'productQty'
        );


    document
        .getElementById(
            'productQtyMinus'
        )
        ?.addEventListener(
            'click',
            function () {

                quantityInput.value =
                    Math.max(
                        1,
                        Number(
                            quantityInput.value ||
                            1
                        ) - 1
                    );

            }
        );


    document
        .getElementById(
            'productQtyPlus'
        )
        ?.addEventListener(
            'click',
            function () {

                quantityInput.value =
                    Math.min(
                        Number(
                            product.stock
                        ),
                        Number(
                            quantityInput.value ||
                            1
                        ) + 1
                    );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    function getCart() {

        try {

            const stored =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerCart'
                    ) || '[]'
                );


            return Array.isArray(
                stored
            )
                ? stored
                : [];

        } catch (
            error
        ) {

            return [];

        }

    }


    function saveCart(
        cart
    ) {

        localStorage.setItem(
            'sariBuyerCart',
            JSON.stringify(
                cart
            )
        );


        window.dispatchEvent(
            new Event(
                'sariBuyerCartUpdated'
            )
        );

    }


    function addToCart() {

        const quantity =
            Math.max(
                1,
                Math.min(
                    Number(
                        product.stock
                    ),
                    Number(
                        quantityInput.value ||
                        1
                    )
                )
            );


        const cart =
            getCart();


        const existing =
            cart.find(
                function (
                    item
                ) {

                    return (
                        String(
                            item.product_id
                        ) ===
                        String(
                            product.id
                        )
                        &&
                        item.variation ===
                        selectedVariation
                    );

                }
            );


        const originalPrice =
            Number(
                product.old_price ||
                product.price
            );


        const currentPrice =
            Number(
                product.price
            );


        const discountPercent =
            originalPrice >
            currentPrice
                ? Math.round(
                    (
                        (
                            originalPrice -
                            currentPrice
                        )
                        /
                        originalPrice
                    )
                    *
                    100
                )
                : 0;


        if (
            existing
        ) {

            existing.quantity +=
                quantity;


            existing.selected =
                true;


            existing.original_price =
                originalPrice;


            existing.price =
                currentPrice;


            existing.discount_percent =
                discountPercent;

        } else {

            cart.push({

                product_id:
                    product.id,

                name:
                    product.name,

                price:
                    currentPrice,

                original_price:
                    originalPrice,

                discount_percent:
                    discountPercent,

                image:
                    product.image,

                variation:
                    selectedVariation,

                quantity:
                    quantity,

                selected:
                    true,

                free_shipping:
                    product.free_shipping ??
                    false,

            });

        }


        saveCart(
            cart
        );


        showToast(
            `${product.name} (${selectedVariation}) × ${quantity} added to your cart.`,
            'Added to Cart'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | BUTTONS
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'productAddToCart'
        )
        ?.addEventListener(
            'click',
            function () {

                addToCart();

            }
        );


    document
        .getElementById(
            'productBuyNow'
        )
        ?.addEventListener(
            'click',
            function () {

                addToCart();


                window.location.href =
                    "{{ route('buyer.cart') }}";

            }
        );


    /*
    |--------------------------------------------------------------------------
    | BUYER REVIEWS
    |--------------------------------------------------------------------------
    */

    function renderReviews() {

        const reviews =
            getProductReviews();


        const averageElement =
            document.getElementById(
                'reviewAverage'
            );


        const totalElement =
            document.getElementById(
                'reviewTotal'
            );


        const countElement =
            document.getElementById(
                'detailReviewCount'
            );


        let average =
            Number(
                product.rating ||
                0
            );


        if (
            reviews.length > 0
        ) {

            average =
                reviews.reduce(
                    function (
                        sum,
                        review
                    ) {

                        return sum +
                            Number(
                                review.rating ||
                                0
                            );

                    },
                    0
                )
                /
                reviews.length;

        }


        averageElement.textContent =
            average.toFixed(
                1
            );


        totalElement.textContent =
            reviews.length;


        countElement.textContent =
            reviews.length;


        document.getElementById(
            'reviewAverageStars'
        ).innerHTML =
            stars(
                average
            );


        /*
        |--------------------------------------------------------------------------
        | BREAKDOWN
        |--------------------------------------------------------------------------
        */

        const breakdown =
            document.getElementById(
                'reviewBreakdown'
            );


        breakdown.innerHTML =
            '';


        for (
            let rating = 5;
            rating >= 1;
            rating--
        ) {

            const count =
                reviews.filter(
                    function (
                        review
                    ) {

                        return Number(
                            review.rating
                        ) ===
                        rating;

                    }
                ).length;


            const percent =
                reviews.length > 0
                    ? (
                        count /
                        reviews.length
                    )
                    *
                    100
                    : 0;


            const row =
                document.createElement(
                    'div'
                );


            row.className =
                'flex items-center gap-3';


            row.innerHTML =
                `
                    <span class="w-8 text-[8px] text-[#746b61]">
                        ${rating} ★
                    </span>


                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-[#eee7dd]">

                        <div
                            class="h-full rounded-full bg-[#d19a32]"
                            style="width:${percent}%"
                        ></div>

                    </div>


                    <span class="w-7 text-right text-[8px] text-[#958c80]">
                        ${count}
                    </span>
                `;


            breakdown.appendChild(
                row
            );

        }


        /*
        |--------------------------------------------------------------------------
        | REVIEW LIST
        |--------------------------------------------------------------------------
        */

        const list =
            document.getElementById(
                'reviewList'
            );


        const empty =
            document.getElementById(
                'reviewEmpty'
            );


        list.innerHTML =
            '';


        if (
            reviews.length ===
            0
        ) {

            empty.classList.remove(
                'hidden'
            );


            return;

        }


        empty.classList.add(
            'hidden'
        );


        reviews
            .slice()
            .reverse()
            .forEach(
                function (
                    review
                ) {

                    const card =
                        document.createElement(
                            'article'
                        );


                    const tags =
                        Array.isArray(
                            review.tags
                        )
                            ? review.tags
                            : [];


                    const images =
                        Array.isArray(
                            review.images
                        )
                            ? review.images
                            : [];


                    card.className =
                        'rounded-[18px] border border-[#eee8df] bg-[#fcfbf8] p-4 sm:p-5';


                    card.innerHTML =
                        `
                            <div class="flex items-start justify-between gap-4">

                                <div>

                                    <p class="text-[9px] font-semibold text-[#403930]">
                                        ${escapeHtml(
                                            review.buyer_name ||
                                            'SARI Buyer'
                                        )}
                                    </p>


                                    <div class="mt-1 flex items-center gap-2">

                                        <div class="flex text-[13px]">
                                            ${stars(
                                                review.rating
                                            )}
                                        </div>


                                        ${
                                            review.verified_purchase
                                                ? `
                                                    <span class="rounded-full bg-[#eef6f1] px-2 py-1 text-[6px] font-semibold text-[#56816a]">
                                                        Verified Purchase
                                                    </span>
                                                `
                                                : ''
                                        }

                                    </div>

                                </div>


                                <span class="text-[7px] text-[#a1988d]">

                                    ${
                                        review.created_at
                                            ? new Date(
                                                review.created_at
                                            ).toLocaleDateString(
                                                'en-PH'
                                            )
                                            : ''
                                    }

                                </span>

                            </div>


                            ${
                                review.variation
                                    ? `
                                        <p class="mt-2 text-[7px] text-[#998f83]">
                                            Variation: ${escapeHtml(
                                                review.variation
                                            )}
                                        </p>
                                    `
                                    : ''
                            }


                            ${
                                tags.length > 0
                                    ? `
                                        <div class="mt-3 flex flex-wrap gap-1.5">

                                            ${
                                                tags.map(
                                                    function (
                                                        tag
                                                    ) {

                                                        return `
                                                            <span class="rounded-full bg-[#fbf5e9] px-2.5 py-1 text-[7px] font-semibold text-[#8b7042]">
                                                                ${escapeHtml(
                                                                    tag
                                                                )}
                                                            </span>
                                                        `;

                                                    }
                                                ).join('')
                                            }

                                        </div>
                                    `
                                    : ''
                            }


                            ${
                                review.comment
                                    ? `
                                        <p class="mt-3 text-[9px] leading-5 text-[#675f55]">
                                            ${escapeHtml(
                                                review.comment
                                            )}
                                        </p>
                                    `
                                    : ''
                            }


                            ${
                                images.length > 0
                                    ? `
                                        <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">

                                            ${
                                                images.map(
                                                    function (
                                                        image
                                                    ) {

                                                        return `
                                                            <img
                                                                src="${image}"
                                                                alt="Buyer review photo"
                                                                class="aspect-square rounded-xl border border-[#e9e1d7] object-cover"
                                                            >
                                                        `;

                                                    }
                                                ).join('')
                                            }

                                        </div>
                                    `
                                    : ''
                            }
                        `;


                    list.appendChild(
                        card
                    );

                }
            );

    }


    renderReviews();


    /*
    |--------------------------------------------------------------------------
    | RECOMMENDED PRODUCTS
    |--------------------------------------------------------------------------
    */

    function renderRecommendations() {

        const container =
            document.getElementById(
                'recommendedProducts'
            );


        const recommended =
            products
                .filter(
                    function (
                        item
                    ) {

                        return String(
                            item.id
                        ) !==
                        String(
                            product.id
                        );

                    }
                )
                .sort(
                    function (
                        a,
                        b
                    ) {

                        const sameCategoryA =
                            a.category ===
                            product.category
                                ? 1
                                : 0;


                        const sameCategoryB =
                            b.category ===
                            product.category
                                ? 1
                                : 0;


                        if (
                            sameCategoryA !==
                            sameCategoryB
                        ) {

                            return sameCategoryB -
                                sameCategoryA;

                        }


                        return Number(
                            b.rating
                        )
                        -
                        Number(
                            a.rating
                        );

                    }
                )
                .slice(
                    0,
                    4
                );


        container.innerHTML =
            '';


        recommended.forEach(
            function (
                item
            ) {

                const oldPrice =
                    Number(
                        item.old_price ||
                        item.price
                    );


                const currentPrice =
                    Number(
                        item.price
                    );


                const card =
                    document.createElement(
                        'article'
                    );


                card.className =
                    'overflow-hidden rounded-[18px] border border-[#e9e3da] bg-white transition hover:-translate-y-1 hover:border-[#d9c8a8] hover:shadow-[0_14px_34px_rgba(68,52,28,0.08)]';


                card.innerHTML =
                    `
                        <button
                            type="button"
                            data-recommended-product="${escapeHtml(
                                String(
                                    item.id
                                )
                            )}"
                            class="block w-full text-left"
                        >

                            <div class="aspect-[1.18] overflow-hidden bg-[#f5f1e8]">

                                <img
                                    src="/${escapeHtml(
                                        item.image
                                    )}"
                                    alt="${escapeHtml(
                                        item.name
                                    )}"
                                    class="h-full w-full object-cover transition duration-500 hover:scale-[1.03]"
                                >

                            </div>


                            <div class="p-4">

                                <div class="flex items-center justify-between gap-2">

                                    <p class="truncate text-[10px] font-bold text-[#312b25]">
                                        ${escapeHtml(
                                            item.name
                                        )}
                                    </p>

                                </div>


                                <p class="mt-1 text-[8px] text-[#978e83]">
                                    ${escapeHtml(
                                        item.category
                                    )}
                                </p>


                                <div class="mt-3 flex items-end justify-between gap-2">

                                    <div>

                                        <p class="text-[14px] font-bold text-[#a8731f]">
                                            ₱${money(
                                                currentPrice
                                            )}
                                        </p>


                                        ${
                                            oldPrice >
                                            currentPrice
                                                ? `
                                                    <p class="text-[7px] text-[#aaa197] line-through">
                                                        ₱${money(
                                                            oldPrice
                                                        )}
                                                    </p>
                                                `
                                                : ''
                                        }

                                    </div>


                                    <span class="rounded-full bg-[#fbf5e9] px-2 py-1 text-[7px] font-semibold text-[#a8731f]">
                                        ★ ${Number(
                                            item.rating
                                        ).toFixed(1)}
                                    </span>

                                </div>

                            </div>

                        </button>
                    `;


                container.appendChild(
                    card
                );

            }
        );


        container
            .querySelectorAll(
                '[data-recommended-product]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            window.location.href =
                                "{{ url('/buyer/products') }}/" +
                                encodeURIComponent(
                                    button.dataset.recommendedProduct
                                );

                        }
                    );

                }
            );

    }


    renderRecommendations();


    /*
    |--------------------------------------------------------------------------
    | SCROLL TO REVIEWS
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'scrollToReviews'
        )
        ?.addEventListener(
            'click',
            function () {

                document
                    .getElementById(
                        'productReviews'
                    )
                    .scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

            }
        );


    /*
    |--------------------------------------------------------------------------
    | TOAST
    |--------------------------------------------------------------------------
    */

    function showToast(
        message,
        title = 'Cart Updated'
    ) {

        const toast =
            document.getElementById(
                'productDetailsToast'
            );


        document.getElementById(
            'productDetailsToastTitle'
        ).textContent =
            title;


        document.getElementById(
            'productDetailsToastText'
        ).textContent =
            message;


        toast.classList.remove(
            'hidden'
        );


        requestAnimationFrame(
            function () {

                toast.classList.remove(
                    'translate-y-2',
                    'opacity-0'
                );


                toast.classList.add(
                    'translate-y-0',
                    'opacity-100'
                );

            }
        );


        clearTimeout(
            toastTimer
        );


        toastTimer =
            setTimeout(
                function () {

                    toast.classList.remove(
                        'translate-y-0',
                        'opacity-100'
                    );


                    toast.classList.add(
                        'translate-y-2',
                        'opacity-0'
                    );


                    setTimeout(
                        function () {

                            toast.classList.add(
                                'hidden'
                            );

                        },
                        300
                    );

                },
                2200
            );

    }


    /*
    |--------------------------------------------------------------------------
    | ESCAPE
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function (
            event
        ) {

            if (
                event.key === 'Escape'
            ) {

                closeProductImageViewer();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | REVIEW STORAGE SYNC
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'storage',
        function (
            event
        ) {

            if (
                event.key ===
                'sariBuyerReviews'
            ) {

                renderReviews();

            }

        }
    );

});
</script>

@endsection