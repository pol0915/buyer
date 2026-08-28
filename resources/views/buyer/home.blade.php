@extends('layouts.buyer')

@section('title', 'SARI — Shop Everything You Need')

@section('page-title', 'Home')

@section('content')

@include('components.buyer.header')

@php
    $categories = [
        ['name' => 'Food', 'image' => 'images/cat-food.jpg'],
        ['name' => 'Fashion', 'image' => 'images/cat-fashion.jpg'],
        ['name' => 'Beauty', 'image' => 'images/cat-beauty.jpg'],
        ['name' => 'Electronics', 'image' => 'images/cat-electronics.jpg'],
        ['name' => 'Home', 'image' => 'images/cat-home.jpg'],
        ['name' => 'Sports', 'image' => 'images/cat-sports.jpg'],
        ['name' => 'Lifestyle', 'image' => 'images/cat-lifestyle.jpg'],
        ['name' => 'Accessories', 'image' => 'images/cat-accessories.jpg'],
    ];

    $featuredProducts = [
        [
            'id' => 1,
            'name' => 'Wireless Earbuds Pro',
            'category' => 'Electronics',
            'price' => 1299,
            'old_price' => 1499,
            'rating' => 4.8,
            'sold' => 124,
            'image' => 'images/cat-electronics.jpg',
            'badge' => 'Best Seller',
        ],
        [
            'id' => 2,
            'name' => 'Canvas Everyday Tote',
            'category' => 'Fashion',
            'price' => 649,
            'old_price' => 799,
            'rating' => 4.7,
            'sold' => 98,
            'image' => 'images/cat-fashion.jpg',
            'badge' => 'Popular',
        ],
        [
            'id' => 3,
            'name' => 'Daily Glow Skincare Set',
            'category' => 'Beauty',
            'price' => 899,
            'old_price' => 1099,
            'rating' => 4.9,
            'sold' => 167,
            'image' => 'images/cat-beauty.jpg',
            'badge' => 'Top Rated',
        ],
        [
            'id' => 4,
            'name' => 'Crunchy Snack Bundle',
            'category' => 'Food',
            'price' => 399,
            'old_price' => 469,
            'rating' => 4.8,
            'sold' => 215,
            'image' => 'images/cat-food.jpg',
            'badge' => 'Value Pack',
        ],
    ];
@endphp

<main class="mx-auto w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">

    {{-- ============================================================
         HERO
    ============================================================ --}}
    <section class="overflow-hidden rounded-[26px] border border-[#eadfce] bg-[#fbf5e9]">

        <div class="grid min-h-[430px] grid-cols-1 lg:grid-cols-[1.02fr_.98fr]">

            {{-- HERO COPY --}}
            <div class="relative flex flex-col justify-center p-7 sm:p-10 lg:p-12 xl:p-14">

                <div class="absolute -left-20 -top-20 h-52 w-52 rounded-full bg-[#f2d99e]/30 blur-3xl"></div>
                <div class="absolute bottom-0 right-10 h-40 w-40 rounded-full bg-[#e6c56f]/20 blur-3xl"></div>

                <div class="relative z-10">

                    <div class="inline-flex items-center gap-2 rounded-full border border-[#e6d4af] bg-white/70 px-3 py-1.5 text-[8px] font-bold uppercase tracking-[0.16em] text-[#a8731f]">
                        SARI Marketplace
                    </div>

                    <h1 class="mt-5 max-w-[650px] text-[34px] font-bold leading-[1.08] tracking-[-0.045em] text-[#211c16] sm:text-[42px] lg:text-[50px]">
                        Variety You Need,
                        <span class="text-[#bd8520]">
                            Convenience You Deserve.
                        </span>
                    </h1>

                    <p class="mt-4 max-w-[560px] text-[11px] leading-6 text-[#766d62] sm:text-[12px] sm:leading-7">
                        Discover food, fashion, beauty, electronics, home essentials,
                        sports gear, and more from one convenient marketplace.
                    </p>

                    <div class="mt-7 flex flex-col gap-2.5 sm:flex-row">

                        <a
                            href="{{ route('buyer.products') }}"
                            class="inline-flex h-12 items-center justify-center rounded-xl bg-[#c99128] px-6 text-[10px] font-semibold text-white shadow-[0_12px_28px_rgba(201,145,40,0.20)] transition hover:-translate-y-0.5 hover:bg-[#b47e1e]"
                        >
                            Start Shopping
                        </a>

                        <a
                            href="#categories"
                            class="inline-flex h-12 items-center justify-center rounded-xl border border-[#dbcaa9] bg-white/80 px-6 text-[10px] font-semibold text-[#62594e] transition hover:bg-white"
                        >
                            Browse Categories
                        </a>

                    </div>


                    {{-- MINI TRUST ROW --}}
                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3">

                        <div class="flex items-center gap-2">
                            <div class="grid h-7 w-7 place-items-center rounded-lg bg-white text-[#56816a]">
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m5 12 4 4L19 6"></path>
                                </svg>
                            </div>
                            <span class="text-[8px] font-semibold text-[#675e53]">
                                Wide Selection
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="grid h-7 w-7 place-items-center rounded-lg bg-white text-[#647f97]">
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M3 12h18"></path>
                                    <path d="M12 3v18"></path>
                                </svg>
                            </div>
                            <span class="text-[8px] font-semibold text-[#675e53]">
                                Easy Shopping
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="grid h-7 w-7 place-items-center rounded-lg bg-white text-[#a8731f]">
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="8"></circle>
                                    <path d="M12 8v4l3 2"></path>
                                </svg>
                            </div>
                            <span class="text-[8px] font-semibold text-[#675e53]">
                                Shop Anytime
                            </span>
                        </div>

                    </div>

                </div>

            </div>


            {{-- HERO VISUAL --}}
            <div class="relative min-h-[320px] overflow-hidden lg:min-h-0">

                <img
                    src="{{ asset('images/sari-hero-bg.png') }}"
                    alt=""
                    class="absolute inset-0 h-full w-full object-cover"
                >

                <div class="absolute inset-0 bg-[#fffaf0]/10"></div>


                {{-- FLOATING CARD 1 --}}
                <div class="absolute left-5 top-6 w-[180px] rounded-[18px] border border-white/70 bg-white/90 p-3.5 shadow-[0_18px_45px_rgba(55,43,25,0.10)] backdrop-blur-sm sm:left-8 sm:top-8">

                    <p class="text-[7px] font-bold uppercase tracking-[0.12em] text-[#a8731f]">
                        Trending Now
                    </p>

                    <p class="mt-1 text-[13px] font-bold text-[#302a24]">
                        Tech & Lifestyle
                    </p>

                    <div class="mt-2 flex items-center gap-2">
                        <span class="text-[8px] text-[#8d8377]">
                            Explore popular picks
                        </span>

                        <span class="text-[10px] text-[#a8731f]">
                            →
                        </span>
                    </div>

                </div>


                {{-- FLOATING CARD 2 --}}
                <div class="absolute bottom-6 right-5 w-[195px] rounded-[18px] border border-white/70 bg-white/90 p-4 shadow-[0_18px_45px_rgba(55,43,25,0.10)] backdrop-blur-sm sm:bottom-8 sm:right-8">

                    <div class="flex items-center gap-3">

                        <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#fbf5e9] text-[#a8731f]">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M5 7h14l-1 13H6L5 7Z"></path>
                                <path d="M9 7a3 3 0 0 1 6 0"></path>
                            </svg>
                        </div>

                        <div>
                            <p class="text-[7px] uppercase tracking-[0.1em] text-[#a8731f]">
                                Shop More
                            </p>

                            <p class="mt-1 text-[12px] font-bold text-[#302a24]">
                                8 Categories
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- ============================================================
         CATEGORY STRIP
    ============================================================ --}}
    <section
        id="categories"
        class="mt-6"
    >

        <div class="flex items-end justify-between gap-4">

            <div>
                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                    Explore
                </p>

                <h2 class="mt-1 text-[18px] font-bold tracking-[-0.025em] text-[#28221b]">
                    Shop by Category
                </h2>

                <p class="mt-1 text-[9px] text-[#91887d]">
                    Find exactly what you're looking for.
                </p>
            </div>

            <a
                href="{{ route('buyer.products') }}"
                class="text-[9px] font-semibold text-[#a8731f] transition hover:text-[#805513]"
            >
                View All →
            </a>

        </div>


        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-8">

            @foreach ($categories as $category)

                <a
                    href="{{ route('buyer.products') }}?category={{ urlencode($category['name']) }}"
                    class="group overflow-hidden rounded-[18px] border border-[#ebe4da] bg-white transition hover:-translate-y-0.5 hover:border-[#d6c4a1] hover:shadow-[0_12px_28px_rgba(68,52,28,0.06)]"
                >

                    <div class="aspect-square overflow-hidden bg-[#f5f1e8]">

                        <img
                            src="{{ asset($category['image']) }}"
                            alt="{{ $category['name'] }}"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                        >

                    </div>

                    <div class="p-3">

                        <p class="text-[9px] font-bold text-[#403930]">
                            {{ $category['name'] }}
                        </p>

                        <p class="mt-1 text-[7px] text-[#958c80]">
                            Shop now →
                        </p>

                    </div>

                </a>

            @endforeach

        </div>

    </section>


    {{-- ============================================================
         PROMO BANNER
    ============================================================ --}}
    <section class="mt-6 overflow-hidden rounded-[22px] border border-[#e9dfcf] bg-[#28221b]">

        <div class="relative flex flex-col gap-5 p-6 sm:p-7 lg:flex-row lg:items-center lg:justify-between">

            <div class="absolute right-0 top-0 h-32 w-32 rounded-full bg-[#c99128]/15 blur-2xl"></div>

            <div class="relative z-10">

                <p class="text-[8px] font-semibold uppercase tracking-[0.14em] text-[#e4bf71]">
                    Discover more
                </p>

                <h2 class="mt-2 text-[20px] font-bold tracking-[-0.03em] text-white sm:text-[24px]">
                    Shop your kind of variety.
                </h2>

                <p class="mt-2 max-w-[580px] text-[9px] leading-5 text-[#c4bcaf]">
                    From everyday essentials to things you didn't know you needed,
                    SARI brings variety into one shopping experience.
                </p>

            </div>

            <a
                href="{{ route('buyer.products') }}"
                class="relative z-10 inline-flex h-11 shrink-0 items-center justify-center rounded-xl bg-[#d19a32] px-5 text-[9px] font-semibold text-white transition hover:bg-[#bd8522]"
            >
                Explore Marketplace
            </a>

        </div>

    </section>


    {{-- ============================================================
         FEATURED PRODUCTS
    ============================================================ --}}
    <section class="mt-7">

        <div class="flex items-end justify-between gap-4">

            <div>
                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                    Curated for you
                </p>

                <h2 class="mt-1 text-[18px] font-bold tracking-[-0.025em] text-[#28221b]">
                    Featured Products
                </h2>

                <p class="mt-1 text-[9px] text-[#91887d]">
                    Popular picks from across the marketplace.
                </p>
            </div>

            <a
                href="{{ route('buyer.products') }}"
                class="text-[9px] font-semibold text-[#a8731f] transition hover:text-[#805513]"
            >
                Shop All →
            </a>

        </div>


        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ($featuredProducts as $product)

                <article
                    class="group overflow-hidden rounded-[20px] border border-[#ebe4da] bg-white transition hover:-translate-y-1 hover:border-[#d7c6a7] hover:shadow-[0_16px_36px_rgba(68,52,28,0.08)]"
                >

                    <a
                        href="{{ route('buyer.products') }}"
                        class="block"
                    >

                        <div class="relative aspect-[1.1] overflow-hidden bg-[#f5f1e8]">

                            <img
                                src="{{ asset($product['image']) }}"
                                alt="{{ $product['name'] }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                            >

                            <span
                                class="
                                    absolute left-3 top-3
                                    rounded-full
                                    border border-[#eadfc9]
                                    bg-white/95
                                    px-2.5 py-1
                                    text-[7px] font-bold
                                    text-[#a8731f]
                                "
                            >
                                {{ $product['badge'] }}
                            </span>

                        </div>

                    </a>


                    <div class="p-4">

                        <div class="flex items-start justify-between gap-3">

                            <div class="min-w-0">

                                <p class="truncate text-[10px] font-bold text-[#312b25]">
                                    {{ $product['name'] }}
                                </p>

                                <p class="mt-1 text-[7px] text-[#978e83]">
                                    {{ $product['category'] }}
                                    •
                                    {{ $product['sold'] }} sold
                                </p>

                            </div>

                            <span class="shrink-0 rounded-full bg-[#fbf5e9] px-2 py-1 text-[7px] font-semibold text-[#a8731f]">
                                ★ {{ number_format($product['rating'], 1) }}
                            </span>

                        </div>


                        <div class="mt-4 flex items-center justify-between gap-3">

                            <div>

                                <p class="text-[14px] font-bold text-[#a8731f]">
                                    ₱{{ number_format($product['price'], 2) }}
                                </p>

                                <p class="text-[8px] text-[#aaa197] line-through">
                                    ₱{{ number_format($product['old_price'], 2) }}
                                </p>

                            </div>

                            <a
                                href="{{ route('buyer.products') }}"
                                class="
                                    inline-flex h-9
                                    items-center justify-center
                                    rounded-xl
                                    bg-[#c99128]
                                    px-3
                                    text-[8px] font-semibold
                                    text-white
                                    transition
                                    hover:bg-[#b47e1e]
                                "
                            >
                                Shop
                            </a>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </section>


    {{-- ============================================================
         BUYER BENEFITS
    ============================================================ --}}
    <section class="mt-7 grid grid-cols-1 gap-4 md:grid-cols-3">

        <article class="rounded-[20px] border border-[#ebe4da] bg-white p-5">

            <div class="grid h-11 w-11 place-items-center rounded-xl bg-[#fbf5e9] text-[#a8731f]">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 3 5 6v5c0 4.5 2.8 8.1 7 10 4.2-1.9 7-5.5 7-10V6l-7-3Z"></path>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
            </div>

            <h3 class="mt-4 text-[11px] font-bold text-[#403930]">
                Shop with Confidence
            </h3>

            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                Browse products, review details, and manage every purchase
                from your Buyer account.
            </p>

        </article>


        <article class="rounded-[20px] border border-[#ebe4da] bg-white p-5">

            <div class="grid h-11 w-11 place-items-center rounded-xl bg-[#f3f8f5] text-[#56816a]">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M21 14a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v7Z"></path>
                    <path d="M8 10h8"></path>
                </svg>
            </div>

            <h3 class="mt-4 text-[11px] font-bold text-[#403930]">
                Stay Connected
            </h3>

            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                Chat with sellers whenever you need help with your order
                or product.
            </p>

        </article>


        <article class="rounded-[20px] border border-[#ebe4da] bg-white p-5">

            <div class="grid h-11 w-11 place-items-center rounded-xl bg-[#eef3f7] text-[#647f97]">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M5 7h14l-1 13H6L5 7Z"></path>
                    <path d="M9 7a3 3 0 0 1 6 0"></path>
                </svg>
            </div>

            <h3 class="mt-4 text-[11px] font-bold text-[#403930]">
                Track Everything
            </h3>

            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                Keep your cart, orders, and account information organized
                in one place.
            </p>

        </article>

    </section>


    {{-- ============================================================
         FINAL SHOPPING CTA
    ============================================================ --}}
    <section class="mt-7 overflow-hidden rounded-[22px] border border-[#e9dfcf] bg-[#fbf5e9]">

        <div class="flex flex-col gap-5 p-6 sm:p-7 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <p class="text-[8px] font-semibold uppercase tracking-[0.14em] text-[#a8731f]">
                    Ready to explore?
                </p>

                <h2 class="mt-2 text-[21px] font-bold tracking-[-0.03em] text-[#302a24]">
                    Your next favorite find is waiting.
                </h2>

                <p class="mt-1 max-w-[600px] text-[9px] leading-5 text-[#8f8578]">
                    Explore the full SARI marketplace and discover products
                    across all categories.
                </p>

            </div>

            <div class="flex flex-col gap-2 sm:flex-row">

                <a
                    href="{{ route('buyer.products') }}"
                    class="
                        inline-flex h-11
                        items-center justify-center
                        rounded-xl
                        bg-[#c99128]
                        px-5
                        text-[9px] font-semibold
                        text-white
                        transition
                        hover:bg-[#b47e1e]
                    "
                >
                    Browse Products
                </a>

                <a
                    href="{{ route('buyer.cart') }}"
                    class="
                        inline-flex h-11
                        items-center justify-center
                        rounded-xl
                        border border-[#dfd5c7]
                        bg-white
                        px-5
                        text-[9px] font-semibold
                        text-[#62594e]
                        transition
                        hover:bg-white
                    "
                >
                    View Cart
                </a>

            </div>

        </div>

    </section>


    <div class="h-5"></div>

</main>

@endsection