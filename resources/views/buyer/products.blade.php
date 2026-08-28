@extends('layouts.buyer')

@section('title', 'Shop Products — SARI')
@section('page-title', 'Shop Products')

@section('content')

@include('components.buyer.header')

@php

    /*
    |--------------------------------------------------------------------------
    | STATIC BUYER PRODUCT DATA
    |--------------------------------------------------------------------------
    |
    | Backend is NOT required yet.
    |
    | discount       = seller-style percentage discount
    | voucher         = claimable voucher metadata (no voucher code exposed)
    | free_shipping  = promotional indicator
    |
    | IMPORTANT:
    | IMPORTANT: actual voucher codes are not sent to the buyer in this prototype.
    | Only a voucher id + terms are stored client-side.
    |--------------------------------------------------------------------------
    */

    $categories = [
        [
            'name' => 'Food',
            'image' => 'images/cat-food.jpg',
        ],
        [
            'name' => 'Fashion',
            'image' => 'images/cat-fashion.jpg',
        ],
        [
            'name' => 'Beauty',
            'image' => 'images/cat-beauty.jpg',
        ],
        [
            'name' => 'Electronics',
            'image' => 'images/cat-electronics.jpg',
        ],
        [
            'name' => 'Home',
            'image' => 'images/cat-home.jpg',
        ],
        [
            'name' => 'Sports',
            'image' => 'images/cat-sports.jpg',
        ],
        [
            'name' => 'Lifestyle',
            'image' => 'images/cat-lifestyle.jpg',
        ],
        [
            'name' => 'Accessories',
            'image' => 'images/cat-accessories.jpg',
        ],
    ];


    $products = [

        [
            'id' => 1,
            'name' => 'Wireless Earbuds Pro',
            'category' => 'Electronics',
            'price' => 1299,
            'discount' => 10,
            'voucher' => [
                'id' => 'product-voucher-1',
                'type' => 'voucher',
                'benefit_type' => 'shipping',
                'value' => 50,
                'minimum' => 100,
                'label' => '₱50 OFF Shipping',
                'condition' => 'On orders ₱100+',
            ],
            'free_shipping' => true,
            'rating' => 4.8,
            'sold' => 124,
            'stock' => 18,
            'image' => 'images/cat-electronics.jpg',
            'badge' => 'Best Seller',
            'description' => 'Compact wireless earbuds with a charging case, clear audio, and everyday battery performance.',
            'variations' => [
                'Black',
                'White',
                'Beige',
            ],
        ],

        [
            'id' => 2,
            'name' => 'Canvas Everyday Tote',
            'category' => 'Fashion',
            'price' => 649,
            'discount' => 15,
            'voucher' => [
                'id' => 'product-voucher-2',
                'type' => 'voucher',
                'benefit_type' => 'shipping',
                'value' => 25,
                'minimum' => 50,
                'label' => '₱25 OFF Shipping',
                'condition' => 'On orders ₱50+',
            ],
            'free_shipping' => true,
            'rating' => 4.7,
            'sold' => 98,
            'stock' => 26,
            'image' => 'images/cat-fashion.jpg',
            'badge' => 'Popular',
            'description' => 'A lightweight everyday tote designed for school, errands, and casual trips.',
            'variations' => [
                'Natural',
                'Black',
                'Olive',
            ],
        ],

        [
            'id' => 3,
            'name' => 'Daily Glow Skincare Set',
            'category' => 'Beauty',
            'price' => 899,
            'discount' => 8,
            'voucher' => [
                'id' => 'product-voucher-3',
                'type' => 'voucher',
                'benefit_type' => 'shipping',
                'value' => 50,
                'minimum' => 100,
                'label' => '₱50 OFF Shipping',
                'condition' => 'On orders ₱100+',
            ],
            'free_shipping' => false,
            'rating' => 4.9,
            'sold' => 167,
            'stock' => 12,
            'image' => 'images/cat-beauty.jpg',
            'badge' => 'Top Rated',
            'description' => 'A simple skincare set for an easy everyday routine.',
            'variations' => [
                'Original',
                'Sensitive',
            ],
        ],

        [
            'id' => 4,
            'name' => 'Home Storage Basket',
            'category' => 'Home',
            'price' => 459,
            'discount' => 0,
            'voucher' => null,
            'free_shipping' => false,
            'rating' => 4.6,
            'sold' => 72,
            'stock' => 31,
            'image' => 'images/cat-home.jpg',
            'badge' => null,
            'description' => 'Neutral-toned storage basket for bedrooms, living spaces, and everyday organization.',
            'variations' => [
                'Small',
                'Medium',
                'Large',
            ],
        ],

        [
            'id' => 5,
            'name' => 'Crunchy Snack Bundle',
            'category' => 'Food',
            'price' => 399,
            'discount' => 12,
            'voucher' => [
                'id' => 'product-voucher-5',
                'type' => 'voucher',
                'benefit_type' => 'shipping',
                'value' => 25,
                'minimum' => 50,
                'label' => '₱25 OFF Shipping',
                'condition' => 'On orders ₱50+',
            ],
            'free_shipping' => true,
            'rating' => 4.8,
            'sold' => 215,
            'stock' => 40,
            'image' => 'images/cat-food.jpg',
            'badge' => 'Value Pack',
            'description' => 'A mixed snack bundle for sharing, study sessions, or quick bites.',
            'variations' => [
                'Classic',
                'Spicy',
            ],
        ],

        [
            'id' => 6,
            'name' => 'Active Sports Bottle',
            'category' => 'Sports',
            'price' => 529,
            'discount' => 5,
            'voucher' => [
                'id' => 'product-voucher-6',
                'type' => 'voucher',
                'benefit_type' => 'shipping',
                'value' => 25,
                'minimum' => 100,
                'label' => '₱25 OFF Shipping',
                'condition' => 'On orders ₱100+',
            ],
            'free_shipping' => false,
            'rating' => 4.5,
            'sold' => 61,
            'stock' => 22,
            'image' => 'images/cat-sports.jpg',
            'badge' => null,
            'description' => 'Reusable sports bottle with a practical grip and everyday carry size.',
            'variations' => [
                '500ml',
                '750ml',
                '1L',
            ],
        ],

        [
            'id' => 7,
            'name' => 'Minimal Desk Essentials',
            'category' => 'Lifestyle',
            'price' => 749,
            'discount' => 10,
            'voucher' => [
                'id' => 'product-voucher-7',
                'type' => 'voucher',
                'benefit_type' => 'shipping',
                'value' => 50,
                'minimum' => 100,
                'label' => '₱50 OFF Shipping',
                'condition' => 'On orders ₱100+',
            ],
            'free_shipping' => true,
            'rating' => 4.7,
            'sold' => 84,
            'stock' => 15,
            'image' => 'images/cat-lifestyle.jpg',
            'badge' => 'Trending',
            'description' => 'A clean set of practical desk accessories for study and everyday work.',
            'variations' => [
                'Sand',
                'Charcoal',
            ],
        ],

        [
            'id' => 8,
            'name' => 'Everyday Accessories Set',
            'category' => 'Accessories',
            'price' => 579,
            'discount' => 0,
            'voucher' => null,
            'free_shipping' => false,
            'rating' => 4.6,
            'sold' => 49,
            'stock' => 20,
            'image' => 'images/cat-accessories.jpg',
            'badge' => null,
            'description' => 'Simple accessories selected for everyday outfits and casual styling.',
            'variations' => [
                'Gold',
                'Silver',
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | HUILISHI — PLAID POLO
        |--------------------------------------------------------------------------
        */
        [
            'id' => 9,
            'shop_slug' => 'huilishi',
            'shop_name' => 'HUILISHI FASHION',
            'name' => 'Huilishi Box Fit Polo for Men — Plaid Cotton Short Sleeve',
            'category' => 'Fashion',
            'price' => 249,
            'discount' => 36,
            'voucher' => [
                'id' => 'product-voucher-9',
                'type' => 'voucher',
                'benefit_type' => 'percentage',
                'value' => 10,
                'minimum' => 500,
                'label' => '10% OFF',
                'condition' => 'On orders ₱500+',
            ],
            'free_shipping' => true,
            'rating' => 4.8,
            'sold' => 128,
            'stock' => 35,
            'image' => 'images/huilishi/plaid polo/main (black).png',
            'badge' => 'Huilishi • Preferred',
            'description' => 'A relaxed box-fit polo made for casual everyday styling. Lightweight cotton fabric with a Korean-inspired silhouette.',
            'variations' => [
                'Black',
                'Blue',
                'Brown',
            ],
            'sizes' => [
                'M',
                'L',
                'XL',
            ],
            'variant_images' => [
                'Black' => 'images/huilishi/plaid polo/main (black).png',
                'Blue' => 'images/huilishi/plaid polo/blue.png',
                'Brown' => 'images/huilishi/plaid polo/brown.png',
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | HUILISHI — RETRO POLO
        |--------------------------------------------------------------------------
        */
        [
            'id' => 10,
            'shop_slug' => 'huilishi',
            'shop_name' => 'HUILISHI FASHION',
            'name' => 'Huilishi Box Fit Retro Polo for Men — Cotton Short Sleeve',
            'category' => 'Fashion',
            'price' => 280,
            'discount' => 44,
            'voucher' => [
                'id' => 'product-voucher-10',
                'type' => 'voucher',
                'benefit_type' => 'shipping',
                'value' => 50,
                'minimum' => 100,
                'label' => '₱50 OFF Shipping',
                'condition' => 'On orders ₱100+',
            ],
            'free_shipping' => true,
            'rating' => 4.7,
            'sold' => 91,
            'stock' => 27,
            'image' => 'images/huilishi/retro polo/main-brown.png',
            'badge' => 'Huilishi • Preferred',
            'description' => 'A relaxed retro-inspired polo with a soft cotton feel and easy everyday fit.',
            'variations' => [
                'Brown',
                'Pink',
                'Green',
            ],
            'sizes' => [
                'M',
                'L',
                'XL',
            ],
            'variant_images' => [
                'Brown' => 'images/huilishi/retro polo/main-brown.png',
                'Pink' => 'images/huilishi/retro polo/pink.png',
                'Green' => 'images/huilishi/retro polo/green.png',
            ],
        ],

    ];

@endphp


<main class="mx-auto w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">

    {{-- =========================================================
         PAGE INTRO
    ========================================================== --}}
    <section class="rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <div class="inline-flex items-center gap-2 rounded-full border border-[#eadfc9] bg-[#fbf5e9] px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#a8731f]">

                    <span class="h-1.5 w-1.5 rounded-full bg-[#d9930a]"></span>

                    SARI Marketplace

                </div>


                <h1 class="mt-3 text-[24px] font-bold tracking-[-0.035em] text-[#28221b] sm:text-[28px]">
                    Shop Products
                </h1>


                <p class="mt-2 max-w-[760px] text-[10px] leading-5 text-[#91887d] sm:text-[11px]">
                    Browse products, compare prices, discover discounts,
                    and claim available vouchers before checkout.
                </p>

            </div>


            <div class="rounded-[16px] border border-[#ece6dd] bg-[#fcfbf8] px-4 py-3">

                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                    Marketplace
                </p>

                <p
                    id="topResultCount"
                    class="mt-1 text-[18px] font-bold text-[#302a24]"
                >
                    {{ count($products) }}
                </p>

                <p class="text-[7px] text-[#958c80]">
                    available products
                </p>

            </div>

        </div>

    </section>


    {{-- =========================================================
         SEARCH RESULT NOTICE
    ========================================================== --}}
    @if (request('search'))

        <section class="mt-5 rounded-[18px] border border-[#eadfc9] bg-[#fbf5e9] p-4 sm:p-5">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-start gap-3">

                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-[#a8731f]">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                            Search Results
                        </p>

                        <p class="mt-1 text-[11px] font-bold text-[#3f3830]">
                            Results for "{{ request('search') }}"
                        </p>

                        <p class="mt-1 text-[8px] leading-4 text-[#8f8477]">
                            Matching products from across the SARI marketplace.
                        </p>
                    </div>

                </div>

                <a
                    href="{{ route('buyer.products') }}"
                    class="inline-flex h-9 items-center justify-center rounded-xl border border-[#dfd5c7] bg-white px-4 text-[8px] font-semibold text-[#62594e] transition hover:bg-[#fffaf1]"
                >
                    Clear Search
                </a>

            </div>

        </section>

    @endif


    {{-- =========================================================
         MOBILE FILTER BAR
    ========================================================== --}}
    <section class="mt-5 lg:hidden">

        <div class="rounded-[18px] border border-[#ebe4da] bg-white p-4">

            <div class="flex items-center justify-between gap-3">

                <div>

                    <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                        Browse
                    </p>

                    <p
                        id="mobileFilterSummary"
                        class="mt-1 text-[10px] font-semibold text-[#403930]"
                    >
                        All Products
                    </p>

                </div>


                <button
                    id="openMobileFilters"
                    type="button"
                    class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#c99128] px-4 text-[9px] font-semibold text-white transition hover:bg-[#b47e1e]"
                >

                    <svg
                        viewBox="0 0 24 24"
                        class="h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M4 6h16"></path>
                        <path d="M7 12h10"></path>
                        <path d="M10 18h4"></path>
                    </svg>

                    Filters

                    <span
                        id="mobileFilterCount"
                        class="hidden min-w-[18px] rounded-full bg-white/20 px-1.5 py-0.5 text-[7px] text-white"
                    >
                        0
                    </span>

                </button>

            </div>

        </div>

    </section>


    {{-- =========================================================
         RELATED SHOP RESULTS
    ========================================================== --}}
    @if (request('search') && str_contains(strtolower(request('search')), 'huilishi'))

        <section class="mt-5 overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">

            <div class="border-b border-[#eee8df] p-5 sm:p-6">

                <div class="flex items-center justify-between gap-4">

                    <div>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                            Shops Related To
                        </p>

                        <h2 class="mt-1 text-[15px] font-bold text-[#28221b]">
                            "{{ request('search') }}"
                        </h2>
                    </div>

                    <span class="hidden text-[8px] text-[#958c80] sm:block">
                        1 matching shop
                    </span>

                </div>

            </div>

            <div class="p-5 sm:p-6">

                <button
                    type="button"
                    id="huilishiSearchShopCard"
                    class="group w-full rounded-[18px] border border-[#e9e1d6] bg-[#fcfbf8] p-4 text-left transition hover:-translate-y-0.5 hover:border-[#d8c7a7] hover:bg-white hover:shadow-[0_12px_28px_rgba(68,52,28,0.07)] sm:p-5"
                >

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        <div class="flex items-center gap-4">

                            <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-[18px] border border-[#e5dac7] bg-white">
                                <img
                                    src="{{ asset('images/huilishi/huilishi-logo.png') }}"
                                    alt="Huilishi"
                                    class="h-full w-full object-contain p-2"
                                >
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-[13px] font-bold text-[#312b25]">
                                        HUILISHI FASHION
                                    </p>
                                    <span class="rounded-md bg-[#c99128] px-2 py-1 text-[6px] font-bold text-white">
                                        Preferred
                                    </span>
                                </div>

                                <p class="mt-1 text-[8px] text-[#857b70]">
                                    huilishi10
                                </p>

                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    <span class="text-[8px] font-semibold text-[#a8731f]">
                                        ★ 4.8
                                    </span>
                                    <span class="text-[8px] text-[#91887d]">
                                        1M Ratings
                                    </span>
                                    <span class="h-1 w-1 rounded-full bg-[#cfc5b7]"></span>
                                    <span class="text-[8px] text-[#91887d]">
                                        465.1K Followers
                                    </span>
                                </div>
                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

                            <div>
                                <p class="text-[7px] text-[#91887d]">Products</p>
                                <p class="mt-1 text-[10px] font-bold text-[#3f3830]">327</p>
                            </div>

                            <div>
                                <p class="text-[7px] text-[#91887d]">Rating</p>
                                <p class="mt-1 text-[10px] font-bold text-[#a8731f]">4.8</p>
                            </div>

                            <div>
                                <p class="text-[7px] text-[#91887d]">Response</p>
                                <p class="mt-1 text-[10px] font-bold text-[#56816a]">89%</p>
                            </div>

                            <div>
                                <p class="text-[7px] text-[#91887d]">Reply</p>
                                <p class="mt-1 text-[9px] font-bold text-[#3f3830]">Within hours</p>
                            </div>

                        </div>

                        <div class="hidden h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#fbf5e9] text-[#a8731f] transition group-hover:translate-x-1 lg:grid">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m9 18 6-6-6-6"></path>
                            </svg>
                        </div>

                    </div>

                </button>

            </div>

        </section>

    @endif


    {{-- =========================================================
         PRODUCT AREA
    ========================================================== --}}
    <section class="mt-5">

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-[250px_minmax(0,1fr)]">


            {{-- =================================================
                 FILTER SIDEBAR
            ================================================== --}}
            <aside class="hidden h-fit lg:block">

                <div class="sticky top-24 overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">


                    {{-- FILTER HEADER --}}
                    <div class="border-b border-[#eee8df] p-5">

                        <div class="flex items-center justify-between gap-3">

                            <div>

                                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                                    Search Filter
                                </p>

                                <h2 class="mt-1 text-[15px] font-bold text-[#28221b]">
                                    Filters
                                </h2>

                            </div>


                            <button
                                id="clearAllFilters"
                                type="button"
                                class="text-[8px] font-semibold text-[#a8731f] transition hover:text-[#805513]"
                            >
                                Clear All
                            </button>

                        </div>

                    </div>


                    {{-- CATEGORY --}}
                    <div class="border-b border-[#eee8df] p-5">

                        <button
                            type="button"
                            data-filter-section-toggle="category"
                            class="flex w-full items-center justify-between gap-3"
                        >

                            <span class="text-[10px] font-bold text-[#403930]">
                                Category
                            </span>

                            <svg
                                data-section-icon="category"
                                viewBox="0 0 24 24"
                                class="h-3.5 w-3.5 text-[#857c71]"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>

                        </button>


                        <div
                            id="filterSectionCategory"
                            class="mt-4 space-y-1"
                        >

                            <button
                                type="button"
                                data-filter-category=""
                                class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-[9px] transition hover:bg-[#fcf8f1]"
                            >

                                <span>
                                    All Categories
                                </span>

                                <span
                                    data-category-check=""
                                    class="hidden text-[#a8731f]"
                                >
                                    ✓
                                </span>

                            </button>


                            @foreach ($categories as $category)

                                <button
                                    type="button"
                                    data-filter-category="{{ $category['name'] }}"
                                    class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-[9px] transition hover:bg-[#fcf8f1]"
                                >

                                    <span>
                                        {{ $category['name'] }}
                                    </span>

                                    <span
                                        data-category-check="{{ $category['name'] }}"
                                        class="hidden text-[#a8731f]"
                                    >
                                        ✓
                                    </span>

                                </button>

                            @endforeach

                        </div>

                    </div>


                    {{-- PRICE --}}
                    <div class="border-b border-[#eee8df] p-5">

                        <button
                            type="button"
                            data-filter-section-toggle="price"
                            class="flex w-full items-center justify-between gap-3"
                        >

                            <span class="text-[10px] font-bold text-[#403930]">
                                Price Range
                            </span>

                            <svg
                                data-section-icon="price"
                                viewBox="0 0 24 24"
                                class="h-3.5 w-3.5 text-[#857c71]"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>

                        </button>


                        <div
                            id="filterSectionPrice"
                            class="mt-4"
                        >

                            <div class="grid grid-cols-2 gap-2">

                                <div class="relative">

                                    <span class="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[8px] text-[#a1988d]">
                                        ₱
                                    </span>

                                    <input
                                        id="minPrice"
                                        type="number"
                                        min="0"
                                        placeholder="Min"
                                        class="h-9 w-full rounded-xl border border-[#e6dfd5] bg-[#fcfbf9] pl-6 pr-2 text-[9px] outline-none focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10"
                                    >

                                </div>


                                <div class="relative">

                                    <span class="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[8px] text-[#a1988d]">
                                        ₱
                                    </span>

                                    <input
                                        id="maxPrice"
                                        type="number"
                                        min="0"
                                        placeholder="Max"
                                        class="h-9 w-full rounded-xl border border-[#e6dfd5] bg-[#fcfbf9] pl-6 pr-2 text-[9px] outline-none focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10"
                                    >

                                </div>

                            </div>


                            <button
                                id="applyPriceFilter"
                                type="button"
                                class="mt-2 h-9 w-full rounded-xl border border-[#e1d6c6] bg-white text-[8px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
                            >
                                Apply Price
                            </button>

                        </div>

                    </div>


                    {{-- RATING --}}
                    <div class="border-b border-[#eee8df] p-5">

                        <button
                            type="button"
                            data-filter-section-toggle="rating"
                            class="flex w-full items-center justify-between gap-3"
                        >

                            <span class="text-[10px] font-bold text-[#403930]">
                                Rating
                            </span>

                            <svg
                                data-section-icon="rating"
                                viewBox="0 0 24 24"
                                class="h-3.5 w-3.5 text-[#857c71]"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>

                        </button>


                        <div
                            id="filterSectionRating"
                            class="mt-4 space-y-2"
                        >

                            @foreach ([4, 3, 2] as $rating)

                                <label class="flex cursor-pointer items-center gap-2">

                                    <input
                                        type="radio"
                                        name="ratingFilter"
                                        value="{{ $rating }}"
                                        class="h-3.5 w-3.5 accent-[#c99128]"
                                    >

                                    <span class="text-[9px] text-[#665e54]">

                                        <span class="text-[#d19a32]">
                                            ★★★★★
                                        </span>

                                        <span class="ml-1">
                                            {{ $rating }} & up
                                        </span>

                                    </span>

                                </label>

                            @endforeach


                            <label class="flex cursor-pointer items-center gap-2">

                                <input
                                    type="radio"
                                    name="ratingFilter"
                                    value=""
                                    checked
                                    class="h-3.5 w-3.5 accent-[#c99128]"
                                >

                                <span class="text-[9px] text-[#665e54]">
                                    Any Rating
                                </span>

                            </label>

                        </div>

                    </div>


                    {{-- AVAILABILITY --}}
                    <div class="border-b border-[#eee8df] p-5">

                        <button
                            type="button"
                            data-filter-section-toggle="availability"
                            class="flex w-full items-center justify-between gap-3"
                        >

                            <span class="text-[10px] font-bold text-[#403930]">
                                Availability
                            </span>

                            <svg
                                data-section-icon="availability"
                                viewBox="0 0 24 24"
                                class="h-3.5 w-3.5 text-[#857c71]"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>

                        </button>


                        <div
                            id="filterSectionAvailability"
                            class="mt-4"
                        >

                            <label class="flex cursor-pointer items-center gap-2">

                                <input
                                    id="inStockFilter"
                                    type="checkbox"
                                    class="h-3.5 w-3.5 rounded accent-[#c99128]"
                                >

                                <span class="text-[9px] text-[#665e54]">
                                    In Stock Only
                                </span>

                            </label>

                        </div>

                    </div>


                    {{-- VARIATIONS --}}
                    <div class="p-5">

                        <button
                            type="button"
                            data-filter-section-toggle="variation"
                            class="flex w-full items-center justify-between gap-3"
                        >

                            <span class="text-[10px] font-bold text-[#403930]">
                                Size / Variation
                            </span>

                            <svg
                                data-section-icon="variation"
                                viewBox="0 0 24 24"
                                class="h-3.5 w-3.5 text-[#857c71]"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>

                        </button>


                        <div
                            id="filterSectionVariation"
                            class="mt-4"
                        >

                            <div
                                id="variationFilters"
                                class="flex flex-wrap gap-2"
                            ></div>

                        </div>

                    </div>

                </div>

            </aside>


            {{-- =================================================
                 RIGHT SIDE
            ================================================== --}}
            <div class="min-w-0">


                {{-- TOOLBAR --}}
                <div class="rounded-[22px] border border-[#ebe4da] bg-white p-4 sm:p-5">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <span
                                    id="activeCategoryBadge"
                                    class="hidden rounded-full bg-[#fbf5e9] px-2.5 py-1 text-[8px] font-semibold text-[#a8731f]"
                                ></span>

                                <p class="text-[9px] text-[#91887d]">

                                    <span
                                        id="toolbarResultCount"
                                        class="font-semibold text-[#5d554b]"
                                    >
                                        {{ count($products) }}
                                    </span>

                                    results

                                </p>

                            </div>


                            <p class="mt-1 text-[8px] text-[#a1988d]">
                                Search, filter, sort, and discover product promotions.
                            </p>

                        </div>


                        <div class="flex flex-col gap-2 sm:flex-row">

                            {{-- SEARCH --}}
                            <div class="relative">

                                <svg
                                    viewBox="0 0 24 24"
                                    class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9e968b]"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m20 20-4-4"></path>
                                </svg>


                                <input
                                    id="buyerProductSearch"
                                    type="search"
                                    value="{{ request('search') }}"
                                    placeholder="Search products..."
                                    class="h-10 w-full rounded-xl border border-[#e6dfd5] bg-[#fcfbf9] pl-10 pr-4 text-[10px] outline-none placeholder:text-[#a89f92] focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10 sm:w-[220px]"
                                >

                            </div>


                            {{-- SORT --}}
                            <select
                                id="buyerSort"
                                class="h-10 rounded-xl border border-[#e6dfd5] bg-white px-3 text-[10px] text-[#625a50] outline-none focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10"
                            >

                                <option value="featured">
                                    Sort: Featured
                                </option>

                                <option value="latest">
                                    Sort: Latest
                                </option>

                                <option value="price-low">
                                    Sort: Price Low to High
                                </option>

                                <option value="price-high">
                                    Sort: Price High to Low
                                </option>

                                <option value="rating">
                                    Sort: Highest Rated
                                </option>

                                <option value="sold">
                                    Sort: Most Sold
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     PRODUCT GRID
                ================================================== --}}
                <div
                    id="buyerProductGrid"
                    class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3"
                >

                    @foreach ($products as $product)

                        @php

                            $discount =
                                max(
                                    0,
                                    min(
                                        100,
                                        (float) ($product['discount'] ?? 0)
                                    )
                                );


                            $originalPrice =
                                (float) $product['price'];


                            $discountAmount =
                                round(
                                    $originalPrice *
                                    ($discount / 100),
                                    2
                                );


                            $finalPrice =
                                round(
                                    $originalPrice -
                                    $discountAmount,
                                    2
                                );

                        @endphp


                        <article
                            data-product-card
                            data-product-id="{{ $product['id'] }}"
                            data-product-name="{{ strtolower($product['name']) }}"
                            data-product-category="{{ strtolower($product['category']) }}"
                            data-product-price="{{ $finalPrice }}"
                            data-product-original-price="{{ $originalPrice }}"
                            data-product-discount="{{ $discount }}"
                            data-product-rating="{{ $product['rating'] }}"
                            data-product-sold="{{ $product['sold'] }}"
                            data-product-stock="{{ $product['stock'] }}"
                            data-product-voucher="{{ $product['voucher']['id'] ?? '' }}"
                            data-product-voucher-minimum="{{ $product['voucher']['minimum'] ?? '' }}"
                            data-product-voucher-value="{{ $product['voucher']['value'] ?? '' }}"
                            data-product-free-shipping="{{ !empty($product['free_shipping']) ? '1' : '0' }}"
                            data-product-variations="{{ strtolower(implode('|', $product['variations'])) }}"
                            class="overflow-hidden rounded-[18px] border border-[#e9e3da] bg-white transition duration-300 hover:-translate-y-1 hover:border-[#d9c8a8] hover:shadow-[0_14px_34px_rgba(68,52,28,0.08)]"
                        >


                            {{-- PRODUCT IMAGE --}}
                            <button
                                type="button"
                                data-open-product="{{ $product['id'] }}"
                                class="group block w-full text-left"
                            >

                                <div class="relative aspect-[1.18] overflow-hidden bg-[#f5f1e8]">

                                    <img
                                        src="{{ asset($product['image']) }}"
                                        alt="{{ $product['name'] }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                                    >


                                    {{-- PRODUCT BADGE --}}
                                    @if ($product['badge'])

                                        <span class="absolute left-3 top-3 rounded-full border border-[#eadfc9] bg-[#fffdf8]/95 px-2.5 py-1 text-[7px] font-bold text-[#a8731f] shadow-sm">
                                            {{ $product['badge'] }}
                                        </span>

                                    @endif


                                    {{-- DISCOUNT --}}
                                    @if ($discount > 0)

                                        <span class="absolute right-3 top-3 rounded-full bg-[#d9930a] px-2.5 py-1 text-[7px] font-bold text-white shadow-sm">
                                            {{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}% OFF
                                        </span>

                                    @endif

                                </div>

                            </button>


                            {{-- PRODUCT DETAILS --}}
                            <div class="p-4">


                                {{-- TITLE --}}
                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <button
                                            type="button"
                                            data-open-product="{{ $product['id'] }}"
                                            class="block max-w-full truncate text-left text-[11px] font-bold text-[#312b25] transition hover:text-[#a8731f]"
                                        >
                                            {{ $product['name'] }}
                                        </button>


                                        <p class="mt-1 text-[8px] text-[#978e83]">
                                            {{ $product['category'] }}
                                            •
                                            {{ $product['sold'] }} sold
                                        </p>

                                    </div>


                                    <span class="shrink-0 rounded-full bg-[#fbf5e9] px-2 py-1 text-[7px] font-semibold text-[#a8731f]">
                                        ★ {{ number_format($product['rating'], 1) }}
                                    </span>

                                </div>


                                {{-- PRICE --}}
                                <div class="mt-4">

                                    <div class="flex flex-wrap items-end gap-2">

                                        <p class="text-[16px] font-bold text-[#a8731f]">
                                            ₱{{ number_format($finalPrice, 2) }}
                                        </p>


                                        @if ($discount > 0)

                                            <span class="text-[8px] text-[#aaa197] line-through">
                                                ₱{{ number_format($originalPrice, 2) }}
                                            </span>

                                        @endif

                                    </div>


                                    @if ($discount > 0)

                                        <p class="mt-1 text-[8px] font-semibold text-[#56816a]">
                                            Save ₱{{ number_format($discountAmount, 2) }}
                                        </p>

                                    @endif

                                </div>


                                {{-- PROMOTION INDICATORS --}}
                                @if (
                                    $discount > 0 ||
                                    !empty($product['voucher']) ||
                                    !empty($product['free_shipping'])
                                )

                                    <div class="mt-3 flex flex-wrap gap-1.5">


                                        {{-- FREE SHIPPING --}}
                                        @if (!empty($product['free_shipping']))

                                            <span
                                                class="
                                                    inline-flex
                                                    items-center gap-1
                                                    rounded-md
                                                    bg-[#f3f8f5]
                                                    px-2 py-1
                                                    text-[7px]
                                                    font-semibold
                                                    text-[#56816a]
                                                "
                                            >

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    class="h-3 w-3"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path d="M3 6h11v10H3z"></path>
                                                    <path d="M14 9h4l3 3v4h-7z"></path>
                                                    <circle cx="7" cy="18" r="1.5"></circle>
                                                    <circle cx="18" cy="18" r="1.5"></circle>
                                                </svg>

                                                Free Shipping

                                            </span>

                                        @endif


                                        {{-- DISCOUNT --}}
                                        @if ($discount > 0)

                                            <span
                                                class="
                                                    inline-flex
                                                    rounded-md
                                                    bg-[#fbf5e9]
                                                    px-2 py-1
                                                    text-[7px]
                                                    font-semibold
                                                    text-[#a8731f]
                                                "
                                            >
                                                {{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}% OFF
                                            </span>

                                        @endif


                                        {{-- VOUCHER --}}
                                        @if (!empty($product['voucher']))

                                            <span
                                                class="
                                                    inline-flex
                                                    items-center gap-1
                                                    rounded-md
                                                    border border-[#eadfc9]
                                                    bg-white
                                                    px-2 py-1
                                                    text-[7px]
                                                    font-semibold
                                                    text-[#8c7448]
                                                "
                                            >

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    class="h-3 w-3"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path d="M20 12v7H4v-7"></path>
                                                    <path d="M2 7h20v5H2z"></path>
                                                    <path d="M12 7v12"></path>
                                                </svg>

                                                Voucher Available

                                            </span>

                                        @endif


                                    </div>

                                @endif


                                {{-- STOCK + ADD --}}
                                <div class="mt-4 flex items-end justify-between gap-3">

                                    <div>

                                        <p
                                            class="text-[8px] {{ $product['stock'] <= 15 ? 'text-[#ad5f5f]' : 'text-[#56816a]' }}"
                                        >
                                            {{ $product['stock'] }} in stock
                                        </p>

                                    </div>


                                    <button
                                        type="button"
                                        data-quick-add="{{ $product['id'] }}"
                                        class="grid h-10 w-10 place-items-center rounded-xl bg-[#c99128] text-white shadow-[0_8px_18px_rgba(201,145,40,0.16)] transition hover:-translate-y-0.5 hover:bg-[#b47e1e]"
                                        aria-label="Customize {{ $product['name'] }}"
                                        title="Choose variation and quantity"
                                    >

                                        <svg
                                            viewBox="0 0 24 24"
                                            class="h-4 w-4"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.9"
                                        >
                                            <path d="M12 5v14"></path>
                                            <path d="M5 12h14"></path>
                                        </svg>

                                    </button>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>


                {{-- EMPTY --}}
                <div
                    id="buyerProductEmpty"
                    class="mt-4 hidden rounded-[22px] border border-[#ebe4da] bg-white px-6 py-14 text-center"
                >

                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#fbf5e9] text-[#a8731f]">

                        <svg
                            viewBox="0 0 24 24"
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>

                    </div>


                    <p class="mt-4 text-[11px] font-bold text-[#4f473e]">
                        No products match your filters
                    </p>


                    <p class="mt-1 text-[9px] text-[#958c80]">
                        Try changing your category, price range, rating, or availability.
                    </p>


                    <button
                        id="clearProductFilters"
                        type="button"
                        class="mt-4 inline-flex h-10 items-center justify-center rounded-xl bg-[#c99128] px-4 text-[9px] font-semibold text-white transition hover:bg-[#b47e1e]"
                    >
                        Clear Filters
                    </button>

                </div>


                {{-- FOOTER --}}
                <div class="mt-4 flex items-center justify-between rounded-[18px] border border-[#ebe4da] bg-white px-5 py-4">

                    <p class="text-[9px] text-[#91887d]">

                        Showing

                        <span
                            id="buyerResultCount"
                            class="font-semibold text-[#5d554b]"
                        >
                            {{ count($products) }}
                        </span>

                        products

                    </p>


                    <button
                        id="showAllProducts"
                        type="button"
                        class="text-[9px] font-semibold text-[#a8731f] transition hover:text-[#805513]"
                    >
                        Reset Filters →
                    </button>

                </div>

            </div>

        </div>

    </section>

</main>


{{-- =========================================================
     MOBILE FILTER DRAWER
========================================================= --}}
<div
    id="mobileFilterDrawer"
    class="fixed inset-0 z-[90] hidden"
>

    <div
        id="mobileFilterOverlay"
        class="absolute inset-0 bg-black/30 backdrop-blur-[1px]"
    ></div>


    <aside
        class="
            absolute right-0 top-0
            flex h-full
            w-[340px]
            max-w-[90vw]
            flex-col
            border-l border-[#eee4d3]
            bg-[#fffdf8]
            shadow-[0_24px_70px_rgba(44,34,22,0.15)]
        "
    >

        <div class="flex min-h-[76px] items-center justify-between border-b border-[#eee4d3] px-5">

            <div>

                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                    Product Filters
                </p>

                <h2 class="mt-1 text-[15px] font-bold text-[#28221b]">
                    Narrow Results
                </h2>

            </div>


            <button
                id="closeMobileFilters"
                type="button"
                class="grid h-10 w-10 place-items-center rounded-xl border border-[#e8dfd0] bg-white text-[#6e6558] transition hover:bg-[#f7eedf] hover:text-[#b97805]"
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


        <div class="flex-1 overflow-y-auto p-5">

            {{-- CATEGORY --}}
            <div class="border-b border-[#eee8df] pb-5">

                <p class="text-[10px] font-bold text-[#403930]">
                    Category
                </p>


                <div class="mt-3 space-y-1">

                    <button
                        type="button"
                        data-filter-category-mobile=""
                        class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-[9px] transition hover:bg-[#fcf8f1]"
                    >

                        <span>
                            All Categories
                        </span>

                        <span
                            data-category-check-mobile=""
                            class="hidden text-[#a8731f]"
                        >
                            ✓
                        </span>

                    </button>


                    @foreach ($categories as $category)

                        <button
                            type="button"
                            data-filter-category-mobile="{{ $category['name'] }}"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-[9px] transition hover:bg-[#fcf8f1]"
                        >

                            <span>
                                {{ $category['name'] }}
                            </span>

                            <span
                                data-category-check-mobile="{{ $category['name'] }}"
                                class="hidden text-[#a8731f]"
                            >
                                ✓
                            </span>

                        </button>

                    @endforeach

                </div>

            </div>


            {{-- PRICE --}}
            <div class="border-b border-[#eee8df] py-5">

                <p class="text-[10px] font-bold text-[#403930]">
                    Price Range
                </p>


                <div class="mt-3 grid grid-cols-2 gap-2">

                    <div class="relative">

                        <span class="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[8px] text-[#a1988d]">
                            ₱
                        </span>

                        <input
                            id="mobileMinPrice"
                            type="number"
                            min="0"
                            placeholder="Min"
                            class="h-9 w-full rounded-xl border border-[#e6dfd5] bg-white pl-6 pr-2 text-[9px] outline-none focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10"
                        >

                    </div>


                    <div class="relative">

                        <span class="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[8px] text-[#a1988d]">
                            ₱
                        </span>

                        <input
                            id="mobileMaxPrice"
                            type="number"
                            min="0"
                            placeholder="Max"
                            class="h-9 w-full rounded-xl border border-[#e6dfd5] bg-white pl-6 pr-2 text-[9px] outline-none focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10"
                        >

                    </div>

                </div>

            </div>


            {{-- RATING --}}
            <div class="border-b border-[#eee8df] py-5">

                <p class="text-[10px] font-bold text-[#403930]">
                    Rating
                </p>


                <div class="mt-3 space-y-2">

                    @foreach ([4, 3, 2] as $rating)

                        <label class="flex cursor-pointer items-center gap-2">

                            <input
                                type="radio"
                                name="mobileRatingFilter"
                                value="{{ $rating }}"
                                class="h-3.5 w-3.5 accent-[#c99128]"
                            >

                            <span class="text-[9px] text-[#665e54]">

                                <span class="text-[#d19a32]">
                                    ★★★★★
                                </span>

                                <span class="ml-1">
                                    {{ $rating }} & up
                                </span>

                            </span>

                        </label>

                    @endforeach


                    <label class="flex cursor-pointer items-center gap-2">

                        <input
                            type="radio"
                            name="mobileRatingFilter"
                            value=""
                            checked
                            class="h-3.5 w-3.5 accent-[#c99128]"
                        >

                        <span class="text-[9px] text-[#665e54]">
                            Any Rating
                        </span>

                    </label>

                </div>

            </div>


            {{-- AVAILABILITY --}}
            <div class="border-b border-[#eee8df] py-5">

                <p class="text-[10px] font-bold text-[#403930]">
                    Availability
                </p>


                <label class="mt-3 flex cursor-pointer items-center gap-2">

                    <input
                        id="mobileInStockFilter"
                        type="checkbox"
                        class="h-3.5 w-3.5 rounded accent-[#c99128]"
                    >

                    <span class="text-[9px] text-[#665e54]">
                        In Stock Only
                    </span>

                </label>

            </div>


            {{-- VARIATION --}}
            <div class="py-5">

                <p class="text-[10px] font-bold text-[#403930]">
                    Size / Variation
                </p>


                <div
                    id="mobileVariationFilters"
                    class="mt-3 flex flex-wrap gap-2"
                ></div>

            </div>

        </div>


        <div class="border-t border-[#eee4d3] bg-[#fffdf8] p-4">

            <div class="grid grid-cols-2 gap-2">

                <button
                    id="mobileClearFilters"
                    type="button"
                    class="h-11 rounded-xl border border-[#e1d6c6] bg-white text-[9px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
                >
                    Clear
                </button>


                <button
                    id="applyMobileFilters"
                    type="button"
                    class="h-11 rounded-xl bg-[#c99128] text-[9px] font-semibold text-white transition hover:bg-[#b47e1e]"
                >
                    Apply Filters
                </button>

            </div>

        </div>

    </aside>

</div>


{{-- =========================================================
     PRODUCT MODAL
========================================================= --}}
<div
    id="buyerProductModal"
    class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/35 p-4 backdrop-blur-[2px]"
>

    <div class="max-h-[92vh] w-full max-w-[860px] overflow-y-auto rounded-[24px] border border-[#e9dfcf] bg-white shadow-[0_30px_90px_rgba(38,30,18,0.22)]">


        {{-- MODAL HEADER --}}
        <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-[#eee7dc] bg-white p-5 sm:p-6">

            <div>

                <div class="inline-flex items-center gap-2 rounded-full bg-[#fbf5e9] px-2.5 py-1 text-[8px] font-semibold uppercase tracking-[0.1em] text-[#a8731f]">
                    Customize Product
                </div>


                <h3
                    id="buyerModalTitle"
                    class="mt-2 text-[19px] font-bold tracking-[-0.03em] text-[#28221b]"
                >
                    Product Name
                </h3>


                <p
                    id="buyerModalCategory"
                    class="mt-1 text-[9px] text-[#91887d]"
                >
                    Category
                </p>

            </div>


            <button
                id="buyerCloseProductModal"
                type="button"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-[#e6dfd5] text-[#756d63] transition hover:bg-[#fcf7ee] hover:text-[#a8731f]"
            >

                <svg
                    viewBox="0 0 24 24"
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M6 6l12 12"></path>
                    <path d="M18 6 6 18"></path>
                </svg>

            </button>

        </div>


        <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-[.9fr_1.1fr]">


            {{-- IMAGE --}}
            <div class="overflow-hidden rounded-[20px] border border-[#ece6dd] bg-[#f5f1e8]">

                <img
                    id="buyerModalImage"
                    src=""
                    alt=""
                    class="aspect-square h-full w-full object-cover"
                >

            </div>


            {{-- DETAILS --}}
            <div>


                {{-- PRICE --}}
                <div class="flex flex-wrap items-end gap-3">

                    <p
                        id="buyerModalPrice"
                        class="text-[27px] font-bold text-[#a8731f]"
                    >
                        ₱0.00
                    </p>


                    <p
                        id="buyerModalOldPrice"
                        class="hidden text-[10px] text-[#aaa197] line-through"
                    ></p>


                    <span
                        id="buyerModalDiscount"
                        class="hidden rounded-full bg-[#d9930a] px-2.5 py-1 text-[8px] font-bold text-white"
                    ></span>

                </div>


                {{-- SAVINGS --}}
                <div
                    id="buyerModalSavings"
                    class="mt-2 hidden rounded-xl border border-[#d8e7dc] bg-[#f3f8f5] px-3 py-2"
                >

                    <p class="text-[8px] font-semibold text-[#56816a]"></p>

                </div>


                {{-- RATING/STOCK --}}
                <div class="mt-3 flex flex-wrap items-center gap-2">

                    <span
                        id="buyerModalRating"
                        class="rounded-full bg-[#fbf5e9] px-2.5 py-1 text-[8px] font-semibold text-[#a8731f]"
                    >
                        ★ 0.0
                    </span>


                    <span
                        id="buyerModalStock"
                        class="rounded-full bg-[#eef6f1] px-2.5 py-1 text-[8px] font-semibold text-[#56816a]"
                    >
                        0 in stock
                    </span>

                </div>


                {{-- PROMOTION SUMMARY --}}
                <div
                    id="buyerModalPromotions"
                    class="mt-4 hidden flex-wrap gap-1.5"
                ></div>


                {{-- VOUCHER --}}
                <div
                    id="buyerModalVoucher"
                    class="mt-4 hidden rounded-[16px] border border-[#eadfc9] bg-[#fbf5e9] p-4"
                >

                    <div class="flex items-start justify-between gap-3">

                        <div class="flex items-start gap-3">

                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-[#a8731f]">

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


                            <div>

                                <p class="text-[8px] font-semibold uppercase tracking-[0.1em] text-[#a8731f]">
                                    Voucher Available
                                </p>


                                <p
                                    id="buyerModalVoucherStatus"
                                    class="mt-1 text-[10px] font-semibold text-[#463e36]"
                                >
                                    Claim this voucher to use it at checkout.
                                </p>

                            </div>

                        </div>


                        <button
                            id="buyerModalClaimVoucher"
                            type="button"
                            class="shrink-0 rounded-xl bg-[#c99128] px-3 py-2 text-[8px] font-semibold text-white transition hover:bg-[#b47e1e]"
                        >
                            Claim Voucher
                        </button>

                    </div>

                </div>


                {{-- DESCRIPTION --}}
                <p
                    id="buyerModalDescription"
                    class="mt-5 text-[10px] leading-6 text-[#766d62]"
                >
                    Product description.
                </p>


                {{-- VARIATION --}}
                <div class="mt-5">

                    <div class="flex items-center justify-between gap-3">

                        <p class="text-[10px] font-semibold text-[#514a41]">
                            Variation / Size
                        </p>


                        <span
                            id="buyerSelectedVariation"
                            class="text-[8px] font-semibold text-[#a8731f]"
                        ></span>

                    </div>


                    <div
                        id="buyerVariationGroup"
                        class="mt-2 flex flex-wrap gap-2"
                    ></div>

                </div>


                {{-- SIZE --}}
                <div
                    id="buyerModalSizeSection"
                    class="mt-5 hidden"
                >

                    <div class="flex items-center justify-between gap-3">

                        <p class="text-[10px] font-semibold text-[#514a41]">
                            Size
                        </p>

                        <span
                            id="buyerSelectedSize"
                            class="text-[8px] font-semibold text-[#a8731f]"
                        ></span>

                    </div>

                    <div
                        id="buyerSizeGroup"
                        class="mt-2 flex flex-wrap gap-2"
                    ></div>

                </div>


                {{-- QUANTITY --}}
                <div class="mt-5">

                    <p class="text-[10px] font-semibold text-[#514a41]">
                        Quantity
                    </p>


                    <div class="mt-2 inline-flex items-center rounded-xl border border-[#e6dfd5] bg-white">

                        <button
                            id="buyerQtyMinus"
                            type="button"
                            class="grid h-10 w-10 place-items-center text-[#675f55] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                        >
                            −
                        </button>


                        <input
                            id="buyerQty"
                            type="number"
                            min="1"
                            value="1"
                            class="h-10 w-12 border-x border-[#e6dfd5] text-center text-[10px] font-semibold text-[#302a24] outline-none"
                        >


                        <button
                            id="buyerQtyPlus"
                            type="button"
                            class="grid h-10 w-10 place-items-center text-[#675f55] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                        >
                            +
                        </button>

                    </div>

                </div>


                {{-- ACTIONS --}}
                <div class="mt-6 flex flex-col gap-2 sm:flex-row">

                    <button
                        id="buyerModalAddToCart"
                        type="button"
                        class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-[#c99128] px-5 text-[10px] font-semibold text-white shadow-[0_10px_24px_rgba(201,145,40,0.18)] transition hover:-translate-y-0.5 hover:bg-[#b47e1e]"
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
                        id="buyerModalBuyNow"
                        type="button"
                        class="inline-flex h-11 flex-1 items-center justify-center rounded-xl border border-[#e1d6c6] bg-white px-5 text-[10px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
                    >
                        Buy Now
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =========================================================
     TOAST
========================================================= --}}
<div
    id="buyerToast"
    class="pointer-events-none fixed right-4 top-24 z-[150] hidden w-[calc(100%-2rem)] max-w-[360px] translate-y-2 rounded-[16px] border border-[#e8ddca] bg-white p-4 opacity-0 shadow-[0_18px_45px_rgba(55,43,25,0.16)] transition-all duration-300 sm:right-6"
>

    <div class="flex gap-3">

        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#fbf5e9] text-[#a8731f]">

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


        <div class="min-w-0">

            <p
                id="buyerToastTitle"
                class="text-[9px] font-bold text-[#3d362d]"
            >
                Cart Updated
            </p>


            <p
                id="buyerToastText"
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

    const products =
        @json($products);


    /*
    |--------------------------------------------------------------------------
    | PRODUCT ELEMENTS
    |--------------------------------------------------------------------------
    */

    const productGrid =
        document.getElementById(
            'buyerProductGrid'
        );


    const productCards =
        Array.from(
            document.querySelectorAll(
                '[data-product-card]'
            )
        );


    const productEmpty =
        document.getElementById(
            'buyerProductEmpty'
        );


    const resultCount =
        document.getElementById(
            'buyerResultCount'
        );


    const toolbarResultCount =
        document.getElementById(
            'toolbarResultCount'
        );


    const topResultCount =
        document.getElementById(
            'topResultCount'
        );


    const activeCategoryBadge =
        document.getElementById(
            'activeCategoryBadge'
        );


    const mobileFilterSummary =
        document.getElementById(
            'mobileFilterSummary'
        );


    const mobileFilterCount =
        document.getElementById(
            'mobileFilterCount'
        );


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    const productSearch =
        document.getElementById(
            'buyerProductSearch'
        );


    const headerSearch =
        document.getElementById(
            'buyerHeaderSearch'
        );


    const mobileSearch =
        document.getElementById(
            'buyerMobileSearch'
        );


    const sortSelect =
        document.getElementById(
            'buyerSort'
        );


    const initialSearch =
        @json(request('search', ''));


    if (productSearch && initialSearch) {

        productSearch.value =
            initialSearch;

    }


    /*
    |--------------------------------------------------------------------------
    | FILTERS
    |--------------------------------------------------------------------------
    */

    const minPrice =
        document.getElementById(
            'minPrice'
        );


    const maxPrice =
        document.getElementById(
            'maxPrice'
        );


    const mobileMinPrice =
        document.getElementById(
            'mobileMinPrice'
        );


    const mobileMaxPrice =
        document.getElementById(
            'mobileMaxPrice'
        );


    const inStockFilter =
        document.getElementById(
            'inStockFilter'
        );


    const mobileInStockFilter =
        document.getElementById(
            'mobileInStockFilter'
        );


    /*
    |--------------------------------------------------------------------------
    | MOBILE FILTER DRAWER
    |--------------------------------------------------------------------------
    */

    const mobileFilterDrawer =
        document.getElementById(
            'mobileFilterDrawer'
        );


    const mobileFilterOverlay =
        document.getElementById(
            'mobileFilterOverlay'
        );


    const openMobileFilters =
        document.getElementById(
            'openMobileFilters'
        );


    const closeMobileFilters =
        document.getElementById(
            'closeMobileFilters'
        );


    const applyMobileFilters =
        document.getElementById(
            'applyMobileFilters'
        );


    const mobileClearFilters =
        document.getElementById(
            'mobileClearFilters'
        );


    /*
    |--------------------------------------------------------------------------
    | PRODUCT MODAL
    |--------------------------------------------------------------------------
    */

    const modal =
        document.getElementById(
            'buyerProductModal'
        );


    const modalTitle =
        document.getElementById(
            'buyerModalTitle'
        );


    const modalCategory =
        document.getElementById(
            'buyerModalCategory'
        );


    const modalImage =
        document.getElementById(
            'buyerModalImage'
        );


    const modalPrice =
        document.getElementById(
            'buyerModalPrice'
        );


    const modalOldPrice =
        document.getElementById(
            'buyerModalOldPrice'
        );


    const modalDiscount =
        document.getElementById(
            'buyerModalDiscount'
        );


    const modalSavings =
        document.getElementById(
            'buyerModalSavings'
        );


    const modalRating =
        document.getElementById(
            'buyerModalRating'
        );


    const modalStock =
        document.getElementById(
            'buyerModalStock'
        );


    const modalPromotions =
        document.getElementById(
            'buyerModalPromotions'
        );


    const modalDescription =
        document.getElementById(
            'buyerModalDescription'
        );


    const modalVoucher =
        document.getElementById(
            'buyerModalVoucher'
        );


    const modalVoucherStatus =
        document.getElementById(
            'buyerModalVoucherStatus'
        );


    const modalClaimVoucher =
        document.getElementById(
            'buyerModalClaimVoucher'
        );


    const variationGroup =
        document.getElementById(
            'buyerVariationGroup'
        );


    const selectedVariationLabel =
        document.getElementById(
            'buyerSelectedVariation'
        );


    const quantityInput =
        document.getElementById(
            'buyerQty'
        );


    const modalSizeSection =
        document.getElementById(
            'buyerModalSizeSection'
        );


    const sizeGroup =
        document.getElementById(
            'buyerSizeGroup'
        );


    const selectedSizeLabel =
        document.getElementById(
            'buyerSelectedSize'
        );


    /*
    |--------------------------------------------------------------------------
    | STATE
    |--------------------------------------------------------------------------
    */

    let activeProduct =
        null;


    let activeVariation =
        null;


    let activeSize =
        '';


    let currentCategory =
        '';


    let currentMinPrice =
        '';


    let currentMaxPrice =
        '';


    let currentRating =
        '';


    let currentInStock =
        false;


    let currentVariation =
        '';


    let toastTimer =
        null;


    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    function normalizeDiscount(
        value
    ) {

        const number =
            Number(
                value || 0
            );


        if (
            !Number.isFinite(
                number
            )
        ) {

            return 0;

        }


        return Math.max(
            0,
            Math.min(
                100,
                number
            )
        );

    }


    function getDiscountAmount(
        product
    ) {

        const originalPrice =
            Number(
                product.price || 0
            );


        const discount =
            normalizeDiscount(
                product.discount
            );


        return Number(
            (
                originalPrice *
                (
                    discount /
                    100
                )
            ).toFixed(2)
        );

    }


    function getFinalPrice(
        product
    ) {

        const originalPrice =
            Number(
                product.price || 0
            );


        const discountAmount =
            getDiscountAmount(
                product
            );


        return Number(
            (
                originalPrice -
                discountAmount
            ).toFixed(2)
        );

    }


    function formatMoney(
        amount
    ) {

        return Number(
            amount || 0
        ).toLocaleString(
            'en-PH',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }
        );

    }


    function formatDiscount(
        amount
    ) {

        return String(
            Number(
                amount || 0
            )
        ).replace(
            /\.0+$/,
            ''
        );

    }


    function parsePrice(
        value
    ) {

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT:
        | Empty price fields mean NO price restriction.
        |--------------------------------------------------------------------------
        */

        if (
            value === null ||
            value === undefined ||
            String(
                value
            ).trim() === ''
        ) {

            return null;

        }


        const number =
            Number(
                value
            );


        return Number.isFinite(
            number
        )
            ? number
            : null;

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
    | CART
    |--------------------------------------------------------------------------
    */

    function getCart() {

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
                ? cart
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


        /*
        |--------------------------------------------------------------------------
        | Synchronize all Buyer cart badges.
        |--------------------------------------------------------------------------
        */

        window.dispatchEvent(
            new Event(
                'sariBuyerCartUpdated'
            )
        );


        updateCartCount();

    }


    function updateCartCount() {

        const cart =
            getCart();


        const total =
            cart.reduce(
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


        const headerCount =
            document.getElementById(
                'buyerCartCount'
            );


        const sidebarCount =
            document.getElementById(
                'buyerSidebarCartCount'
            );


        if (
            headerCount
        ) {

            headerCount.textContent =
                total > 99
                    ? '99+'
                    : String(
                        total
                    );


            headerCount.classList.toggle(
                'hidden',
                total === 0
            );


            headerCount.classList.toggle(
                'grid',
                total > 0
            );

        }


        if (
            sidebarCount
        ) {

            sidebarCount.textContent =
                total > 99
                    ? '99+'
                    : String(
                        total
                    );


            sidebarCount.classList.toggle(
                'hidden',
                total === 0
            );


            sidebarCount.classList.toggle(
                'grid',
                total > 0
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | CLAIMED COUPONS
    |--------------------------------------------------------------------------
    |
    | The voucher code is stored internally but never rendered.
    |--------------------------------------------------------------------------
    */

    function getClaimedCoupons() {

        try {

            const saved =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerClaimedCoupons'
                    ) || '[]'
                );


            if (!Array.isArray(saved)) {
                return [];
            }


            /*
            |--------------------------------------------------------------------------
            | Normalize legacy claims created by the older prototype.
            |--------------------------------------------------------------------------
            |
            | Older claims may contain a voucher_code or type=product-voucher.
            | The current flow intentionally does not expose/store the code.
            | We upgrade those records using the current product voucher metadata.
            |--------------------------------------------------------------------------
            */

            let changed = false;


            const normalized =
                saved.map(
                    function (coupon) {

                        const product =
                            products.find(
                                function (item) {

                                    return String(
                                        item.id
                                    ) ===
                                    String(
                                        coupon.product_id
                                    );

                                }
                            );


                        if (
                            product &&
                            product.voucher &&
                            (
                                coupon.type === 'product-voucher' ||
                                coupon.voucher_code ||
                                !coupon.minimum
                            )
                        ) {

                            changed = true;

                            return {

                                ...coupon,

                                id:
                                    product.voucher.id,

                                type:
                                    'voucher',

                                benefit_type:
                                    product.voucher.benefit_type ||
                                    'shipping',

                                value:
                                    Number(
                                        product.voucher.value ||
                                        0
                                    ),

                                minimum:
                                    Number(
                                        product.voucher.minimum ||
                                        0
                                    ),

                                label:
                                    product.voucher.label ||
                                    'Voucher',

                                condition:
                                    product.voucher.condition ||
                                    'Eligible order',

                                source:
                                    'SARI Marketplace',

                                voucher_code:
                                    undefined,

                            };

                        }


                        return coupon;

                    }
                );


            if (changed) {

                normalized.forEach(
                    function (coupon) {

                        if (
                            coupon &&
                            Object.prototype.hasOwnProperty.call(
                                coupon,
                                'voucher_code'
                            )
                        ) {

                            delete coupon.voucher_code;

                        }

                    }
                );


                localStorage.setItem(
                    'sariBuyerClaimedCoupons',
                    JSON.stringify(
                        normalized
                    )
                );

            }


            return normalized;

        } catch (
            error
        ) {

            return [];

        }

    }


    function saveClaimedCoupons(
        coupons
    ) {

        localStorage.setItem(
            'sariBuyerClaimedCoupons',
            JSON.stringify(
                coupons
            )
        );


        window.dispatchEvent(
            new Event(
                'sariBuyerCouponsUpdated'
            )
        );

    }


    function isVoucherClaimed(
        product
    ) {

        if (
            !product ||
            !product.voucher
        ) {

            return false;

        }


        return getClaimedCoupons()
            .some(
                function (
                    coupon
                ) {

                    return String(
                        coupon.product_id
                    ) ===
                    String(
                        product.id
                    );

                }
            );

    }


    /*
    |--------------------------------------------------------------------------
    | TOAST
    |--------------------------------------------------------------------------
    */

    function showToast(
        message,
        title = 'Updated'
    ) {

        const toast =
            document.getElementById(
                'buyerToast'
            );


        const toastTitle =
            document.getElementById(
                'buyerToastTitle'
            );


        const toastText =
            document.getElementById(
                'buyerToastText'
            );


        if (
            !toast
        ) {

            return;

        }


        toastTitle.textContent =
            title;


        toastText.textContent =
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
                2400
            );

    }


    /*
    |--------------------------------------------------------------------------
    | FILTER COUNT
    |--------------------------------------------------------------------------
    */

    function updateFilterCount() {

        let count =
            0;


        if (
            currentCategory
        ) {

            count++;

        }


        if (
            currentMinPrice !== '' ||
            currentMaxPrice !== ''
        ) {

            count++;

        }


        if (
            currentRating
        ) {

            count++;

        }


        if (
            currentInStock
        ) {

            count++;

        }


        if (
            currentVariation
        ) {

            count++;

        }


        mobileFilterCount.textContent =
            count;


        mobileFilterCount.classList.toggle(
            'hidden',
            count === 0
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CATEGORY UI
    |--------------------------------------------------------------------------
    */

    function updateCategoryUI() {

        document
            .querySelectorAll(
                '[data-filter-category]'
            )
            .forEach(
                function (
                    button
                ) {

                    const category =
                        button.dataset.filterCategory ||
                        '';


                    const active =
                        category ===
                        currentCategory;


                    button.classList.toggle(
                        'bg-[#fbf5e9]',
                        active
                    );


                    button.classList.toggle(
                        'font-semibold',
                        active
                    );


                    button.classList.toggle(
                        'text-[#a8731f]',
                        active
                    );


                    button
                        .querySelector(
                            '[data-category-check]'
                        )
                        ?.classList.toggle(
                            'hidden',
                            !active
                        );

                }
            );


        document
            .querySelectorAll(
                '[data-filter-category-mobile]'
            )
            .forEach(
                function (
                    button
                ) {

                    const category =
                        button.dataset.filterCategoryMobile ||
                        '';


                    const active =
                        category ===
                        currentCategory;


                    button.classList.toggle(
                        'bg-[#fbf5e9]',
                        active
                    );


                    button.classList.toggle(
                        'font-semibold',
                        active
                    );


                    button.classList.toggle(
                        'text-[#a8731f]',
                        active
                    );


                    button
                        .querySelector(
                            '[data-category-check-mobile]'
                        )
                        ?.classList.toggle(
                            'hidden',
                            !active
                        );

                }
            );


        if (
            currentCategory
        ) {

            activeCategoryBadge.textContent =
                currentCategory;


            activeCategoryBadge.classList.remove(
                'hidden'
            );


            mobileFilterSummary.textContent =
                currentCategory;

        } else {

            activeCategoryBadge.classList.add(
                'hidden'
            );


            mobileFilterSummary.textContent =
                'All Products';

        }


        updateFilterCount();

    }


    /*
    |--------------------------------------------------------------------------
    | VARIATIONS
    |--------------------------------------------------------------------------
    */

    function getAllVariations() {

        const set =
            new Set();


        products.forEach(
            function (
                product
            ) {

                (
                    product.variations ||
                    []
                )
                .forEach(
                    function (
                        variation
                    ) {

                        set.add(
                            variation
                        );

                    }
                );

            }
        );


        return Array.from(
            set
        );

    }


    function renderVariationFilters() {

        const variations =
            getAllVariations();


        const containers = [

            document.getElementById(
                'variationFilters'
            ),

            document.getElementById(
                'mobileVariationFilters'
            ),

        ];


        containers.forEach(
            function (
                container
            ) {

                if (
                    !container
                ) {

                    return;

                }


                container.innerHTML =
                    '';


                variations.forEach(
                    function (
                        variation
                    ) {

                        const button =
                            document.createElement(
                                'button'
                            );


                        const active =
                            String(
                                currentVariation
                            ).toLowerCase() ===
                            String(
                                variation
                            ).toLowerCase();


                        button.type =
                            'button';


                        button.textContent =
                            variation;


                        button.className =
                            active
                                ? 'rounded-xl border border-[#c99128] bg-[#fbf5e9] px-2.5 py-2 text-[8px] font-semibold text-[#a8731f]'
                                : 'rounded-xl border border-[#e5ded4] bg-white px-2.5 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]';


                        button.addEventListener(
                            'click',
                            function () {

                                if (
                                    String(
                                        currentVariation
                                    ).toLowerCase() ===
                                    String(
                                        variation
                                    ).toLowerCase()
                                ) {

                                    currentVariation =
                                        '';

                                } else {

                                    currentVariation =
                                        variation;

                                }


                                renderVariationFilters();

                                applyFilters();

                            }
                        );


                        container.appendChild(
                            button
                        );

                    }
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | FILTERING
    |--------------------------------------------------------------------------
    */

    function applyFilters() {

        const query =
            (
                productSearch.value ||
                ''
            )
            .trim()
            .toLowerCase();


        const min =
            parsePrice(
                currentMinPrice
            );


        const max =
            parsePrice(
                currentMaxPrice
            );


        const visible =
            productCards.filter(
                function (
                    card
                ) {

                    const name =
                        card.dataset.productName ||
                        '';


                    const category =
                        card.dataset.productCategory ||
                        '';


                    const price =
                        Number(
                            card.dataset.productPrice
                        );


                    const rating =
                        Number(
                            card.dataset.productRating
                        );


                    const stock =
                        Number(
                            card.dataset.productStock
                        );


                    const variations =
                        (
                            card.dataset.productVariations ||
                            ''
                        )
                        .split('|');


                    const queryMatch =
                        !query ||
                        name.includes(
                            query
                        ) ||
                        category.includes(
                            query
                        );


                    const categoryMatch =
                        !currentCategory ||
                        category ===
                        currentCategory
                            .toLowerCase();


                    const minMatch =
                        min === null ||
                        price >= min;


                    const maxMatch =
                        max === null ||
                        price <= max;


                    const ratingMatch =
                        !currentRating ||
                        rating >=
                        Number(
                            currentRating
                        );


                    const stockMatch =
                        !currentInStock ||
                        stock > 0;


                    const variationMatch =
                        !currentVariation ||
                        variations.some(
                            function (
                                item
                            ) {

                                return item.includes(
                                    currentVariation.toLowerCase()
                                );

                            }
                        );


                    const match =
                        queryMatch &&
                        categoryMatch &&
                        minMatch &&
                        maxMatch &&
                        ratingMatch &&
                        stockMatch &&
                        variationMatch;


                    card.classList.toggle(
                        'hidden',
                        !match
                    );


                    return match;

                }
            );


        /*
        |--------------------------------------------------------------------------
        | SORT
        |--------------------------------------------------------------------------
        */

        const sort =
            sortSelect.value;


        visible.sort(
            function (
                a,
                b
            ) {

                if (
                    sort ===
                    'latest'
                ) {

                    return Number(
                        b.dataset.productId
                    ) -
                    Number(
                        a.dataset.productId
                    );

                }


                if (
                    sort ===
                    'price-low'
                ) {

                    return Number(
                        a.dataset.productPrice
                    ) -
                    Number(
                        b.dataset.productPrice
                    );

                }


                if (
                    sort ===
                    'price-high'
                ) {

                    return Number(
                        b.dataset.productPrice
                    ) -
                    Number(
                        a.dataset.productPrice
                    );

                }


                if (
                    sort ===
                    'rating'
                ) {

                    return Number(
                        b.dataset.productRating
                    ) -
                    Number(
                        a.dataset.productRating
                    );

                }


                if (
                    sort ===
                    'sold'
                ) {

                    return Number(
                        b.dataset.productSold
                    ) -
                    Number(
                        a.dataset.productSold
                    );

                }


                return Number(
                    a.dataset.productId
                ) -
                Number(
                    b.dataset.productId
                );

            }
        );


        visible.forEach(
            function (
                card
            ) {

                productGrid.appendChild(
                    card
                );

            }
        );


        const count =
            visible.length;


        resultCount.textContent =
            count;


        toolbarResultCount.textContent =
            count;


        topResultCount.textContent =
            count;


        productEmpty.classList.toggle(
            'hidden',
            count > 0
        );


        updateCategoryUI();

    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | SEARCH INPUTS
    |--------------------------------------------------------------------------
    |
    | buyerProductSearch is the local shopping-page filter.
    | buyerHeaderSearch / buyerMobileSearch are separate marketplace
    | search fields owned by the buyer header component.
    |
    | Typing in the header therefore must NOT update the main product
    | search field or apply the local product filters. The header component
    | handles its own Enter/submit behavior.
    |--------------------------------------------------------------------------
    */

    productSearch?.addEventListener(
        'input',
        applyFilters
    );


    sortSelect?.addEventListener(
        'change',
        applyFilters
    );


    /*
    |--------------------------------------------------------------------------
    | CATEGORY BUTTONS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-filter-category]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        currentCategory =
                            button.dataset.filterCategory ||
                            '';


                        applyFilters();

                    }
                );

            }
        );


    document
        .querySelectorAll(
            '[data-filter-category-mobile]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        currentCategory =
                            button.dataset.filterCategoryMobile ||
                            '';


                        applyFilters();

                        closeMobileFilterDrawer();

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | PRICE
    |--------------------------------------------------------------------------
    */

    function applyDesktopPrice() {

        currentMinPrice =
            minPrice.value.trim();


        currentMaxPrice =
            maxPrice.value.trim();


        mobileMinPrice.value =
            currentMinPrice;


        mobileMaxPrice.value =
            currentMaxPrice;


        applyFilters();

    }


    document
        .getElementById(
            'applyPriceFilter'
        )
        ?.addEventListener(
            'click',
            applyDesktopPrice
        );


    minPrice?.addEventListener(
        'change',
        applyDesktopPrice
    );


    maxPrice?.addEventListener(
        'change',
        applyDesktopPrice
    );


    /*
    |--------------------------------------------------------------------------
    | RATING
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            'input[name="ratingFilter"]'
        )
        .forEach(
            function (
                input
            ) {

                input.addEventListener(
                    'change',
                    function () {

                        currentRating =
                            input.value;


                        const mobileRating =
                            document.querySelector(
                                `input[name="mobileRatingFilter"][value="${input.value}"]`
                            );


                        if (
                            mobileRating
                        ) {

                            mobileRating.checked =
                                true;

                        }


                        applyFilters();

                    }
                );

            }
        );


    document
        .querySelectorAll(
            'input[name="mobileRatingFilter"]'
        )
        .forEach(
            function (
                input
            ) {

                input.addEventListener(
                    'change',
                    function () {

                        currentRating =
                            input.value;


                        const desktopRating =
                            document.querySelector(
                                `input[name="ratingFilter"][value="${input.value}"]`
                            );


                        if (
                            desktopRating
                        ) {

                            desktopRating.checked =
                                true;

                        }


                        applyFilters();

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | STOCK
    |--------------------------------------------------------------------------
    */

    inStockFilter?.addEventListener(
        'change',
        function () {

            currentInStock =
                inStockFilter.checked;


            mobileInStockFilter.checked =
                currentInStock;


            applyFilters();

        }
    );


    mobileInStockFilter?.addEventListener(
        'change',
        function () {

            currentInStock =
                mobileInStockFilter.checked;


            inStockFilter.checked =
                currentInStock;


            applyFilters();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | FILTER SECTION TOGGLE
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-filter-section-toggle]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        const name =
                            button.dataset.filterSectionToggle;


                        const section =
                            document.getElementById(
                                `filterSection${name.charAt(0).toUpperCase()}${name.slice(1)}`
                            );


                        const icon =
                            document.querySelector(
                                `[data-section-icon="${name}"]`
                            );


                        if (
                            !section
                        ) {

                            return;

                        }


                        section.classList.toggle(
                            'hidden'
                        );


                        icon?.classList.toggle(
                            '-rotate-90',
                            section.classList.contains(
                                'hidden'
                            )
                        );

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | CLEAR FILTERS
    |--------------------------------------------------------------------------
    */

    function clearAllFilters() {

        currentCategory =
            '';


        currentMinPrice =
            '';


        currentMaxPrice =
            '';


        currentRating =
            '';


        currentInStock =
            false;


        currentVariation =
            '';


        productSearch.value =
            '';


        /*
        | Keep the marketplace header search independent from the local
        | shopping-page filters. Clearing filters must not modify the header.
        */


        minPrice.value =
            '';


        maxPrice.value =
            '';


        mobileMinPrice.value =
            '';


        mobileMaxPrice.value =
            '';


        inStockFilter.checked =
            false;


        mobileInStockFilter.checked =
            false;


        document
            .querySelectorAll(
                'input[name="ratingFilter"]'
            )
            .forEach(
                function (
                    input
                ) {

                    input.checked =
                        input.value === '';

                }
            );


        document
            .querySelectorAll(
                'input[name="mobileRatingFilter"]'
            )
            .forEach(
                function (
                    input
                ) {

                    input.checked =
                        input.value === '';

                }
            );


        sortSelect.value =
            'featured';


        renderVariationFilters();

        applyFilters();

        closeMobileFilterDrawer();

    }


    document
        .getElementById(
            'clearAllFilters'
        )
        ?.addEventListener(
            'click',
            clearAllFilters
        );


    document
        .getElementById(
            'clearProductFilters'
        )
        ?.addEventListener(
            'click',
            clearAllFilters
        );


    document
        .getElementById(
            'showAllProducts'
        )
        ?.addEventListener(
            'click',
            clearAllFilters
        );


    /*
    |--------------------------------------------------------------------------
    | MOBILE FILTER DRAWER
    |--------------------------------------------------------------------------
    */

    function openMobileFilterDrawer() {

        mobileFilterDrawer.classList.remove(
            'hidden'
        );


        document.body.classList.add(
            'overflow-hidden'
        );

    }


    function closeMobileFilterDrawer() {

        mobileFilterDrawer.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    openMobileFilters?.addEventListener(
        'click',
        openMobileFilterDrawer
    );


    closeMobileFilters?.addEventListener(
        'click',
        closeMobileFilterDrawer
    );


    mobileFilterOverlay?.addEventListener(
        'click',
        closeMobileFilterDrawer
    );


    mobileClearFilters?.addEventListener(
        'click',
        clearAllFilters
    );


    applyMobileFilters?.addEventListener(
        'click',
        function () {

            currentMinPrice =
                mobileMinPrice.value.trim();


            currentMaxPrice =
                mobileMaxPrice.value.trim();


            currentRating =
                document.querySelector(
                    'input[name="mobileRatingFilter"]:checked'
                )?.value || '';


            currentInStock =
                mobileInStockFilter.checked;


            minPrice.value =
                currentMinPrice;


            maxPrice.value =
                currentMaxPrice;


            inStockFilter.checked =
                currentInStock;


            const desktopRating =
                document.querySelector(
                    `input[name="ratingFilter"][value="${currentRating}"]`
                );


            if (
                desktopRating
            ) {

                desktopRating.checked =
                    true;

            }


            applyFilters();

            closeMobileFilterDrawer();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | PRODUCT LOOKUP
    |--------------------------------------------------------------------------
    */

    function findProduct(
        id
    ) {

        return products.find(
            function (
                product
            ) {

                return String(
                    product.id
                ) ===
                String(
                    id
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER PRODUCT SIZES
    |--------------------------------------------------------------------------
    */

    function renderProductSizes(
        product
    ) {

        if (
            !modalSizeSection ||
            !sizeGroup ||
            !selectedSizeLabel
        ) {

            return;

        }


        const sizes =
            Array.isArray(
                product?.sizes
            )
                ? product.sizes
                : [];


        sizeGroup.innerHTML =
            '';


        if (!sizes.length) {

            modalSizeSection.classList.add(
                'hidden'
            );

            activeSize =
                '';

            selectedSizeLabel.textContent =
                '';

            return;

        }


        modalSizeSection.classList.remove(
            'hidden'
        );


        if (
            !sizes.includes(
                activeSize
            )
        ) {

            activeSize =
                sizes[0];

        }


        selectedSizeLabel.textContent =
            `Selected: ${activeSize}`;


        sizes.forEach(
            function (
                size
            ) {

                const button =
                    document.createElement(
                        'button'
                    );

                button.type =
                    'button';

                button.textContent =
                    size;

                button.className =
                    size === activeSize
                        ? 'rounded-xl border border-[#c99128] bg-[#fbf5e9] px-4 py-2 text-[9px] font-semibold text-[#a8731f]'
                        : 'rounded-xl border border-[#e5ded4] bg-white px-4 py-2 text-[9px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]';

                button.addEventListener(
                    'click',
                    function () {

                        activeSize =
                            size;

                        renderProductSizes(
                            product
                        );

                    }
                );

                sizeGroup.appendChild(
                    button
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | OPEN PRODUCT MODAL
    |--------------------------------------------------------------------------
    */

    function openProductModal(
        id
    ) {

        const product =
            findProduct(
                id
            );


        if (
            !product
        ) {

            return;

        }


        activeProduct =
            product;


        activeVariation =
            product.variations?.[0] ||
            'Standard';


        activeSize =
            product.sizes?.[0] ||
            '';


        quantityInput.value =
            1;


        const originalPrice =
            Number(
                product.price ||
                0
            );


        const discount =
            normalizeDiscount(
                product.discount
            );


        const discountAmount =
            getDiscountAmount(
                product
            );


        const finalPrice =
            getFinalPrice(
                product
            );


        /*
        |--------------------------------------------------------------------------
        | BASIC PRODUCT DATA
        |--------------------------------------------------------------------------
        */

        modalTitle.textContent =
            product.name;


        modalCategory.textContent =
            `${product.category} • ${product.sold} sold`;


        modalImage.src =
            `/${product.image}`;


        modalImage.alt =
            product.name;


        modalRating.textContent =
            `★ ${Number(
                product.rating
            ).toFixed(1)}`;


        modalStock.textContent =
            `${product.stock} in stock`;


        modalDescription.textContent =
            product.description;


        /*
        |--------------------------------------------------------------------------
        | PRICE
        |--------------------------------------------------------------------------
        */

        modalPrice.textContent =
            `₱${formatMoney(
                finalPrice
            )}`;


        if (
            discount > 0
        ) {

            modalOldPrice.textContent =
                `₱${formatMoney(
                    originalPrice
                )}`;


            modalOldPrice.classList.remove(
                'hidden'
            );


            modalDiscount.textContent =
                `${formatDiscount(
                    discount
                )}% OFF`;


            modalDiscount.classList.remove(
                'hidden'
            );


            modalSavings.classList.remove(
                'hidden'
            );


            modalSavings
                .querySelector('p')
                .textContent =
                `You save ₱${formatMoney(
                    discountAmount
                )} per item.`;

        } else {

            modalOldPrice.textContent =
                '';


            modalOldPrice.classList.add(
                'hidden'
            );


            modalDiscount.classList.add(
                'hidden'
            );


            modalSavings.classList.add(
                'hidden'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | PROMOTION INDICATORS
        |--------------------------------------------------------------------------
        */

        modalPromotions.innerHTML =
            '';


        if (
            product.free_shipping
        ) {

            const shipping =
                document.createElement(
                    'span'
                );


            shipping.className =
                'inline-flex items-center gap-1 rounded-md bg-[#f3f8f5] px-2 py-1 text-[7px] font-semibold text-[#56816a]';


            shipping.innerHTML =
                `
                    <svg
                        viewBox="0 0 24 24"
                        class="h-3 w-3"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M3 6h11v10H3z"></path>
                        <path d="M14 9h4l3 3v4h-7z"></path>
                        <circle cx="7" cy="18" r="1.5"></circle>
                        <circle cx="18" cy="18" r="1.5"></circle>
                    </svg>
                    Free Shipping
                `;


            modalPromotions.appendChild(
                shipping
            );

        }


        if (
            discount > 0
        ) {

            const discountTag =
                document.createElement(
                    'span'
                );


            discountTag.className =
                'rounded-md bg-[#fbf5e9] px-2 py-1 text-[7px] font-semibold text-[#a8731f]';


            discountTag.textContent =
                `${formatDiscount(
                    discount
                )}% OFF`;


            modalPromotions.appendChild(
                discountTag
            );

        }


        if (
            product.voucher
        ) {

            const voucherTag =
                document.createElement(
                    'span'
                );


            voucherTag.className =
                'rounded-md border border-[#eadfc9] bg-white px-2 py-1 text-[7px] font-semibold text-[#8c7448]';


            voucherTag.textContent =
                `${product.voucher.label || 'Voucher Available'} • ${product.voucher.condition || 'Eligible order'}`;


            modalPromotions.appendChild(
                voucherTag
            );

        }


        if (
            modalPromotions.children.length
        ) {

            modalPromotions.classList.remove(
                'hidden'
            );

        } else {

            modalPromotions.classList.add(
                'hidden'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | VOUCHER
        |--------------------------------------------------------------------------
        */

        if (
            product.voucher
        ) {

            modalVoucher.classList.remove(
                'hidden'
            );


            const claimed =
                isVoucherClaimed(
                    product
                );


            if (
                claimed
            ) {

                modalVoucherStatus.textContent =
                    `${product.voucher.label || 'Voucher'} claimed. ${product.voucher.condition || 'Use it at checkout when eligible.'}`;


                modalClaimVoucher.textContent =
                    'Claimed ✓';


                modalClaimVoucher.disabled =
                    true;


                modalClaimVoucher.classList.remove(
                    'bg-[#c99128]',
                    'hover:bg-[#b47e1e]'
                );


                modalClaimVoucher.classList.add(
                    'bg-[#aeb7b1]',
                    'cursor-default'
                );

            } else {

                modalVoucherStatus.textContent =
                    `${product.voucher.label || 'Voucher'} • ${product.voucher.condition || 'Eligible order required'}. Claim it to use once at checkout.`;


                modalClaimVoucher.textContent =
                    'Claim Voucher';


                modalClaimVoucher.disabled =
                    false;


                modalClaimVoucher.classList.remove(
                    'bg-[#aeb7b1]',
                    'cursor-default'
                );


                modalClaimVoucher.classList.add(
                    'bg-[#c99128]',
                    'hover:bg-[#b47e1e]'
                );

            }

        } else {

            modalVoucher.classList.add(
                'hidden'
            );

        }


        /*
        |--------------------------------------------------------------------------
        | VARIATIONS
        |--------------------------------------------------------------------------
        */

        selectedVariationLabel.textContent =
            `Selected: ${activeVariation}`;


        variationGroup.innerHTML =
            '';


        (
            product.variations ||
            []
        )
        .forEach(
            function (
                variation,
                index
            ) {

                const button =
                    document.createElement(
                        'button'
                    );


                button.type =
                    'button';


                button.textContent =
                    variation;


                button.className =
                    index === 0
                        ? 'rounded-xl border border-[#c99128] bg-[#fbf5e9] px-3 py-2 text-[9px] font-semibold text-[#a8731f]'
                        : 'rounded-xl border border-[#e5ded4] bg-white px-3 py-2 text-[9px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]';


                button.addEventListener(
                    'click',
                    function () {

                        activeVariation =
                            variation;


                        selectedVariationLabel.textContent =
                            `Selected: ${variation}`;


                        variationGroup
                            .querySelectorAll(
                                'button'
                            )
                            .forEach(
                                function (
                                    item
                                ) {

                                    item.className =
                                        'rounded-xl border border-[#e5ded4] bg-white px-3 py-2 text-[9px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]';

                                }
                            );


                        button.className =
                            'rounded-xl border border-[#c99128] bg-[#fbf5e9] px-3 py-2 text-[9px] font-semibold text-[#a8731f]';

                    }
                );


                variationGroup.appendChild(
                    button
                );

            }
        );


        renderProductSizes(
            product
        );


        /*
        |--------------------------------------------------------------------------
        | OPEN MODAL
        |--------------------------------------------------------------------------
        */

        modal.classList.remove(
            'hidden'
        );


        modal.classList.add(
            'flex'
        );


        document.body.classList.add(
            'overflow-hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    function closeProductModal() {

        modal.classList.remove(
            'flex'
        );


        modal.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | PRODUCT CLICK
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | PRODUCT CLICK
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | Clicking the product image or product name opens the full
    | product-details page.
    |
    | The + / Quick Add button below remains separate and continues
    | opening the existing customization modal.
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-open-product]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        const productId =
                            button.dataset.openProduct;


                        if (
                            !productId
                        ) {

                            return;

                        }


                        window.location.href =
                            "{{ url('/buyer/products') }}/" +
                            encodeURIComponent(
                                productId
                            );

                    }
                );

            }
        );


    


    /*
    |--------------------------------------------------------------------------
    | QUICK ADD
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-quick-add]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        openProductModal(
                            button.dataset.quickAdd
                        );

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | MODAL CLOSE BUTTON
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerCloseProductModal'
        )
        ?.addEventListener(
            'click',
            closeProductModal
        );


    modal?.addEventListener(
        'click',
        function (
            event
        ) {

            if (
                event.target ===
                modal
            ) {

                closeProductModal();

            }

        }
    );


    document.addEventListener(
        'keydown',
        function (
            event
        ) {

            if (
                event.key ===
                'Escape'
            ) {

                closeProductModal();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | QUANTITY MINUS
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerQtyMinus'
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


    /*
    |--------------------------------------------------------------------------
    | QUANTITY PLUS
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerQtyPlus'
        )
        ?.addEventListener(
            'click',
            function () {

                const maxStock =
                    activeProduct
                        ? Number(
                            activeProduct.stock
                        )
                        : 99;


                quantityInput.value =
                    Math.min(
                        maxStock,
                        Number(
                            quantityInput.value ||
                            1
                        ) + 1
                    );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | CLAIM PRODUCT VOUCHER
    |--------------------------------------------------------------------------
    */

    modalClaimVoucher?.addEventListener(
        'click',
        function () {

            if (
                !activeProduct ||
                !activeProduct.voucher
            ) {

                return;

            }


            if (
                isVoucherClaimed(
                    activeProduct
                )
            ) {

                return;

            }


            const claimed =
                getClaimedCoupons();


            /*
            |--------------------------------------------------------------------------
            | No voucher code is exposed in the buyer UI or cart.
            | Only voucher metadata and eligibility terms are stored.
            |--------------------------------------------------------------------------
            */

            claimed.push({

                id:
                    activeProduct.voucher.id,

                product_id:
                    activeProduct.id,

                product_name:
                    activeProduct.name,

                type:
                    'voucher',

                benefit_type:
                    activeProduct.voucher.benefit_type ||
                    'shipping',

                value:
                    Number(
                        activeProduct.voucher.value ||
                        0
                    ),

                minimum:
                    Number(
                        activeProduct.voucher.minimum ||
                        0
                    ),

                label:
                    activeProduct.voucher.label ||
                    'Voucher',

                condition:
                    activeProduct.voucher.condition ||
                    'Eligible order',

                source:
                    'SARI Marketplace',

                claimed_at:
                    new Date().toISOString(),

            });


            saveClaimedCoupons(
                claimed
            );


            modalVoucherStatus.textContent =
                `${activeProduct.voucher.label || 'Voucher'} claimed. ${activeProduct.voucher.condition || 'Use it at checkout when eligible.'}`;


            modalClaimVoucher.textContent =
                'Claimed ✓';


            modalClaimVoucher.disabled =
                true;


            modalClaimVoucher.classList.remove(
                'bg-[#c99128]',
                'hover:bg-[#b47e1e]'
            );


            modalClaimVoucher.classList.add(
                'bg-[#aeb7b1]',
                'cursor-default'
            );


            showToast(
                'The voucher has been added to Your Coupons.',
                'Voucher Claimed'
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CREATE CART ITEM
    |--------------------------------------------------------------------------
    */

    function createCartItem(
        product,
        variation,
        size,
        quantity
    ) {

        const originalPrice =
            Number(
                product.price ||
                0
            );


        const discount =
            normalizeDiscount(
                product.discount
            );


        const discountAmount =
            getDiscountAmount(
                product
            );


        const finalPrice =
            getFinalPrice(
                product
            );


        return {

            product_id:
                product.id,

            name:
                product.name,

            image:
                product.image,

            variation:
                variation,

            size:
                size ||
                '',

            quantity:
                quantity,

            selected:
                true,

            original_price:
                originalPrice,

            discount_percent:
                discount,

            discount_amount:
                discountAmount,

            price:
                finalPrice,

            voucher_id:
                product.voucher?.id ||
                null,

            voucher_type:
                product.voucher?.type ||
                null,

            voucher_benefit_type:
                product.voucher?.benefit_type ||
                null,

            voucher_value:
                Number(
                    product.voucher?.value ||
                    0
                ),

            voucher_minimum:
                Number(
                    product.voucher?.minimum ||
                    0
                ),

            voucher_label:
                product.voucher?.label ||
                null,

            voucher_condition:
                product.voucher?.condition ||
                null,

            free_shipping:
                !!product.free_shipping,

        };

    }


    /*
    |--------------------------------------------------------------------------
    | ADD TO CART
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerModalAddToCart'
        )
        ?.addEventListener(
            'click',
            function () {

                if (
                    !activeProduct
                ) {

                    return;

                }


                const stock =
                    Number(
                        activeProduct.stock
                    );


                const quantity =
                    Math.max(
                        1,
                        Math.min(
                            stock,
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
                                    activeProduct.id
                                )
                                &&
                                item.variation ===
                                activeVariation
                                &&
                                (item.size || '') ===
                                (activeSize || '')
                            );

                        }
                    );


                if (
                    existing
                ) {

                    existing.quantity +=
                        quantity;


                    existing.selected =
                        true;


                    existing.size =
                        activeSize ||
                        '';


                    /*
                    |--------------------------------------------------------------------------
                    | Refresh promotion details
                    |--------------------------------------------------------------------------
                    */

                    existing.original_price =
                        Number(
                            activeProduct.price ||
                            0
                        );


                    existing.discount_percent =
                        normalizeDiscount(
                            activeProduct.discount
                        );


                    existing.discount_amount =
                        getDiscountAmount(
                            activeProduct
                        );


                    existing.price =
                        getFinalPrice(
                            activeProduct
                        );


                    existing.voucher_id =
                        activeProduct.voucher?.id ||
                        null;

                    existing.voucher_type =
                        activeProduct.voucher?.type ||
                        null;

                    existing.voucher_benefit_type =
                        activeProduct.voucher?.benefit_type ||
                        null;

                    existing.voucher_value =
                        Number(
                            activeProduct.voucher?.value ||
                            0
                        );

                    existing.voucher_minimum =
                        Number(
                            activeProduct.voucher?.minimum ||
                            0
                        );

                    existing.voucher_label =
                        activeProduct.voucher?.label ||
                        null;

                    existing.voucher_condition =
                        activeProduct.voucher?.condition ||
                        null;

                    existing.free_shipping =
                        !!activeProduct.free_shipping;

                } else {

                    cart.push(
                        createCartItem(
                            activeProduct,
                            activeVariation,
                            activeSize,
                            quantity
                        )
                    );

                }


                saveCart(
                    cart
                );


                let message =
                    `${activeProduct.name} (${activeVariation}) × ${quantity} added to your cart at ₱${formatMoney(getFinalPrice(activeProduct))} each.`;


                if (
                    normalizeDiscount(
                        activeProduct.discount
                    ) > 0
                ) {

                    message +=
                        ` ${formatDiscount(activeProduct.discount)}% discount applied.`;

                }


                if (
                    activeProduct.free_shipping
                ) {

                    message +=
                        ' Free Shipping available.';

                }


                if (
                    activeProduct.voucher
                ) {

                    message +=
                        ` ${activeProduct.voucher.label || 'Voucher'} available at checkout when its conditions are met.`;

                }


                showToast(
                    message,
                    'Added to Cart'
                );


                closeProductModal();

            }
        );


    /*
    |--------------------------------------------------------------------------
    | BUY NOW
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerModalBuyNow'
        )
        ?.addEventListener(
            'click',
            function () {

                if (
                    !activeProduct
                ) {

                    return;

                }


                const stock =
                    Number(
                        activeProduct.stock
                    );


                const quantity =
                    Math.max(
                        1,
                        Math.min(
                            stock,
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
                                    activeProduct.id
                                )
                                &&
                                item.variation ===
                                activeVariation
                                &&
                                (item.size || '') ===
                                (activeSize || '')
                            );

                        }
                    );


                if (
                    existing
                ) {

                    existing.quantity +=
                        quantity;


                    existing.selected =
                        true;


                    existing.size =
                        activeSize ||
                        '';

                } else {

                    cart.push(
                        createCartItem(
                            activeProduct,
                            activeVariation,
                            activeSize,
                            quantity
                        )
                    );

                }


                saveCart(
                    cart
                );


                closeProductModal();


                window.location.href =
                    "{{ route('buyer.cart') }}";

            }
        );


    /*
    |--------------------------------------------------------------------------
    | STORAGE SYNC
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

                updateCartCount();

            }


            if (
                event.key ===
                'sariBuyerClaimedCoupons'
            ) {

                if (
                    activeProduct
                ) {

                    openProductModal(
                        activeProduct.id
                    );

                }

            }

        }
    );


    window.addEventListener(
        'sariBuyerCartUpdated',
        updateCartCount
    );


    window.addEventListener(
        'sariBuyerCouponsUpdated',
        function () {

            if (
                activeProduct &&
                modal &&
                !modal.classList.contains(
                    'hidden'
                )
            ) {

                openProductModal(
                    activeProduct.id
                );

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | RELATED SHOP RESULT
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'huilishiSearchShopCard'
        )
        ?.addEventListener(
            'click',
            function () {

                window.location.href =
                    "{{ url('/buyer/shop/huilishi') }}";

            }
        );


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    renderVariationFilters();

    updateCartCount();

    updateCategoryUI();

    applyFilters();

});
</script>

@endsection