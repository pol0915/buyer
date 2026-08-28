@extends('layouts.buyer')

@section('title', $shop['store_name'] . ' — SARI')

@section('page-title', $shop['store_name'])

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
            {{ $shop['store_name'] }}
        </span>

    </div>



    {{-- =========================================================
         SHOP HEADER
    ========================================================== --}}

    <section class="overflow-hidden rounded-[24px] border border-[#ebe4da] bg-white">

        <div class="bg-gradient-to-r from-[#f8f2e7] via-[#fffdf9] to-[#fbf5e9] p-5 sm:p-6 lg:p-8">

            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">


                {{-- LEFT --}}

                <div class="flex items-center gap-4 sm:gap-5">

                    {{-- LOGO --}}

                    <div
                        class="
                            grid
                            h-[78px]
                            w-[78px]
                            shrink-0
                            place-items-center
                            overflow-hidden
                            rounded-[20px]
                            border
                            border-[#e4d8c7]
                            bg-white
                            shadow-[0_8px_24px_rgba(80,61,31,0.06)]
                            sm:h-[94px]
                            sm:w-[94px]
                        "
                    >

                        <img
                            src="{{ asset($shop['logo']) }}"
                            alt="{{ $shop['store_name'] }}"
                            class="h-full w-full object-contain p-2"
                        >

                    </div>


                    {{-- SHOP INFO --}}

                    <div class="min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <h1
                                class="
                                    text-[21px]
                                    font-bold
                                    tracking-[-0.035em]
                                    text-[#28221b]
                                    sm:text-[26px]
                                "
                            >
                                {{ $shop['name'] }}
                            </h1>


                            <span
                                class="
                                    rounded-md
                                    bg-[#c99128]
                                    px-2
                                    py-1
                                    text-[7px]
                                    font-bold
                                    text-white
                                "
                            >
                                {{ $shop['badge'] }}
                            </span>

                        </div>


                        <p class="mt-1 text-[8px] text-[#91887d]">
                            {{ $shop['username'] ?? '' }}
                            • Active recently
                        </p>


                        <div class="mt-3 flex flex-wrap items-center gap-3">

                            <span
                                class="
                                    inline-flex
                                    items-center
                                    gap-1.5
                                    rounded-full
                                    bg-[#fbf5e9]
                                    px-2.5
                                    py-1
                                    text-[8px]
                                    font-semibold
                                    text-[#a8731f]
                                "
                            >
                                ★ {{ number_format($shop['rating'], 1) }}
                            </span>


                            <span class="text-[8px] text-[#91887d]">
                                {{ $shop['rating_count'] }} Ratings
                            </span>


                            <span class="h-1 w-1 rounded-full bg-[#cfc5b7]"></span>


                            <span class="text-[8px] text-[#91887d]">
                                {{ $shop['followers'] }} Followers
                            </span>


                            <span class="h-1 w-1 rounded-full bg-[#cfc5b7]"></span>


                            <span class="text-[8px] text-[#91887d]">
                                {{ $shop['following'] }} Following
                            </span>

                        </div>

                    </div>

                </div>



                {{-- SHOP ACTIONS --}}

                <div class="flex flex-wrap gap-2">

                    <button
                        id="followShopButton"
                        type="button"
                        class="
                            inline-flex
                            h-10
                            items-center
                            justify-center
                            rounded-xl
                            border
                            border-[#d9cbb7]
                            bg-white
                            px-4
                            text-[9px]
                            font-semibold
                            text-[#62594e]
                            transition
                            hover:bg-[#fcf8f1]
                        "
                    >
                        + Follow
                    </button>


                    <a
                        href="{{ route('buyer.messages') }}"
                        class="
                            inline-flex
                            h-10
                            items-center
                            justify-center
                            rounded-xl
                            bg-[#c99128]
                            px-4
                            text-[9px]
                            font-semibold
                            text-white
                            transition
                            hover:bg-[#b47e1e]
                        "
                    >
                        Chat with Shop
                    </a>

                </div>

            </div>

        </div>



        {{-- =====================================================
             SHOP STATS
        ====================================================== --}}

        <div class="grid grid-cols-2 border-t border-[#eee8df] sm:grid-cols-3 lg:grid-cols-6">

            <div class="border-b border-r border-[#eee8df] p-4 lg:border-b-0">

                <p class="text-[8px] text-[#91887d]">
                    Products
                </p>

                <p class="mt-1 text-[14px] font-bold text-[#3f3830]">
                    {{ $shop['products_count'] }}
                </p>

            </div>


            <div class="border-b border-[#eee8df] p-4 sm:border-r lg:border-b-0">

                <p class="text-[8px] text-[#91887d]">
                    Followers
                </p>

                <p class="mt-1 text-[14px] font-bold text-[#3f3830]">
                    {{ $shop['followers'] }}
                </p>

            </div>


            <div class="border-b border-r border-[#eee8df] p-4 lg:border-b-0">

                <p class="text-[8px] text-[#91887d]">
                    Following
                </p>

                <p class="mt-1 text-[14px] font-bold text-[#3f3830]">
                    {{ $shop['following'] }}
                </p>

            </div>


            <div class="border-b border-[#eee8df] p-4 sm:border-r lg:border-b-0">

                <p class="text-[8px] text-[#91887d]">
                    Response Rate
                </p>

                <p class="mt-1 text-[14px] font-bold text-[#56816a]">
                    {{ $shop['response_rate'] }}
                </p>

            </div>


            <div class="border-r border-[#eee8df] p-4">

                <p class="text-[8px] text-[#91887d]">
                    Response Time
                </p>

                <p class="mt-1 text-[10px] font-bold text-[#3f3830]">
                    {{ $shop['response_time'] }}
                </p>

            </div>


            <div class="p-4">

                <p class="text-[8px] text-[#91887d]">
                    Joined
                </p>

                <p class="mt-1 text-[10px] font-bold text-[#3f3830]">
                    {{ $shop['joined'] }}
                </p>

            </div>

        </div>



        {{-- =====================================================
             SHOP CATEGORIES
        ====================================================== --}}

        <div class="overflow-x-auto border-t border-[#eee8df]">

            <div class="flex min-w-max">

                @foreach ($shop['categories'] as $index => $category)

                    <button
                        type="button"
                        data-shop-category="{{ $category }}"
                        class="
                            shop-category-button
                            border-b-2
                            px-6
                            py-4
                            text-[9px]
                            font-semibold
                            transition
                            {{ $index === 0
                                ? 'border-[#c99128] text-[#a8731f]'
                                : 'border-transparent text-[#746b61] hover:text-[#a8731f]' }}
                        "
                    >
                        {{ $category }}
                    </button>

                @endforeach

            </div>

        </div>

    </section>



    {{-- =========================================================
         SHOP PRODUCTS
    ========================================================== --}}

    <section
        class="
            mt-5
            rounded-[22px]
            border
            border-[#ebe4da]
            bg-white
            p-5
            sm:p-6
        "
    >

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p
                    class="
                        text-[8px]
                        font-semibold
                        uppercase
                        tracking-[0.12em]
                        text-[#a8731f]
                    "
                >
                    {{ $shop['store_name'] }}
                </p>


                <h2
                    class="
                        mt-1
                        text-[19px]
                        font-bold
                        text-[#28221b]
                        sm:text-[21px]
                    "
                >
                    Shop Products
                </h2>


                <p class="mt-1 text-[9px] text-[#91887d]">
                    Browse the products available from this seller.
                </p>

            </div>


            {{-- SEARCH --}}

            <div class="relative">

                <svg
                    viewBox="0 0 24 24"
                    class="
                        pointer-events-none
                        absolute
                        left-3.5
                        top-1/2
                        h-4
                        w-4
                        -translate-y-1/2
                        text-[#9a9184]
                    "
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <circle
                        cx="11"
                        cy="11"
                        r="7"
                    ></circle>

                    <path d="m20 20-4-4"></path>
                </svg>


                <input
                    id="shopProductSearch"
                    type="search"
                    placeholder="Search in this shop..."
                    class="
                        h-10
                        w-full
                        rounded-xl
                        border
                        border-[#e6dfd5]
                        bg-white
                        pl-10
                        pr-4
                        text-[9px]
                        outline-none
                        placeholder:text-[#a89f92]
                        focus:border-[#c99a3d]
                        focus:ring-4
                        focus:ring-[#c99a3d]/10
                        sm:w-[260px]
                    "
                >

            </div>

        </div>



        {{-- PRODUCT GRID --}}

        <div
            id="shopProductGrid"
            class="
                mt-6
                grid
                grid-cols-1
                gap-4
                sm:grid-cols-2
            "
        ></div>



        {{-- EMPTY STATE --}}

        <div
            id="shopProductsEmpty"
            class="
                hidden
                rounded-[18px]
                border
                border-dashed
                border-[#ded6ca]
                bg-[#fcfaf7]
                p-10
                text-center
            "
        >

            <div
                class="
                    mx-auto
                    grid
                    h-12
                    w-12
                    place-items-center
                    rounded-2xl
                    bg-[#fbf5e9]
                    text-[#a8731f]
                "
            >

                <svg
                    viewBox="0 0 24 24"
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <circle
                        cx="11"
                        cy="11"
                        r="7"
                    ></circle>

                    <path d="m20 20-4-4"></path>
                </svg>

            </div>


            <p class="mt-3 text-[10px] font-semibold text-[#4d463e]">
                No products found
            </p>


            <p class="mt-1 text-[8px] text-[#958c80]">
                Try another product name or category.
            </p>

        </div>

    </section>



    {{-- =========================================================
         SHOP INFO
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
                Verified Store
            </h3>


            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                Shop from a seller with marketplace information displayed in SARI.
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
                    <path d="M5 12h14"></path>
                    <path d="M12 5v14"></path>
                </svg>

            </div>


            <h3 class="mt-3 text-[10px] font-bold text-[#403930]">
                Multiple Variations
            </h3>


            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                Choose color and size before adding a product to your cart.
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
                COD Available
            </h3>


            <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                Cash on Delivery is available through the current buyer checkout flow.
            </p>

        </article>

    </section>

</main>



{{-- =========================================================
     ADD TO CART MODAL
========================================================= --}}

<div
    id="shopAddToCartModal"
    class="
        fixed
        inset-0
        z-[250]
        hidden
        items-center
        justify-center
        bg-black/35
        p-4
        backdrop-blur-[2px]
    "
>

    <div
        class="
            flex
            max-h-[92vh]
            w-full
            max-w-[720px]
            flex-col
            overflow-hidden
            rounded-[26px]
            border
            border-[#e9dfcf]
            bg-white
            shadow-[0_30px_100px_rgba(38,30,18,0.22)]
        "
    >

        {{-- MODAL HEADER --}}

        <div
            class="
                flex
                shrink-0
                items-center
                justify-between
                gap-4
                border-b
                border-[#eee7dc]
                px-5
                py-4
                sm:px-6
            "
        >

            <div>

                <p
                    class="
                        text-[8px]
                        font-semibold
                        uppercase
                        tracking-[0.12em]
                        text-[#a8731f]
                    "
                >
                    Add to Cart
                </p>


                <h2
                    class="
                        mt-1
                        text-[16px]
                        font-bold
                        text-[#28221b]
                    "
                >
                    Customize Your Product
                </h2>

            </div>


            <button
                id="closeShopAddToCartModal"
                type="button"
                class="
                    grid
                    h-10
                    w-10
                    shrink-0
                    place-items-center
                    rounded-xl
                    border
                    border-[#e6dfd5]
                    text-[#756d63]
                    transition
                    hover:bg-[#fcf7ee]
                    hover:text-[#a8731f]
                "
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



        {{-- MODAL BODY --}}

        <div
            class="
                min-h-0
                flex-1
                overflow-y-auto
                p-5
                sm:p-6
            "
        >

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-[240px_1fr]">


                {{-- IMAGE --}}

                <div>

                    <div
                        class="
                            relative
                            overflow-hidden
                            rounded-[20px]
                            border
                            border-[#e9dfcf]
                            bg-[#f7f2e9]
                        "
                    >

                        <img
                            id="shopModalProductImage"
                            src=""
                            alt=""
                            class="
                                aspect-square
                                h-full
                                w-full
                                object-contain
                                p-3
                            "
                        >


                        <span
                            id="shopModalProductDiscount"
                            class="
                                absolute
                                right-3
                                top-3
                                hidden
                                rounded-full
                                bg-[#d9930a]
                                px-2.5
                                py-1
                                text-[7px]
                                font-bold
                                text-white
                            "
                        >
                            -0%
                        </span>

                    </div>


                    {{-- IMAGE VARIANTS --}}

                    <div
                        id="shopModalVariantImages"
                        class="mt-3 flex flex-wrap gap-2"
                    ></div>

                </div>



                {{-- INFORMATION --}}

                <div class="min-w-0">

                    {{-- NAME --}}

                    <p
                        id="shopModalProductName"
                        class="
                            text-[17px]
                            font-bold
                            leading-6
                            text-[#312b25]
                        "
                    >
                        Product
                    </p>


                    {{-- META --}}

                    <div class="mt-2 flex flex-wrap items-center gap-2">

                        <span
                            id="shopModalProductRating"
                            class="
                                rounded-full
                                bg-[#fbf5e9]
                                px-2.5
                                py-1
                                text-[7px]
                                font-semibold
                                text-[#a8731f]
                            "
                        >
                            ★ 0.0
                        </span>


                        <span
                            id="shopModalProductSold"
                            class="text-[8px] text-[#91887d]"
                        >
                            0 sold
                        </span>

                    </div>


                    {{-- PRICE --}}

                    <div class="mt-4 flex flex-wrap items-end gap-2">

                        <p
                            id="shopModalProductPrice"
                            class="
                                text-[25px]
                                font-bold
                                text-[#a8731f]
                            "
                        >
                            ₱0.00
                        </p>


                        <p
                            id="shopModalProductOldPrice"
                            class="
                                mb-1
                                hidden
                                text-[10px]
                                text-[#aaa197]
                                line-through
                            "
                        >
                            ₱0.00
                        </p>

                    </div>


                    <div class="my-5 border-t border-[#eee8df]"></div>


                    {{-- VARIATION --}}

                    <div>

                        <div class="flex items-center justify-between">

                            <p class="text-[9px] font-semibold text-[#514a41]">
                                Color / Variation
                            </p>


                            <p
                                id="shopModalSelectedVariation"
                                class="text-[8px] font-semibold text-[#a8731f]"
                            >
                                Select a variation
                            </p>

                        </div>


                        <div
                            id="shopModalVariations"
                            class="mt-3 flex flex-wrap gap-2"
                        ></div>

                    </div>


                    {{-- SIZE --}}

                    <div
                        id="shopModalSizeSection"
                        class="mt-5 hidden"
                    >

                        <div class="flex items-center justify-between">

                            <p class="text-[9px] font-semibold text-[#514a41]">
                                Size
                            </p>


                            <p
                                id="shopModalSelectedSize"
                                class="text-[8px] font-semibold text-[#a8731f]"
                            >
                                Select a size
                            </p>

                        </div>


                        <div
                            id="shopModalSizes"
                            class="mt-3 flex flex-wrap gap-2"
                        ></div>

                    </div>


                    {{-- QUANTITY --}}

                    <div class="mt-5">

                        <p class="text-[9px] font-semibold text-[#514a41]">
                            Quantity
                        </p>


                        <div
                            class="
                                mt-3
                                inline-flex
                                items-center
                                rounded-xl
                                border
                                border-[#e6dfd5]
                                bg-white
                            "
                        >

                            <button
                                id="shopModalQtyMinus"
                                type="button"
                                class="
                                    grid
                                    h-10
                                    w-10
                                    place-items-center
                                    text-[#675f55]
                                    transition
                                    hover:bg-[#fcf8f1]
                                    hover:text-[#a8731f]
                                "
                            >
                                −
                            </button>


                            <input
                                id="shopModalQty"
                                type="number"
                                min="1"
                                value="1"
                                class="
                                    h-10
                                    w-14
                                    border-x
                                    border-[#e6dfd5]
                                    text-center
                                    text-[9px]
                                    font-semibold
                                    text-[#302a24]
                                    outline-none
                                "
                            >


                            <button
                                id="shopModalQtyPlus"
                                type="button"
                                class="
                                    grid
                                    h-10
                                    w-10
                                    place-items-center
                                    text-[#675f55]
                                    transition
                                    hover:bg-[#fcf8f1]
                                    hover:text-[#a8731f]
                                "
                            >
                                +
                            </button>

                        </div>


                        <p
                            id="shopModalStock"
                            class="mt-2 text-[7px] text-[#91887d]"
                        >
                            0 available
                        </p>

                    </div>


                    {{-- TOTAL --}}

                    <div
                        class="
                            mt-5
                            rounded-[16px]
                            border
                            border-[#eadfc8]
                            bg-[#fbf6ec]
                            p-4
                        "
                    >

                        <div class="flex items-center justify-between">

                            <span class="text-[8px] text-[#8d8377]">
                                Subtotal
                            </span>


                            <span
                                id="shopModalSubtotal"
                                class="
                                    text-[14px]
                                    font-bold
                                    text-[#a8731f]
                                "
                            >
                                ₱0.00
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- MODAL FOOTER --}}

        <div
            class="
                shrink-0
                border-t
                border-[#eee4d3]
                bg-white
                p-4
                sm:p-5
            "
        >

            <div
                id="shopModalValidation"
                class="
                    mb-3
                    hidden
                    rounded-xl
                    bg-[#fbf5e9]
                    px-3
                    py-2
                    text-center
                    text-[8px]
                    font-semibold
                    text-[#8b7042]
                "
            ></div>


            <div class="grid grid-cols-2 gap-2">

                <button
                    id="cancelShopAddToCart"
                    type="button"
                    class="
                        h-11
                        rounded-xl
                        border
                        border-[#e1d6c6]
                        bg-white
                        text-[9px]
                        font-semibold
                        text-[#62594e]
                        transition
                        hover:bg-[#fcf8f1]
                    "
                >
                    Cancel
                </button>


                <button
                    id="confirmShopAddToCart"
                    type="button"
                    class="
                        h-11
                        rounded-xl
                        bg-[#c99128]
                        text-[9px]
                        font-semibold
                        text-white
                        shadow-[0_10px_24px_rgba(201,145,40,0.18)]
                        transition
                        hover:bg-[#b47e1e]
                    "
                >
                    Add to Cart
                </button>

            </div>

        </div>

    </div>

</div>



{{-- =========================================================
     TOAST
========================================================= --}}

<div
    id="shopToast"
    class="
        pointer-events-none
        fixed
        right-4
        top-24
        z-[300]
        hidden
        w-[calc(100%-2rem)]
        max-w-[360px]
        translate-y-2
        rounded-[16px]
        border
        border-[#e8ddca]
        bg-white
        p-4
        opacity-0
        shadow-[0_18px_45px_rgba(55,43,25,0.16)]
        transition-all
        duration-300
        sm:right-6
    "
>

    <div class="flex gap-3">

        <div
            class="
                grid
                h-10
                w-10
                shrink-0
                place-items-center
                rounded-xl
                bg-[#eef6f1]
                text-[#56816a]
            "
        >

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
                id="shopToastTitle"
                class="text-[9px] font-bold text-[#3d362d]"
            >
                Added to Cart
            </p>


            <p
                id="shopToastText"
                class="mt-1 text-[8px] leading-4 text-[#7f766a]"
            ></p>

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

    const products =
        @json($products);


    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const productGrid =
        document.getElementById(
            'shopProductGrid'
        );


    const emptyState =
        document.getElementById(
            'shopProductsEmpty'
        );


    const searchInput =
        document.getElementById(
            'shopProductSearch'
        );


    const followButton =
        document.getElementById(
            'followShopButton'
        );


    const categoryButtons =
        document.querySelectorAll(
            '[data-shop-category]'
        );


    /*
    |--------------------------------------------------------------------------
    | ADD TO CART MODAL ELEMENTS
    |--------------------------------------------------------------------------
    */

    const addToCartModal =
        document.getElementById(
            'shopAddToCartModal'
        );


    const closeAddToCartModalButton =
        document.getElementById(
            'closeShopAddToCartModal'
        );


    const cancelAddToCartButton =
        document.getElementById(
            'cancelShopAddToCart'
        );


    const confirmAddToCartButton =
        document.getElementById(
            'confirmShopAddToCart'
        );


    const modalProductImage =
        document.getElementById(
            'shopModalProductImage'
        );


    const modalProductName =
        document.getElementById(
            'shopModalProductName'
        );


    const modalProductRating =
        document.getElementById(
            'shopModalProductRating'
        );


    const modalProductSold =
        document.getElementById(
            'shopModalProductSold'
        );


    const modalProductPrice =
        document.getElementById(
            'shopModalProductPrice'
        );


    const modalProductOldPrice =
        document.getElementById(
            'shopModalProductOldPrice'
        );


    const modalProductDiscount =
        document.getElementById(
            'shopModalProductDiscount'
        );


    const modalVariations =
        document.getElementById(
            'shopModalVariations'
        );


    const modalVariationImages =
        document.getElementById(
            'shopModalVariantImages'
        );


    const modalSizes =
        document.getElementById(
            'shopModalSizes'
        );


    const modalSizeSection =
        document.getElementById(
            'shopModalSizeSection'
        );


    const modalSelectedVariation =
        document.getElementById(
            'shopModalSelectedVariation'
        );


    const modalSelectedSize =
        document.getElementById(
            'shopModalSelectedSize'
        );


    const modalQty =
        document.getElementById(
            'shopModalQty'
        );


    const modalStock =
        document.getElementById(
            'shopModalStock'
        );


    const modalSubtotal =
        document.getElementById(
            'shopModalSubtotal'
        );


    const modalQtyMinus =
        document.getElementById(
            'shopModalQtyMinus'
        );


    const modalQtyPlus =
        document.getElementById(
            'shopModalQtyPlus'
        );


    const modalValidation =
        document.getElementById(
            'shopModalValidation'
        );


    /*
    |--------------------------------------------------------------------------
    | STATE
    |--------------------------------------------------------------------------
    */

    let activeCategory =
        'All Products';


    let modalProduct =
        null;


    let modalVariation =
        '';


    let modalSize =
        '';


    let toastTimer =
        null;



    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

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


    function getDiscount(
        product
    ) {

        const explicitDiscount =
            Number(
                product.discount || 0
            );


        if (
            explicitDiscount > 0
        ) {

            return explicitDiscount;

        }


        const oldPrice =
            Number(
                product.old_price || 0
            );


        const price =
            Number(
                product.price || 0
            );


        if (
            oldPrice > price
        ) {

            return Math.round(
                (
                    (
                        oldPrice -
                        price
                    )
                    /
                    oldPrice
                )
                *
                100
            );

        }


        return 0;

    }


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


        /*
        | Let other SARI buyer components update their cart counts.
        */

        window.dispatchEvent(
            new Event(
                'sariBuyerCartUpdated'
            )
        );


        window.dispatchEvent(
            new StorageEvent(
                'storage',
                {
                    key:
                        'sariBuyerCart',

                    newValue:
                        JSON.stringify(
                            cart
                        ),
                }
            )
        );

    }


    /*
    |--------------------------------------------------------------------------
    | FILTER
    |--------------------------------------------------------------------------
    */

    function getVisibleProducts() {

        const query =
            String(
                searchInput?.value ||
                ''
            )
            .trim()
            .toLowerCase();


        return products.filter(
            function (
                product
            ) {

                let categoryMatch =
                    true;


                if (
                    activeCategory !==
                    'All Products'
                ) {

                    if (
                        activeCategory ===
                        'Polos'
                    ) {

                        categoryMatch =
                            String(
                                product.name ||
                                ''
                            )
                            .toLowerCase()
                            .includes(
                                'polo'
                            );

                    } else {

                        categoryMatch =
                            String(
                                product.category ||
                                ''
                            )
                            .toLowerCase()
                            ===
                            String(
                                activeCategory
                            )
                            .toLowerCase();

                    }

                }


                const searchableText =
                    [

                        product.name,

                        product.short_name,

                        product.category,

                        ...(product.variations || []),

                    ]
                    .join(' ')
                    .toLowerCase();


                const searchMatch =
                    !query ||
                    searchableText.includes(
                        query
                    );


                return (
                    categoryMatch &&
                    searchMatch
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER PRODUCTS
    |--------------------------------------------------------------------------
    */

    function renderProducts() {

        const visibleProducts =
            getVisibleProducts();


        productGrid.innerHTML =
            '';


        if (
            visibleProducts.length ===
            0
        ) {

            emptyState.classList.remove(
                'hidden'
            );

            return;

        }


        emptyState.classList.add(
            'hidden'
        );


        visibleProducts.forEach(
            function (
                product
            ) {

                const discount =
                    getDiscount(
                        product
                    );


                const variants =
                    product.variations ||
                    [];


                const variantImages =
                    product.variant_images ||
                    {};


                const card =
                    document.createElement(
                        'article'
                    );


                card.className =
                    `
                        group
                        overflow-hidden
                        rounded-[22px]
                        border
                        border-[#e9e3da]
                        bg-white
                        transition
                        duration-300
                        hover:-translate-y-1
                        hover:border-[#d9c8a8]
                        hover:shadow-[0_16px_38px_rgba(68,52,28,0.09)]
                    `;


                card.innerHTML =
                    `

                        {{-- IMAGE / PRODUCT --}}

                        <button
                            type="button"
                            data-shop-product="${escapeHtml(
                                String(
                                    product.id
                                )
                            )}"
                            class="block w-full text-left"
                        >

                            <div
                                class="
                                    relative
                                    aspect-[1.12]
                                    overflow-hidden
                                    bg-[#f5f1e8]
                                "
                            >

                                <img
                                    src="/${escapeHtml(
                                        product.image
                                    )}"
                                    alt="${escapeHtml(
                                        product.name
                                    )}"
                                    class="
                                        h-full
                                        w-full
                                        object-cover
                                        transition
                                        duration-500
                                        group-hover:scale-[1.025]
                                    "
                                >


                                ${
                                    discount > 0
                                        ? `
                                            <span
                                                class="
                                                    absolute
                                                    right-3
                                                    top-3
                                                    rounded-full
                                                    bg-[#d9930a]
                                                    px-2.5
                                                    py-1
                                                    text-[7px]
                                                    font-bold
                                                    text-white
                                                "
                                            >
                                                -${discount}%
                                            </span>
                                        `
                                        : ''
                                }


                                ${
                                    product.badge
                                        ? `
                                            <span
                                                class="
                                                    absolute
                                                    left-3
                                                    top-3
                                                    rounded-md
                                                    bg-[#c99128]
                                                    px-2
                                                    py-1
                                                    text-[6px]
                                                    font-bold
                                                    text-white
                                                "
                                            >
                                                ${escapeHtml(
                                                    product.badge
                                                )}
                                            </span>
                                        `
                                        : ''
                                }

                            </div>


                            <div class="p-4 sm:p-5">

                                <div class="flex flex-wrap items-center gap-1.5">

                                    <span
                                        class="
                                            rounded-md
                                            bg-[#f3f8f5]
                                            px-2
                                            py-1
                                            text-[6px]
                                            font-semibold
                                            text-[#56816a]
                                        "
                                    >
                                        COD
                                    </span>


                                    <span
                                        class="
                                            rounded-md
                                            bg-[#fbf5e9]
                                            px-2
                                            py-1
                                            text-[6px]
                                            font-semibold
                                            text-[#a8731f]
                                        "
                                    >
                                        ${escapeHtml(
                                            product.category ||
                                            ''
                                        )}
                                    </span>

                                </div>


                                <p
                                    class="
                                        mt-3
                                        line-clamp-2
                                        text-[11px]
                                        font-bold
                                        leading-5
                                        text-[#312b25]
                                    "
                                >
                                    ${escapeHtml(
                                        product.name
                                    )}
                                </p>


                                <div class="mt-4 flex items-end justify-between gap-4">

                                    <div>

                                        <p
                                            class="
                                                text-[18px]
                                                font-bold
                                                text-[#a8731f]
                                            "
                                        >
                                            ₱${money(
                                                product.price
                                            )}
                                        </p>


                                        ${
                                            Number(
                                                product.old_price ||
                                                0
                                            ) >
                                            Number(
                                                product.price ||
                                                0
                                            )
                                                ? `
                                                    <p
                                                        class="
                                                            mt-0.5
                                                            text-[7px]
                                                            text-[#aaa197]
                                                            line-through
                                                        "
                                                    >
                                                        ₱${money(
                                                            product.old_price
                                                        )}
                                                    </p>
                                                `
                                                : ''
                                        }

                                    </div>


                                    <div class="text-right">

                                        <p class="text-[8px] font-semibold text-[#a8731f]">

                                            ★
                                            ${Number(
                                                product.rating ||
                                                0
                                            ).toFixed(1)}

                                        </p>


                                        <p class="mt-1 text-[7px] text-[#958c80]">

                                            ${Number(
                                                product.sold ||
                                                0
                                            ).toLocaleString(
                                                'en-PH'
                                            )}

                                            sold

                                        </p>

                                    </div>

                                </div>


                                <div class="mt-3 flex items-center justify-between">

                                    <span class="text-[7px] text-[#958c80]">

                                        ${Number(
                                            product.stock ||
                                            0
                                        )}
                                        available

                                    </span>


                                    ${
                                        Number(
                                            product.stock ||
                                            0
                                        ) <= 10

                                            ? `
                                                <span class="text-[7px] font-semibold text-[#ad5f5f]">
                                                    Low stock
                                                </span>
                                            `

                                            : `
                                                <span class="text-[7px] font-semibold text-[#56816a]">
                                                    In stock
                                                </span>
                                            `
                                    }

                                </div>


                                ${
                                    variants.length
                                    ? `
                                        <div class="mt-4">

                                            <p class="text-[7px] font-semibold text-[#675f55]">
                                                Available colors
                                            </p>


                                            <div class="mt-2 flex flex-wrap gap-2">

                                                ${
                                                    variants.map(
                                                        function (
                                                            variant
                                                        ) {

                                                            const image =
                                                                variantImages[
                                                                    variant
                                                                ]
                                                                ||
                                                                product.image;


                                                            return `

                                                                <span
                                                                    class="
                                                                        inline-flex
                                                                        items-center
                                                                        gap-1.5
                                                                        rounded-full
                                                                        border
                                                                        border-[#e8e0d4]
                                                                        bg-white
                                                                        px-2
                                                                        py-1
                                                                    "
                                                                >

                                                                    <span
                                                                        class="
                                                                            h-5
                                                                            w-5
                                                                            overflow-hidden
                                                                            rounded-full
                                                                            border
                                                                            border-[#ddd2c4]
                                                                            bg-[#f5f1e8]
                                                                        "
                                                                    >

                                                                        <img
                                                                            src="/${escapeHtml(
                                                                                image
                                                                            )}"
                                                                            alt="${escapeHtml(
                                                                                variant
                                                                            )}"
                                                                            class="
                                                                                h-full
                                                                                w-full
                                                                                object-cover
                                                                            "
                                                                        >

                                                                    </span>


                                                                    <span
                                                                        class="
                                                                            text-[6px]
                                                                            font-medium
                                                                            text-[#72695f]
                                                                        "
                                                                    >
                                                                        ${escapeHtml(
                                                                            variant
                                                                        )}
                                                                    </span>

                                                                </span>

                                                            `;

                                                        }
                                                    ).join('')
                                                }

                                            </div>

                                        </div>
                                    `
                                    : ''
                                }

                            </div>

                        </button>



                        {{-- ACTIONS --}}

                        <div
                            class="
                                flex
                                items-center
                                gap-2
                                border-t
                                border-[#eee8df]
                                p-3
                            "
                        >

                            <button
                                type="button"
                                data-shop-product="${escapeHtml(
                                    String(
                                        product.id
                                    )
                                )}"
                                class="
                                    flex-1
                                    rounded-xl
                                    border
                                    border-[#e1d7c8]
                                    bg-white
                                    py-2.5
                                    text-[8px]
                                    font-semibold
                                    text-[#62594e]
                                    transition
                                    hover:bg-[#fcf8f1]
                                    hover:text-[#a8731f]
                                "
                            >
                                View Details
                            </button>


                            <button
                                type="button"
                                data-quick-shop-product="${escapeHtml(
                                    String(
                                        product.id
                                    )
                                )}"
                                class="
                                    grid
                                    h-9
                                    w-9
                                    shrink-0
                                    place-items-center
                                    rounded-xl
                                    bg-[#c99128]
                                    text-[18px]
                                    leading-none
                                    text-white
                                    transition
                                    hover:bg-[#b47e1e]
                                "
                                aria-label="Add to cart"
                            >
                                +
                            </button>

                        </div>

                    `;


                productGrid.appendChild(
                    card
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | PRODUCT → DETAILS
        |--------------------------------------------------------------------------
        */

        productGrid
            .querySelectorAll(
                '[data-shop-product]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            const productId =
                                button.dataset.shopProduct;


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
        | QUICK ADD → MODAL
        |--------------------------------------------------------------------------
        */

        productGrid
            .querySelectorAll(
                '[data-quick-shop-product]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function (
                            event
                        ) {

                            event.stopPropagation();


                            const product =
                                products.find(
                                    function (
                                        item
                                    ) {

                                        return String(
                                            item.id
                                        ) ===
                                        String(
                                            button.dataset.quickShopProduct
                                        );

                                    }
                                );


                            if (
                                !product
                            ) {

                                return;

                            }


                            openAddToCartModal(
                                product
                            );

                        }
                    );

                }
            );

    }


    /*
    |--------------------------------------------------------------------------
    | OPEN ADD TO CART MODAL
    |--------------------------------------------------------------------------
    */

    function openAddToCartModal(
        product
    ) {

        modalProduct =
            product;


        modalVariation =
            (
                product.variations ||
                []
            )[0]
            ||
            '';


        modalSize =
            (
                product.sizes ||
                []
            )[0]
            ||
            '';


        modalQty.value =
            1;


        modalValidation.classList.add(
            'hidden'
        );


        modalValidation.textContent =
            '';


        /*
        | Product basic data
        */

        modalProductName.textContent =
            product.name;


        modalProductRating.textContent =
            `★ ${Number(
                product.rating ||
                0
            ).toFixed(1)}`;


        modalProductSold.textContent =
            `${Number(
                product.sold ||
                0
            ).toLocaleString(
                'en-PH'
            )} sold`;


        modalProductPrice.textContent =
            `₱${money(
                product.price
            )}`;


        /*
        | Old price
        */

        const oldPrice =
            Number(
                product.old_price ||
                0
            );


        if (
            oldPrice >
            Number(
                product.price ||
                0
            )
        ) {

            modalProductOldPrice.textContent =
                `₱${money(
                    oldPrice
                )}`;


            modalProductOldPrice.classList.remove(
                'hidden'
            );

        } else {

            modalProductOldPrice.classList.add(
                'hidden'
            );

        }


        /*
        | Discount
        */

        const discount =
            getDiscount(
                product
            );


        if (
            discount > 0
        ) {

            modalProductDiscount.textContent =
                `-${discount}%`;


            modalProductDiscount.classList.remove(
                'hidden'
            );

        } else {

            modalProductDiscount.classList.add(
                'hidden'
            );

        }


        /*
        | Main image
        */

        setModalProductImage(
            product,
            modalVariation
        );


        /*
        | Variations
        */

        renderModalVariations(
            product
        );


        /*
        | Sizes
        */

        renderModalSizes(
            product
        );


        /*
        | Stock
        */

        modalStock.textContent =
            `${Number(
                product.stock ||
                0
            )} available`;


        modalQty.max =
            Math.max(
                1,
                Number(
                    product.stock ||
                    1
                )
            );


        updateModalSubtotal();


        /*
        | Open
        */

        addToCartModal.classList.remove(
            'hidden'
        );


        addToCartModal.classList.add(
            'flex'
        );


        document.body.classList.add(
            'overflow-hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | MODAL IMAGE
    |--------------------------------------------------------------------------
    */

    function setModalProductImage(
        product,
        variation
    ) {

        const variantImages =
            product.variant_images ||
            {};


        const image =
            variantImages[
                variation
            ]
            ||
            product.image;


        modalProductImage.src =
            "/" +
            image;


        modalProductImage.alt =
            `${product.name} - ${variation}`;

    }


    /*
    |--------------------------------------------------------------------------
    | MODAL VARIATIONS
    |--------------------------------------------------------------------------
    */

    function renderModalVariations(
        product
    ) {

        modalVariations.innerHTML =
            '';


        modalVariationImages.innerHTML =
            '';


        const variations =
            product.variations ||
            [];


        const variantImages =
            product.variant_images ||
            {};


        if (
            variations.length ===
            0
        ) {

            modalSelectedVariation.textContent =
                'Standard';


            modalVariation =
                'Standard';


            return;

        }


        variations.forEach(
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


                button.dataset.variation =
                    variation;


                button.className =
                    `
                        shop-modal-variation
                        rounded-xl
                        border
                        px-4
                        py-2.5
                        text-[9px]
                        font-semibold
                        transition
                    `;


                if (
                    variation ===
                    modalVariation
                ) {

                    button.classList.add(
                        'border-[#c99128]',
                        'bg-[#fbf5e9]',
                        'text-[#a8731f]'
                    );

                } else {

                    button.classList.add(
                        'border-[#e5ded4]',
                        'bg-white',
                        'text-[#675f55]'
                    );

                }


                button.textContent =
                    variation;


                button.addEventListener(
                    'click',
                    function () {

                        modalVariation =
                            variation;


                        modalSelectedVariation.textContent =
                            variation;


                        setModalProductImage(
                            product,
                            variation
                        );


                        renderModalVariations(
                            product
                        );


                        updateModalSubtotal();

                    }
                );


                modalVariations.appendChild(
                    button
                );


                /*
                | Thumbnail below/alongside
                */

                const image =
                    variantImages[
                        variation
                    ];


                if (
                    image
                ) {

                    const imageButton =
                        document.createElement(
                            'button'
                        );


                    imageButton.type =
                        'button';


                    imageButton.className =
                        `
                            relative
                            h-12
                            w-12
                            overflow-hidden
                            rounded-xl
                            border
                            ${
                                variation ===
                                modalVariation
                                    ? 'border-[#c99128] ring-2 ring-[#c99128]/15'
                                    : 'border-[#e6dfd5]'
                            }
                            bg-[#f5f1e8]
                        `;


                    imageButton.innerHTML =
                        `
                            <img
                                src="/${escapeHtml(
                                    image
                                )}"
                                alt="${escapeHtml(
                                    variation
                                )}"
                                class="h-full w-full object-cover"
                            >
                        `;


                    imageButton.addEventListener(
                        'click',
                        function () {

                            modalVariation =
                                variation;


                            modalSelectedVariation.textContent =
                                variation;


                            setModalProductImage(
                                product,
                                variation
                            );


                            renderModalVariations(
                                product
                            );


                            updateModalSubtotal();

                        }
                    );


                    modalVariationImages.appendChild(
                        imageButton
                    );

                }

            }
        );


        modalSelectedVariation.textContent =
            modalVariation ||
            'Select a variation';

    }


    /*
    |--------------------------------------------------------------------------
    | MODAL SIZES
    |--------------------------------------------------------------------------
    */

    function renderModalSizes(
        product
    ) {

        const sizes =
            product.sizes ||
            [];


        modalSizes.innerHTML =
            '';


        if (
            sizes.length ===
            0
        ) {

            modalSizeSection.classList.add(
                'hidden'
            );


            modalSize =
                '';


            return;

        }


        modalSizeSection.classList.remove(
            'hidden'
        );


        if (
            !sizes.includes(
                modalSize
            )
        ) {

            modalSize =
                sizes[0];

        }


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


                button.dataset.size =
                    size;


                button.textContent =
                    size;


                button.className =
                    `
                        shop-modal-size
                        min-w-[52px]
                        rounded-xl
                        border
                        px-4
                        py-2.5
                        text-[9px]
                        font-semibold
                        transition
                    `;


                if (
                    size ===
                    modalSize
                ) {

                    button.classList.add(
                        'border-[#c99128]',
                        'bg-[#fbf5e9]',
                        'text-[#a8731f]'
                    );

                } else {

                    button.classList.add(
                        'border-[#e5ded4]',
                        'bg-white',
                        'text-[#675f55]'
                    );

                }


                button.addEventListener(
                    'click',
                    function () {

                        modalSize =
                            size;


                        modalSelectedSize.textContent =
                            size;


                        renderModalSizes(
                            product
                        );

                    }
                );


                modalSizes.appendChild(
                    button
                );

            }
        );


        modalSelectedSize.textContent =
            modalSize ||
            'Select a size';

    }


    /*
    |--------------------------------------------------------------------------
    | SUBTOTAL
    |--------------------------------------------------------------------------
    */

    function updateModalSubtotal() {

        if (
            !modalProduct
        ) {

            return;

        }


        const quantity =
            Math.max(
                1,
                Number(
                    modalQty.value ||
                    1
                )
            );


        const total =
            Number(
                modalProduct.price ||
                0
            )
            *
            quantity;


        modalSubtotal.textContent =
            `₱${money(
                total
            )}`;

    }


    /*
    |--------------------------------------------------------------------------
    | QUANTITY
    |--------------------------------------------------------------------------
    */

    modalQtyMinus?.addEventListener(
        'click',
        function () {

            modalQty.value =
                Math.max(
                    1,
                    Number(
                        modalQty.value ||
                        1
                    ) - 1
                );


            updateModalSubtotal();

        }
    );


    modalQtyPlus?.addEventListener(
        'click',
        function () {

            const maximum =
                Number(
                    modalProduct?.stock ||
                    1
                );


            modalQty.value =
                Math.min(
                    maximum,
                    Number(
                        modalQty.value ||
                        1
                    ) + 1
                );


            updateModalSubtotal();

        }
    );


    modalQty?.addEventListener(
        'input',
        function () {

            const maximum =
                Number(
                    modalProduct?.stock ||
                    1
                );


            let value =
                Number(
                    modalQty.value ||
                    1
                );


            value =
                Math.max(
                    1,
                    Math.min(
                        maximum,
                        value
                    )
                );


            modalQty.value =
                value;


            updateModalSubtotal();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CONFIRM ADD TO CART
    |--------------------------------------------------------------------------
    */

    confirmAddToCartButton?.addEventListener(
        'click',
        function () {

            if (
                !modalProduct
            ) {

                return;

            }


            const quantity =
                Math.max(
                    1,
                    Math.min(
                        Number(
                            modalProduct.stock ||
                            1
                        ),
                        Number(
                            modalQty.value ||
                            1
                        )
                    )
                );


            /*
            | Validate variation
            */

            if (
                (
                    modalProduct.variations ||
                    []
                ).length > 0
                &&
                !modalVariation
            ) {

                modalValidation.textContent =
                    'Please select a color or variation.';


                modalValidation.classList.remove(
                    'hidden'
                );


                return;

            }


            /*
            | Validate size
            */

            if (
                (
                    modalProduct.sizes ||
                    []
                ).length > 0
                &&
                !modalSize
            ) {

                modalValidation.textContent =
                    'Please select a size.';


                modalValidation.classList.remove(
                    'hidden'
                );


                return;

            }


            /*
            | Cart
            */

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
                                modalProduct.id
                            )

                            &&

                            String(
                                item.variation ||
                                ''
                            ) ===
                            String(
                                modalVariation ||
                                ''
                            )

                            &&

                            String(
                                item.size ||
                                ''
                            ) ===
                            String(
                                modalSize ||
                                ''
                            )

                        );

                    }
                );


            const currentPrice =
                Number(
                    modalProduct.price ||
                    0
                );


            const originalPrice =
                Number(
                    modalProduct.old_price ||
                    modalProduct.price ||
                    0
                );


            const discount =
                getDiscount(
                    modalProduct
                );


            if (
                existing
            ) {

                existing.quantity =
                    Math.min(
                        Number(
                            modalProduct.stock ||
                            1
                        ),
                        Number(
                            existing.quantity ||
                            0
                        ) +
                        quantity
                    );


                existing.selected =
                    true;


                existing.price =
                    currentPrice;


                existing.original_price =
                    originalPrice;


                existing.discount_percent =
                    discount;

            } else {

                cart.push({

                    product_id:
                        modalProduct.id,

                    name:
                        modalProduct.name,

                    image:
                        (
                            modalProduct.variant_images &&
                            modalProduct.variant_images[
                                modalVariation
                            ]
                        )
                        ||
                        modalProduct.image,

                    variation:
                        modalVariation ||
                        'Standard',

                    size:
                        modalSize ||
                        '',

                    quantity:
                        quantity,

                    selected:
                        true,

                    price:
                        currentPrice,

                    original_price:
                        originalPrice,

                    discount_percent:
                        discount,

                    shop_slug:
                        modalProduct.shop_slug ||
                        '',

                    shop_name:
                        modalProduct.shop_name ||
                        '',

                });

            }


            saveCart(
                cart
            );


            closeAddToCartModal();


            showToast(
                `${modalProduct.short_name || modalProduct.name} (${modalVariation || 'Standard'}${modalSize ? `, ${modalSize}` : ''}) × ${quantity} added to your cart.`,
                'Added to Cart'
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CLOSE ADD TO CART MODAL
    |--------------------------------------------------------------------------
    */

    function closeAddToCartModal() {

        addToCartModal.classList.remove(
            'flex'
        );


        addToCartModal.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );


        modalProduct =
            null;


        modalVariation =
            '';


        modalSize =
            '';

    }


    closeAddToCartModalButton?.addEventListener(
        'click',
        closeAddToCartModal
    );


    cancelAddToCartButton?.addEventListener(
        'click',
        closeAddToCartModal
    );


    addToCartModal?.addEventListener(
        'click',
        function (
            event
        ) {

            if (
                event.target ===
                addToCartModal
            ) {

                closeAddToCartModal();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CATEGORY TABS
    |--------------------------------------------------------------------------
    */

    categoryButtons.forEach(
        function (
            button
        ) {

            button.addEventListener(
                'click',
                function () {

                    activeCategory =
                        button.dataset.shopCategory;


                    categoryButtons.forEach(
                        function (
                            tab
                        ) {

                            tab.classList.remove(
                                'border-[#c99128]',
                                'text-[#a8731f]'
                            );


                            tab.classList.add(
                                'border-transparent',
                                'text-[#746b61]'
                            );

                        }
                    );


                    button.classList.remove(
                        'border-transparent',
                        'text-[#746b61]'
                    );


                    button.classList.add(
                        'border-[#c99128]',
                        'text-[#a8731f]'
                    );


                    renderProducts();

                }
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    searchInput?.addEventListener(
        'input',
        function () {

            renderProducts();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | FOLLOW
    |--------------------------------------------------------------------------
    */

    followButton?.addEventListener(
        'click',
        function () {

            const following =
                this.dataset.following ===
                'true';


            if (
                following
            ) {

                this.dataset.following =
                    'false';

                this.textContent =
                    '+ Follow';

            } else {

                this.dataset.following =
                    'true';

                this.textContent =
                    'Following ✓';

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | TOAST
    |--------------------------------------------------------------------------
    */

    function showToast(
        message,
        title
    ) {

        const toast =
            document.getElementById(
                'shopToast'
            );


        const toastTitle =
            document.getElementById(
                'shopToastTitle'
            );


        const toastText =
            document.getElementById(
                'shopToastText'
            );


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
                event.key ===
                'Escape'
            ) {

                closeAddToCartModal();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    renderProducts();

});
</script>

@endsection