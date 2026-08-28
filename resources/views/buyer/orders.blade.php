@extends('layouts.buyer')

@section('title', 'My Orders — SARI')

@section('page-title', 'My Orders')

@section('content')

@include('components.buyer.header')

<main class="mx-auto w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}
    <section class="rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <div class="inline-flex items-center gap-2 rounded-full border border-[#eadfc9] bg-[#fbf5e9] px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#a8731f]">
                    Buyer
                </div>

                <h1 class="mt-3 text-[24px] font-bold tracking-[-0.035em] text-[#28221b] sm:text-[28px]">
                    My Orders
                </h1>

                <p class="mt-2 max-w-[700px] text-[10px] leading-5 text-[#91887d] sm:text-[11px]">
                    Track your purchases, review order details, and see the current
                    status of each order.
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
         ORDER STATUS SUMMARY
    ========================================================== --}}
    <section class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">

        <button
            type="button"
            data-status-filter=""
            class="order-status-card rounded-[18px] border border-[#c99128] bg-[#fbf5e9] p-4 text-left"
        >
            <p class="text-[8px] text-[#8f8475]">
                All Orders
            </p>

            <p
                id="countAll"
                class="mt-2 text-[21px] font-bold text-[#a8731f]"
            >
                0
            </p>
        </button>


        <button
            type="button"
            data-status-filter="To Ship"
            class="order-status-card rounded-[18px] border border-[#e8e0d4] bg-white p-4 text-left transition hover:border-[#d4c29f]"
        >
            <p class="text-[8px] text-[#8f8475]">
                To Ship
            </p>

            <p
                id="countToShip"
                class="mt-2 text-[21px] font-bold text-[#4d463e]"
            >
                0
            </p>
        </button>


        <button
            type="button"
            data-status-filter="In Transit"
            class="order-status-card rounded-[18px] border border-[#e8e0d4] bg-white p-4 text-left transition hover:border-[#d4c29f]"
        >
            <p class="text-[8px] text-[#8f8475]">
                In Transit
            </p>

            <p
                id="countInTransit"
                class="mt-2 text-[21px] font-bold text-[#647f97]"
            >
                0
            </p>
        </button>


        <button
            type="button"
            data-status-filter="Out for Delivery"
            class="order-status-card rounded-[18px] border border-[#e8e0d4] bg-white p-4 text-left transition hover:border-[#d4c29f]"
        >
            <p class="text-[8px] text-[#8f8475]">
                Out for Delivery
            </p>

            <p
                id="countOutForDelivery"
                class="mt-2 text-[21px] font-bold text-[#7b6a53]"
            >
                0
            </p>
        </button>


        <button
            type="button"
            data-status-filter="Delivered"
            class="order-status-card rounded-[18px] border border-[#e8e0d4] bg-white p-4 text-left transition hover:border-[#d4c29f]"
        >
            <p class="text-[8px] text-[#8f8475]">
                Delivered
            </p>

            <p
                id="countDelivered"
                class="mt-2 text-[21px] font-bold text-[#56816a]"
            >
                0
            </p>
        </button>


        <button
            type="button"
            data-status-filter="Cancelled"
            class="order-status-card rounded-[18px] border border-[#e8e0d4] bg-white p-4 text-left transition hover:border-[#d4c29f]"
        >
            <p class="text-[8px] text-[#8f8475]">
                Cancelled
            </p>

            <p
                id="countCancelled"
                class="mt-2 text-[21px] font-bold text-[#a56b5f]"
            >
                0
            </p>
        </button>

    </section>


    {{-- =========================================================
         ORDERS
    ========================================================== --}}
    <section class="mt-5 overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white">

        <div class="flex flex-col gap-3 border-b border-[#eee8df] p-5 sm:p-6 md:flex-row md:items-center md:justify-between">

            <div>

                <h2 class="text-[15px] font-bold text-[#28221b] sm:text-[16px]">
                    Order History
                </h2>

                <p class="mt-1 text-[9px] text-[#91887d]">
                    Your latest purchases and their current status.
                </p>

            </div>


            <div class="flex items-center gap-2">

                <select
                    id="buyerOrderSort"
                    class="h-10 rounded-xl border border-[#e6dfd5] bg-white px-3 text-[9px] text-[#625a50] outline-none focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10"
                >

                    <option value="latest">
                        Latest First
                    </option>

                    <option value="oldest">
                        Oldest First
                    </option>

                    <option value="highest">
                        Highest Total
                    </option>

                    <option value="lowest">
                        Lowest Total
                    </option>

                </select>

            </div>

        </div>


        {{-- EMPTY STATE --}}
        <div
            id="buyerOrdersEmpty"
            class="hidden px-6 py-14 text-center"
        >

            <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#fbf5e9] text-[#a8731f]">

                <svg
                    viewBox="0 0 24 24"
                    class="h-6 w-6"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M5 7h14l-1 13H6L5 7Z"></path>
                    <path d="M9 7a3 3 0 0 1 6 0"></path>
                    <path d="M8 12h8"></path>
                </svg>

            </div>


            <h3 class="mt-4 text-[12px] font-bold text-[#4f473e]">
                No orders yet
            </h3>


            <p class="mt-1 text-[9px] leading-5 text-[#958c80]">
                Once you complete a purchase, your orders will appear here.
            </p>


            <a
                href="{{ route('buyer.products') }}"
                class="mt-5 inline-flex h-10 items-center justify-center rounded-xl bg-[#c99128] px-4 text-[9px] font-semibold text-white transition hover:bg-[#b47e1e]"
            >
                Shop Now
            </a>

        </div>


        {{-- ORDER LIST --}}
        <div
            id="buyerOrderList"
            class="divide-y divide-[#eee8df]"
        ></div>

    </section>

</main>


{{-- =========================================================
     ORDER DETAILS MODAL
========================================================= --}}
<div
    id="buyerOrderModal"
    class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/30 p-4 backdrop-blur-[2px]"
>

    <div class="max-h-[90vh] w-full max-w-[720px] overflow-y-auto rounded-[24px] border border-[#e9dfcf] bg-white shadow-[0_30px_90px_rgba(38,30,18,0.20)]">

        <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-[#eee7dc] bg-white p-5 sm:p-6">

            <div>

                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                    Order Details
                </p>

                <h3
                    id="buyerOrderModalNumber"
                    class="mt-2 text-[18px] font-bold text-[#28221b]"
                >
                    Order #SARI-000000
                </h3>

                <p
                    id="buyerOrderModalDate"
                    class="mt-1 text-[8px] text-[#91887d]"
                >
                    Date
                </p>

            </div>


            <button
                id="buyerCloseOrderModal"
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


        <div class="p-5 sm:p-6">

            {{-- STATUS --}}
            <div class="rounded-[18px] border border-[#ece6dd] bg-[#fcfbf8] p-4">

                <div class="flex items-center justify-between gap-4">

                    <div>

                        <p class="text-[8px] text-[#91887d]">
                            Current Status
                        </p>

                        <p
                            id="buyerOrderModalStatus"
                            class="mt-1 text-[12px] font-bold text-[#56816a]"
                        >
                            Delivered
                        </p>

                    </div>


                    <span
                        id="buyerOrderModalStatusBadge"
                        class="rounded-full bg-[#eef6f1] px-3 py-1.5 text-[8px] font-semibold text-[#56816a]"
                    >
                        Delivered
                    </span>

                </div>

            </div>


            {{-- DELIVERY TRACKING --}}
            <div class="mt-5 rounded-[20px] border border-[#ebe4da] bg-[#fcfbf8] p-4 sm:p-5">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                    <div>

                        <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                            Delivery Tracking
                        </p>

                        <h4 class="mt-1 text-[13px] font-bold text-[#302a24]">
                            Track your package
                        </h4>

                        <p
                            id="buyerTrackingSummary"
                            class="mt-1 text-[8px] leading-4 text-[#91887d]"
                        >
                            Delivery updates are shown here without live location tracking.
                        </p>

                    </div>

                    <div class="shrink-0 rounded-xl border border-[#e8dfd2] bg-white px-3 py-2 text-right">

                        <p class="text-[7px] uppercase tracking-[0.08em] text-[#9a9083]">
                            Shipping Method
                        </p>

                        <p
                            id="buyerTrackingCarrier"
                            class="mt-1 text-[9px] font-semibold text-[#4a433a]"
                        >
                            SARI Standard Delivery
                        </p>

                    </div>

                </div>


                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                    <div class="rounded-[14px] border border-[#eee7dc] bg-white p-3">

                        <p class="text-[7px] uppercase tracking-[0.08em] text-[#9a9083]">
                            Tracking Number
                        </p>

                        <div class="mt-1 flex items-center justify-between gap-3">

                            <span
                                id="buyerTrackingNumber"
                                class="truncate text-[9px] font-semibold text-[#3f3830]"
                            >
                                —
                            </span>

                            <button
                                id="buyerCopyTrackingNumber"
                                type="button"
                                class="shrink-0 rounded-lg border border-[#e3dbd0] bg-white px-2.5 py-1.5 text-[7px] font-semibold text-[#71685e] transition hover:bg-[#fcf8f1]"
                            >
                                Copy
                            </button>

                        </div>

                    </div>


                    <div class="rounded-[14px] border border-[#eee7dc] bg-white p-3">

                        <p class="text-[7px] uppercase tracking-[0.08em] text-[#9a9083]">
                            Delivery Status
                        </p>

                        <p
                            id="buyerTrackingStatus"
                            class="mt-1 text-[9px] font-semibold text-[#56816a]"
                        >
                            —
                        </p>

                    </div>

                </div>


                <div class="mt-5 rounded-[16px] border border-[#eee7dc] bg-white p-4">

                    <div class="mb-4 flex items-center justify-between gap-3">

                        <p class="text-[9px] font-bold text-[#3f3830]">
                            Delivery Updates
                        </p>

                        <span class="text-[7px] text-[#a1988d]">
                            Latest updates first
                        </span>

                    </div>

                    <div
                        id="buyerOrderTrackingTimeline"
                        class="space-y-0"
                    ></div>

                </div>

            </div>


            {{-- ITEMS --}}
            <div class="mt-5">

                <h4 class="text-[11px] font-bold text-[#3f3830]">
                    Items
                </h4>


                <div
                    id="buyerOrderModalItems"
                    class="mt-3 divide-y divide-[#eee8df] rounded-[18px] border border-[#ece6dd]"
                ></div>

            </div>


            {{-- TOTAL --}}
            <div class="mt-5 rounded-[18px] border border-[#eadfc8] bg-[#fbf6ec] p-4">

                <div class="flex items-center justify-between">

                    <span class="text-[9px] text-[#8d8377]">
                        Order Total
                    </span>

                    <span
                        id="buyerOrderModalTotal"
                        class="text-[16px] font-bold text-[#a8731f]"
                    >
                        ₱0.00
                    </span>

                </div>

            </div>


            {{-- REPORT --}}
            <div class="mt-4">

                <button
                    id="buyerReportProblemButton"
                    type="button"
                    class="flex h-11 w-full items-center justify-center gap-2 rounded-xl border border-[#ead7d2] bg-[#fffaf9] text-[9px] font-semibold text-[#a56b5f] transition hover:bg-[#f9efed]"
                >

                    <svg
                        viewBox="0 0 24 24"
                        class="h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M12 3 3 20h18L12 3Z"></path>
                        <path d="M12 9v5"></path>
                        <path d="M12 17h.01"></path>
                    </svg>

                    Report a Problem

                </button>

            </div>

        </div>

    </div>

</div>


{{-- =========================================================
     COMPLAINT / REPORT MODAL
========================================================= --}}
<div
    id="buyerComplaintModal"
    class="fixed inset-0 z-[230] hidden items-center justify-center bg-black/35 p-4 backdrop-blur-[2px]"
>

    <div
        class="flex max-h-[92vh] w-full max-w-[620px] flex-col overflow-hidden rounded-[24px] border border-[#e9dfcf] bg-white shadow-[0_30px_90px_rgba(38,30,18,0.22)]"
    >

        {{-- HEADER --}}
        <div class="flex shrink-0 items-start justify-between gap-4 border-b border-[#eee7dc] bg-white p-5 sm:p-6">

            <div>

                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a56b5f]">
                    Customer Support
                </p>

                <h2 class="mt-1 text-[17px] font-bold text-[#28221b]">
                    Report a Problem
                </h2>

                <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                    Report an issue with the seller, product, courier,
                    or delivery service.
                </p>

            </div>


            <button
                id="closeBuyerComplaintModal"
                type="button"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-[#e8dfd0] text-[#6e6558] transition hover:bg-[#f7eedf] hover:text-[#b97805]"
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


        {{-- SCROLLABLE CONTENT --}}
        <div class="min-h-0 flex-1 overflow-y-auto p-5 sm:p-6">

            {{-- ORDER INFO --}}
            <div class="rounded-[16px] border border-[#ece6dd] bg-[#fcfbf8] p-4">

                <div class="flex items-center justify-between gap-3">

                    <div>

                        <p class="text-[8px] text-[#91887d]">
                            Order
                        </p>

                        <p
                            id="complaintOrderNumber"
                            class="mt-1 text-[10px] font-bold text-[#3d362d]"
                        >
                            SARI-00000000
                        </p>

                    </div>


                    <span
                        id="complaintOrderStatus"
                        class="rounded-full bg-[#eef6f1] px-2.5 py-1.5 text-[7px] font-semibold text-[#56816a]"
                    >
                        Delivered
                    </span>

                </div>

            </div>


            {{-- COMPLAINT TYPE --}}
            <div class="mt-5">

                <p class="text-[9px] font-semibold text-[#514a41]">
                    What would you like to report?
                </p>


                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">

                    {{-- SELLER --}}
                    <button
                        type="button"
                        data-complaint-type="seller"
                        class="complaint-type-button rounded-[16px] border border-[#e5ded4] bg-white p-4 text-left transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                    >

                        <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#fbf5e9] text-[#a8731f]">

                            <svg
                                viewBox="0 0 24 24"
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M4 7h16"></path>
                                <path d="M6 7v11h12V7"></path>
                                <path d="M9 7V4h6v3"></path>
                            </svg>

                        </div>


                        <p class="mt-3 text-[10px] font-bold text-[#403930]">
                            Seller / Product
                        </p>


                        <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                            Product quality, wrong item, missing item,
                            seller behavior, misleading listing, etc.
                        </p>

                    </button>


                    {{-- COURIER --}}
                    <button
                        type="button"
                        data-complaint-type="courier"
                        class="complaint-type-button rounded-[16px] border border-[#e5ded4] bg-white p-4 text-left transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                    >

                        <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#eef3f7] text-[#647f97]">

                            <svg
                                viewBox="0 0 24 24"
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M3 6h11v11H3z"></path>
                                <path d="M14 10h4l3 3v4h-7"></path>
                                <circle cx="7" cy="19" r="2"></circle>
                                <circle cx="17" cy="19" r="2"></circle>
                            </svg>

                        </div>


                        <p class="mt-3 text-[10px] font-bold text-[#403930]">
                            Courier / Delivery
                        </p>


                        <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                            Delivery delays, rider behavior,
                            mishandling, communication, or delivery issues.
                        </p>

                    </button>

                </div>

            </div>


            {{-- REASON --}}
            <div class="mt-5">

                <label
                    for="complaintReason"
                    class="text-[9px] font-semibold text-[#514a41]"
                >
                    Reason
                </label>


                <select
                    id="complaintReason"
                    class="mt-2 h-11 w-full rounded-xl border border-[#e6dfd5] bg-white px-3 text-[9px] text-[#625a50] outline-none focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10"
                >

                    <option value="">
                        Select a reason
                    </option>

                </select>

            </div>


            {{-- DESCRIPTION --}}
            <div class="mt-5">

                <label
                    for="complaintDescription"
                    class="text-[9px] font-semibold text-[#514a41]"
                >
                    Describe what happened
                </label>


                <textarea
                    id="complaintDescription"
                    rows="5"
                    maxlength="1000"
                    placeholder="Please provide enough detail so the admin can investigate your complaint."
                    class="mt-2 w-full resize-none rounded-xl border border-[#e6dfd5] bg-white px-4 py-3 text-[9px] leading-5 outline-none placeholder:text-[#a89f92] focus:border-[#c99a3d] focus:ring-4 focus:ring-[#c99a3d]/10"
                ></textarea>


                <p class="mt-1 text-right text-[7px] text-[#a1988d]">
                    Maximum 1000 characters
                </p>

            </div>


            {{-- ATTACHMENTS --}}
            <div class="mt-5">

                <label class="text-[9px] font-semibold text-[#514a41]">
                    Photos / Evidence
                </label>


                <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                    You may attach screenshots or photos that can
                    help support your complaint.
                </p>


                <input
                    id="complaintImages"
                    type="file"
                    accept="image/*"
                    multiple
                    class="mt-3 block w-full text-[8px] text-[#72695f] file:mr-3 file:rounded-lg file:border-0 file:bg-[#fbf5e9] file:px-3 file:py-2 file:text-[8px] file:font-semibold file:text-[#a8731f]"
                >


                <div
                    id="complaintImagePreview"
                    class="mt-3 grid grid-cols-4 gap-2"
                ></div>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="shrink-0 border-t border-[#eee4d3] bg-white p-4 sm:p-5">

            <div
                id="complaintValidationMessage"
                class="mb-3 hidden rounded-xl bg-[#f9efed] px-3 py-2 text-center text-[8px] font-semibold text-[#a56b5f]"
            ></div>


            <div class="grid grid-cols-2 gap-2">

                <button
                    id="cancelBuyerComplaint"
                    type="button"
                    class="h-11 rounded-xl border border-[#e1d6c6] bg-white text-[9px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
                >
                    Cancel
                </button>


                <button
                    id="submitBuyerComplaint"
                    type="button"
                    class="h-11 rounded-xl bg-[#a56b5f] text-[9px] font-semibold text-white transition hover:bg-[#914f44]"
                >
                    Submit Complaint
                </button>

            </div>

        </div>

    </div>

</div>


{{-- =========================================================
     RATE ORDER MODAL
========================================================= --}}
<div
    id="buyerRateOrderModal"
    class="fixed inset-0 z-[200] hidden items-center justify-center bg-black/35 p-4 backdrop-blur-[2px]"
>

    <div class="flex max-h-[92vh] w-full max-w-[760px] flex-col overflow-hidden rounded-[24px] border border-[#e9dfcf] bg-white shadow-[0_30px_90px_rgba(38,30,18,0.22)]">

        {{-- HEADER --}}
        <div class="flex shrink-0 items-center justify-between border-b border-[#eee7dc] bg-white px-5 py-4 sm:px-6">

            <div>

                <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                    Order Review
                </p>

                <h2 class="mt-1 text-[17px] font-bold text-[#28221b]">
                    Rate Your Order
                </h2>

                <p class="mt-1 text-[8px] text-[#91887d]">
                    Share your experience with the product and delivery rider.
                </p>

            </div>


            <button
                id="closeRateOrderModal"
                type="button"
                class="grid h-10 w-10 place-items-center rounded-xl border border-[#e8dfd0] text-[#6e6558] transition hover:bg-[#f7eedf] hover:text-[#b97805]"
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


        {{-- CONTENT --}}
        <div class="min-h-0 flex-1 overflow-y-auto p-5 sm:p-6">

            {{-- PRODUCT REVIEWS --}}
            <section>

                <div class="flex items-center justify-between gap-3">

                    <div>

                        <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                            Product Review
                        </p>

                        <h3 class="mt-1 text-[15px] font-bold text-[#302a24]">
                            Rate each item you received
                        </h3>

                    </div>


                    <span
                        id="ratingProductProgress"
                        class="rounded-full bg-[#fbf5e9] px-2.5 py-1 text-[7px] font-semibold text-[#a8731f]"
                    >
                        0 / 0 reviewed
                    </span>

                </div>


                <div
                    id="orderRatingProducts"
                    class="mt-4 space-y-4"
                ></div>

            </section>


            {{-- RIDER REVIEW --}}
            <section class="mt-7">

                <div class="border-t border-[#eee8df] pt-6">

                    <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#56816a]">
                        Delivery Review
                    </p>

                    <h3 class="mt-1 text-[15px] font-bold text-[#302a24]">
                        Rate the delivery rider
                    </h3>

                    <p class="mt-1 text-[8px] leading-4 text-[#91887d]">
                        Tell us about the rider's speed, professionalism, and communication.
                    </p>

                </div>


                <div
                    id="riderRatingSection"
                    class="mt-4 rounded-[18px] border border-[#ebe4da] bg-[#fcfbf8] p-4 sm:p-5"
                >

                    <div class="flex items-center gap-3">

                        <div class="grid h-12 w-12 place-items-center rounded-full bg-[#d9930a] text-[9px] font-bold text-white">
                            DR
                        </div>


                        <div>

                            <p
                                id="ratingRiderName"
                                class="text-[10px] font-bold text-[#3d362d]"
                            >
                                Delivery Rider
                            </p>

                            <p class="mt-1 text-[8px] text-[#958c80]">
                                Your rating helps improve delivery service.
                            </p>

                        </div>

                    </div>


                    <div class="mt-5">

                        <p class="text-center text-[9px] font-semibold text-[#514a41]">
                            Overall Rider Rating
                        </p>


                        <div
                            id="riderStarGroup"
                            class="mt-3 flex justify-center gap-1"
                        >

                            @for ($i = 1; $i <= 5; $i++)

                                <button
                                    type="button"
                                    data-rider-star="{{ $i }}"
                                    class="text-[31px] leading-none text-[#ddd4c6] transition hover:scale-105"
                                >
                                    ★
                                </button>

                            @endfor

                        </div>


                        <p
                            id="riderRatingLabel"
                            class="mt-2 text-center text-[8px] font-semibold text-[#a8731f]"
                        >
                            Tap a star
                        </p>

                    </div>


                    <div class="mt-5">

                        <p class="text-[9px] font-semibold text-[#514a41]">
                            Delivery Experience
                        </p>


                        <div class="mt-3 flex flex-wrap gap-2">

                            @foreach ([
                                'Fast Delivery',
                                'Polite',
                                'Professional',
                                'Careful Handling',
                                'Good Communication',
                                'Easy to Coordinate'
                            ] as $tag)

                                <button
                                    type="button"
                                    data-rider-review-tag="{{ $tag }}"
                                    class="rounded-full border border-[#e5ded4] bg-white px-3 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                                >
                                    {{ $tag }}
                                </button>

                            @endforeach

                        </div>

                    </div>

                </div>

            </section>

        </div>


        {{-- FOOTER --}}
        <div class="shrink-0 border-t border-[#eee4d3] bg-white p-4 sm:p-5">

            <div
                id="ratingValidationMessage"
                class="mb-3 hidden rounded-xl bg-[#fbf5e9] px-3 py-2 text-center text-[8px] font-semibold text-[#8b7042]"
            ></div>


            <button
                id="submitOrderRating"
                type="button"
                disabled
                class="h-11 w-full rounded-xl bg-[#c99128] text-[9px] font-semibold text-white transition hover:bg-[#b47e1e] disabled:cursor-not-allowed disabled:opacity-40"
            >
                Submit Ratings
            </button>

        </div>

    </div>

</div>


{{-- =========================================================
     REVIEW SUCCESS MODAL
========================================================= --}}
<div
    id="ratingSuccessModal"
    class="fixed inset-0 z-[210] hidden items-center justify-center bg-black/30 p-4 backdrop-blur-[2px]"
>

    <div class="w-full max-w-[380px] rounded-[24px] border border-[#e9dfcf] bg-white p-6 text-center shadow-[0_30px_90px_rgba(38,30,18,0.20)]">

        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#f3f8f5] text-[#56816a]">
            ✓
        </div>


        <h3 class="mt-4 text-[16px] font-bold text-[#302a24]">
            Thank You for Your Feedback!
        </h3>


        <p class="mt-2 text-[9px] leading-5 text-[#91887d]">
            Your review helps other SARI buyers make better choices.
        </p>


        <button
            id="closeRatingSuccess"
            type="button"
            class="mt-6 h-11 w-full rounded-xl bg-[#c99128] text-[9px] font-semibold text-white transition hover:bg-[#b47e1e]"
        >
            Done
        </button>

    </div>

</div>


{{-- =========================================================
     TOAST
========================================================= --}}
<div
    id="buyerOrdersToast"
    class="pointer-events-none fixed right-4 top-24 z-[240] hidden w-[calc(100%-2rem)] max-w-[340px] translate-y-2 rounded-[16px] border border-[#e8ddca] bg-white p-4 opacity-0 shadow-[0_18px_45px_rgba(55,43,25,0.16)] transition-all duration-300 sm:right-6"
>

    <p
        id="buyerOrdersToastText"
        class="text-[9px] font-semibold text-[#3d362d]"
    ></p>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | ORDER PAGE ELEMENTS
    |--------------------------------------------------------------------------
    */

    const orderList =
        document.getElementById(
            'buyerOrderList'
        );


    const ordersEmpty =
        document.getElementById(
            'buyerOrdersEmpty'
        );


    const orderSort =
        document.getElementById(
            'buyerOrderSort'
        );


    const orderModal =
        document.getElementById(
            'buyerOrderModal'
        );


    const closeOrderModalButton =
        document.getElementById(
            'buyerCloseOrderModal'
        );


    const modalNumber =
        document.getElementById(
            'buyerOrderModalNumber'
        );


    const modalDate =
        document.getElementById(
            'buyerOrderModalDate'
        );


    const modalStatus =
        document.getElementById(
            'buyerOrderModalStatus'
        );


    const modalStatusBadge =
        document.getElementById(
            'buyerOrderModalStatusBadge'
        );


    const modalItems =
        document.getElementById(
            'buyerOrderModalItems'
        );


    const modalTotal =
        document.getElementById(
            'buyerOrderModalTotal'
        );


    /*
    |--------------------------------------------------------------------------
    | ORDER STATE
    |--------------------------------------------------------------------------
    */

    let activeStatusFilter =
        '';


    let orders =
        [];


    let activeOrderId =
        null;


    /*
    |--------------------------------------------------------------------------
    | RATING STATE
    |--------------------------------------------------------------------------
    */

    let ratingOrder =
        null;


    let productRatings =
        {};


    let productTags =
        {};


    let productComments =
        {};


    let productImages =
        {};


    let riderRating =
        0;


    let riderTags =
        [];


    const ratingLabels = {

        1: 'Very Poor',

        2: 'Needs Improvement',

        3: 'Okay',

        4: 'Good',

        5: 'Excellent',

    };


    /*
    |--------------------------------------------------------------------------
    | COMPLAINT STATE
    |--------------------------------------------------------------------------
    */

    let complaintOrder =
        null;


    let complaintType =
        '';


    let complaintImages =
        [];


    const complaintReasons = {

        seller: [

            'Product is defective or damaged',

            'Wrong product received',

            'Missing item',

            'Product does not match description',

            'Product quality issue',

            'Seller was unresponsive',

            'Seller behavior / communication',

            'Other seller or product issue',

        ],

        courier: [

            'Delivery was delayed',

            'Package was damaged during delivery',

            'Package was mishandled',

            'Courier was rude or unprofessional',

            'Courier could not be contacted',

            'Delivery instructions were ignored',

            'Package was delivered to the wrong place',

            'Other courier or delivery issue',

        ],

    };


    /*
    |--------------------------------------------------------------------------
    | STORAGE
    |--------------------------------------------------------------------------
    */

    function getOrders() {

        try {

            const stored =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerOrders'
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


    function saveOrders(
        value
    ) {

        localStorage.setItem(
            'sariBuyerOrders',
            JSON.stringify(
                value
            )
        );

    }


    function getReviews() {

        try {

            const stored =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerReviews'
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


    function saveReviews(
        value
    ) {

        localStorage.setItem(
            'sariBuyerReviews',
            JSON.stringify(
                value
            )
        );

    }


    function getRiderRatings() {

        try {

            const stored =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerRiderRatings'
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


    function saveRiderRatings(
        value
    ) {

        localStorage.setItem(
            'sariBuyerRiderRatings',
            JSON.stringify(
                value
            )
        );

    }


    function getComplaints() {

        try {

            const stored =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerComplaints'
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


    function saveComplaints(
        value
    ) {

        localStorage.setItem(
            'sariBuyerComplaints',
            JSON.stringify(
                value
            )
        );

    }


    /*
    |--------------------------------------------------------------------------
    | FORMATTERS
    |--------------------------------------------------------------------------
    */

    function formatMoney(
        amount
    ) {

        return Number(
            amount || 0
        ).toLocaleString(
            'en-PH',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }
        );

    }


    function formatDate(
        value
    ) {

        const date =
            new Date(
                value
            );


        if (
            Number.isNaN(
                date.getTime()
            )
        ) {

            return 'Date unavailable';

        }


        return date.toLocaleDateString(
            'en-PH',
            {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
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
    | STATUS STYLES
    |--------------------------------------------------------------------------
    */

    function getStatusClasses(
        status
    ) {

        switch (
            status
        ) {

            case 'To Ship':

                return {

                    badge:
                        'bg-[#fbf5e9] text-[#a8731f]',

                    dot:
                        'bg-[#d9930a]'

                };


            case 'In Transit':

                return {

                    badge:
                        'bg-[#eef3f7] text-[#647f97]',

                    dot:
                        'bg-[#647f97]'

                };


            case 'Out for Delivery':

                return {

                    badge:
                        'bg-[#f7f1e8] text-[#7b6a53]',

                    dot:
                        'bg-[#a48660]'

                };


            case 'Delivered':
            case 'Received':

                return {

                    badge:
                        'bg-[#eef6f1] text-[#56816a]',

                    dot:
                        'bg-[#56816a]'

                };


            case 'Cancelled':

                return {

                    badge:
                        'bg-[#f9efed] text-[#a56b5f]',

                    dot:
                        'bg-[#a56b5f]'

                };


            default:

                return {

                    badge:
                        'bg-[#f2f0ec] text-[#6f675d]',

                    dot:
                        'bg-[#8c8377]'

                };

        }

    }


    /*
    |--------------------------------------------------------------------------
    | REVIEW HELPERS
    |--------------------------------------------------------------------------
    */

    function isProductReviewed(
        orderId,
        productId
    ) {

        return getReviews().some(
            function (
                review
            ) {

                return String(
                    review.order_id
                ) ===
                String(
                    orderId
                )
                &&
                String(
                    review.product_id
                ) ===
                String(
                    productId
                );

            }
        );

    }


    function isRiderReviewed(
        orderId
    ) {

        return getRiderRatings().some(
            function (
                rating
            ) {

                return String(
                    rating.order_id
                ) ===
                String(
                    orderId
                );

            }
        );

    }


    function getReviewStatus(
        order
    ) {

        const items =
            Array.isArray(
                order.items
            )
                ? order.items
                : [];


        const reviewedProducts =
            items.filter(
                function (
                    item
                ) {

                    return isProductReviewed(
                        order.id,
                        item.product_id
                    );

                }
            ).length;


        const riderReviewed =
            isRiderReviewed(
                order.id
            );


        return {

            totalProducts:
                items.length,

            reviewedProducts:
                reviewedProducts,

            riderReviewed:
                riderReviewed,

            complete:
                reviewedProducts ===
                items.length
                &&
                items.length > 0
                &&
                riderReviewed,

        };

    }


    /*
    |--------------------------------------------------------------------------
    | COMPLAINT HELPERS
    |--------------------------------------------------------------------------
    */

    function getComplaintsForOrder(
        orderId
    ) {

        return getComplaints().filter(
            function (
                complaint
            ) {

                return String(
                    complaint.order_id
                ) ===
                String(
                    orderId
                );

            }
        );

    }


    function hasComplaintForOrder(
        orderId
    ) {

        return (
            getComplaintsForOrder(
                orderId
            ).length > 0
        );

    }


    /*
    |--------------------------------------------------------------------------
    | COUNTS
    |--------------------------------------------------------------------------
    */

    function updateCounts() {

        const countByStatus =
            function (
                status
            ) {

                return orders.filter(
                    function (
                        order
                    ) {

                        return order.status ===
                            status;

                    }
                ).length;

            };


        document.getElementById(
            'countAll'
        ).textContent =
            orders.length;


        document.getElementById(
            'countToShip'
        ).textContent =
            countByStatus(
                'To Ship'
            );


        document.getElementById(
            'countInTransit'
        ).textContent =
            countByStatus(
                'In Transit'
            );


        document.getElementById(
            'countOutForDelivery'
        ).textContent =
            countByStatus(
                'Out for Delivery'
            );


        document.getElementById(
            'countDelivered'
        ).textContent =
            orders.filter(
                function (
                    order
                ) {

                    return (
                        order.status ===
                        'Delivered'
                        ||
                        order.status ===
                        'Received'
                    );

                }
            ).length;


        document.getElementById(
            'countCancelled'
        ).textContent =
            countByStatus(
                'Cancelled'
            );

    }


    /*
    |--------------------------------------------------------------------------
    | FILTER + SORT
    |--------------------------------------------------------------------------
    */

    function getVisibleOrders() {

        let visible =
            orders.filter(
                function (
                    order
                ) {

                    return (
                        !activeStatusFilter
                        ||
                        order.status ===
                        activeStatusFilter
                    );

                }
            );


        const sort =
            orderSort.value;


        visible.sort(
            function (
                a,
                b
            ) {

                if (
                    sort ===
                    'oldest'
                ) {

                    return new Date(
                        a.created_at
                    )
                    -
                    new Date(
                        b.created_at
                    );

                }


                if (
                    sort ===
                    'highest'
                ) {

                    return Number(
                        b.total
                    )
                    -
                    Number(
                        a.total
                    );

                }


                if (
                    sort ===
                    'lowest'
                ) {

                    return Number(
                        a.total
                    )
                    -
                    Number(
                        b.total
                    );

                }


                return new Date(
                    b.created_at
                )
                -
                new Date(
                    a.created_at
                );

            }
        );


        return visible;

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER ORDERS
    |--------------------------------------------------------------------------
    */

    function renderOrders() {

        const visible =
            getVisibleOrders();


        if (
            visible.length ===
            0
        ) {

            ordersEmpty.classList.remove(
                'hidden'
            );


            orderList.innerHTML =
                '';


            return;

        }


        ordersEmpty.classList.add(
            'hidden'
        );


        orderList.innerHTML =
            '';


        visible.forEach(
            function (
                order
            ) {

                const styles =
                    getStatusClasses(
                        order.status
                    );


                const totalItems =
                    (
                        order.items ||
                        []
                    ).reduce(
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


                const reviewStatus =
                    getReviewStatus(
                        order
                    );


                const isReceived =
                    order.status ===
                        'Delivered'
                    ||
                    order.status ===
                        'Received';


                const complaintExists =
                    hasComplaintForOrder(
                        order.id
                    );


                const card =
                    document.createElement(
                        'div'
                    );


                card.className =
                    'p-5 transition hover:bg-[#fcfaf7] sm:p-6';


                card.innerHTML =
                    `
                        <div class="flex flex-col gap-4">

                            <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">

                                <div>

                                    <div class="flex flex-wrap items-center gap-2">

                                        <p class="text-[11px] font-bold text-[#312b25]">
                                            ${escapeHtml(
                                                order.order_number
                                            )}
                                        </p>


                                        <span class="inline-flex items-center gap-1.5 rounded-full ${styles.badge} px-2.5 py-1 text-[7px] font-semibold">

                                            <span class="h-1.5 w-1.5 rounded-full ${styles.dot}"></span>

                                            ${escapeHtml(
                                                order.status
                                            )}

                                        </span>

                                    </div>


                                    <p class="mt-1 text-[8px] text-[#958c80]">

                                        ${formatDate(
                                            order.created_at
                                        )}

                                        •

                                        ${totalItems}
                                        item(s)

                                    </p>

                                </div>


                                <p class="text-[15px] font-bold text-[#a8731f]">
                                    ₱${formatMoney(
                                        order.total
                                    )}
                                </p>

                            </div>


                            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">

                                ${
                                    (
                                        order.items ||
                                        []
                                    )
                                    .slice(
                                        0,
                                        3
                                    )
                                    .map(
                                        function (
                                            item
                                        ) {

                                            return `
                                                <div class="flex items-center gap-3 rounded-[14px] border border-[#eee7dc] bg-[#fcfbf8] p-3">

                                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-[#f5f1e8]">

                                                        <img
                                                            src="/${escapeHtml(
                                                                item.image || ''
                                                            )}"
                                                            alt="${escapeHtml(
                                                                item.name
                                                            )}"
                                                            class="h-full w-full object-cover"
                                                        >

                                                    </div>


                                                    <div class="min-w-0">

                                                        <p class="truncate text-[9px] font-semibold text-[#413a32]">
                                                            ${escapeHtml(
                                                                item.name
                                                            )}
                                                        </p>

                                                        <p class="mt-1 text-[7px] text-[#958c80]">

                                                            Qty
                                                            ${Number(
                                                                item.quantity ||
                                                                0
                                                            )}

                                                            •

                                                            ${escapeHtml(
                                                                item.variation ||
                                                                'Standard'
                                                            )}

                                                        </p>

                                                    </div>

                                                </div>
                                            `;

                                        }
                                    )
                                    .join('')
                                }

                            </div>


                            ${
                                isReceived
                                    ? `
                                        <div class="rounded-[15px] border border-[#e8e0d4] bg-[#fcfaf7] p-3">

                                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                                <div>

                                                    <p class="text-[8px] font-semibold text-[#514a41]">
                                                        ${reviewStatus.complete
                                                            ? 'Order reviewed'
                                                            : 'How was your order?'}
                                                    </p>

                                                    <p class="mt-1 text-[7px] text-[#958c80]">
                                                        ${reviewStatus.complete
                                                            ? 'Thank you for your feedback.'
                                                            : `${reviewStatus.reviewedProducts}/${reviewStatus.totalProducts} products reviewed${reviewStatus.riderReviewed ? ' • Rider reviewed' : ''}.`}
                                                    </p>

                                                </div>


                                                ${
                                                    reviewStatus.complete
                                                        ? `
                                                            <span class="inline-flex h-9 items-center justify-center rounded-xl bg-[#eef6f1] px-4 text-[8px] font-semibold text-[#56816a]">
                                                                Reviewed ✓
                                                            </span>
                                                        `
                                                        : `
                                                            <button
                                                                type="button"
                                                                data-rate-order="${escapeHtml(
                                                                    order.id
                                                                )}"
                                                                class="inline-flex h-9 items-center justify-center rounded-xl bg-[#c99128] px-4 text-[8px] font-semibold text-white transition hover:bg-[#b47e1e]"
                                                            >
                                                                Rate Order
                                                            </button>
                                                        `
                                                }

                                            </div>

                                        </div>
                                    `
                                    : ''
                            }


                            ${
                                complaintExists
                                    ? `
                                        <div class="rounded-[15px] border border-[#ead7d2] bg-[#fffaf9] p-3">

                                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                                <div>

                                                    <p class="text-[8px] font-semibold text-[#8e584d]">
                                                        Complaint submitted
                                                    </p>

                                                    <p class="mt-1 text-[7px] text-[#a47b71]">
                                                        Your complaint is currently being reviewed by the SARI admin team.
                                                    </p>

                                                </div>


                                                <span class="inline-flex h-8 items-center justify-center rounded-xl bg-[#f9efed] px-3 text-[7px] font-semibold text-[#a56b5f]">
                                                    Pending
                                                </span>

                                            </div>

                                        </div>
                                    `
                                    : ''
                            }


                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                <p class="text-[8px] text-[#958c80]">
                                    Total: ₱${formatMoney(
                                        order.total
                                    )}
                                </p>


                                <button
                                    type="button"
                                    data-view-order="${escapeHtml(
                                        order.id
                                    )}"
                                    class="inline-flex h-9 items-center justify-center rounded-xl border border-[#e0d6c7] bg-white px-4 text-[8px] font-semibold text-[#62594e] transition hover:bg-[#fcf8f1]"
                                >
                                    View Order
                                </button>

                            </div>

                        </div>
                    `;


                orderList.appendChild(
                    card
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | VIEW ORDER
        |--------------------------------------------------------------------------
        */

        orderList
            .querySelectorAll(
                '[data-view-order]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            openOrderModal(
                                button.dataset.viewOrder
                            );

                        }
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | RATE ORDER
        |--------------------------------------------------------------------------
        */

        orderList
            .querySelectorAll(
                '[data-rate-order]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            openRatingModal(
                                button.dataset.rateOrder
                            );

                        }
                    );

                }
            );

    }


    /*
    |--------------------------------------------------------------------------
    | ORDER DETAILS MODAL
    |--------------------------------------------------------------------------
    */


    /*
    |--------------------------------------------------------------------------
    | DELIVERY TRACKING
    |--------------------------------------------------------------------------
    |
    | This is a UI-only tracking timeline. It does not use live GPS,
    | maps, or real courier APIs. It simply reflects the order status.
    |
    */

    function getTrackingSteps(
        order
    ) {

        const status =
            order?.status || 'To Ship';


        if (
            status === 'Cancelled'
        ) {

            return [

                {
                    title:
                        'Order placed',

                    description:
                        'Your order was successfully placed and is being reviewed.',

                    state:
                        'completed'
                },

                {
                    title:
                        'Order cancelled',

                    description:
                        order.cancelled_reason ||
                        'This order was cancelled before delivery.',

                    state:
                        'current'
                },

            ];

        }


        const steps = [

            {
                title:
                    'Preparing to ship',

                description:
                    'The seller is preparing your package and will hand it over to the carrier.',

                state:
                    'completed'
            },

            {
                title:
                    'Package picked up',

                description:
                    'The package has been collected by the delivery carrier.',

                state:
                    'pending'
            },

            {
                title:
                    'In transit',

                description:
                    'Your package is being transported through the delivery network.',

                state:
                    'pending'
            },

            {
                title:
                    'Out for delivery',

                description:
                    'Your package is with the courier and is on the way to your address.',

                state:
                    'pending'
            },

            {
                title:
                    'Delivered',

                description:
                    'Your package has been delivered successfully.',

                state:
                    'pending'
            },

        ];


        let activeIndex =
            0;


        switch (
            status
        ) {

            case 'To Ship':

                activeIndex =
                    0;

                break;


            case 'In Transit':

                activeIndex =
                    2;

                break;


            case 'Out for Delivery':

                activeIndex =
                    3;

                break;


            case 'Delivered':
            case 'Received':

                activeIndex =
                    4;

                break;


            default:

                activeIndex =
                    0;

                break;

        }


        steps.forEach(
            function (
                step,
                index
            ) {

                if (
                    index <
                    activeIndex
                ) {

                    step.state =
                        'completed';

                    return;

                }


                if (
                    index ===
                    activeIndex
                ) {

                    step.state =
                        'current';

                    return;

                }


                step.state =
                    'pending';

            }
        );


        return steps;

    }


    function renderOrderTracking(
        order
    ) {

        const timeline =
            document.getElementById(
                'buyerOrderTrackingTimeline'
            );


        const summary =
            document.getElementById(
                'buyerTrackingSummary'
            );


        const carrier =
            document.getElementById(
                'buyerTrackingCarrier'
            );


        const trackingNumber =
            document.getElementById(
                'buyerTrackingNumber'
            );


        const trackingStatus =
            document.getElementById(
                'buyerTrackingStatus'
            );


        if (
            !timeline
        ) {

            return;

        }


        const styles =
            getStatusClasses(
                order.status
            );


        const isCancelled =
            order.status ===
            'Cancelled';


        const carrierName =
            order.shipping_provider ||
            'SARI Standard Delivery';


        const number =
            order.tracking_number ||
            `SARI-${String(
                order.id
            ).replace(
                /[^a-zA-Z0-9]/g,
                ''
            ).slice(-10).toUpperCase()}`;


        const steps =
            getTrackingSteps(
                order
            );


        if (
            carrier
        ) {

            carrier.textContent =
                carrierName;

        }


        if (
            trackingNumber
        ) {

            trackingNumber.textContent =
                number;

        }


        if (
            trackingStatus
        ) {

            trackingStatus.textContent =
                order.status;

            trackingStatus.className =
                `mt-1 text-[9px] font-semibold ${
                    isCancelled
                        ? 'text-[#a56b5f]'
                        : order.status === 'Delivered' ||
                          order.status === 'Received'
                            ? 'text-[#56816a]'
                            : 'text-[#a8731f]'
                }`;

        }


        if (
            summary
        ) {

            summary.textContent =
                isCancelled
                    ? 'This order is no longer moving through the delivery process.'
                    : 'Delivery updates are shown here without live location tracking.';

        }


        timeline.innerHTML =
            '';


        steps.forEach(
            function (
                step,
                index
            ) {

                const isLast =
                    index ===
                    steps.length - 1;


                const item =
                    document.createElement(
                        'div'
                    );


                const stateIsCurrent =
                    step.state ===
                    'current';


                const stateIsCompleted =
                    step.state ===
                    'completed';


                const dotClasses =
                    isCancelled &&
                    stateIsCurrent

                        ? 'bg-[#a56b5f] border-[#a56b5f] text-white'

                        : stateIsCurrent

                            ? 'bg-[#c99128] border-[#c99128] text-white'

                            : stateIsCompleted

                                ? 'bg-[#eef6f1] border-[#8bb59a] text-[#56816a]'

                                : 'bg-white border-[#d8d0c4] text-[#b6aea2]';


                const titleClasses =
                    isCancelled &&
                    stateIsCurrent

                        ? 'text-[#a56b5f]'

                        : stateIsCurrent

                            ? 'text-[#a8731f]'

                            : stateIsCompleted

                                ? 'text-[#403930]'

                                : 'text-[#81786d]';


                const descriptionClasses =
                    stateIsCurrent ||
                    stateIsCompleted

                        ? 'text-[#7d7468]'

                        : 'text-[#aaa197]';


                item.className =
                    'grid grid-cols-[70px_28px_minmax(0,1fr)] gap-3';


                item.innerHTML =
                    `
                        <div class="pt-0.5 text-right">

                            <p class="text-[7px] font-semibold text-[#8d8377]">
                                ${escapeHtml(
                                    order.tracking_dates?.[
                                        index
                                    ]?.date ||
                                    formatDate(
                                        order.created_at
                                    )
                                )}
                            </p>

                            <p class="mt-0.5 text-[7px] text-[#aaa197]">
                                ${escapeHtml(
                                    order.tracking_dates?.[
                                        index
                                    ]?.time ||
                                    ''
                                )}
                            </p>

                        </div>


                        <div class="relative flex justify-center">

                            <div
                                class="
                                    relative z-[2]
                                    grid h-7 w-7
                                    place-items-center
                                    rounded-full
                                    border
                                    text-[9px]
                                    font-bold
                                    ${dotClasses}
                                "
                            >
                                ${
                                    stateIsCompleted
                                        ? '✓'
                                        : stateIsCurrent
                                            ? '•'
                                            : ''
                                }
                            </div>

                            ${
                                !isLast
                                    ? `
                                        <div
                                            class="
                                                absolute
                                                left-1/2
                                                top-7
                                                h-[calc(100%+2px)]
                                                w-px
                                                -translate-x-1/2
                                                ${
                                                    stateIsCompleted
                                                        ? 'bg-[#c9d9ce]'
                                                        : 'bg-[#e6dfd5]'
                                                }
                                            "
                                        ></div>
                                    `
                                    : ''
                            }

                        </div>


                        <div class="pb-6">

                            <div class="flex flex-wrap items-center gap-2">

                                <p
                                    class="
                                        text-[10px]
                                        font-bold
                                        ${titleClasses}
                                    "
                                >
                                    ${escapeHtml(
                                        step.title
                                    )}
                                </p>


                                ${
                                    stateIsCurrent
                                        ? `
                                            <span class="
                                                rounded-full
                                                px-2
                                                py-1
                                                text-[6px]
                                                font-semibold
                                                ${
                                                    isCancelled
                                                        ? 'bg-[#f9efed] text-[#a56b5f]'
                                                        : 'bg-[#fbf5e9] text-[#a8731f]'
                                                }
                                            ">
                                                Current
                                            </span>
                                        `
                                        : ''
                                }

                            </div>


                            <p class="mt-1 text-[8px] leading-5 ${descriptionClasses}">
                                ${escapeHtml(
                                    step.description
                                )}
                            </p>


                            ${
                                step.state === 'current' &&
                                order.status === 'Delivered'
                                    ? `
                                        <div class="mt-3 rounded-xl border border-[#e5eee8] bg-[#f6faf7] px-3 py-2">
                                            <p class="text-[7px] font-semibold text-[#56816a]">
                                                Package delivered
                                            </p>
                                            <p class="mt-0.5 text-[7px] leading-4 text-[#7b867e]">
                                                You can now rate the product and delivery rider from your order card.
                                            </p>
                                        </div>
                                    `
                                    : ''
                            }

                        </div>
                    `;


                timeline.appendChild(
                    item
                );

            }
        );

    }


    function openOrderModal(
        orderId
    ) {

        const order =
            orders.find(
                function (
                    item
                ) {

                    return String(
                        item.id
                    ) ===
                    String(
                        orderId
                    );

                }
            );


        if (!order) {

            return;

        }


        activeOrderId =
            order.id;


        const styles =
            getStatusClasses(
                order.status
            );


        modalNumber.textContent =
            order.order_number;


        modalDate.textContent =
            formatDate(
                order.created_at
            );


        modalStatus.textContent =
            order.status;


        modalStatusBadge.textContent =
            order.status;


        modalStatusBadge.className =
            `rounded-full px-3 py-1.5 text-[8px] font-semibold ${styles.badge}`;


        renderOrderTracking(
            order
        );


        modalItems.innerHTML =
            '';


        (
            order.items ||
            []
        ).forEach(
            function (
                item
            ) {

                const itemTotal =
                    Number(
                        item.price ||
                        0
                    )
                    *
                    Number(
                        item.quantity ||
                        0
                    );


                const row =
                    document.createElement(
                        'div'
                    );


                row.className =
                    'flex items-center gap-3 p-4';


                row.innerHTML =
                    `
                        <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-[#f5f1e8]">

                            <img
                                src="/${escapeHtml(
                                    item.image || ''
                                )}"
                                alt="${escapeHtml(
                                    item.name
                                )}"
                                class="h-full w-full object-cover"
                            >

                        </div>


                        <div class="min-w-0 flex-1">

                            <p class="truncate text-[9px] font-semibold text-[#3e372f]">
                                ${escapeHtml(
                                    item.name
                                )}
                            </p>


                            <p class="mt-1 text-[7px] text-[#958c80]">

                                ${escapeHtml(
                                    item.variation ||
                                    'Standard'
                                )}

                                • Qty
                                ${Number(
                                    item.quantity ||
                                    0
                                )}

                            </p>

                        </div>


                        <p class="text-[9px] font-bold text-[#a8731f]">
                            ₱${formatMoney(
                                itemTotal
                            )}
                        </p>
                    `;


                modalItems.appendChild(
                    row
                );

            }
        );


        modalTotal.textContent =
            `₱${formatMoney(
                order.total
            )}`;


        /*
        |--------------------------------------------------------------------------
        | REPORT BUTTON STATE
        |--------------------------------------------------------------------------
        */

        const complaintExists =
            hasComplaintForOrder(
                order.id
            );


        const reportButton =
            document.getElementById(
                'buyerReportProblemButton'
            );


        if (
            reportButton
        ) {

            if (
                complaintExists
            ) {

                reportButton.textContent =
                    'Complaint Submitted';

                reportButton.disabled =
                    true;

                reportButton.classList.remove(
                    'hover:bg-[#f9efed]'
                );

                reportButton.classList.add(
                    'cursor-not-allowed',
                    'opacity-60'
                );

            } else {

                reportButton.innerHTML = `
                    <svg
                        viewBox="0 0 24 24"
                        class="h-4 w-4"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path d="M12 3 3 20h18L12 3Z"></path>
                        <path d="M12 9v5"></path>
                        <path d="M12 17h.01"></path>
                    </svg>

                    Report a Problem
                `;


                reportButton.disabled =
                    false;

                reportButton.classList.remove(
                    'cursor-not-allowed',
                    'opacity-60'
                );

            }

        }


        orderModal.classList.remove(
            'hidden'
        );


        orderModal.classList.add(
            'flex'
        );


        document.body.classList.add(
            'overflow-hidden'
        );

    }


    function closeOrderDetails() {

        orderModal.classList.remove(
            'flex'
        );


        orderModal.classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | OPEN COMPLAINT MODAL
    |--------------------------------------------------------------------------
    */

    function openComplaintModal(
        orderId
    ) {

        const order =
            orders.find(
                function (
                    item
                ) {

                    return String(
                        item.id
                    ) ===
                    String(
                        orderId
                    );

                }
            );


        if (!order) {

            return;

        }


        if (
            hasComplaintForOrder(
                order.id
            )
        ) {

            showToast(
                'You already submitted a complaint for this order.'
            );


            return;

        }


        complaintOrder =
            order;


        complaintType =
            '';


        complaintImages =
            [];


        document.getElementById(
            'complaintOrderNumber'
        ).textContent =
            order.order_number;


        document.getElementById(
            'complaintOrderStatus'
        ).textContent =
            order.status;


        document.getElementById(
            'complaintReason'
        ).innerHTML = `
            <option value="">
                Select a reason
            </option>
        `;


        document.getElementById(
            'complaintDescription'
        ).value =
            '';


        document.getElementById(
            'complaintImages'
        ).value =
            '';


        document.getElementById(
            'complaintImagePreview'
        ).innerHTML =
            '';


        document
            .querySelectorAll(
                '.complaint-type-button'
            )
            .forEach(
                function (
                    button
                ) {

                    button.classList.remove(
                        'border-[#c99128]',
                        'bg-[#fbf5e9]',
                        'text-[#a8731f]'
                    );


                    button.classList.add(
                        'border-[#e5ded4]',
                        'bg-white'
                    );

                }
            );


        document.getElementById(
            'complaintValidationMessage'
        ).classList.add(
            'hidden'
        );


        document.getElementById(
            'complaintValidationMessage'
        ).textContent =
            '';


        document.getElementById(
            'buyerComplaintModal'
        ).classList.remove(
            'hidden'
        );


        document.getElementById(
            'buyerComplaintModal'
        ).classList.add(
            'flex'
        );


        document.body.classList.add(
            'overflow-hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | COMPLAINT TYPE BUTTONS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-complaint-type]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        complaintType =
                            button.dataset.complaintType;


                        document
                            .querySelectorAll(
                                '.complaint-type-button'
                            )
                            .forEach(
                                function (
                                    item
                                ) {

                                    item.classList.remove(
                                        'border-[#c99128]',
                                        'bg-[#fbf5e9]',
                                        'text-[#a8731f]'
                                    );


                                    item.classList.add(
                                        'border-[#e5ded4]',
                                        'bg-white'
                                    );

                                }
                            );


                        button.classList.remove(
                            'border-[#e5ded4]',
                            'bg-white'
                        );


                        button.classList.add(
                            'border-[#c99128]',
                            'bg-[#fbf5e9]',
                            'text-[#a8731f]'
                        );


                        const reasonSelect =
                            document.getElementById(
                                'complaintReason'
                            );


                        const reasons =
                            complaintReasons[
                                complaintType
                            ] ||
                            [];


                        reasonSelect.innerHTML = `

                            <option value="">
                                Select a reason
                            </option>

                            ${
                                reasons.map(
                                    function (
                                        reason
                                    ) {

                                        return `
                                            <option value="${escapeHtml(
                                                reason
                                            )}">
                                                ${escapeHtml(
                                                    reason
                                                )}
                                            </option>
                                        `;

                                    }
                                ).join('')
                            }

                        `;

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | COMPLAINT IMAGE PREVIEW
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'complaintImages'
        )
        ?.addEventListener(
            'change',
            function (
                event
            ) {

                complaintImages =
                    [];


                const preview =
                    document.getElementById(
                        'complaintImagePreview'
                    );


                preview.innerHTML =
                    '';


                Array.from(
                    event.target.files ||
                    []
                )
                .slice(
                    0,
                    6
                )
                .forEach(
                    function (
                        file
                    ) {

                        if (
                            !file.type.startsWith(
                                'image/'
                            )
                        ) {

                            return;

                        }


                        const reader =
                            new FileReader();


                        reader.onload =
                            function (
                                result
                            ) {

                                complaintImages.push(
                                    result.target.result
                                );


                                const image =
                                    document.createElement(
                                        'img'
                                    );


                                image.src =
                                    result.target.result;


                                image.className =
                                    'aspect-square rounded-xl border border-[#e9e1d7] object-cover';


                                preview.appendChild(
                                    image
                                );

                            };


                        reader.readAsDataURL(
                            file
                        );

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | SUBMIT COMPLAINT
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'submitBuyerComplaint'
        )
        ?.addEventListener(
            'click',
            function () {

                const message =
                    document.getElementById(
                        'complaintValidationMessage'
                    );


                const reason =
                    document.getElementById(
                        'complaintReason'
                    ).value;


                const description =
                    document.getElementById(
                        'complaintDescription'
                    ).value.trim();


                if (
                    !complaintOrder
                ) {

                    return;

                }


                if (
                    !complaintType
                ) {

                    message.textContent =
                        'Please choose whether the complaint is about the seller/product or courier/delivery.';


                    message.classList.remove(
                        'hidden'
                    );


                    return;

                }


                if (
                    !reason
                ) {

                    message.textContent =
                        'Please select a reason for your complaint.';


                    message.classList.remove(
                        'hidden'
                    );


                    return;

                }


                if (
                    description.length <
                    10
                ) {

                    message.textContent =
                        'Please provide at least a little more detail about what happened.';


                    message.classList.remove(
                        'hidden'
                    );


                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | CREATE COMPLAINT
                |--------------------------------------------------------------------------
                */

                const complaints =
                    getComplaints();


                const complaint = {

                    id:
                        `complaint-${Date.now()}`,

                    order_id:
                        complaintOrder.id,

                    order_number:
                        complaintOrder.order_number,

                    buyer_email:
                        'buyer@gmail.com',

                    type:
                        complaintType,

                    target:
                        complaintType ===
                        'seller'
                            ? 'Seller / Product'
                            : 'Courier / Delivery',

                    seller_name:
                        complaintOrder.seller_name ||
                        complaintOrder.shop_name ||
                        'Seller',

                    rider_name:
                        complaintOrder.rider_name ||
                        'Delivery Rider',

                    reason:
                        reason,

                    description:
                        description,

                    images:
                        complaintImages,

                    status:
                        'Pending',

                    created_at:
                        new Date().toISOString(),

                };


                complaints.unshift(
                    complaint
                );


                saveComplaints(
                    complaints
                );


                /*
                |--------------------------------------------------------------------------
                | CLOSE
                |--------------------------------------------------------------------------
                */

                closeComplaintModal();


                /*
                |--------------------------------------------------------------------------
                | REFRESH
                |--------------------------------------------------------------------------
                */

                orders =
                    getOrders();


                updateCounts();
                renderOrders();


                showToast(
                    'Your complaint has been submitted to the SARI admin team.'
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | CLOSE COMPLAINT MODAL
    |--------------------------------------------------------------------------
    */

    function closeComplaintModal() {

        document.getElementById(
            'buyerComplaintModal'
        ).classList.remove(
            'flex'
        );


        document.getElementById(
            'buyerComplaintModal'
        ).classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    document
        .getElementById(
            'closeBuyerComplaintModal'
        )
        ?.addEventListener(
            'click',
            closeComplaintModal
        );


    document
        .getElementById(
            'cancelBuyerComplaint'
        )
        ?.addEventListener(
            'click',
            closeComplaintModal
        );


    document
        .getElementById(
            'buyerComplaintModal'
        )
        ?.addEventListener(
            'click',
            function (
                event
            ) {

                if (
                    event.target ===
                    this
                ) {

                    closeComplaintModal();

                }

            }
        );


    /*
    |--------------------------------------------------------------------------
    | REPORT BUTTON
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerReportProblemButton'
        )
        ?.addEventListener(
            'click',
            function () {

                if (
                    !activeOrderId
                ) {

                    return;

                }


                closeOrderDetails();


                openComplaintModal(
                    activeOrderId
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | RATING HELPERS
    |--------------------------------------------------------------------------
    */

    function renderProductStars(
        container,
        rating
    ) {

        container
            .querySelectorAll(
                '[data-product-star]'
            )
            .forEach(
                function (
                    button
                ) {

                    const value =
                        Number(
                            button.dataset.productStar
                        );


                    if (
                        value <=
                        rating
                    ) {

                        button.classList.add(
                            'text-[#d19a32]'
                        );


                        button.classList.remove(
                            'text-[#ddd4c6]'
                        );

                    } else {

                        button.classList.add(
                            'text-[#ddd4c6]'
                        );


                        button.classList.remove(
                            'text-[#d19a32]'
                        );

                    }

                }
            );

    }


    function renderRiderStars(
        rating
    ) {

        document
            .querySelectorAll(
                '[data-rider-star]'
            )
            .forEach(
                function (
                    button
                ) {

                    const value =
                        Number(
                            button.dataset.riderStar
                        );


                    if (
                        value <=
                        rating
                    ) {

                        button.classList.add(
                            'text-[#d19a32]'
                        );


                        button.classList.remove(
                            'text-[#ddd4c6]'
                        );

                    } else {

                        button.classList.add(
                            'text-[#ddd4c6]'
                        );


                        button.classList.remove(
                            'text-[#d19a32]'
                        );

                    }

                }
            );


        document.getElementById(
            'riderRatingLabel'
        ).textContent =
            rating
                ? ratingLabels[
                    rating
                ]
                : 'Tap a star';

    }


    function updateProductRatingLabel(
        productId,
        rating
    ) {

        const label =
            document.querySelector(
                `[data-rating-label="${productId}"]`
            );


        if (!label) {

            return;

        }


        label.textContent =
            rating
                ? ratingLabels[
                    rating
                ]
                : 'Tap a star';

    }


    function getCurrentProductItems() {

        return (
            ratingOrder?.items ||
            []
        );

    }


    /*
    |--------------------------------------------------------------------------
    | RATING PROGRESS
    |--------------------------------------------------------------------------
    */

    function updateRatingProgress() {

        const items =
            getCurrentProductItems();


        const reviewed =
            items.filter(
                function (
                    item
                ) {

                    return isProductReviewed(
                        ratingOrder.id,
                        item.product_id
                    );

                }
            ).length;


        document.getElementById(
            'ratingProductProgress'
        ).textContent =
            `${reviewed} / ${items.length} reviewed`;

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER PRODUCT REVIEW CARDS
    |--------------------------------------------------------------------------
    */

    function renderRatingProducts() {

        const container =
            document.getElementById(
                'orderRatingProducts'
            );


        container.innerHTML =
            '';


        (
            ratingOrder.items ||
            []
        ).forEach(
            function (
                item
            ) {

                const alreadyReviewed =
                    isProductReviewed(
                        ratingOrder.id,
                        item.product_id
                    );


                const card =
                    document.createElement(
                        'div'
                    );


                card.className =
                    'rounded-[18px] border border-[#ebe4da] bg-[#fcfbf8] p-4 sm:p-5';


                if (
                    alreadyReviewed
                ) {

                    card.innerHTML =
                        `
                            <div class="flex items-center gap-3">

                                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-[#e7ded2] bg-[#f5f1e8]">

                                    <img
                                        src="/${escapeHtml(
                                            item.image || ''
                                        )}"
                                        alt="${escapeHtml(
                                            item.name
                                        )}"
                                        class="h-full w-full object-cover"
                                    >

                                </div>


                                <div class="min-w-0 flex-1">

                                    <p class="truncate text-[10px] font-bold text-[#3d362d]">
                                        ${escapeHtml(
                                            item.name
                                        )}
                                    </p>

                                    <p class="mt-1 text-[8px] text-[#958c80]">
                                        ${escapeHtml(
                                            item.variation ||
                                            'Standard'
                                        )}
                                    </p>

                                </div>


                                <span class="rounded-full bg-[#eef6f1] px-2.5 py-1 text-[7px] font-semibold text-[#56816a]">
                                    Reviewed ✓
                                </span>

                            </div>
                        `;


                    container.appendChild(
                        card
                    );


                    return;

                }


                card.innerHTML =
                    `
                        <div class="flex items-center gap-3">

                            <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-[#e7ded2] bg-[#f5f1e8]">

                                <img
                                    src="/${escapeHtml(
                                        item.image || ''
                                    )}"
                                    alt="${escapeHtml(
                                        item.name
                                    )}"
                                    class="h-full w-full object-cover"
                                >

                            </div>


                            <div class="min-w-0">

                                <p class="truncate text-[10px] font-bold text-[#3d362d]">
                                    ${escapeHtml(
                                        item.name
                                    )}
                                </p>

                                <p class="mt-1 text-[8px] text-[#958c80]">
                                    ${escapeHtml(
                                        item.variation ||
                                        'Standard'
                                    )}
                                </p>

                            </div>

                        </div>


                        <div class="mt-5">

                            <p class="text-center text-[9px] font-semibold text-[#514a41]">
                                Your Rating
                            </p>


                            <div
                                class="mt-3 flex justify-center gap-1"
                                data-product-star-group="${escapeHtml(
                                    String(
                                        item.product_id
                                    )
                                )}"
                            >

                                @for ($i = 1; $i <= 5; $i++)

                                    <button
                                        type="button"
                                        data-product-star="{{ $i }}"
                                        data-product-id="${escapeHtml(
                                            String(
                                                item.product_id
                                            )
                                        )}"
                                        class="text-[30px] leading-none text-[#ddd4c6] transition hover:scale-105"
                                    >
                                        ★
                                    </button>

                                @endfor

                            </div>


                            <p
                                data-rating-label="${escapeHtml(
                                    String(
                                        item.product_id
                                    )
                                )}"
                                class="mt-2 text-center text-[8px] font-semibold text-[#a8731f]"
                            >
                                Tap a star
                            </p>

                        </div>


                        <div class="mt-5">

                            <p class="text-[9px] font-semibold text-[#514a41]">
                                What did you like?
                            </p>


                            <div class="mt-3 flex flex-wrap gap-2">

                                <button
                                    type="button"
                                    data-product-tag="${escapeHtml(
                                        String(
                                            item.product_id
                                        )
                                    )}"
                                    data-tag-value="Good Quality"
                                    class="rounded-full border border-[#e5ded4] bg-white px-3 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                                >
                                    Good Quality
                                </button>


                                <button
                                    type="button"
                                    data-product-tag="${escapeHtml(
                                        String(
                                            item.product_id
                                        )
                                    )}"
                                    data-tag-value="True to Size"
                                    class="rounded-full border border-[#e5ded4] bg-white px-3 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                                >
                                    True to Size
                                </button>


                                <button
                                    type="button"
                                    data-product-tag="${escapeHtml(
                                        String(
                                            item.product_id
                                        )
                                    )}"
                                    data-tag-value="Looks Like Photos"
                                    class="rounded-full border border-[#e5ded4] bg-white px-3 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                                >
                                    Looks Like Photos
                                </button>


                                <button
                                    type="button"
                                    data-product-tag="${escapeHtml(
                                        String(
                                            item.product_id
                                        )
                                    )}"
                                    data-tag-value="Worth the Price"
                                    class="rounded-full border border-[#e5ded4] bg-white px-3 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                                >
                                    Worth the Price
                                </button>


                                <button
                                    type="button"
                                    data-product-tag="${escapeHtml(
                                        String(
                                            item.product_id
                                        )
                                    )}"
                                    data-tag-value="Good Packaging"
                                    class="rounded-full border border-[#e5ded4] bg-white px-3 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                                >
                                    Good Packaging
                                </button>


                                <button
                                    type="button"
                                    data-product-tag="${escapeHtml(
                                        String(
                                            item.product_id
                                        )
                                    )}"
                                    data-tag-value="Comfortable"
                                    class="rounded-full border border-[#e5ded4] bg-white px-3 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                                >
                                    Comfortable
                                </button>


                                <button
                                    type="button"
                                    data-product-tag="${escapeHtml(
                                        String(
                                            item.product_id
                                        )
                                    )}"
                                    data-tag-value="Accurate Description"
                                    class="rounded-full border border-[#e5ded4] bg-white px-3 py-2 text-[8px] font-semibold text-[#675f55] transition hover:border-[#d4c29f] hover:bg-[#fcf8f1]"
                                >
                                    Accurate Description
                                </button>

                            </div>

                        </div>


                        <div class="mt-5">

                            <label class="text-[9px] font-semibold text-[#514a41]">
                                Review
                            </label>


                            <textarea
                                data-product-comment="${escapeHtml(
                                    String(
                                        item.product_id
                                    )
                                )}"
                                rows="3"
                                maxlength="500"
                                placeholder="Tell other buyers what you think..."
                                class="mt-2 w-full resize-none rounded-xl border border-[#e6dfd5] bg-white px-4 py-3 text-[9px] leading-5 outline-none placeholder:text-[#a89f92] focus:border-[#c99a3d]"
                            ></textarea>

                        </div>


                        <div class="mt-5">

                            <label class="text-[9px] font-semibold text-[#514a41]">
                                Product Photos
                            </label>


                            <p class="mt-1 text-[8px] text-[#958c80]">
                                Add photos of the product you received.
                            </p>


                            <input
                                type="file"
                                data-product-images="${escapeHtml(
                                    String(
                                        item.product_id
                                    )
                                )}"
                                accept="image/*"
                                multiple
                                class="mt-3 block w-full text-[8px] text-[#72695f] file:mr-3 file:rounded-lg file:border-0 file:bg-[#fbf5e9] file:px-3 file:py-2 file:text-[8px] file:font-semibold file:text-[#a8731f]"
                            >


                            <div
                                data-product-image-preview="${escapeHtml(
                                    String(
                                        item.product_id
                                    )
                                )}"
                                class="mt-3 grid grid-cols-4 gap-2"
                            ></div>

                        </div>
                    `;


                container.appendChild(
                    card
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | PRODUCT STAR EVENTS
        |--------------------------------------------------------------------------
        */

        container
            .querySelectorAll(
                '[data-product-star]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            const productId =
                                String(
                                    button.dataset.productId
                                );


                            const rating =
                                Number(
                                    button.dataset.productStar
                                );


                            productRatings[
                                productId
                            ] =
                                rating;


                            const group =
                                container.querySelector(
                                    `[data-product-star-group="${productId}"]`
                                );


                            if (
                                group
                            ) {

                                renderProductStars(
                                    group,
                                    rating
                                );

                            }


                            updateProductRatingLabel(
                                productId,
                                rating
                            );


                            validateRatingSubmission();

                        }
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | PRODUCT TAG EVENTS
        |--------------------------------------------------------------------------
        */

        container
            .querySelectorAll(
                '[data-product-tag]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            const productId =
                                String(
                                    button.dataset.productTag
                                );


                            const value =
                                button.dataset.tagValue;


                            if (
                                !productTags[
                                    productId
                                ]
                            ) {

                                productTags[
                                    productId
                                ] =
                                    [];

                            }


                            const tags =
                                productTags[
                                    productId
                                ];


                            const index =
                                tags.indexOf(
                                    value
                                );


                            if (
                                index >= 0
                            ) {

                                tags.splice(
                                    index,
                                    1
                                );


                                button.classList.remove(
                                    'border-[#c99128]',
                                    'bg-[#fbf5e9]',
                                    'text-[#a8731f]'
                                );

                            } else {

                                tags.push(
                                    value
                                );


                                button.classList.add(
                                    'border-[#c99128]',
                                    'bg-[#fbf5e9]',
                                    'text-[#a8731f]'
                                );

                            }

                        }
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | COMMENTS
        |--------------------------------------------------------------------------
        */

        container
            .querySelectorAll(
                '[data-product-comment]'
            )
            .forEach(
                function (
                    input
                ) {

                    input.addEventListener(
                        'input',
                        function () {

                            productComments[
                                String(
                                    input.dataset.productComment
                                )
                            ] =
                                input.value;

                        }
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | PRODUCT IMAGES
        |--------------------------------------------------------------------------
        */

        container
            .querySelectorAll(
                '[data-product-images]'
            )
            .forEach(
                function (
                    input
                ) {

                    input.addEventListener(
                        'change',
                        function (
                            event
                        ) {

                            const productId =
                                String(
                                    input.dataset.productImages
                                );


                            productImages[
                                productId
                            ] =
                                [];


                            const preview =
                                container.querySelector(
                                    `[data-product-image-preview="${productId}"]`
                                );


                            if (
                                preview
                            ) {

                                preview.innerHTML =
                                    '';

                            }


                            Array.from(
                                event.target.files ||
                                []
                            )
                            .slice(
                                0,
                                6
                            )
                            .forEach(
                                function (
                                    file
                                ) {

                                    if (
                                        !file.type.startsWith(
                                            'image/'
                                        )
                                    ) {

                                        return;

                                    }


                                    const reader =
                                        new FileReader();


                                    reader.onload =
                                        function (
                                            result
                                        ) {

                                            productImages[
                                                productId
                                            ].push(
                                                result.target.result
                                            );


                                            const image =
                                                document.createElement(
                                                    'img'
                                                );


                                            image.src =
                                                result.target.result;


                                            image.className =
                                                'aspect-square rounded-xl border border-[#e9e1d7] object-cover';


                                            preview?.appendChild(
                                                image
                                            );

                                        };


                                    reader.readAsDataURL(
                                        file
                                    );

                                });

                        }
                    );

                }
            );

    }


    /*
    |--------------------------------------------------------------------------
    | OPEN RATING MODAL
    |--------------------------------------------------------------------------
    */

    function openRatingModal(
        orderId
    ) {

        const order =
            orders.find(
                function (
                    item
                ) {

                    return String(
                        item.id
                    ) ===
                    String(
                        orderId
                    );

                }
            );


        if (!order) {

            return;

        }


        const received =
            order.status ===
            'Delivered'
            ||
            order.status ===
            'Received';


        if (!received) {

            showToast(
                'You can rate an order after it has been received.'
            );


            return;

        }


        const status =
            getReviewStatus(
                order
            );


        if (
            status.complete
        ) {

            showToast(
                'This order has already been fully reviewed.'
            );


            return;

        }


        ratingOrder =
            order;


        productRatings =
            {};


        productTags =
            {};


        productComments =
            {};


        productImages =
            {};


        riderRating =
            0;


        riderTags =
            [];


        document.getElementById(
            'ratingRiderName'
        ).textContent =
            order.rider_name ||
            'Delivery Rider';


        renderRiderStars(
            0
        );


        document
            .querySelectorAll(
                '[data-rider-review-tag]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.classList.remove(
                        'border-[#c99128]',
                        'bg-[#fbf5e9]',
                        'text-[#a8731f]'
                    );

                }
            );


        renderRatingProducts();


        updateRatingProgress();


        validateRatingSubmission();


        document.getElementById(
            'buyerRateOrderModal'
        ).classList.remove(
            'hidden'
        );


        document.getElementById(
            'buyerRateOrderModal'
        ).classList.add(
            'flex'
        );


        document.body.classList.add(
            'overflow-hidden'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | VALIDATE RATING SUBMISSION
    |--------------------------------------------------------------------------
    */

    function validateRatingSubmission() {

        if (
            !ratingOrder
        ) {

            return;

        }


        const items =
            ratingOrder.items ||
            [];


        const unreviewedProducts =
            items.filter(
                function (
                    item
                ) {

                    return !isProductReviewed(
                        ratingOrder.id,
                        item.product_id
                    );

                }
            );


        const missingProductRatings =
            unreviewedProducts.some(
                function (
                    item
                ) {

                    return !productRatings[
                        String(
                            item.product_id
                        )
                    ];

                }
            );


        const riderNeedsReview =
            !isRiderReviewed(
                ratingOrder.id
            );


        const riderMissing =
            riderNeedsReview &&
            riderRating ===
            0;


        const submitButton =
            document.getElementById(
                'submitOrderRating'
            );


        submitButton.disabled =
            missingProductRatings ||
            riderMissing;


        const message =
            document.getElementById(
                'ratingValidationMessage'
            );


        if (
            missingProductRatings ||
            riderMissing
        ) {

            message.classList.remove(
                'hidden'
            );


            message.textContent =
                missingProductRatings &&
                riderMissing
                    ? 'Please rate every product and the delivery rider.'
                    : missingProductRatings
                        ? 'Please rate every product before submitting.'
                        : 'Please rate the delivery rider before submitting.';

        } else {

            message.classList.add(
                'hidden'
            );


            message.textContent =
                '';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | RIDER STARS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-rider-star]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        riderRating =
                            Number(
                                button.dataset.riderStar
                            );


                        renderRiderStars(
                            riderRating
                        );


                        validateRatingSubmission();

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | RIDER TAGS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-rider-review-tag]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        const value =
                            button.dataset.riderReviewTag;


                        const index =
                            riderTags.indexOf(
                                value
                            );


                        if (
                            index >=
                            0
                        ) {

                            riderTags.splice(
                                index,
                                1
                            );


                            button.classList.remove(
                                'border-[#c99128]',
                                'bg-[#fbf5e9]',
                                'text-[#a8731f]'
                            );

                        } else {

                            riderTags.push(
                                value
                            );


                            button.classList.add(
                                'border-[#c99128]',
                                'bg-[#fbf5e9]',
                                'text-[#a8731f]'
                            );

                        }

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | SUBMIT RATINGS
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'submitOrderRating'
        )
        ?.addEventListener(
            'click',
            function () {

                if (
                    !ratingOrder
                ) {

                    return;

                }


                const items =
                    ratingOrder.items ||
                    [];


                const missingProduct =
                    items.some(
                        function (
                            item
                        ) {

                            return (
                                !isProductReviewed(
                                    ratingOrder.id,
                                    item.product_id
                                )
                                &&
                                !productRatings[
                                    String(
                                        item.product_id
                                    )
                                ]
                            );

                        }
                    );


                if (
                    missingProduct
                ) {

                    validateRatingSubmission();


                    return;

                }


                if (
                    !isRiderReviewed(
                        ratingOrder.id
                    )
                    &&
                    !riderRating
                ) {

                    validateRatingSubmission();


                    return;

                }


                /*
                | SAVE PRODUCT REVIEWS
                */

                const reviews =
                    getReviews();


                items.forEach(
                    function (
                        item
                    ) {

                        if (
                            isProductReviewed(
                                ratingOrder.id,
                                item.product_id
                            )
                        ) {

                            return;

                        }


                        const productId =
                            String(
                                item.product_id
                            );


                        reviews.push({

                            id:
                                `review-${Date.now()}-${productId}`,

                            order_id:
                                ratingOrder.id,

                            product_id:
                                item.product_id,

                            product_name:
                                item.name,

                            variation:
                                item.variation ||
                                'Standard',

                            rating:
                                Number(
                                    productRatings[
                                        productId
                                    ]
                                ),

                            tags:
                                productTags[
                                    productId
                                ] ||
                                [],

                            comment:
                                productComments[
                                    productId
                                ] ||
                                '',

                            images:
                                productImages[
                                    productId
                                ] ||
                                [],

                            buyer_name:
                                'Buyer Account',

                            verified_purchase:
                                true,

                            created_at:
                                new Date().toISOString(),

                        });

                    }
                );


                saveReviews(
                    reviews
                );


                /*
                | SAVE RIDER RATING
                */

                if (
                    !isRiderReviewed(
                        ratingOrder.id
                    )
                ) {

                    const riderRatings =
                        getRiderRatings();


                    riderRatings.push({

                        id:
                            `rider-rating-${Date.now()}`,

                        order_id:
                            ratingOrder.id,

                        rider_name:
                            ratingOrder.rider_name ||
                            'Delivery Rider',

                        rating:
                            Number(
                                riderRating
                            ),

                        tags:
                            riderTags,

                        created_at:
                            new Date().toISOString(),

                    });


                    saveRiderRatings(
                        riderRatings
                    );

                }


                /*
                | MARK RECEIVED
                */

                const updatedOrders =
                    getOrders();


                const orderIndex =
                    updatedOrders.findIndex(
                        function (
                            order
                        ) {

                            return String(
                                order.id
                            ) ===
                            String(
                                ratingOrder.id
                            );

                        }
                    );


                if (
                    orderIndex >=
                    0
                ) {

                    updatedOrders[
                        orderIndex
                    ].status =
                        'Received';


                    updatedOrders[
                        orderIndex
                    ].reviewed_at =
                        new Date().toISOString();

                }


                saveOrders(
                    updatedOrders
                );


                /*
                | CLOSE
                */

                closeRatingModal();


                /*
                | SUCCESS
                */

                document.getElementById(
                    'ratingSuccessModal'
                ).classList.remove(
                    'hidden'
                );


                document.getElementById(
                    'ratingSuccessModal'
                ).classList.add(
                    'flex'
                );


                document.body.classList.add(
                    'overflow-hidden'
                );


                orders =
                    getOrders();


                updateCounts();
                renderOrders();

            }
        );


    /*
    |--------------------------------------------------------------------------
    | CLOSE RATING MODAL
    |--------------------------------------------------------------------------
    */

    function closeRatingModal() {

        document.getElementById(
            'buyerRateOrderModal'
        ).classList.remove(
            'flex'
        );


        document.getElementById(
            'buyerRateOrderModal'
        ).classList.add(
            'hidden'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    document
        .getElementById(
            'closeRateOrderModal'
        )
        ?.addEventListener(
            'click',
            closeRatingModal
        );


    /*
    |--------------------------------------------------------------------------
    | SUCCESS MODAL
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'closeRatingSuccess'
        )
        ?.addEventListener(
            'click',
            function () {

                document.getElementById(
                    'ratingSuccessModal'
                ).classList.remove(
                    'flex'
                );


                document.getElementById(
                    'ratingSuccessModal'
                ).classList.add(
                    'hidden'
                );


                document.body.classList.remove(
                    'overflow-hidden'
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | TOAST
    |--------------------------------------------------------------------------
    */

    let toastTimer =
        null;


    function showToast(
        message
    ) {

        const toast =
            document.getElementById(
                'buyerOrdersToast'
            );


        const text =
            document.getElementById(
                'buyerOrdersToastText'
            );


        text.textContent =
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
    | STATUS FILTERS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-status-filter]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        activeStatusFilter =
                            button.dataset.statusFilter;


                        document
                            .querySelectorAll(
                                '.order-status-card'
                            )
                            .forEach(
                                function (
                                    card
                                ) {

                                    card.classList.remove(
                                        'border-[#c99128]',
                                        'bg-[#fbf5e9]'
                                    );


                                    card.classList.add(
                                        'border-[#e8e0d4]',
                                        'bg-white'
                                    );

                                }
                            );


                        button.classList.remove(
                            'border-[#e8e0d4]',
                            'bg-white'
                        );


                        button.classList.add(
                            'border-[#c99128]',
                            'bg-[#fbf5e9]'
                        );


                        renderOrders();

                    }
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | SORT
    |--------------------------------------------------------------------------
    */

    orderSort.addEventListener(
        'change',
        renderOrders
    );


    /*
    |--------------------------------------------------------------------------
    | ORDER MODAL
    |--------------------------------------------------------------------------
    */

    closeOrderModalButton.addEventListener(
        'click',
        closeOrderDetails
    );


    orderModal.addEventListener(
        'click',
        function (
            event
        ) {

            if (
                event.target ===
                orderModal
            ) {

                closeOrderDetails();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | COPY TRACKING NUMBER
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerCopyTrackingNumber'
        )
        ?.addEventListener(
            'click',
            async function () {

                const tracking =
                    document.getElementById(
                        'buyerTrackingNumber'
                    )?.textContent
                    || '';


                if (
                    !tracking ||
                    tracking === '—'
                ) {

                    return;

                }


                try {

                    await navigator.clipboard.writeText(
                        tracking
                    );


                    showToast(
                        'Tracking number copied.'
                    );

                } catch (
                    error
                ) {

                    showToast(
                        'Tracking number: ' +
                        tracking
                    );

                }

            }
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

                closeOrderDetails();

                closeRatingModal();

                closeComplaintModal();


                document.getElementById(
                    'ratingSuccessModal'
                ).classList.remove(
                    'flex'
                );


                document.getElementById(
                    'ratingSuccessModal'
                ).classList.add(
                    'hidden'
                );

            }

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
                'sariBuyerOrders'
            ) {

                orders =
                    getOrders();


                updateCounts();
                renderOrders();

            }


            if (
                event.key ===
                'sariBuyerComplaints'
            ) {

                orders =
                    getOrders();


                updateCounts();
                renderOrders();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    orders =
        getOrders();


    updateCounts();
    renderOrders();

});
</script>

@endsection