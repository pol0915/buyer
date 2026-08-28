<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>@yield('title', 'SARI Buyer')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    }
                }
            }
        };
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        [data-buyer-scroll] {
            scrollbar-width: thin;
            scrollbar-color: #d8c7a7 transparent;
        }

        [data-buyer-scroll]::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        [data-buyer-scroll]::-webkit-scrollbar-track {
            background: transparent;
        }

        [data-buyer-scroll]::-webkit-scrollbar-thumb {
            background: #d8c7a7;
            border-radius: 999px;
        }

        body.buyer-sidebar-open {
            overflow: hidden;
        }

        body.buyer-modal-open {
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            body.buyer-sidebar-open {
                overflow: auto;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="m-0 min-h-screen bg-[#faf9f6] font-poppins text-[#1f1b16] antialiased">

    {{-- BUYER SIDEBAR --}}
    @include('components.buyer.sidebar')


    {{-- MOBILE SIDEBAR OVERLAY --}}
    <div
        id="buyerSidebarOverlay"
        class="
            fixed inset-0 z-40
            hidden
            bg-black/30
            backdrop-blur-[1px]
            lg:hidden
        "
    ></div>


    {{-- MAIN CONTENT --}}
    <div
        id="buyerMainContent"
        class="
            min-h-screen
            transition-all duration-300 ease-out
            lg:pl-[275px]
        "
    >
        @yield('content')
    </div>


    {{-- ============================================================
         LOGOUT CONFIRMATION MODAL
    ============================================================ --}}
    <div
        id="buyerLogoutModal"
        class="
            fixed inset-0 z-[200]
            hidden
            items-center justify-center
            bg-black/30
            p-4
            backdrop-blur-[2px]
        "
    >
        <div
            class="
                w-full max-w-[390px]
                rounded-[24px]
                border border-[#e9dfcf]
                bg-white
                p-6
                shadow-[0_30px_90px_rgba(38,30,18,0.20)]
            "
        >

            {{-- ICON --}}
            <div
                class="
                    mx-auto grid h-14 w-14
                    place-items-center
                    rounded-2xl
                    bg-[#fbf5e9]
                    text-[#a8731f]
                "
            >
                <svg
                    viewBox="0 0 24 24"
                    class="h-6 w-6"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path d="M10 17l5-5-5-5"></path>
                    <path d="M15 12H3"></path>
                    <path d="M14 3h7v18h-7"></path>
                </svg>
            </div>


            {{-- TEXT --}}
            <div class="mt-5 text-center">

                <h2 class="text-[16px] font-bold text-[#312b25]">
                    Log out?
                </h2>

                <p class="mt-2 text-[9px] leading-5 text-[#91887d]">
                    Are you sure you want to log out of your account?
                </p>

            </div>


            {{-- BUTTONS --}}
            <div class="mt-6 grid grid-cols-2 gap-2">

                <button
                    id="buyerCancelLogout"
                    type="button"
                    class="
                        h-11
                        rounded-xl
                        border border-[#e1d6c6]
                        bg-[#fcf8f1]
                        text-[9px] font-semibold
                        text-[#62594e]
                        transition
                        hover:bg-[#c99128]
                    "
                >
                    Cancel
                </button>


                <button
                    id="buyerConfirmLogout"
                    type="button"
                    class="
                        h-11
                        rounded-xl
                        border border-[#e1d6c6]
                        bg-[#fcf8f1]
                        text-[9px] font-semibold
                        text-[#62594e]
                        transition
                        hover:bg-[#c99128]
                    "
                >
                    Log Out
                </button>

            </div>

        </div>
    </div>


    {{-- ============================================================
         BUYER SIDEBAR SCRIPT
    ============================================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
            |--------------------------------------------------------------------------
            | SIDEBAR ELEMENTS
            |--------------------------------------------------------------------------
            */

            const sidebar =
                document.getElementById('buyerSidebar');

            const overlay =
                document.getElementById('buyerSidebarOverlay');

            const mobileMenuButton =
                document.getElementById('buyerMobileMenuButton');

            const sidebarClose =
                document.getElementById('buyerSidebarClose');

            const sidebarToggle =
                document.getElementById('buyerSidebarToggle');

            const sidebarCartButton =
                document.getElementById('buyerSidebarCartButton');

            const sidebarCartCount =
                document.getElementById('buyerSidebarCartCount');

            const mainContent =
                document.getElementById('buyerMainContent');


            /*
            |--------------------------------------------------------------------------
            | LOGOUT ELEMENTS
            |--------------------------------------------------------------------------
            */

            const logoutForm =
                document.getElementById('buyerLogoutForm');

            const logoutModal =
                document.getElementById('buyerLogoutModal');

            const cancelLogout =
                document.getElementById('buyerCancelLogout');

            const confirmLogout =
                document.getElementById('buyerConfirmLogout');


            let sidebarCollapsed = false;


            /*
            |--------------------------------------------------------------------------
            | MOBILE SIDEBAR
            |--------------------------------------------------------------------------
            */

            function openMobileSidebar() {

                if (!sidebar) {
                    return;
                }

                sidebar.classList.remove(
                    '-translate-x-full'
                );

                sidebar.classList.add(
                    'translate-x-0'
                );

                overlay?.classList.remove(
                    'hidden'
                );

                document.body.classList.add(
                    'buyer-sidebar-open'
                );

                mobileMenuButton?.setAttribute(
                    'aria-expanded',
                    'true'
                );
            }


            function closeMobileSidebar() {

                if (!sidebar) {
                    return;
                }

                if (window.innerWidth < 1024) {

                    sidebar.classList.remove(
                        'translate-x-0'
                    );

                    sidebar.classList.add(
                        '-translate-x-full'
                    );
                }

                overlay?.classList.add(
                    'hidden'
                );

                document.body.classList.remove(
                    'buyer-sidebar-open'
                );

                mobileMenuButton?.setAttribute(
                    'aria-expanded',
                    'false'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | DESKTOP SIDEBAR — COLLAPSE
            |--------------------------------------------------------------------------
            */

            function collapseDesktopSidebar() {

                if (!sidebar || !mainContent) {
                    return;
                }


                /*
                | Sidebar stays at the left edge.
                */
                sidebar.classList.remove(
                    'lg:-translate-x-[193px]'
                );

                sidebar.classList.add(
                    'lg:translate-x-0'
                );


                /*
                | Width: 275px → 82px
                */
                sidebar.classList.remove(
                    'lg:w-[275px]'
                );

                sidebar.classList.add(
                    'lg:w-[82px]'
                );


                /*
                | Main content follows the sidebar.
                */
                mainContent.classList.remove(
                    'lg:pl-[275px]'
                );

                mainContent.classList.add(
                    'lg:pl-[82px]'
                );


                /*
                | Hide labels.
                */
                const labels =
                    sidebar.querySelectorAll(
                        '.buyer-sidebar-label'
                    );

                labels.forEach(function (label) {

                    label.classList.add(
                        'lg:hidden'
                    );

                });


                /*
                | Hide badges and arrows.
                */
                const extras =
                    sidebar.querySelectorAll(
                        '.buyer-sidebar-extra'
                    );

                extras.forEach(function (extra) {

                    extra.classList.add(
                        'lg:hidden'
                    );

                });


                /*
                | Center sidebar items.
                */
                const items =
                    sidebar.querySelectorAll(
                        '[data-buyer-sidebar-item]'
                    );

                items.forEach(function (item) {

                    item.classList.add(
                        'lg:justify-center'
                    );

                    item.classList.remove(
                        'lg:justify-between'
                    );

                });


                /*
                | Compact profile padding.
                */
                const profile =
                    document.getElementById(
                        'buyerSidebarProfile'
                    );

                if (profile) {

                    profile.classList.add(
                        'lg:px-3'
                    );

                    profile.classList.remove(
                        'lg:px-4'
                    );
                }


                sidebarCollapsed = true;


                sidebarToggle?.setAttribute(
                    'aria-expanded',
                    'false'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | DESKTOP SIDEBAR — EXPAND
            |--------------------------------------------------------------------------
            */

            function expandDesktopSidebar() {

                if (!sidebar || !mainContent) {
                    return;
                }


                /*
                | Sidebar stays at the left edge.
                */
                sidebar.classList.remove(
                    'lg:-translate-x-[193px]'
                );

                sidebar.classList.add(
                    'lg:translate-x-0'
                );


                /*
                | Width: 82px → 275px
                */
                sidebar.classList.remove(
                    'lg:w-[82px]'
                );

                sidebar.classList.add(
                    'lg:w-[275px]'
                );


                /*
                | Restore main content spacing.
                */
                mainContent.classList.remove(
                    'lg:pl-[82px]'
                );

                mainContent.classList.add(
                    'lg:pl-[275px]'
                );


                /*
                | Show labels.
                */
                const labels =
                    sidebar.querySelectorAll(
                        '.buyer-sidebar-label'
                    );

                labels.forEach(function (label) {

                    label.classList.remove(
                        'lg:hidden'
                    );

                });


                /*
                | Show badges/arrows.
                */
                const extras =
                    sidebar.querySelectorAll(
                        '.buyer-sidebar-extra'
                    );

                extras.forEach(function (extra) {

                    extra.classList.remove(
                        'lg:hidden'
                    );

                });


                /*
                | Restore sidebar alignment.
                */
                const items =
                    sidebar.querySelectorAll(
                        '[data-buyer-sidebar-item]'
                    );

                items.forEach(function (item) {

                    item.classList.remove(
                        'lg:justify-center'
                    );

                });


                /*
                | Restore profile padding.
                */
                const profile =
                    document.getElementById(
                        'buyerSidebarProfile'
                    );

                if (profile) {

                    profile.classList.remove(
                        'lg:px-3'
                    );

                    profile.classList.add(
                        'lg:px-4'
                    );
                }


                sidebarCollapsed = false;


                sidebarToggle?.setAttribute(
                    'aria-expanded',
                    'true'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | CART COUNT
            |--------------------------------------------------------------------------
            */

            function syncBuyerSidebarCart() {

                let total = 0;


                try {

                    const cart =
                        JSON.parse(
                            localStorage.getItem(
                                'sariBuyerCart'
                            ) || '[]'
                        );


                    total =
                        cart.reduce(
                            function (sum, item) {

                                return sum +
                                    Number(
                                        item.quantity || 0
                                    );

                            },
                            0
                        );

                } catch (error) {

                    total = 0;
                }


                if (!sidebarCartCount) {
                    return;
                }


                sidebarCartCount.textContent =
                    total > 99
                        ? '99+'
                        : String(total);


                sidebarCartCount.classList.toggle(
                    'hidden',
                    total === 0
                );


                sidebarCartCount.classList.toggle(
                    'grid',
                    total > 0
                );
            }


            /*
            |--------------------------------------------------------------------------
            | LOGOUT MODAL
            |--------------------------------------------------------------------------
            */

            function openLogoutModal() {

                if (!logoutModal) {
                    return;
                }


                /*
                | Close mobile sidebar first.
                */
                closeMobileSidebar();


                logoutModal.classList.remove(
                    'hidden'
                );

                logoutModal.classList.add(
                    'flex'
                );


                document.body.classList.add(
                    'buyer-modal-open'
                );
            }


            function closeLogoutModal() {

                if (!logoutModal) {
                    return;
                }


                logoutModal.classList.remove(
                    'flex'
                );

                logoutModal.classList.add(
                    'hidden'
                );


                document.body.classList.remove(
                    'buyer-modal-open'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | EVENT LISTENERS — SIDEBAR
            |--------------------------------------------------------------------------
            */

            mobileMenuButton?.addEventListener(
                'click',
                function () {

                    openMobileSidebar();

                }
            );


            sidebarClose?.addEventListener(
                'click',
                function () {

                    closeMobileSidebar();

                }
            );


            overlay?.addEventListener(
                'click',
                function () {

                    closeMobileSidebar();

                }
            );


            sidebarToggle?.addEventListener(
                'click',
                function () {

                    if (sidebarCollapsed) {

                        expandDesktopSidebar();

                    } else {

                        collapseDesktopSidebar();

                    }

                }
            );


            /*
            |--------------------------------------------------------------------------
            | SIDEBAR CART
            |--------------------------------------------------------------------------
            */

            sidebarCartButton?.addEventListener(
                'click',
                function () {

                    window.location.href =
                        "{{ route('buyer.cart') }}";

                }
            );


            /*
            |--------------------------------------------------------------------------
            | MOBILE SIDEBAR LINKS
            |--------------------------------------------------------------------------
            */

            document
                .querySelectorAll(
                    '[data-buyer-sidebar-item]'
                )
                .forEach(
                    function (item) {

                        item.addEventListener(
                            'click',
                            function () {

                                if (
                                    window.innerWidth < 1024
                                ) {

                                    /*
                                    | Do not close the logout
                                    | confirmation unexpectedly.
                                    */
                                    if (
                                        item.closest(
                                            '#buyerLogoutForm'
                                        )
                                    ) {
                                        return;
                                    }


                                    closeMobileSidebar();
                                }

                            }
                        );

                    }
                );


            /*
            |--------------------------------------------------------------------------
            | CART STORAGE SYNC
            |--------------------------------------------------------------------------
            */

            window.addEventListener(
                'storage',
                function (event) {

                    if (
                        event.key ===
                        'sariBuyerCart'
                    ) {

                        syncBuyerSidebarCart();

                    }

                }
            );


            /*
            |--------------------------------------------------------------------------
            | LOGOUT — SHOW CONFIRMATION
            |--------------------------------------------------------------------------
            */

            logoutForm?.addEventListener(
                'submit',
                function (event) {

                    /*
                    | Prevent immediate logout.
                    */
                    event.preventDefault();


                    openLogoutModal();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | LOGOUT — CANCEL
            |--------------------------------------------------------------------------
            */

            cancelLogout?.addEventListener(
                'click',
                function () {

                    closeLogoutModal();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | LOGOUT — CONFIRM
            |--------------------------------------------------------------------------
            */

            confirmLogout?.addEventListener(
                'click',
                function () {

                    if (!logoutForm) {
                        return;
                    }


                    /*
                    | Now actually submit the
                    | POST /buyer/logout form.
                    */
                    logoutForm.submit();

                }
            );


            /*
            |--------------------------------------------------------------------------
            | LOGOUT — CLICK OUTSIDE
            |--------------------------------------------------------------------------
            */

            logoutModal?.addEventListener(
                'click',
                function (event) {

                    if (
                        event.target ===
                        logoutModal
                    ) {

                        closeLogoutModal();

                    }

                }
            );


            /*
            |--------------------------------------------------------------------------
            | ESCAPE KEY
            |--------------------------------------------------------------------------
            */

            document.addEventListener(
                'keydown',
                function (event) {

                    if (
                        event.key === 'Escape'
                    ) {

                        if (
                            logoutModal &&
                            !logoutModal.classList.contains(
                                'hidden'
                            )
                        ) {

                            closeLogoutModal();

                        }

                    }

                }
            );


            /*
            |--------------------------------------------------------------------------
            | WINDOW RESIZE
            |--------------------------------------------------------------------------
            */

            window.addEventListener(
                'resize',
                function () {

                    /*
                    | DESKTOP
                    */
                    if (
                        window.innerWidth >= 1024
                    ) {

                        overlay?.classList.add(
                            'hidden'
                        );

                        document.body.classList.remove(
                            'buyer-sidebar-open'
                        );

                        mobileMenuButton?.setAttribute(
                            'aria-expanded',
                            'false'
                        );


                        if (sidebarCollapsed) {

                            collapseDesktopSidebar();

                        } else {

                            expandDesktopSidebar();

                        }

                        return;
                    }


                    /*
                    | MOBILE
                    */

                    sidebar?.classList.remove(
                        'lg:w-[82px]',
                        'lg:w-[275px]'
                    );


                    sidebar?.classList.remove(
                        'lg:translate-x-0',
                        'lg:-translate-x-[193px]'
                    );


                    if (
                        !sidebar?.classList.contains(
                            'translate-x-0'
                        )
                    ) {

                        sidebar?.classList.add(
                            '-translate-x-full'
                        );

                    }


                    const items =
                        sidebar?.querySelectorAll(
                            '[data-buyer-sidebar-item]'
                        );


                    items?.forEach(
                        function (item) {

                            item.classList.remove(
                                'lg:justify-center',
                                'lg:justify-between'
                            );

                        }
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | INITIALIZE
            |--------------------------------------------------------------------------
            */

            syncBuyerSidebarCart();


            if (
                window.innerWidth >= 1024
            ) {

                expandDesktopSidebar();

            } else {

                closeMobileSidebar();

            }

        });
    </script>


    @stack('scripts')

</body>
</html>