@extends('layouts.buyer')

@section('title', 'Rewards & Vouchers — SARI')
@section('page-title', 'Rewards & Vouchers')

@section('content')

@include('components.buyer.header')

@php

    $rewards = [

        [
            'id' => 'shipping-50',
            'type' => 'shipping',
            'value' => 50,
            'minimum' => 1,
            'label' => '₱50 OFF',
            'condition' => 'On orders over ₱1.00',
            'tag' => 'EXTRA',
        ],

        [
            'id' => 'shipping-25',
            'type' => 'shipping',
            'value' => 25,
            'minimum' => 50,
            'label' => '₱25 OFF',
            'condition' => 'On orders over ₱50.00',
            'tag' => 'POPULAR',
        ],

        [
            'id' => 'discount-8',
            'type' => 'shop',
            'value' => 8,
            'minimum' => 50,
            'label' => '8% OFF',
            'condition' => 'On orders over ₱50.00',
            'tag' => 'LIMITED',
        ],

        [
            'id' => 'discount-10',
            'type' => 'shop',
            'value' => 10,
            'minimum' => 69,
            'label' => '10% OFF',
            'condition' => 'On orders over ₱69.00',
            'tag' => 'LIMITED',
        ],

        [
            'id' => 'discount-15',
            'type' => 'shop',
            'value' => 15,
            'minimum' => 199,
            'label' => '15% OFF',
            'condition' => 'On orders over ₱199.00',
            'tag' => 'EXCLUSIVE',
        ],

        [
            'id' => 'discount-20',
            'type' => 'shop',
            'value' => 20,
            'minimum' => 399,
            'label' => '20% OFF',
            'condition' => 'On orders over ₱399.00',
            'tag' => 'BEST VALUE',
        ],

    ];

@endphp


<div class="min-h-[calc(100vh-100px)] bg-[#faf9f6]">

    {{-- HERO --}}
    <section class="border-b border-[#eee4d3] bg-[#fffdf8]">

        <div class="mx-auto w-full max-w-[1800px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8 xl:px-10">

            <div>

                <div class="inline-flex items-center gap-2 rounded-full border border-[#eadfc9] bg-[#fbf5e9] px-3 py-1.5 text-[8px] font-semibold uppercase tracking-[0.14em] text-[#a8731f]">

                    Rewards

                </div>


                <h1 class="mt-3 text-[27px] font-bold tracking-[-0.04em] text-[#28221b] sm:text-[34px]">
                    Rewards & Vouchers
                </h1>


                <p class="mt-2 max-w-[680px] text-[10px] leading-5 text-[#91887d] sm:text-[11px]">
                    Claim discounts and shipping vouchers before checkout.
                    Your claimed vouchers will automatically appear when eligible.
                </p>

            </div>

        </div>

    </section>


    <main class="mx-auto w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">

        {{-- CLAIMED --}}
        <section class="rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

            <div class="flex items-center gap-4">

                <div class="grid h-14 w-14 shrink-0 place-items-center rounded-[18px] bg-[#fbf5e9] text-[#c99128]">

                    <svg
                        viewBox="0 0 24 24"
                        class="h-7 w-7"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >
                        <path d="M20 12v7H4v-7"></path>
                        <path d="M2 7h20v5H2z"></path>
                        <path d="M12 7v12"></path>
                    </svg>

                </div>


                <div>

                    <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                        Your Coupons
                    </p>

                    <h2 class="mt-1 text-[16px] font-bold text-[#28221b]">
                        <span id="claimedCouponCount">0</span>
                        claimed
                    </h2>

                    <p
                        id="claimedCouponSummary"
                        class="mt-1 text-[9px] text-[#91887d]"
                    >
                        No claimed vouchers yet.
                    </p>

                </div>

            </div>


            <div
                id="claimedCouponsList"
                class="mt-5 hidden space-y-2"
            ></div>

        </section>


        {{-- SHIPPING --}}
        <section
            id="shippingRewards"
            class="mt-7"
        >

            <div class="flex items-end justify-between gap-4">

                <div>

                    <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#56816a]">
                        Delivery Savings
                    </p>

                    <h2 class="mt-1 text-[20px] font-bold tracking-[-0.03em] text-[#28221b]">
                        Free Shipping
                    </h2>

                </div>


                <button
                    type="button"
                    data-claim-all-type="shipping"
                    class="rounded-xl bg-[#f3f8f5] px-3 py-2 text-[9px] font-semibold text-[#56816a]"
                >
                    Claim All
                </button>

            </div>


            <div class="mt-4 space-y-3">

                @foreach ($rewards as $reward)

                    @if ($reward['type'] === 'shipping')

                        <article
                            data-reward
                            data-reward-id="{{ $reward['id'] }}"
                            data-reward-type="{{ $reward['type'] }}"
                            data-reward-value="{{ $reward['value'] }}"
                            data-reward-minimum="{{ $reward['minimum'] }}"
                            class="overflow-hidden rounded-[18px] border border-[#dce8e3] bg-white"
                        >

                            <div class="grid grid-cols-[125px_minmax(0,1fr)_95px]">

                                <div class="flex flex-col justify-center border-r border-dashed border-[#d6e2de] bg-[#f3f8f5] px-4 py-5">

                                    <p class="text-[7px] font-semibold uppercase text-[#56816a]">
                                        Shipping
                                    </p>

                                    <p class="mt-1 text-[21px] font-bold text-[#4d7560]">
                                        {{ $reward['label'] }}
                                    </p>

                                </div>


                                <div class="p-4 sm:p-5">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <span class="rounded-md bg-[#fbf5e9] px-1.5 py-1 text-[7px] font-bold text-[#a8731f]">
                                            {{ $reward['tag'] }}
                                        </span>

                                        <span class="text-[8px] text-[#81786e]">
                                            SARI Marketplace
                                        </span>

                                    </div>


                                    <p class="mt-2 text-[11px] text-[#403930]">
                                        {{ $reward['condition'] }}
                                    </p>


                                    <p class="mt-2 text-[8px] text-[#978d82]">
                                        Available after claiming
                                    </p>

                                </div>


                                <div class="flex items-center justify-center border-l border-[#e3eae7] px-3">

                                    <button
                                        type="button"
                                        data-claim-reward
                                        class="w-full rounded-xl bg-[#c99128] py-2.5 text-[8px] font-bold text-white"
                                    >
                                        Claim
                                    </button>

                                </div>

                            </div>

                        </article>

                    @endif

                @endforeach

            </div>

        </section>


        {{-- SHOP DISCOUNTS --}}
        <section
            id="exclusiveRewards"
            class="mt-8 border-t border-[#eee4d3] pt-7"
        >

            <div class="flex items-end justify-between gap-4">

                <div>

                    <p class="text-[8px] font-semibold uppercase tracking-[0.12em] text-[#a8731f]">
                        Product Savings
                    </p>

                    <h2 class="mt-1 text-[20px] font-bold tracking-[-0.03em] text-[#28221b]">
                        Exclusive Coupons
                    </h2>

                </div>


                <button
                    type="button"
                    data-claim-all-type="shop"
                    class="rounded-xl bg-[#fbf5e9] px-3 py-2 text-[9px] font-semibold text-[#a8731f]"
                >
                    Claim All
                </button>

            </div>


            <div class="mt-4 space-y-3">

                @foreach ($rewards as $reward)

                    @if ($reward['type'] === 'shop')

                        <article
                            data-reward
                            data-reward-id="{{ $reward['id'] }}"
                            data-reward-type="{{ $reward['type'] }}"
                            data-reward-value="{{ $reward['value'] }}"
                            data-reward-minimum="{{ $reward['minimum'] }}"
                            class="overflow-hidden rounded-[18px] border border-[#e8dfcf] bg-white"
                        >

                            <div class="grid grid-cols-[125px_minmax(0,1fr)_95px]">

                                <div class="flex flex-col justify-center border-r border-dashed border-[#e5dccb] bg-[#fbf5e9] px-4 py-5">

                                    <p class="text-[7px] font-semibold uppercase text-[#a8731f]">
                                        Discount
                                    </p>

                                    <p class="mt-1 text-[23px] font-bold text-[#a8731f]">
                                        {{ $reward['label'] }}
                                    </p>

                                </div>


                                <div class="p-4 sm:p-5">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <span class="rounded-md bg-[#d9930a] px-1.5 py-1 text-[7px] font-bold text-white">
                                            {{ $reward['tag'] }}
                                        </span>

                                        <span class="text-[8px] text-[#81786e]">
                                            SARI Marketplace
                                        </span>

                                    </div>


                                    <p class="mt-2 text-[11px] text-[#403930]">
                                        {{ $reward['condition'] }}
                                    </p>

                                    <p class="mt-2 text-[8px] text-[#978d82]">
                                        Available after claiming
                                    </p>

                                </div>


                                <div class="flex items-center justify-center border-l border-[#e8dfcf] px-3">

                                    <button
                                        type="button"
                                        data-claim-reward
                                        class="w-full rounded-xl bg-[#c99128] py-2.5 text-[8px] font-bold text-white"
                                    >
                                        Claim
                                    </button>

                                </div>

                            </div>

                        </article>

                    @endif

                @endforeach

            </div>

        </section>

    </main>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const STORAGE_KEY =
        'sariBuyerClaimedCoupons';


    function getClaimed() {

        try {

            const value =
                JSON.parse(
                    localStorage.getItem(
                        STORAGE_KEY
                    ) || '[]'
                );

            return Array.isArray(value)
                ? value
                : [];

        } catch (error) {

            return [];

        }
    }


    function saveClaimed(
        coupons
    ) {

        localStorage.setItem(
            STORAGE_KEY,
            JSON.stringify(coupons)
        );

        updateUI();

        syncButtons();

        window.dispatchEvent(
            new Event(
                'sariBuyerCouponsUpdated'
            )
        );

    }


    function updateUI() {

        const claimed =
            getClaimed();


        document.getElementById(
            'claimedCouponCount'
        ).textContent =
            claimed.length;


        document.getElementById(
            'claimedCouponSummary'
        ).textContent =
            claimed.length > 0
                ? `${claimed.length} voucher${claimed.length === 1 ? '' : 's'} ready to use at checkout.`
                : 'No claimed vouchers yet.';


        const list =
            document.getElementById(
                'claimedCouponsList'
            );


        list.innerHTML =
            '';


        if (
            claimed.length === 0
        ) {

            list.classList.add(
                'hidden'
            );

            return;

        }


        list.classList.remove(
            'hidden'
        );


        claimed.forEach(
            function (
                coupon
            ) {

                const row =
                    document.createElement(
                        'div'
                    );


                row.className =
                    'flex items-center justify-between gap-3 rounded-[15px] border border-[#e8dfcf] bg-[#fcfaf7] p-3';


                row.innerHTML =
                    `
                        <div class="min-w-0">

                            <p class="text-[9px] font-bold text-[#39322c]">
                                ${escapeHtml(coupon.label || 'Voucher')}
                            </p>

                            <p class="mt-1 text-[8px] text-[#91877d]">
                                ${coupon.type === 'shipping' ? 'Shipping voucher' : coupon.type === 'shop' ? 'Shop discount' : 'Product voucher'}
                            </p>

                        </div>

                        <button
                            type="button"
                            data-remove-claimed="${escapeHtml(coupon.id)}"
                            class="rounded-lg border border-[#e3d9cb] px-2.5 py-1.5 text-[7px] font-semibold text-[#7a7066]"
                        >
                            Remove
                        </button>
                    `;


                list.appendChild(
                    row
                );

            }
        );


        list
            .querySelectorAll(
                '[data-remove-claimed]'
            )
            .forEach(
                function (
                    button
                ) {

                    button.addEventListener(
                        'click',
                        function () {

                            const id =
                                button.dataset.removeClaimed;


                            const updated =
                                getClaimed()
                                    .filter(
                                        function (
                                            coupon
                                        ) {

                                            return String(
                                                coupon.id
                                            ) !==
                                            String(
                                                id
                                            );

                                        }
                                    );


                            saveClaimed(
                                updated
                            );

                        }
                    );

                }
            );

    }


    function escapeHtml(
        value
    ) {

        return String(
            value ?? ''
        )
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

    }


    function claimReward(
        reward
    ) {

        const claimed =
            getClaimed();


        const exists =
            claimed.some(
                function (
                    item
                ) {

                    return String(
                        item.id
                    ) ===
                    String(
                        reward.dataset.rewardId
                    );

                }
            );


        if (
            exists
        ) {

            return;

        }


        claimed.push({

            id:
                reward.dataset.rewardId,

            type:
                reward.dataset.rewardType,

            value:
                Number(
                    reward.dataset.rewardValue
                ),

            minimum:
                Number(
                    reward.dataset.rewardMinimum
                ),

            label:
                reward.dataset.rewardType === 'shipping'
                    ? `₱${reward.dataset.rewardValue} OFF`
                    : `${reward.dataset.rewardValue}% OFF`,

            claimed_at:
                new Date().toISOString(),

        });


        saveClaimed(
            claimed
        );

    }


    document
        .querySelectorAll(
            '[data-claim-reward]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        claimReward(
                            button.closest(
                                '[data-reward]'
                            )
                        );

                    }
                );

            }
        );


    document
        .querySelectorAll(
            '[data-claim-all-type]'
        )
        .forEach(
            function (
                button
            ) {

                button.addEventListener(
                    'click',
                    function () {

                        document
                            .querySelectorAll(
                                `[data-reward-type="${button.dataset.claimAllType}"]`
                            )
                            .forEach(
                                function (
                                    reward
                                ) {

                                    const claimButton =
                                        reward.querySelector(
                                            '[data-claim-reward]'
                                        );


                                    if (
                                        claimButton &&
                                        !claimButton.disabled
                                    ) {

                                        claimReward(
                                            reward
                                        );

                                    }

                                }
                            );

                    }
                );

            }
        );


    function syncButtons() {

        const claimed =
            getClaimed();


        document
            .querySelectorAll(
                '[data-reward]'
            )
            .forEach(
                function (
                    reward
                ) {

                    const exists =
                        claimed.some(
                            function (
                                item
                            ) {

                                return String(
                                    item.id
                                ) ===
                                String(
                                    reward.dataset.rewardId
                                );

                            }
                        );


                    const button =
                        reward.querySelector(
                            '[data-claim-reward]'
                        );


                    if (
                        exists
                    ) {

                        button.textContent =
                            'Claimed ✓';

                        button.disabled =
                            true;

                        button.classList.remove(
                            'bg-[#c99128]'
                        );

                        button.classList.add(
                            'cursor-default',
                            'bg-[#aeb7b1]'
                        );

                    }

                }
            );

    }


    window.addEventListener(
        'storage',
        function (
            event
        ) {

            if (
                event.key ===
                STORAGE_KEY
            ) {

                updateUI();

                syncButtons();

            }

        }
    );


    window.addEventListener(
        'sariBuyerCouponsUpdated',
        function () {

            updateUI();

            syncButtons();

        }
    );


    updateUI();

    syncButtons();

});
</script>

@endsection