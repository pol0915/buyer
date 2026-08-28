@extends('layouts.buyer')

@section('title', 'Shopping Cart — SARI')
@section('page-title', 'Shopping Cart')

@section('content')

@include('components.buyer.header')


<main class="mx-auto w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <section class="rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

            <div>

                <div class="inline-flex items-center gap-2 rounded-full border border-[#eadfc9] bg-[#fbf5e9] px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#a8731f]">
                    Buyer
                </div>


                <h1 class="mt-3 text-[24px] font-bold tracking-[-0.035em] text-[#28221b] sm:text-[28px]">
                    Shopping Cart
                </h1>


                <p class="mt-2 max-w-[680px] text-[10px] leading-5 text-[#91887d] sm:text-[11px]">
                    Select the items you want to purchase, adjust quantities,
                    edit product variations, and continue to checkout.
                </p>

            </div>


            <a
                href="{{ route('buyer.products') }}"
                class="inline-flex h-10 items-center justify-center rounded-xl border border-[#e1d7c8] bg-white px-4 text-[9px] font-semibold text-[#62594e] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
            >
                ← Continue Shopping
            </a>

        </div>

    </section>



    {{-- =========================================================
         EMPTY CART
    ========================================================== --}}

    <section
        id="buyerEmptyCart"
        class="mt-5 hidden rounded-[22px] border border-[#ebe4da] bg-white p-8 sm:p-12"
    >

        <div class="mx-auto max-w-[520px] text-center">

            <div class="mx-auto grid h-16 w-16 place-items-center rounded-[20px] bg-[#fbf5e9] text-[#a8731f]">

                <svg
                    viewBox="0 0 24 24"
                    class="h-7 w-7"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                >
                    <path d="M3 4h2l2 12h10l2-8H7"></path>
                    <circle cx="9" cy="20" r="1.5"></circle>
                    <circle cx="17" cy="20" r="1.5"></circle>
                </svg>

            </div>


            <h2 class="mt-5 text-[17px] font-bold text-[#312b25]">
                Your cart is empty
            </h2>


            <p class="mt-2 text-[10px] leading-5 text-[#91887d]">
                You haven't added anything to your cart yet.
            </p>


            <a
                href="{{ route('buyer.products') }}"
                class="mt-6 inline-flex h-11 items-center justify-center rounded-xl bg-[#c99128] px-5 text-[10px] font-semibold text-white shadow-[0_10px_24px_rgba(201,145,40,0.18)] transition hover:bg-[#b47e1e]"
            >
                Start Shopping
            </a>

        </div>

    </section>



    {{-- =========================================================
         CART
    ========================================================== --}}

    <section
        id="buyerCartLayout"
        class="mt-5 hidden grid-cols-1 gap-5 xl:grid-cols-[1fr_360px]"
    >

        {{-- ITEMS --}}

        <div class="min-w-0">

            <div class="overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">


                {{-- TOOLBAR --}}

                <div class="border-b border-[#eee8df] p-5 sm:p-6">

                    <div class="flex items-center justify-between gap-4">

                        <label class="flex cursor-pointer items-center gap-2">

                            <input
                                id="buyerSelectAll"
                                type="checkbox"
                                class="h-4 w-4 accent-[#c99128]"
                            >


                            <span class="text-[9px] font-semibold text-[#62594e]">
                                Select All
                            </span>

                        </label>


                        <button
                            id="buyerClearCart"
                            type="button"
                            class="text-[9px] font-semibold text-[#a56b5f] transition hover:text-[#8e4538]"
                        >
                            Clear Cart
                        </button>

                    </div>


                    <p class="mt-3 text-[9px] text-[#91887d]">

                        <span id="buyerSelectedCount">
                            0
                        </span>

                        quantity selected

                    </p>

                </div>


                <div
                    id="buyerCartItems"
                    class="divide-y divide-[#eee8df]"
                ></div>

            </div>

        </div>



        {{-- =====================================================
             SUMMARY
        ====================================================== --}}

        <aside class="h-fit xl:sticky xl:top-24">

            <div class="rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

                <h2 class="text-[16px] font-bold text-[#28221b]">
                    Checkout Summary
                </h2>


                <p class="mt-1 text-[9px] text-[#91887d]">
                    Only selected products will continue to checkout.
                </p>


                <div class="mt-6 space-y-3">


                    <div class="flex justify-between">

                        <span class="text-[9px] text-[#91887d]">
                            Selected Items
                        </span>


                        <span
                            id="buyerSelectedItemsLabel"
                            class="text-[10px] font-semibold text-[#4d463e]"
                        >
                            0
                        </span>

                    </div>


                    <div class="flex justify-between">

                        <span class="text-[9px] text-[#91887d]">
                            Original Price
                        </span>


                        <span
                            id="buyerCartOriginal"
                            class="text-[10px] text-[#82796e]"
                        >
                            ₱0.00
                        </span>

                    </div>


                    <div class="flex justify-between">

                        <span class="text-[9px] text-[#91887d]">
                            Product Discount
                        </span>


                        <span
                            id="buyerCartDiscount"
                            class="text-[10px] font-semibold text-[#56816a]"
                        >
                            -₱0.00
                        </span>

                    </div>


                    <div class="flex justify-between">

                        <span class="text-[9px] text-[#91887d]">
                            Product Subtotal
                        </span>


                        <span
                            id="buyerCartSubtotal"
                            class="text-[10px] font-semibold text-[#4d463e]"
                        >
                            ₱0.00
                        </span>

                    </div>

                </div>


                <div class="my-5 border-t border-dashed border-[#dfd5c7]"></div>


                <div class="flex items-end justify-between gap-4">

                    <div>

                        <p class="text-[9px] text-[#91887d]">
                            Continue
                        </p>


                        <p class="mt-1 text-[8px] text-[#a1988d]">
                            Vouchers can be applied at checkout.
                        </p>

                    </div>


                    <p
                        id="buyerCartTotal"
                        class="text-[22px] font-bold text-[#a8731f]"
                    >
                        ₱0.00
                    </p>

                </div>


                <button
                    id="buyerCheckoutButton"
                    type="button"
                    disabled
                    class="mt-6 flex h-12 w-full items-center justify-center rounded-xl bg-[#c99128] text-[10px] font-semibold text-white shadow-[0_10px_24px_rgba(201,145,40,0.18)] transition hover:-translate-y-0.5 hover:bg-[#b47e1e] disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:translate-y-0"
                >
                    Checkout Selected Items
                </button>

            </div>

        </aside>

    </section>

</main>



{{-- =========================================================
     EDIT CART ITEM MODAL
========================================================= --}}

<div
    id="buyerEditCartModal"
    class="fixed inset-0 z-[160] hidden items-center justify-center bg-black/35 p-4 backdrop-blur-[2px]"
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

        {{-- HEADER --}}

        <div
            class="
                flex
                shrink-0
                items-center
                justify-between
                gap-4
                border-b
                border-[#eee7dc]
                bg-white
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
                    Cart Item
                </p>


                <h2 class="mt-1 text-[16px] font-bold text-[#28221b]">
                    Edit Product
                </h2>


                <p class="mt-1 text-[8px] text-[#91887d]">
                    Change your variation, size, or quantity before checkout.
                </p>

            </div>


            <button
                id="buyerCloseEditCartModal"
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



        {{-- BODY --}}

        <div
            class="
                min-h-0
                flex-1
                overflow-y-auto
                p-5
                sm:p-6
            "
        >

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-[220px_1fr]">


                {{-- IMAGE --}}

                <div>

                    <div
                        class="
                            overflow-hidden
                            rounded-[20px]
                            border
                            border-[#e9dfcf]
                            bg-[#f7f2e9]
                        "
                    >

                        <img
                            id="buyerEditCartImage"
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

                    </div>


                    {{-- VARIANT THUMBNAILS --}}

                    <div
                        id="buyerEditCartVariantImages"
                        class="mt-3 flex flex-wrap gap-2"
                    ></div>

                </div>



                {{-- INFORMATION --}}

                <div class="min-w-0">

                    <p
                        id="buyerEditCartName"
                        class="text-[17px] font-bold leading-6 text-[#312b25]"
                    >
                        Product
                    </p>


                    <div class="mt-3 flex flex-wrap items-center gap-2">

                        <span
                            id="buyerEditCartShop"
                            class="hidden rounded-full bg-[#fbf5e9] px-2.5 py-1 text-[7px] font-semibold text-[#a8731f]"
                        >
                            Shop
                        </span>


                        <span
                            id="buyerEditCartDiscountBadge"
                            class="hidden rounded-full bg-[#f3f8f5] px-2.5 py-1 text-[7px] font-semibold text-[#56816a]"
                        >
                            0% OFF
                        </span>

                    </div>


                    {{-- PRICE --}}

                    <div class="mt-4 flex flex-wrap items-end gap-2">

                        <p
                            id="buyerEditCartPrice"
                            class="text-[24px] font-bold text-[#a8731f]"
                        >
                            ₱0.00
                        </p>


                        <p
                            id="buyerEditCartOldPrice"
                            class="mb-1 hidden text-[10px] text-[#aaa197] line-through"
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
                                id="buyerEditCartSelectedVariation"
                                class="text-[8px] font-semibold text-[#a8731f]"
                            >
                                Select a variation
                            </p>

                        </div>


                        <div
                            id="buyerEditCartVariations"
                            class="mt-3 flex flex-wrap gap-2"
                        ></div>

                    </div>


                    {{-- SIZE --}}

                    <div
                        id="buyerEditCartSizeSection"
                        class="mt-5 hidden"
                    >

                        <div class="flex items-center justify-between">

                            <p class="text-[9px] font-semibold text-[#514a41]">
                                Size
                            </p>


                            <p
                                id="buyerEditCartSelectedSize"
                                class="text-[8px] font-semibold text-[#a8731f]"
                            >
                                Select a size
                            </p>

                        </div>


                        <div
                            id="buyerEditCartSizes"
                            class="mt-3 flex flex-wrap gap-2"
                        ></div>

                    </div>


                    {{-- QUANTITY --}}

                    <div class="mt-5">

                        <p class="text-[9px] font-semibold text-[#514a41]">
                            Quantity
                        </p>


                        <div class="mt-3 inline-flex items-center rounded-xl border border-[#e6dfd5] bg-white">

                            <button
                                id="buyerEditCartQtyMinus"
                                type="button"
                                class="grid h-10 w-10 place-items-center text-[#675f55] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                            >
                                −
                            </button>


                            <input
                                id="buyerEditCartQty"
                                type="number"
                                min="1"
                                value="1"
                                class="h-10 w-14 border-x border-[#e6dfd5] text-center text-[9px] font-semibold text-[#302a24] outline-none"
                            >


                            <button
                                id="buyerEditCartQtyPlus"
                                type="button"
                                class="grid h-10 w-10 place-items-center text-[#675f55] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                            >
                                +
                            </button>

                        </div>


                        <p
                            id="buyerEditCartStock"
                            class="mt-2 text-[7px] text-[#91887d]"
                        >
                            0 available
                        </p>

                    </div>


                    {{-- SUBTOTAL --}}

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
                                Updated Subtotal
                            </span>


                            <span
                                id="buyerEditCartSubtotal"
                                class="text-[14px] font-bold text-[#a8731f]"
                            >
                                ₱0.00
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- FOOTER --}}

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
                id="buyerEditCartValidation"
                class="mb-3 hidden rounded-xl bg-[#fbf5e9] px-3 py-2 text-center text-[8px] font-semibold text-[#8b7042]"
            ></div>


            <div class="grid grid-cols-2 gap-2">

                <button
                    id="buyerCancelEditCart"
                    type="button"
                    class="h-11 rounded-xl border border-[#e1d6c6] bg-white text-[9px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
                >
                    Cancel
                </button>


                <button
                    id="buyerSaveEditCart"
                    type="button"
                    class="h-11 rounded-xl bg-[#c99128] text-[9px] font-semibold text-white shadow-[0_10px_24px_rgba(201,145,40,0.18)] transition hover:bg-[#b47e1e]"
                >
                    Save Changes
                </button>

            </div>

        </div>

    </div>

</div>



{{-- =========================================================
     CHECKOUT CONFIRM MODAL
========================================================= --}}

<div
    id="buyerCheckoutModal"
    class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/30 p-4 backdrop-blur-[2px]"
>

    <div class="w-full max-w-[430px] rounded-[24px] border border-[#e9dfcf] bg-white p-6 shadow-[0_30px_90px_rgba(38,30,18,0.20)]">

        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#fbf5e9] text-[#a8731f]">

            <svg
                viewBox="0 0 24 24"
                class="h-6 w-6"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path d="m5 12 4 4L19 6"></path>
            </svg>

        </div>


        <div class="mt-4 text-center">

            <h3 class="text-[16px] font-bold text-[#312b25]">
                Proceed to Checkout?
            </h3>


            <p class="mt-2 text-[9px] leading-5 text-[#91887d]">
                Only the selected items will be sent to checkout.
            </p>

        </div>


        <div class="mt-5 rounded-[16px] border border-[#ece6dd] bg-[#fcfbf8] p-4">

            <div class="flex justify-between">

                <span class="text-[9px] text-[#91887d]">
                    Selected quantity
                </span>


                <span
                    id="buyerCheckoutSelectedCount"
                    class="text-[10px] font-bold text-[#4d463e]"
                >
                    0
                </span>

            </div>


            <div class="mt-2 flex justify-between">

                <span class="text-[9px] text-[#91887d]">
                    Product subtotal
                </span>


                <span
                    id="buyerCheckoutTotal"
                    class="text-[16px] font-bold text-[#a8731f]"
                >
                    ₱0.00
                </span>

            </div>

        </div>


        <div class="mt-6 grid grid-cols-2 gap-2">

            <button
                id="buyerCancelCheckout"
                type="button"
                class="h-11 rounded-xl border border-[#e1d6c6] bg-white text-[9px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
            >
                Go Back
            </button>


            <button
                id="buyerConfirmCheckout"
                type="button"
                class="h-11 rounded-xl bg-[#c99128] text-[9px] font-semibold text-white transition hover:bg-[#b47e1e]"
            >
                Continue
            </button>

        </div>

    </div>

</div>



{{-- =========================================================
     TOAST
========================================================= --}}

<div
    id="buyerCartToast"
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
                id="buyerCartToastTitle"
                class="text-[9px] font-bold text-[#3d362d]"
            >
                Cart Updated
            </p>


            <p
                id="buyerCartToastText"
                class="mt-1 text-[8px] leading-4 text-[#7f766a]"
            ></p>

        </div>

    </div>

</div>



<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | CART ELEMENTS
    |--------------------------------------------------------------------------
    */

    const emptyCart =
        document.getElementById(
            'buyerEmptyCart'
        );


    const cartLayout =
        document.getElementById(
            'buyerCartLayout'
        );


    const cartItems =
        document.getElementById(
            'buyerCartItems'
        );


    const selectAll =
        document.getElementById(
            'buyerSelectAll'
        );


    const selectedCount =
        document.getElementById(
            'buyerSelectedCount'
        );


    const selectedItemsLabel =
        document.getElementById(
            'buyerSelectedItemsLabel'
        );


    const originalLabel =
        document.getElementById(
            'buyerCartOriginal'
        );


    const discountLabel =
        document.getElementById(
            'buyerCartDiscount'
        );


    const subtotalLabel =
        document.getElementById(
            'buyerCartSubtotal'
        );


    const totalLabel =
        document.getElementById(
            'buyerCartTotal'
        );


    const checkoutButton =
        document.getElementById(
            'buyerCheckoutButton'
        );


    const checkoutModal =
        document.getElementById(
            'buyerCheckoutModal'
        );



    /*
    |--------------------------------------------------------------------------
    | EDIT MODAL
    |--------------------------------------------------------------------------
    */

    const editModal =
        document.getElementById(
            'buyerEditCartModal'
        );


    const editImage =
        document.getElementById(
            'buyerEditCartImage'
        );


    const editVariantImages =
        document.getElementById(
            'buyerEditCartVariantImages'
        );


    const editName =
        document.getElementById(
            'buyerEditCartName'
        );


    const editShop =
        document.getElementById(
            'buyerEditCartShop'
        );


    const editDiscountBadge =
        document.getElementById(
            'buyerEditCartDiscountBadge'
        );


    const editPrice =
        document.getElementById(
            'buyerEditCartPrice'
        );


    const editOldPrice =
        document.getElementById(
            'buyerEditCartOldPrice'
        );


    const editVariations =
        document.getElementById(
            'buyerEditCartVariations'
        );


    const editSizeSection =
        document.getElementById(
            'buyerEditCartSizeSection'
        );


    const editSizes =
        document.getElementById(
            'buyerEditCartSizes'
        );


    const editSelectedVariation =
        document.getElementById(
            'buyerEditCartSelectedVariation'
        );


    const editSelectedSize =
        document.getElementById(
            'buyerEditCartSelectedSize'
        );


    const editQty =
        document.getElementById(
            'buyerEditCartQty'
        );


    const editQtyMinus =
        document.getElementById(
            'buyerEditCartQtyMinus'
        );


    const editQtyPlus =
        document.getElementById(
            'buyerEditCartQtyPlus'
        );


    const editStock =
        document.getElementById(
            'buyerEditCartStock'
        );


    const editSubtotal =
        document.getElementById(
            'buyerEditCartSubtotal'
        );


    const editValidation =
        document.getElementById(
            'buyerEditCartValidation'
        );


    const closeEditModalButton =
        document.getElementById(
            'buyerCloseEditCartModal'
        );


    const cancelEditButton =
        document.getElementById(
            'buyerCancelEditCart'
        );


    const saveEditButton =
        document.getElementById(
            'buyerSaveEditCart'
        );



    /*
    |--------------------------------------------------------------------------
    | STATE
    |--------------------------------------------------------------------------
    */

    let editingIndex =
        null;


    let editingItem =
        null;


    let editVariation =
        '';


    let editSize =
        '';


    let toastTimer =
        null;



    /*
    |--------------------------------------------------------------------------
    | PRODUCT CATALOG
    |--------------------------------------------------------------------------
    |
    | The cart only stores the selected configuration.
    | For editing, the static product catalog below provides the
    | available variations and sizes for the current prototype.
    |
    */

    const productCatalog = {

        1: {

            variations: [
                'Black',
                'White',
                'Beige'
            ],

            sizes: [],

            variant_images: {},

        },


        2: {

            variations: [
                'Natural',
                'Black',
                'Olive'
            ],

            sizes: [],

            variant_images: {},

        },


        3: {

            variations: [
                'Original',
                'Sensitive'
            ],

            sizes: [],

            variant_images: {},

        },


        4: {

            variations: [
                'Small',
                'Medium',
                'Large'
            ],

            sizes: [],

            variant_images: {},

        },


        5: {

            variations: [
                'Classic',
                'Spicy'
            ],

            sizes: [],

            variant_images: {},

        },


        6: {

            variations: [
                '500ml',
                '750ml',
                '1L'
            ],

            sizes: [],

            variant_images: {},

        },


        7: {

            variations: [
                'Sand',
                'Charcoal'
            ],

            sizes: [],

            variant_images: {},

        },


        8: {

            variations: [
                'Gold',
                'Silver'
            ],

            sizes: [],

            variant_images: {},

        },


        9: {

            variations: [
                'Black',
                'Blue',
                'Brown'
            ],

            sizes: [
                'M',
                'L',
                'XL'
            ],

            variant_images: {

                'Black':
                    'images/huilishi/plaid polo/main (black).png',

                'Blue':
                    'images/huilishi/plaid polo/blue.png',

                'Brown':
                    'images/huilishi/plaid polo/brown.png',

            },

        },


        10: {

            variations: [
                'Brown',
                'Pink',
                'Green'
            ],

            sizes: [
                'M',
                'L',
                'XL'
            ],

            variant_images: {

                'Brown':
                    'images/huilishi/retro polo/main-brown.png',

                'Pink':
                    'images/huilishi/retro polo/pink.png',

                'Green':
                    'images/huilishi/retro polo/green.png',

            },

        },

    };



    /*
    |--------------------------------------------------------------------------
    | HELPERS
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


        window.dispatchEvent(
            new Event(
                'sariBuyerCartUpdated'
            )
        );


        renderCart();

    }


    function formatMoney(
        value
    ) {

        return Number(
            value || 0
        ).toLocaleString(
            'en-PH',
            {
                minimumFractionDigits:
                    2,

                maximumFractionDigits:
                    2,

            }
        );

    }


    function escapeHtml(
        value
    ) {

        return String(
            value ??
            ''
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


    function getDiscountPercent(
        item
    ) {

        const explicit =
            Number(
                item.discount_percent ||
                0
            );


        if (
            explicit >
            0
        ) {

            return explicit;

        }


        const original =
            Number(
                item.original_price ??
                item.price ??
                0
            );


        const price =
            Number(
                item.price ||
                0
            );


        if (
            original >
            price
        ) {

            return Math.round(
                (
                    (
                        original -
                        price
                    )
                    /
                    original
                )
                *
                100
            );

        }


        return 0;

    }


    function getProductMeta(
        item
    ) {

        const id =
            String(
                item.product_id
            );


        return (
            productCatalog[
                id
            ]
            ||
            {
                variations:
                    item.variation
                        ? [item.variation]
                        : ['Standard'],

                sizes:
                    item.size
                        ? [item.size]
                        : [],

                variant_images:
                    {}
            }
        );

    }



    /*
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    */

    function summary() {

        const cart =
            getCart();


        const selected =
            cart.filter(
                function (
                    item
                ) {

                    return item.selected !== false;

                }
            );


        let original =
            0;


        let subtotal =
            0;


        selected.forEach(
            function (
                item
            ) {

                const quantity =
                    Number(
                        item.quantity ||
                        0
                    );


                original +=
                    Number(
                        item.original_price ??
                        item.price ??
                        0
                    )
                    *
                    quantity;


                subtotal +=
                    Number(
                        item.price ||
                        0
                    )
                    *
                    quantity;

            }
        );


        const discount =
            Math.max(
                0,
                original -
                subtotal
            );


        return {

            cart,

            selected,

            original,

            subtotal,

            discount,

        };

    }



    /*
    |--------------------------------------------------------------------------
    | HEADER BADGE
    |--------------------------------------------------------------------------
    */

    function updateHeaderBadge() {

        const total =
            getCart().reduce(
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


        [
            document.getElementById(
                'buyerCartCount'
            ),

            document.getElementById(
                'buyerSidebarCartCount'
            ),

        ]
        .forEach(
            function (
                badge
            ) {

                if (
                    !badge
                ) {

                    return;

                }


                badge.textContent =
                    total >
                    99
                        ? '99+'
                        : String(
                            total
                        );


                badge.classList.toggle(
                    'hidden',
                    total ===
                    0
                );


                badge.classList.toggle(
                    'grid',
                    total >
                    0
                );

            }
        );

    }



    /*
    |--------------------------------------------------------------------------
    | RENDER CART
    |--------------------------------------------------------------------------
    */

    function renderCart() {

        const data =
            summary();


        if (
            data.cart.length ===
            0
        ) {

            emptyCart.classList.remove(
                'hidden'
            );


            cartLayout.classList.remove(
                'grid'
            );


            cartLayout.classList.add(
                'hidden'
            );


            checkoutButton.disabled =
                true;


            cartItems.innerHTML =
                '';


            updateHeaderBadge();


            return;

        }


        emptyCart.classList.add(
            'hidden'
        );


        cartLayout.classList.remove(
            'hidden'
        );


        cartLayout.classList.add(
            'grid'
        );


        originalLabel.textContent =
            `₱${formatMoney(
                data.original
            )}`;


        discountLabel.textContent =
            `-₱${formatMoney(
                data.discount
            )}`;


        subtotalLabel.textContent =
            `₱${formatMoney(
                data.subtotal
            )}`;


        totalLabel.textContent =
            `₱${formatMoney(
                data.subtotal
            )}`;


        const selectedQuantity =
            data.selected.reduce(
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


        selectedCount.textContent =
            selectedQuantity;


        selectedItemsLabel.textContent =
            selectedQuantity;


        checkoutButton.disabled =
            data.selected.length ===
            0;


        selectAll.checked =
            data.cart.length >
            0
            &&
            data.cart.every(
                function (
                    item
                ) {

                    return (
                        item.selected !==
                        false
                    );

                }
            );


        selectAll.indeterminate =
            data.cart.some(
                function (
                    item
                ) {

                    return (
                        item.selected ===
                        false
                    );

                }
            )
            &&
            data.cart.some(
                function (
                    item
                ) {

                    return (
                        item.selected !==
                        false
                    );

                }
            );


        cartItems.innerHTML =
            '';


        data.cart.forEach(
            function (
                item,
                index
            ) {

                const quantity =
                    Number(
                        item.quantity ||
                        1
                    );


                const price =
                    Number(
                        item.price ||
                        0
                    );


                const originalPrice =
                    Number(
                        item.original_price ??
                        price
                    );


                const lineTotal =
                    price *
                    quantity;


                const lineOriginal =
                    originalPrice *
                    quantity;


                const lineDiscount =
                    Math.max(
                        0,
                        lineOriginal -
                        lineTotal
                    );


                const discountPercent =
                    getDiscountPercent(
                        item
                    );


                const hasSize =
                    Boolean(
                        item.size
                    );


                const row =
                    document.createElement(
                        'div'
                    );


                row.className =
                    'p-5 transition hover:bg-[#fcfaf7] sm:p-6';


                row.innerHTML =
                    `
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                            {{-- SELECT + IMAGE --}}

                            <div class="flex items-start gap-3">

                                <input
                                    type="checkbox"
                                    data-item-select="${index}"
                                    ${item.selected !== false ? 'checked' : ''}
                                    class="mt-1 h-4 w-4 accent-[#c99128]"
                                >


                                <button
                                    type="button"
                                    data-edit-item="${index}"
                                    class="
                                        h-24
                                        w-24
                                        shrink-0
                                        overflow-hidden
                                        rounded-[16px]
                                        border
                                        border-[#ece6dd]
                                        bg-[#f5f1e8]
                                    "
                                >

                                    <img
                                        src="/${escapeHtml(
                                            item.image || ''
                                        )}"
                                        alt="${escapeHtml(
                                            item.name || ''
                                        )}"
                                        class="h-full w-full object-contain"
                                    >

                                </button>

                            </div>



                            {{-- PRODUCT CONTENT --}}

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">

                                    <div class="min-w-0">

                                        <p class="truncate text-[11px] font-bold text-[#312b25]">
                                            ${escapeHtml(
                                                item.name ||
                                                ''
                                            )}
                                        </p>


                                        <div class="mt-1 flex flex-wrap items-center gap-2">

                                            <span class="text-[8px] text-[#978e83]">
                                                Variation:
                                                ${escapeHtml(
                                                    item.variation ||
                                                    'Standard'
                                                )}
                                            </span>


                                            ${
                                                hasSize
                                                    ? `
                                                        <span class="h-1 w-1 rounded-full bg-[#d1c6b8]"></span>

                                                        <span class="text-[8px] text-[#978e83]">
                                                            Size:
                                                            ${escapeHtml(
                                                                item.size
                                                            )}
                                                        </span>
                                                    `
                                                    : ''
                                            }

                                        </div>


                                        ${
                                            item.shop_name
                                                ? `
                                                    <p class="mt-1 text-[7px] font-medium text-[#a8731f]">
                                                        ${escapeHtml(
                                                            item.shop_name
                                                        )}
                                                    </p>
                                                `
                                                : ''
                                        }

                                    </div>


                                    <p class="shrink-0 text-[14px] font-bold text-[#a8731f]">
                                        ₱${formatMoney(
                                            lineTotal
                                        )}
                                    </p>

                                </div>



                                {{-- BADGES --}}

                                <div class="mt-3 flex flex-wrap gap-1.5">

                                    ${
                                        discountPercent >
                                        0
                                            ? `
                                                <span class="rounded-md bg-[#f3f8f5] px-2 py-1 text-[7px] font-semibold text-[#56816a]">
                                                    ${discountPercent}% OFF
                                                </span>
                                            `
                                            : ''
                                    }


                                    ${
                                        lineDiscount >
                                        0
                                            ? `
                                                <span class="rounded-md border border-[#e7ddd0] bg-white px-2 py-1 text-[7px] font-semibold text-[#8b7d69]">
                                                    Save ₱${formatMoney(
                                                        lineDiscount
                                                    )}
                                                </span>
                                            `
                                            : ''
                                    }

                                </div>



                                {{-- ACTIONS --}}

                                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                    <div class="flex items-center gap-2">

                                        <button
                                            type="button"
                                            data-minus="${index}"
                                            class="grid h-9 w-9 place-items-center rounded-xl border border-[#e3dbd0] bg-white text-[#62594e] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                                        >
                                            −
                                        </button>


                                        <input
                                            type="number"
                                            min="1"
                                            value="${quantity}"
                                            data-quantity="${index}"
                                            class="h-9 w-14 rounded-xl border border-[#e3dbd0] text-center text-[9px] font-semibold outline-none focus:border-[#c99128]"
                                        >


                                        <button
                                            type="button"
                                            data-plus="${index}"
                                            class="grid h-9 w-9 place-items-center rounded-xl border border-[#e3dbd0] bg-white text-[#62594e] transition hover:bg-[#fcf8f1] hover:text-[#a8731f]"
                                        >
                                            +
                                        </button>

                                    </div>


                                    <div class="flex items-center gap-4 sm:justify-end">

                                        <button
                                            type="button"
                                            data-edit-item="${index}"
                                            class="
                                                inline-flex
                                                h-9
                                                items-center
                                                justify-center
                                                rounded-xl
                                                border
                                                border-[#dfd5c7]
                                                bg-white
                                                px-4
                                                text-[8px]
                                                font-semibold
                                                text-[#62594e]
                                                transition
                                                hover:bg-[#fcf8f1]
                                                hover:text-[#a8731f]
                                            "
                                        >
                                            Edit
                                        </button>


                                        <button
                                            type="button"
                                            data-remove="${index}"
                                            class="text-[9px] font-semibold text-[#a56b5f] transition hover:text-[#8e4538]"
                                        >
                                            Remove
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>
                    `;


                cartItems.appendChild(
                    row
                );

            }
        );



        /*
        |--------------------------------------------------------------------------
        | SELECT
        |--------------------------------------------------------------------------
        */

        cartItems
            .querySelectorAll(
                '[data-item-select]'
            )
            .forEach(
                function (
                    checkbox
                ) {

                    checkbox.addEventListener(
                        'change',
                        function () {

                            const cart =
                                getCart();


                            const index =
                                Number(
                                    checkbox.dataset.itemSelect
                                );


                            if (
                                cart[index]
                            ) {

                                cart[index].selected =
                                    checkbox.checked;


                                saveCart(
                                    cart
                                );

                            }

                        }
                    );

                }
            );



        /*
        |--------------------------------------------------------------------------
        | EDIT
        |--------------------------------------------------------------------------
        */

        cartItems
            .querySelectorAll(
                '[data-edit-item]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            openEditCartModal(
                                Number(
                                    button.dataset.editItem
                                )
                            );

                        }
                    );

                }
            );



        /*
        |--------------------------------------------------------------------------
        | MINUS
        |--------------------------------------------------------------------------
        */

        cartItems
            .querySelectorAll(
                '[data-minus]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            const cart =
                                getCart();


                            const index =
                                Number(
                                    button.dataset.minus
                                );


                            if (
                                !cart[index]
                            ) {

                                return;

                            }


                            cart[index].quantity =
                                Math.max(
                                    1,
                                    Number(
                                        cart[index].quantity ||
                                        1
                                    ) -
                                    1
                                );


                            saveCart(
                                cart
                            );

                        }
                    );

                }
            );



        /*
        |--------------------------------------------------------------------------
        | PLUS
        |--------------------------------------------------------------------------
        */

        cartItems
            .querySelectorAll(
                '[data-plus]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            const cart =
                                getCart();


                            const index =
                                Number(
                                    button.dataset.plus
                                );


                            if (
                                !cart[index]
                            ) {

                                return;

                            }


                            cart[index].quantity +=
                                1;


                            saveCart(
                                cart
                            );

                        }
                    );

                }
            );



        /*
        |--------------------------------------------------------------------------
        | QUANTITY INPUT
        |--------------------------------------------------------------------------
        */

        cartItems
            .querySelectorAll(
                '[data-quantity]'
            )
            .forEach(
                function (
                    input
                ) {

                    input.addEventListener(
                        'change',
                        function () {

                            const cart =
                                getCart();


                            const index =
                                Number(
                                    input.dataset.quantity
                                );


                            if (
                                !cart[index]
                            ) {

                                return;

                            }


                            cart[index].quantity =
                                Math.max(
                                    1,
                                    Number(
                                        input.value ||
                                        1
                                    )
                                );


                            saveCart(
                                cart
                            );

                        }
                    );

                }
            );



        /*
        |--------------------------------------------------------------------------
        | REMOVE
        |--------------------------------------------------------------------------
        */

        cartItems
            .querySelectorAll(
                '[data-remove]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            const cart =
                                getCart();


                            cart.splice(
                                Number(
                                    button.dataset.remove
                                ),
                                1
                            );


                            saveCart(
                                cart
                            );


                            showToast(
                                'Item removed from your cart.',
                                'Cart Updated'
                            );

                        }
                    );

                }
            );


        updateHeaderBadge();

    }



    /*
    |--------------------------------------------------------------------------
    | EDIT MODAL — OPEN
    |--------------------------------------------------------------------------
    */

    function openEditCartModal(
        index
    ) {

        const cart =
            getCart();


        if (
            !cart[index]
        ) {

            return;

        }


        editingIndex =
            index;


        editingItem =
            {
                ...cart[index]
            };


        const meta =
            getProductMeta(
                editingItem
            );


        editVariation =
            editingItem.variation ||
            meta.variations[0] ||
            '';


        editSize =
            editingItem.size ||
            meta.sizes[0] ||
            '';


        editQty.value =
            Math.max(
                1,
                Number(
                    editingItem.quantity ||
                    1
                )
            );


        editQty.max =
            Math.max(
                1,
                Number(
                    editingItem.stock ||
                    999
                )
            );


        editName.textContent =
            editingItem.name ||
            'Product';


        /*
        | Shop
        */

        if (
            editingItem.shop_name
        ) {

            editShop.textContent =
                editingItem.shop_name;


            editShop.classList.remove(
                'hidden'
            );

        } else {

            editShop.classList.add(
                'hidden'
            );

        }


        /*
        | Price
        */

        const price =
            Number(
                editingItem.price ||
                0
            );


        const oldPrice =
            Number(
                editingItem.original_price ??
                0
            );


        editPrice.textContent =
            `₱${formatMoney(
                price
            )}`;


        if (
            oldPrice >
            price
        ) {

            editOldPrice.textContent =
                `₱${formatMoney(
                    oldPrice
                )}`;


            editOldPrice.classList.remove(
                'hidden'
            );

        } else {

            editOldPrice.classList.add(
                'hidden'
            );

        }


        /*
        | Discount
        */

        const discount =
            getDiscountPercent(
                editingItem
            );


        if (
            discount >
            0
        ) {

            editDiscountBadge.textContent =
                `${discount}% OFF`;


            editDiscountBadge.classList.remove(
                'hidden'
            );

        } else {

            editDiscountBadge.classList.add(
                'hidden'
            );

        }


        /*
        | Stock
        */

        const stock =
            Number(
                editingItem.stock ||
                999
            );


        editStock.textContent =
            `${stock} available`;


        editQty.max =
            Math.max(
                1,
                stock
            );


        /*
        | Render variation / size
        */

        renderEditVariations(
            meta
        );


        renderEditSizes(
            meta
        );


        /*
        | Image
        */

        updateEditImage();


        updateEditSubtotal();


        editValidation.textContent =
            '';


        editValidation.classList.add(
            'hidden'
        );


        /*
        | Open
        */

        editModal.classList.remove(
            'hidden'
        );


        editModal.classList.add(
            'flex'
        );


        document.body.classList.add(
            'overflow-hidden'
        );

    }



    /*
    |--------------------------------------------------------------------------
    | EDIT VARIATIONS
    |--------------------------------------------------------------------------
    */

    function renderEditVariations(
        meta
    ) {

        editVariations.innerHTML =
            '';


        editVariantImages.innerHTML =
            '';


        const variations =
            meta.variations ||
            [];


        const variantImages =
            meta.variant_images ||
            {};


        if (
            variations.length ===
            0
        ) {

            editSelectedVariation.textContent =
                'Standard';


            editVariation =
                'Standard';


            return;

        }


        if (
            !variations.includes(
                editVariation
            )
        ) {

            editVariation =
                variations[0];

        }


        variations.forEach(
            function (
                variation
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
                    `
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
                    editVariation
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

                        editVariation =
                            variation;


                        updateEditImage();


                        renderEditVariations(
                            meta
                        );


                        updateEditSubtotal();

                    }
                );


                editVariations.appendChild(
                    button
                );


                /*
                | Variant thumbnail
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
                                editVariation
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

                            editVariation =
                                variation;


                            updateEditImage();


                            renderEditVariations(
                                meta
                            );


                            updateEditSubtotal();

                        }
                    );


                    editVariantImages.appendChild(
                        imageButton
                    );

                }

            }
        );


        editSelectedVariation.textContent =
            editVariation ||
            'Select a variation';

    }



    /*
    |--------------------------------------------------------------------------
    | EDIT SIZES
    |--------------------------------------------------------------------------
    */

    function renderEditSizes(
        meta
    ) {

        const sizes =
            meta.sizes ||
            [];


        editSizes.innerHTML =
            '';


        if (
            sizes.length ===
            0
        ) {

            editSizeSection.classList.add(
                'hidden'
            );


            editSize =
                '';


            return;

        }


        editSizeSection.classList.remove(
            'hidden'
        );


        if (
            !sizes.includes(
                editSize
            )
        ) {

            editSize =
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


                button.textContent =
                    size;


                button.className =
                    `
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
                    editSize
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

                        editSize =
                            size;


                        renderEditSizes(
                            meta
                        );

                    }
                );


                editSizes.appendChild(
                    button
                );

            }
        );


        editSelectedSize.textContent =
            editSize ||
            'Select a size';

    }



    /*
    |--------------------------------------------------------------------------
    | EDIT IMAGE
    |--------------------------------------------------------------------------
    */

    function updateEditImage() {

        const meta =
            getProductMeta(
                editingItem
            );


        const variantImage =
            (
                meta.variant_images ||
                {}
            )[editVariation];


        const image =
            variantImage ||
            editingItem.image ||
            '';


        editImage.src =
            image
                ? `/${image}`
                : '';


        editImage.alt =
            `${editingItem.name || 'Product'} ${editVariation || ''}`;

    }



    /*
    |--------------------------------------------------------------------------
    | EDIT SUBTOTAL
    |--------------------------------------------------------------------------
    */

    function updateEditSubtotal() {

        if (
            !editingItem
        ) {

            return;

        }


        const quantity =
            Math.max(
                1,
                Number(
                    editQty.value ||
                    1
                )
            );


        const subtotal =
            Number(
                editingItem.price ||
                0
            )
            *
            quantity;


        editSubtotal.textContent =
            `₱${formatMoney(
                subtotal
            )}`;

    }



    /*
    |--------------------------------------------------------------------------
    | EDIT QUANTITY
    |--------------------------------------------------------------------------
    */

    editQtyMinus?.addEventListener(
        'click',
        function () {

            editQty.value =
                Math.max(
                    1,
                    Number(
                        editQty.value ||
                        1
                    ) -
                    1
                );


            updateEditSubtotal();

        }
    );


    editQtyPlus?.addEventListener(
        'click',
        function () {

            const max =
                Number(
                    editingItem?.stock ||
                    999
                );


            editQty.value =
                Math.min(
                    max,
                    Number(
                        editQty.value ||
                        1
                    ) +
                    1
                );


            updateEditSubtotal();

        }
    );


    editQty?.addEventListener(
        'input',
        function () {

            const max =
                Number(
                    editingItem?.stock ||
                    999
                );


            let value =
                Number(
                    editQty.value ||
                    1
                );


            value =
                Math.max(
                    1,
                    Math.min(
                        max,
                        value
                    )
                );


            editQty.value =
                value;


            updateEditSubtotal();

        }
    );



    /*
    |--------------------------------------------------------------------------
    | SAVE EDIT
    |--------------------------------------------------------------------------
    */

    saveEditButton?.addEventListener(
        'click',
        function () {

            if (
                editingIndex ===
                null
                ||
                !editingItem
            ) {

                return;

            }


            const meta =
                getProductMeta(
                    editingItem
                );


            const variations =
                meta.variations ||
                [];


            const sizes =
                meta.sizes ||
                [];


            /*
            | Validation
            */

            if (
                variations.length >
                0
                &&
                !editVariation
            ) {

                editValidation.textContent =
                    'Please select a variation.';


                editValidation.classList.remove(
                    'hidden'
                );


                return;

            }


            if (
                sizes.length >
                0
                &&
                !editSize
            ) {

                editValidation.textContent =
                    'Please select a size.';


                editValidation.classList.remove(
                    'hidden'
                );


                return;

            }


            const quantity =
                Math.max(
                    1,
                    Math.min(
                        Number(
                            editingItem.stock ||
                            999
                        ),
                        Number(
                            editQty.value ||
                            1
                        )
                    )
                );


            const cart =
                getCart();


            if (
                !cart[
                    editingIndex
                ]
            ) {

                return;

            }


            /*
            | Look for another existing cart item with the same
            | product + variation + size.
            */

            const duplicateIndex =
                cart.findIndex(
                    function (
                        item,
                        index
                    ) {

                        if (
                            index ===
                            editingIndex
                        ) {

                            return false;

                        }


                        return (

                            String(
                                item.product_id
                            ) ===
                            String(
                                editingItem.product_id
                            )

                            &&

                            String(
                                item.variation ||
                                ''
                            ) ===
                            String(
                                editVariation ||
                                ''
                            )

                            &&

                            String(
                                item.size ||
                                ''
                            ) ===
                            String(
                                editSize ||
                                ''
                            )

                        );

                    }
                );


            /*
            | If another identical configuration exists,
            | merge into that line instead of creating a duplicate.
            */

            if (
                duplicateIndex >=
                0
            ) {

                cart[
                    duplicateIndex
                ].quantity =
                    Number(
                        cart[
                            duplicateIndex
                        ].quantity ||
                        0
                    )
                    +
                    quantity;


                cart[
                    duplicateIndex
                ].selected =
                    cart[
                        editingIndex
                    ].selected !==
                    false;


                cart.splice(
                    editingIndex,
                    1
                );

            } else {

                const current =
                    cart[
                        editingIndex
                    ];


                current.variation =
                    editVariation ||
                    'Standard';


                current.size =
                    editSize ||
                    '';


                current.quantity =
                    quantity;


                const variantImage =
                    (
                        meta.variant_images ||
                        {}
                    )[
                        editVariation
                    ];


                if (
                    variantImage
                ) {

                    current.image =
                        variantImage;

                }

            }


            /*
            | Save
            */

            saveCart(
                cart
            );


            closeEditCartModal();


            showToast(
                'Your cart item was updated successfully.',
                'Cart Updated'
            );

        }
    );



    /*
    |--------------------------------------------------------------------------
    | CLOSE EDIT MODAL
    |--------------------------------------------------------------------------
    */

    function closeEditCartModal() {

        editModal.classList.remove(
            'flex'
        );


        editModal.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );


        editingIndex =
            null;


        editingItem =
            null;


        editVariation =
            '';


        editSize =
            '';

    }


    closeEditModalButton?.addEventListener(
        'click',
        closeEditCartModal
    );


    cancelEditButton?.addEventListener(
        'click',
        closeEditCartModal
    );


    editModal?.addEventListener(
        'click',
        function (
            event
        ) {

            if (
                event.target ===
                editModal
            ) {

                closeEditCartModal();

            }

        }
    );



    /*
    |--------------------------------------------------------------------------
    | SELECT ALL
    |--------------------------------------------------------------------------
    */

    selectAll.addEventListener(
        'change',
        function () {

            const cart =
                getCart();


            cart.forEach(
                function (
                    item
                ) {

                    item.selected =
                        selectAll.checked;

                }
            );


            saveCart(
                cart
            );

        }
    );



    /*
    |--------------------------------------------------------------------------
    | CLEAR
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerClearCart'
        )
        ?.addEventListener(
            'click',
            function () {

                const cart =
                    getCart();


                if (
                    cart.length ===
                    0
                ) {

                    return;

                }


                if (
                    !window.confirm(
                        'Are you sure you want to clear your entire cart?'
                    )
                ) {

                    return;

                }


                localStorage.removeItem(
                    'sariBuyerCart'
                );


                renderCart();


                showToast(
                    'All items were removed from your cart.',
                    'Cart Cleared'
                );

            }
        );



    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    checkoutButton.addEventListener(
        'click',
        function () {

            const data =
                summary();


            if (
                data.selected.length ===
                0
            ) {

                return;

            }


            document.getElementById(
                'buyerCheckoutSelectedCount'
            ).textContent =
                data.selected.reduce(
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


            document.getElementById(
                'buyerCheckoutTotal'
            ).textContent =
                `₱${formatMoney(
                    data.subtotal
                )}`;


            checkoutModal.classList.remove(
                'hidden'
            );


            checkoutModal.classList.add(
                'flex'
            );


            document.body.classList.add(
                'overflow-hidden'
            );

        }
    );



    /*
    |--------------------------------------------------------------------------
    | CLOSE CHECKOUT
    |--------------------------------------------------------------------------
    */

    function closeCheckoutModal() {

        checkoutModal.classList.remove(
            'flex'
        );


        checkoutModal.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    document
        .getElementById(
            'buyerCancelCheckout'
        )
        ?.addEventListener(
            'click',
            closeCheckoutModal
        );


    checkoutModal?.addEventListener(
        'click',
        function (
            event
        ) {

            if (
                event.target ===
                checkoutModal
            ) {

                closeCheckoutModal();

            }

        }
    );



    /*
    |--------------------------------------------------------------------------
    | GO TO CHECKOUT
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerConfirmCheckout'
        )
        ?.addEventListener(
            'click',
            function () {

                const data =
                    summary();


                if (
                    data.selected.length ===
                    0
                ) {

                    closeCheckoutModal();


                    return;

                }


                localStorage.setItem(
                    'sariBuyerCheckoutItems',
                    JSON.stringify(
                        data.selected
                    )
                );


                closeCheckoutModal();


                window.location.href =
                    "{{ route('buyer.checkout') }}";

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
                'buyerCartToast'
            );


        const toastTitle =
            document.getElementById(
                'buyerCartToastTitle'
            );


        const toastText =
            document.getElementById(
                'buyerCartToastText'
            );


        toastTitle.textContent =
            title ||
            'Cart Updated';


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

                renderCart();

            }

        }
    );


    window.addEventListener(
        'sariBuyerCartUpdated',
        renderCart
    );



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

                closeEditCartModal();

                closeCheckoutModal();

            }

        }
    );



    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    renderCart();

});
</script>

@endsection