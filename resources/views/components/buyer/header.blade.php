<header class="sticky top-0 z-40 border-b border-[#eee4d3] bg-[#fffdf9]/95 backdrop-blur-md">

    <div class="flex min-h-[86px] w-full items-center justify-between gap-3 px-4 sm:px-6 lg:px-8 xl:px-10">

        {{-- =========================================================
             LEFT SIDE
        ========================================================== --}}
        <div class="flex min-w-0 items-center gap-3 sm:gap-4">

            {{-- MOBILE SIDEBAR BUTTON --}}
            <button
                id="buyerMobileMenuButton"
                type="button"
                class="
                    grid h-11 w-11 shrink-0 place-items-center
                    rounded-xl border border-[#e8dfd0] bg-white
                    text-[#4f473c] shadow-sm transition
                    hover:border-[#d9be8c]
                    hover:bg-[#fff9ef]
                    hover:text-[#b97805]
                    lg:hidden
                "
                aria-label="Open buyer navigation"
                aria-controls="buyerSidebar"
                aria-expanded="false"
            >
                <svg
                    viewBox="0 0 24 24"
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M4 7h16"></path>
                    <path d="M4 12h16"></path>
                    <path d="M4 17h16"></path>
                </svg>
            </button>


            {{-- DESKTOP SIDEBAR TOGGLE --}}
            <button
                id="buyerSidebarToggle"
                type="button"
                class="
                    hidden h-11 w-11 shrink-0 place-items-center
                    rounded-xl border border-[#e8dfd0] bg-white
                    text-[#4f473c] shadow-sm transition-all duration-200
                    hover:border-[#d9be8c]
                    hover:bg-[#fff9ef]
                    hover:text-[#b97805]
                    active:scale-95
                    lg:grid
                "
                aria-label="Collapse sidebar"
                aria-controls="buyerSidebar"
                aria-expanded="true"
            >
                <svg
                    viewBox="0 0 24 24"
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M4 7h16"></path>
                    <path d="M4 12h16"></path>
                    <path d="M4 17h16"></path>
                </svg>
            </button>


            {{-- PAGE TITLE + BREADCRUMB --}}
            <div class="min-w-0">

                <h1 class="truncate text-[18px] font-bold tracking-[-0.025em] text-[#17140e] sm:text-[20px] xl:text-[22px]">
                    @yield('page-title', 'Buyer Home')
                </h1>


                <div class="mt-1 hidden items-center gap-1.5 text-[11px] text-[#978d7d] sm:flex">

                    <a
                        href="{{ route('buyer.home') }}"
                        class="transition hover:text-[#b97805]"
                    >
                        Buyer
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


                    <span class="font-medium text-[#5c5448]">
                        @yield('page-title', 'Home')
                    </span>

                </div>

            </div>

        </div>


        {{-- =========================================================
             RIGHT SIDE
        ========================================================== --}}
        <div class="flex min-w-0 items-center gap-2 sm:gap-3">


            {{-- SEARCH --}}
            <div class="relative hidden md:block">

                <svg
                    viewBox="0 0 24 24"
                    class="
                        pointer-events-none
                        absolute left-4 top-1/2
                        h-[18px] w-[18px]
                        -translate-y-1/2
                        text-[#9a9184]
                    "
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>


                <input
                    id="buyerHeaderSearch"
                    type="search"
                    placeholder="Search products, brands..."
                    class="
                        h-11 w-[220px]
                        rounded-[14px]
                        border border-[#e6ddcf]
                        bg-white
                        pl-11 pr-4
                        text-[10px]
                        outline-none
                        placeholder:text-[#a89f92]
                        focus:border-[#d89a25]
                        focus:ring-4 focus:ring-[#d89a25]/10
                        xl:w-[300px]
                    "
                >

            </div>


            {{-- =====================================================
                 CART
                 DIRECTLY GOES TO BUYER CART
            ====================================================== --}}
            <a
                id="buyerCartButton"
                href="{{ route('buyer.cart') }}"
                class="
                    relative
                    grid h-11 w-11 shrink-0
                    place-items-center
                    rounded-xl
                    border border-[#e8dfd0]
                    bg-white
                    text-[#443d33]
                    shadow-sm
                    transition
                    hover:border-[#d9be8c]
                    hover:bg-[#fff9ef]
                    hover:text-[#b97805]
                "
                aria-label="View cart"
                title="Shopping Cart"
            >

                {{-- SAME SHOPPING CART ICON AS SIDEBAR --}}
                <svg
                    viewBox="0 0 24 24"
                    class="h-[20px] w-[20px]"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M3 4h2l2 12h10l2-8H7"></path>
                    <circle cx="9" cy="20" r="1.5"></circle>
                    <circle cx="17" cy="20" r="1.5"></circle>
                </svg>


                {{-- CART COUNT --}}
                <span
                    id="buyerCartCount"
                    class="
                        absolute
                        -right-1.5
                        -top-1.5
                        hidden
                        h-[21px]
                        min-w-[21px]
                        place-items-center
                        rounded-full
                        border-2
                        border-[#fffdf9]
                        bg-[#d9930a]
                        px-1
                        text-[9px]
                        font-bold
                        text-white
                    "
                >
                    0
                </span>

            </a>


            {{-- DIVIDER --}}
            <div class="hidden h-9 w-px bg-[#eee4d5] xl:block"></div>


            {{-- =====================================================
                 PROFILE
                 DIRECTLY GOES TO ACCOUNT MANAGEMENT
            ====================================================== --}}
            <a
                id="buyerProfileButton"
                href="{{ route('buyer.account') }}"
                class="
                    hidden
                    items-center
                    gap-2.5
                    rounded-xl
                    px-2
                    py-1.5
                    transition
                    hover:bg-[#fff7e9]
                    xl:flex
                "
                aria-label="Open Account Management"
                title="Account Management"
            >

                <div
                    class="
                        grid h-10 w-10
                        place-items-center
                        rounded-full
                        bg-[#d9930a]
                        text-[11px]
                        font-bold
                        text-white
                    "
                >
                    BU
                </div>


                <div class="min-w-0">

                    <p class="max-w-[120px] truncate text-[11px] font-semibold text-[#28231c]">
                        Buyer Account
                    </p>

                    <p class="mt-0.5 text-[9px] text-[#908779]">
                        Account Management
                    </p>

                </div>

            </a>

        </div>

    </div>


    {{-- =========================================================
         MOBILE SEARCH
    ========================================================== --}}
    <div class="border-t border-[#f0e8dc] px-4 py-3 md:hidden">

        <div class="relative">

            <svg
                viewBox="0 0 24 24"
                class="
                    pointer-events-none
                    absolute left-3.5 top-1/2
                    h-4 w-4
                    -translate-y-1/2
                    text-[#9a9184]
                "
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m20 20-4-4"></path>
            </svg>


            <input
                id="buyerMobileSearch"
                type="search"
                placeholder="Search products..."
                class="
                    h-10 w-full
                    rounded-xl
                    border border-[#e6dfd5]
                    bg-white
                    pl-10 pr-4
                    text-[10px]
                    outline-none
                    placeholder:text-[#a89f92]
                    focus:border-[#d89a25]
                    focus:ring-4 focus:ring-[#d89a25]/10
                "
            >

        </div>

    </div>

</header>


{{-- =============================================================
     CART COUNT
     
     This script belongs ONLY to the header.
     It does not add any sidebar content.
============================================================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const cartCount =
        document.getElementById(
            'buyerCartCount'
        );


    function updateBuyerHeaderCartCount() {

        if (!cartCount) {
            return;
        }


        let cart = [];


        try {

            cart =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerCart'
                    ) || '[]'
                );


            if (!Array.isArray(cart)) {

                cart = [];

            }

        } catch (error) {

            cart = [];

        }


        const total =
            cart.reduce(
                function (
                    sum,
                    item
                ) {

                    return sum +
                        Number(
                            item.quantity || 0
                        );

                },
                0
            );


        cartCount.textContent =
            total > 99
                ? '99+'
                : String(total);


        cartCount.classList.toggle(
            'hidden',
            total === 0
        );


        cartCount.classList.toggle(
            'grid',
            total > 0
        );

    }


    /*
    |--------------------------------------------------------------------------
    | INITIAL LOAD
    |--------------------------------------------------------------------------
    */

    updateBuyerHeaderCartCount();


    /*
    |--------------------------------------------------------------------------
    | SAME-TAB CART UPDATE
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'sariBuyerCartUpdated',
        function () {

            updateBuyerHeaderCartCount();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | OTHER-TAB CART UPDATE
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'storage',
        function (event) {

            if (
                event.key ===
                'sariBuyerCart'
            ) {

                updateBuyerHeaderCartCount();

            }

        }
    );

});
</script>

{{-- MARKETPLACE SEARCH --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const desktopSearch =
        document.getElementById('buyerHeaderSearch');


    const mobileSearch =
        document.getElementById('buyerMobileSearch');


    function handleSearch(input) {

        if (!input) {
            return;
        }


        input.addEventListener('keydown', function (event) {

            if (event.key !== 'Enter') {
                return;
            }


            const value =
                input.value.trim();


            if (!value) {
                return;
            }


            window.location.href =
                "{{ route('buyer.products') }}?search=" +
                encodeURIComponent(value);

        });

    }


    handleSearch(
        desktopSearch
    );


    handleSearch(
        mobileSearch
    );

});
</script>