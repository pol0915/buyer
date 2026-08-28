<aside
    id="buyerSidebar"
    class="
        fixed inset-y-0 left-0 z-50
        flex w-[275px] -translate-x-full flex-col
        border-r border-[#eee4d3]
        bg-[#fffdf8]
        transition-all duration-300 ease-out
        lg:translate-x-0
    "
>

    {{-- =========================================================
         SIDEBAR HEADER
    ========================================================== --}}
    <div
        class="
            relative flex min-h-[110px]
            items-center justify-center
            border-b border-[#eee4d3]
            px-4
        "
    >

        <a
            id="buyerSidebarLogo"
            href="{{ route('buyer.home') }}"
            class="flex items-center justify-center"
            aria-label="SARI Buyer Home"
        >
            <img
                src="{{ asset('images/sari-logo.png') }}"
                alt="SARI"
                class="h-auto w-[145px] object-contain brightness-0"
            >
        </a>


        {{-- MOBILE CLOSE --}}
        <button
            id="buyerSidebarClose"
            type="button"
            class="
                absolute right-4 top-1/2
                grid h-10 w-10
                -translate-y-1/2
                place-items-center
                rounded-xl
                text-[#6e6558]
                transition
                hover:bg-[#f7eedf]
                hover:text-[#b97805]
                lg:hidden
            "
            aria-label="Close buyer sidebar"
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


    {{-- =========================================================
         NAVIGATION
    ========================================================== --}}
    <nav
        id="buyerSidebarNav"
        class="
            flex-1
            space-y-1.5
            overflow-y-auto
            px-4
            py-6
        "
        data-buyer-scroll
    >

        {{-- HOME --}}
        <a
            href="{{ route('buyer.home') }}"
            title="Home"
            data-buyer-sidebar-item
            class="
                flex items-center gap-3
                rounded-xl
                px-4 py-3.5
                text-[13px]
                transition-all duration-200
                {{ request()->routeIs('buyer.home')
                    ? 'bg-[#d9930a] text-white shadow-[0_10px_25px_rgba(217,147,10,0.18)] font-semibold'
                    : 'text-[#514b42] hover:bg-[#f9f1e3] hover:text-[#a96e05] font-medium' }}
            "
        >

            <svg
                viewBox="0 0 24 24"
                class="h-[19px] w-[19px] shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path d="M3 11.5 12 4l9 7.5"></path>
                <path d="M5.5 10v10h13V10"></path>
                <path d="M9.5 20v-6h5v6"></path>
            </svg>

            <span class="buyer-sidebar-label whitespace-nowrap">
                Home
            </span>

        </a>


        {{-- SHOP PRODUCTS --}}
        <a
            href="{{ route('buyer.products') }}"
            title="Shop Products"
            data-buyer-sidebar-item
            class="
                flex items-center gap-3
                rounded-xl
                px-4 py-3.5
                text-[13px]
                transition-all duration-200
                {{ request()->routeIs('buyer.products') || request()->routeIs('buyer.product.details')
                    ? 'bg-[#d9930a] text-white shadow-[0_10px_25px_rgba(217,147,10,0.18)] font-semibold'
                    : 'text-[#514b42] hover:bg-[#f9f1e3] hover:text-[#a96e05] font-medium' }}
            "
        >

            <svg
                viewBox="0 0 24 24"
                class="h-[19px] w-[19px] shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path d="M5 7h14l-1 13H6L5 7Z"></path>
                <path d="M9 7a3 3 0 0 1 6 0"></path>
                <path d="M8 12h8"></path>
            </svg>

            <span class="buyer-sidebar-label whitespace-nowrap">
                Shop Products
            </span>

        </a>


        {{-- SHOPPING CART --}}
        <a
            href="{{ route('buyer.cart') }}"
            title="Shopping Cart"
            data-buyer-sidebar-item
            class="
                flex items-center justify-between gap-3
                rounded-xl
                px-4 py-3.5
                text-[13px]
                transition-all duration-200
                {{ request()->routeIs('buyer.cart')
                    ? 'bg-[#d9930a] text-white shadow-[0_10px_25px_rgba(217,147,10,0.18)] font-semibold'
                    : 'text-[#514b42] hover:bg-[#f9f1e3] hover:text-[#a96e05] font-medium' }}
            "
        >

            <span class="flex items-center gap-3">

                <svg
                    viewBox="0 0 24 24"
                    class="h-[19px] w-[19px] shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M3 4h2l2 12h10l2-8H7"></path>
                    <circle cx="9" cy="20" r="1.5"></circle>
                    <circle cx="17" cy="20" r="1.5"></circle>
                </svg>

                <span class="buyer-sidebar-label whitespace-nowrap">
                    Shopping Cart
                </span>

            </span>


            {{-- CART COUNT --}}
            <span
                id="buyerSidebarCartCount"
                class="
                    buyer-sidebar-extra
                    hidden
                    min-w-[20px]
                    place-items-center
                    rounded-full
                    bg-[#d9930a]
                    px-1.5
                    py-0.5
                    text-[8px]
                    font-bold
                    text-white
                "
            >
                0
            </span>

        </a>


        <a
    href="{{ route('buyer.rewards') }}"
    title="Rewards & Vouchers"
    data-buyer-sidebar-item
    class="
        flex items-center gap-3 rounded-xl px-4 py-3.5
        text-[13px] font-medium transition-all duration-200
        {{ request()->routeIs('buyer.rewards')
            ? 'bg-[#d9930a] text-white shadow-[0_10px_25px_rgba(217,147,10,0.18)]'
            : 'text-[#514b42] hover:bg-[#f9f1e3] hover:text-[#a96e05]' }}
    "
>
    <svg
        viewBox="0 0 24 24"
        class="h-[19px] w-[19px] shrink-0"
        fill="none"
        stroke="currentColor"
        stroke-width="1.8"
    >
        <path d="M20 12a2 2 0 0 0 0-4h-2.2a3.8 3.8 0 0 0-5.8-3 3.8 3.8 0 0 0-5.8 3H4a2 2 0 0 0 0 4h16Z"></path>
        <path d="M12 5v15"></path>
        <path d="M4 12h16v7H4z"></path>
    </svg>

    <span class="buyer-sidebar-label whitespace-nowrap">
        Rewards / Vouchers
    </span>
</a>


        {{-- MY ORDERS --}}
        <a
            href="{{ route('buyer.orders') }}"
            title="My Orders"
            data-buyer-sidebar-item
            class="
                flex items-center gap-3
                rounded-xl
                px-4 py-3.5
                text-[13px]
                transition-all duration-200
                {{ request()->routeIs('buyer.orders')
                    ? 'bg-[#d9930a] text-white shadow-[0_10px_25px_rgba(217,147,10,0.18)] font-semibold'
                    : 'text-[#514b42] hover:bg-[#f9f1e3] hover:text-[#a96e05] font-medium' }}
            "
        >

            <svg
                viewBox="0 0 24 24"
                class="h-[19px] w-[19px] shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path d="M5 7h14l-1 13H6L5 7Z"></path>
                <path d="M9 7a3 3 0 0 1 6 0"></path>
            </svg>

            <span class="buyer-sidebar-label whitespace-nowrap">
                My Orders
            </span>

        </a>


        {{-- CHAT / MESSAGING --}}
        <a
            href="{{ route('buyer.messages') }}"
            title="Chat / Messaging"
            data-buyer-sidebar-item
            class="
                flex items-center justify-between gap-3
                rounded-xl
                px-4 py-3.5
                text-[13px]
                transition-all duration-200
                {{ request()->routeIs('buyer.messages')
                    ? 'bg-[#d9930a] text-white shadow-[0_10px_25px_rgba(217,147,10,0.18)] font-semibold'
                    : 'text-[#514b42] hover:bg-[#f9f1e3] hover:text-[#a96e05] font-medium' }}
            "
        >

            <span class="flex items-center gap-3">

                <svg
                    viewBox="0 0 24 24"
                    class="h-[19px] w-[19px] shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M21 14a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v7Z"></path>
                    <path d="M8 10h8"></path>
                </svg>

                <span class="buyer-sidebar-label whitespace-nowrap">
                    Chat / Messaging
                </span>

            </span>


            {{-- UNREAD MESSAGE COUNT --}}
            <span
                id="buyerSidebarMessageCount"
                class="
                    buyer-sidebar-extra
                    hidden
                    min-w-[20px]
                    place-items-center
                    rounded-full
                    bg-[#d9930a]
                    px-1.5
                    py-0.5
                    text-[8px]
                    font-bold
                    text-white
                "
            >
                0
            </span>

        </a>


        {{-- ACCOUNT MANAGEMENT --}}
        <a
            href="{{ route('buyer.account') }}"
            title="Account Management"
            data-buyer-sidebar-item
            class="
                flex items-center gap-3
                rounded-xl
                px-4 py-3.5
                text-[13px]
                transition-all duration-200
                {{ request()->routeIs('buyer.account')
                    ? 'bg-[#d9930a] text-white shadow-[0_10px_25px_rgba(217,147,10,0.18)] font-semibold'
                    : 'text-[#514b42] hover:bg-[#f9f1e3] hover:text-[#a96e05] font-medium' }}
            "
        >

            <svg
                viewBox="0 0 24 24"
                class="h-[19px] w-[19px] shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <circle cx="12" cy="8" r="3.5"></circle>
                <path d="M5 20c.5-4.2 3-6.5 7-6.5s6.5 2.3 7 6.5"></path>
            </svg>

            <span class="buyer-sidebar-label whitespace-nowrap">
                Account Management
            </span>

        </a>

    </nav>


    {{-- =========================================================
         BOTTOM AREA — LOGOUT ONLY
    ========================================================== --}}
    <div
        id="buyerSidebarProfile"
        class="
            border-t border-[#eee4d3]
            bg-[#fffdf8]
            p-4
            transition-all duration-300
        "
    >

        <form
            id="buyerLogoutForm"
            method="POST"
            action="{{ route('buyer.logout') }}"
        >

            @csrf

            <button
                type="submit"
                title="Logout"
                data-buyer-sidebar-item
                class="
                    flex w-full
                    items-center gap-3
                    rounded-xl
                    px-4 py-3.5
                    text-left
                    text-[13px]
                    font-medium
                    text-[#514b42]
                    transition-all duration-200
                    hover:bg-red-50
                    hover:text-red-600
                "
            >

                <svg
                    viewBox="0 0 24 24"
                    class="h-[19px] w-[19px] shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M10 17l5-5-5-5"></path>
                    <path d="M15 12H3"></path>
                    <path d="M14 3h7v18h-7"></path>
                </svg>

                <span class="buyer-sidebar-label whitespace-nowrap">
                    Logout
                </span>

            </button>

        </form>

    </div>

</aside>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | CART COUNT
    |--------------------------------------------------------------------------
    */

    const cartCount =
        document.getElementById(
            'buyerSidebarCartCount'
        );


    function updateBuyerSidebarCartCount() {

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
    | MESSAGE COUNT
    |--------------------------------------------------------------------------
    |
    | Separate from the cart.
    |
    | Expected localStorage structure:
    |
    | sariBuyerMessages = [
    |     {
    |         id: 1,
    |         text: "Hello",
    |         read: false
    |     },
    |     {
    |         id: 2,
    |         text: "Your order is ready.",
    |         read: true
    |     }
    | ]
    |
    | Only unread messages are counted.
    |
    */

    const messageCount =
        document.getElementById(
            'buyerSidebarMessageCount'
        );


    function updateBuyerSidebarMessageCount() {

        if (!messageCount) {
            return;
        }


        let messages = [];


        try {

            messages =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerMessages'
                    ) || '[]'
                );


            if (!Array.isArray(messages)) {
                messages = [];
            }

        } catch (error) {

            messages = [];

        }


        const unreadCount =
            messages.filter(
                function (
                    message
                ) {

                    return (
                        message.read === false ||
                        message.read === 0 ||
                        message.is_read === false ||
                        message.is_read === 0
                    );

                }
            ).length;


        messageCount.textContent =
            unreadCount > 99
                ? '99+'
                : String(
                    unreadCount
                );


        messageCount.classList.toggle(
            'hidden',
            unreadCount === 0
        );


        messageCount.classList.toggle(
            'grid',
            unreadCount > 0
        );

    }


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    updateBuyerSidebarCartCount();

    updateBuyerSidebarMessageCount();


    /*
    |--------------------------------------------------------------------------
    | CART UPDATES
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'sariBuyerCartUpdated',
        function () {

            updateBuyerSidebarCartCount();

        }
    );


    window.addEventListener(
        'storage',
        function (event) {

            /*
            | Cart changed
            */

            if (
                event.key ===
                'sariBuyerCart'
            ) {

                updateBuyerSidebarCartCount();

            }


            /*
            | Messages changed
            */

            if (
                event.key ===
                'sariBuyerMessages'
            ) {

                updateBuyerSidebarMessageCount();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | MESSAGE UPDATE EVENT
    |--------------------------------------------------------------------------
    |
    | Your messaging page can dispatch this after a message is
    | received/read.
    |
    */

    window.addEventListener(
        'sariBuyerMessagesUpdated',
        function () {

            updateBuyerSidebarMessageCount();

        }
    );

});
</script>