@extends('layouts.buyer')

@section('title', 'Chat / Messaging — SARI')

@section('page-title', 'Chat / Messaging')

@section('content')

@include('components.buyer.header')

@php

    $buyerEmail = session(
        'buyer_email',
        'buyer@gmail.com'
    );

    $defaultConversations = [

        [
            'id' => 1,
            'seller' => 'SARI Seller Store',
            'initials' => 'SS',
            'last_message' => 'Your order has been prepared and is ready for pickup.',
            'time' => '10:42 AM',
            'unread' => 2,
            'online' => true,
        ],

        [
            'id' => 2,
            'seller' => 'Everyday Essentials PH',
            'initials' => 'EE',
            'last_message' => 'Yes, the item is still available.',
            'time' => 'Yesterday',
            'unread' => 0,
            'online' => false,
        ],

        [
            'id' => 3,
            'seller' => 'Glow & Care Shop',
            'initials' => 'GC',
            'last_message' => 'Thank you for your purchase!',
            'time' => 'Mon',
            'unread' => 0,
            'online' => true,
        ],

    ];

@endphp


<main class="mx-auto flex w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">

    <section
        class="
            flex min-h-[calc(100vh-170px)]
            w-full overflow-hidden
            rounded-[22px]
            border border-[#ebe4da]
            bg-white
        "
    >

        {{-- =====================================================
             CONVERSATION LIST
        ====================================================== --}}
        <aside
            id="buyerConversationSidebar"
            class="
                flex w-full shrink-0
                flex-col
                border-r border-[#eee8df]
                bg-[#fffdf9]
                md:w-[320px]
                xl:w-[350px]
            "
        >

            {{-- LIST HEADER --}}
            <div class="border-b border-[#eee8df] p-5">

                <div class="flex items-start justify-between gap-3">

                    <div>

                        <div
                            class="
                                inline-flex items-center gap-2
                                rounded-full
                                border border-[#eadfc9]
                                bg-[#fbf5e9]
                                px-2.5 py-1
                                text-[8px]
                                font-semibold
                                uppercase
                                tracking-[0.12em]
                                text-[#a8731f]
                            "
                        >
                            Buyer
                        </div>

                        <h1
                            class="
                                mt-3
                                text-[17px]
                                font-bold
                                tracking-[-0.025em]
                                text-[#28221b]
                            "
                        >
                            Messages
                        </h1>

                        <p class="mt-1 text-[9px] leading-4 text-[#91887d]">
                            Conversations with sellers.
                        </p>

                    </div>

                    <span
                        id="buyerUnreadTotal"
                        class="
                            hidden
                            min-w-8
                            place-items-center
                            rounded-full
                            bg-[#d9930a]
                            px-2 py-1.5
                            text-[8px]
                            font-bold
                            text-white
                        "
                    >
                        0
                    </span>

                </div>


                {{-- SEARCH --}}
                <div class="relative mt-4">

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
                        id="buyerConversationSearch"
                        type="search"
                        placeholder="Search conversations..."
                        class="
                            h-10 w-full
                            rounded-xl
                            border border-[#e6dfd5]
                            bg-white
                            pl-10 pr-4
                            text-[9px]
                            outline-none
                            placeholder:text-[#a89f92]
                            focus:border-[#c99a3d]
                            focus:ring-4
                            focus:ring-[#c99a3d]/10
                        "
                    >

                </div>

            </div>


            {{-- CONVERSATIONS --}}
            <div
                id="buyerConversationList"
                class="flex-1 overflow-y-auto"
            ></div>


            {{-- EMPTY CONVERSATIONS --}}
            <div
                id="buyerConversationEmpty"
                class="hidden px-5 py-12 text-center"
            >

                <div
                    class="
                        mx-auto grid h-12 w-12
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
                        <path d="M21 14a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v7Z"></path>
                    </svg>

                </div>

                <p class="mt-4 text-[10px] font-semibold text-[#4f473e]">
                    No conversations found
                </p>

                <p class="mt-1 text-[8px] leading-4 text-[#958c80]">
                    Try another seller name.
                </p>

            </div>

        </aside>


        {{-- =====================================================
             CHAT PANEL
        ====================================================== --}}
        <section
            id="buyerChatPanel"
            class="hidden min-w-0 flex-1 flex-col md:flex"
        >

            {{-- CHAT HEADER --}}
            <header
                class="
                    flex min-h-[78px]
                    items-center justify-between
                    gap-4
                    border-b border-[#eee8df]
                    bg-white
                    px-5
                    sm:px-6
                "
            >

                <div class="flex min-w-0 items-center gap-3">

                    {{-- MOBILE BACK --}}
                    <button
                        id="buyerChatBack"
                        type="button"
                        class="
                            grid h-9 w-9 shrink-0
                            place-items-center
                            rounded-xl
                            border border-[#e8dfd0]
                            bg-white
                            text-[#675f55]
                            transition
                            hover:bg-[#fcf8f1]
                            hover:text-[#a8731f]
                            md:hidden
                        "
                        aria-label="Back to conversations"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path d="m15 18-6-6 6-6"></path>
                        </svg>
                    </button>


                    {{-- SELLER AVATAR --}}
                    <div
                        id="activeSellerAvatar"
                        class="
                            grid h-10 w-10 shrink-0
                            place-items-center
                            rounded-full
                            bg-[#d9930a]
                            text-[9px]
                            font-bold
                            text-white
                        "
                    >
                        SS
                    </div>


                    <div class="min-w-0">

                        <div class="flex items-center gap-2">

                            <h2
                                id="activeSellerName"
                                class="
                                    truncate
                                    text-[11px]
                                    font-bold
                                    text-[#312b25]
                                "
                            >
                                SARI Seller Store
                            </h2>

                            <span
                                id="activeSellerStatus"
                                class="
                                    hidden
                                    items-center
                                    gap-1.5
                                    rounded-full
                                    bg-[#eef6f1]
                                    px-2 py-1
                                    text-[7px]
                                    font-semibold
                                    text-[#56816a]
                                "
                            >
                                <span class="h-1.5 w-1.5 rounded-full bg-[#56816a]"></span>
                                Online
                            </span>

                        </div>

                        <p
                            id="activeSellerSubtitle"
                            class="mt-1 text-[8px] text-[#91887d]"
                        >
                            Seller conversation
                        </p>

                    </div>

                </div>


                <a
                    href="{{ route('buyer.products') }}"
                    class="
                        hidden h-9
                        items-center justify-center
                        rounded-xl
                        border border-[#e1d7c8]
                        bg-white
                        px-3
                        text-[8px]
                        font-semibold
                        text-[#62594e]
                        transition
                        hover:bg-[#fcf8f1]
                        sm:inline-flex
                    "
                >
                    Shop Products
                </a>

            </header>


            {{-- =================================================
                 MESSAGE AREA
            ================================================== --}}
            <div
                id="buyerMessageList"
                class="
                    flex-1
                    overflow-y-auto
                    bg-[#fcfaf7]
                    px-4
                    py-4
                    sm:px-6
                    sm:py-5
                "
            ></div>


            {{-- EMPTY CHAT --}}
            <div
                id="buyerChatEmpty"
                class="
                    hidden
                    flex-1
                    items-center
                    justify-center
                    bg-[#fcfaf7]
                    px-6
                    py-12
                    text-center
                "
            >

                <div class="max-w-[400px]">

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
                            <path d="M21 14a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v7Z"></path>
                            <path d="M8 10h8"></path>
                            <path d="M8 14h5"></path>
                        </svg>
                    </div>

                    <h2 class="mt-4 text-[13px] font-bold text-[#403930]">
                        Select a conversation
                    </h2>

                    <p class="mt-2 text-[9px] leading-5 text-[#958c80]">
                        Select a seller from the list to view your conversation.
                    </p>

                </div>

            </div>


            {{-- =================================================
                 MESSAGE COMPOSER
            ================================================== --}}
            <form
                id="buyerMessageForm"
                class="
                    hidden
                    border-t border-[#eee8df]
                    bg-white
                    p-4
                    sm:p-5
                "
            >

                <div class="flex items-end gap-2">

                    <textarea
                        id="buyerMessageInput"
                        rows="1"
                        maxlength="500"
                        placeholder="Type a message..."
                        class="
                            min-h-[44px]
                            max-h-[120px]
                            flex-1
                            resize-none
                            rounded-xl
                            border border-[#e6dfd5]
                            bg-[#fcfbf9]
                            px-4 py-3
                            text-[9px]
                            leading-5
                            outline-none
                            placeholder:text-[#a89f92]
                            focus:border-[#c99a3d]
                            focus:ring-4
                            focus:ring-[#c99a3d]/10
                        "
                    ></textarea>


                    <button
                        id="buyerSendMessage"
                        type="submit"
                        class="
                            grid h-11 w-11 shrink-0
                            place-items-center
                            rounded-xl
                            bg-[#c99128]
                            text-white
                            shadow-[0_8px_18px_rgba(201,145,40,0.16)]
                            transition
                            hover:-translate-y-0.5
                            hover:bg-[#b47e1e]
                        "
                        aria-label="Send message"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path d="M22 2 11 13"></path>
                            <path d="m22 2-7 20-4-9-9-4Z"></path>
                        </svg>

                    </button>

                </div>


                <p class="mt-2 text-right text-[7px] text-[#a1988d]">
                    Maximum 500 characters
                </p>

            </form>

        </section>

    </section>

</main>


{{-- =============================================================
     TOAST
============================================================== --}}
<div
    id="buyerMessageToast"
    class="
        pointer-events-none
        fixed right-4 top-24 z-[120]
        hidden
        w-[calc(100%-2rem)]
        max-w-[340px]
        translate-y-2
        rounded-[16px]
        border border-[#e8ddca]
        bg-white
        p-4
        opacity-0
        shadow-[0_18px_45px_rgba(55,43,25,0.16)]
        transition-all duration-300
        sm:right-6
    "
>

    <div class="flex gap-3">

        <div
            class="
                grid h-10 w-10 shrink-0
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


        <div class="min-w-0">

            <p class="text-[9px] font-bold text-[#3d362d]">
                Message Sent
            </p>

            <p
                id="buyerMessageToastText"
                class="mt-1 text-[8px] leading-4 text-[#7f766a]"
            >
                Your message has been sent.
            </p>

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | DEFAULT CONVERSATIONS
    |--------------------------------------------------------------------------
    */

    const defaultConversations =
        @json($defaultConversations);


    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const conversationList =
        document.getElementById(
            'buyerConversationList'
        );


    const conversationEmpty =
        document.getElementById(
            'buyerConversationEmpty'
        );


    const conversationSearch =
        document.getElementById(
            'buyerConversationSearch'
        );


    const chatPanel =
        document.getElementById(
            'buyerChatPanel'
        );


    const buyerChatEmpty =
        document.getElementById(
            'buyerChatEmpty'
        );


    const messageList =
        document.getElementById(
            'buyerMessageList'
        );


    const messageForm =
        document.getElementById(
            'buyerMessageForm'
        );


    const messageInput =
        document.getElementById(
            'buyerMessageInput'
        );


    const activeSellerAvatar =
        document.getElementById(
            'activeSellerAvatar'
        );


    const activeSellerName =
        document.getElementById(
            'activeSellerName'
        );


    const activeSellerStatus =
        document.getElementById(
            'activeSellerStatus'
        );


    const activeSellerSubtitle =
        document.getElementById(
            'activeSellerSubtitle'
        );


    const unreadTotal =
        document.getElementById(
            'buyerUnreadTotal'
        );


    const chatBack =
        document.getElementById(
            'buyerChatBack'
        );


    /*
    |--------------------------------------------------------------------------
    | STATE
    |--------------------------------------------------------------------------
    */

    let conversations = [];

    let activeConversationId =
        null;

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
            value || ''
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


    function formatMessageTime(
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

            return '';

        }


        return date.toLocaleTimeString(
            'en-PH',
            {
                hour: 'numeric',
                minute: '2-digit'
            }
        );
    }


    function getConversationStorageKey() {

        return 'sariBuyerConversations';

    }


    function showToast(
        message
    ) {

        const toast =
            document.getElementById(
                'buyerMessageToast'
            );


        const text =
            document.getElementById(
                'buyerMessageToastText'
            );


        if (!toast) {
            return;
        }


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
    | DEFAULT MESSAGES
    |--------------------------------------------------------------------------
    */

    function createDefaultMessages(
        conversation
    ) {

        const now =
            Date.now();


        if (
            conversation.id ===
            1
        ) {

            return [

                {
                    id: 1,

                    sender:
                        'seller',

                    text:
                        'Hello! Thank you for shopping with SARI Seller Store.',

                    created_at:
                        new Date(
                            now -
                            1000 * 60 * 50
                        ).toISOString()
                },

                {
                    id: 2,

                    sender:
                        'buyer',

                    text:
                        'Hi! I wanted to ask about my order.',

                    created_at:
                        new Date(
                            now -
                            1000 * 60 * 42
                        ).toISOString()
                },

                {
                    id: 3,

                    sender:
                        'seller',

                    text:
                        'Your order has been prepared and is ready for pickup.',

                    created_at:
                        new Date(
                            now -
                            1000 * 60 * 35
                        ).toISOString()
                }

            ];

        }


        if (
            conversation.id ===
            2
        ) {

            return [

                {
                    id: 1,

                    sender:
                        'seller',

                    text:
                        'Yes, the item is still available.',

                    created_at:
                        new Date(
                            now -
                            1000 *
                            60 *
                            60 *
                            24
                        ).toISOString()
                }

            ];

        }


        return [

            {
                id: 1,

                sender:
                    'seller',

                text:
                    'Thank you for your purchase!',

                created_at:
                    new Date(
                        now -
                        1000 *
                        60 *
                        60 *
                        48
                    ).toISOString()
            }

        ];

    }


    /*
    |--------------------------------------------------------------------------
    | LOAD CONVERSATIONS
    |--------------------------------------------------------------------------
    */

    function loadConversations() {

        try {

            const saved =
                JSON.parse(
                    localStorage.getItem(
                        getConversationStorageKey()
                    ) || 'null'
                );


            if (
                Array.isArray(
                    saved
                ) &&
                saved.length > 0
            ) {

                conversations =
                    saved;

                return;
            }

        } catch (error) {

            // Fall back to defaults.

        }


        conversations =
            defaultConversations.map(
                function (
                    conversation
                ) {

                    return {

                        ...conversation,

                        messages:
                            createDefaultMessages(
                                conversation
                            )

                    };

                }
            );


        saveConversations();

    }


    /*
    |--------------------------------------------------------------------------
    | SAVE CONVERSATIONS
    |--------------------------------------------------------------------------
    */

    function saveConversations() {

        localStorage.setItem(
            getConversationStorageKey(),
            JSON.stringify(
                conversations
            )
        );


        window.dispatchEvent(
            new Event(
                'sariBuyerMessagesUpdated'
            )
        );

    }


    /*
    |--------------------------------------------------------------------------
    | UNREAD TOTAL
    |--------------------------------------------------------------------------
    */

    function updateUnreadTotal() {

        const total =
            conversations.reduce(
                function (
                    sum,
                    conversation
                ) {

                    return sum +
                        Number(
                            conversation.unread ||
                            0
                        );

                },
                0
            );


        unreadTotal.textContent =
            total > 99
                ? '99+'
                : String(
                    total
                );


        unreadTotal.classList.toggle(
            'hidden',
            total === 0
        );


        unreadTotal.classList.toggle(
            'grid',
            total > 0
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CONVERSATION LIST
    |--------------------------------------------------------------------------
    */

    function renderConversationList() {

        const query =
            (
                conversationSearch.value ||
                ''
            )
            .trim()
            .toLowerCase();


        const filtered =
            conversations.filter(
                function (
                    conversation
                ) {

                    return (
                        conversation.seller
                            .toLowerCase()
                            .includes(
                                query
                            )
                        ||
                        conversation.last_message
                            .toLowerCase()
                            .includes(
                                query
                            )
                    );

                }
            );


        if (
            filtered.length ===
            0
        ) {

            conversationList.innerHTML =
                '';


            conversationEmpty.classList.remove(
                'hidden'
            );


            return;

        }


        conversationEmpty.classList.add(
            'hidden'
        );


        conversationList.innerHTML =
            '';


        filtered.forEach(
            function (
                conversation
            ) {

                const active =
                    String(
                        conversation.id
                    ) ===
                    String(
                        activeConversationId
                    );


                const item =
                    document.createElement(
                        'button'
                    );


                item.type =
                    'button';


                item.className =
                    [
                        'flex',
                        'w-full',
                        'items-start',
                        'gap-3',
                        'border-b',
                        'border-[#eee8df]',
                        'px-5',
                        'py-4',
                        'text-left',
                        'transition',
                        active
                            ? 'bg-[#fbf5e9]'
                            : 'bg-transparent hover:bg-[#fcf8f1]'
                    ].join(' ');


                item.innerHTML =
                    `
                        <div class="
                            relative
                            grid h-11 w-11 shrink-0
                            place-items-center
                            rounded-full
                            bg-[#d9930a]
                            text-[9px]
                            font-bold
                            text-white
                        ">
                            ${escapeHtml(
                                conversation.initials
                            )}

                            ${
                                conversation.online
                                    ? `
                                        <span
                                            class="
                                                absolute
                                                bottom-0
                                                right-0
                                                h-3
                                                w-3
                                                rounded-full
                                                border-2
                                                border-[#fffdf9]
                                                bg-[#56816a]
                                            "
                                        ></span>
                                    `
                                    : ''
                            }
                        </div>


                        <div class="min-w-0 flex-1">

                            <div class="flex items-start justify-between gap-2">

                                <p class="
                                    truncate
                                    text-[10px]
                                    font-bold
                                    ${
                                        active
                                            ? 'text-[#a8731f]'
                                            : 'text-[#3d3730]'
                                    }
                                ">
                                    ${escapeHtml(
                                        conversation.seller
                                    )}
                                </p>


                                <span class="
                                    shrink-0
                                    text-[7px]
                                    text-[#a1988d]
                                ">
                                    ${escapeHtml(
                                        conversation.time
                                    )}
                                </span>

                            </div>


                            <div class="
                                mt-1
                                flex
                                items-center
                                justify-between
                                gap-2
                            ">

                                <p class="
                                    line-clamp-2
                                    text-[8px]
                                    leading-4
                                    ${
                                        conversation.unread > 0
                                            ? 'font-semibold text-[#544c43]'
                                            : 'text-[#958c80]'
                                    }
                                ">
                                    ${escapeHtml(
                                        conversation.last_message
                                    )}
                                </p>


                                ${
                                    Number(
                                        conversation.unread ||
                                        0
                                    ) > 0
                                        ? `
                                            <span
                                                class="
                                                    grid h-5
                                                    min-w-5
                                                    shrink-0
                                                    place-items-center
                                                    rounded-full
                                                    bg-[#d9930a]
                                                    px-1.5
                                                    text-[7px]
                                                    font-bold
                                                    text-white
                                                "
                                            >
                                                ${
                                                    conversation.unread > 99
                                                        ? '99+'
                                                        : conversation.unread
                                                }
                                            </span>
                                        `
                                        : ''
                                }

                            </div>

                        </div>
                    `;


                item.addEventListener(
                    'click',
                    function () {

                        openConversation(
                            conversation.id
                        );

                    }
                );


                conversationList.appendChild(
                    item
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | OPEN CONVERSATION
    |--------------------------------------------------------------------------
    */

    function openConversation(
        conversationId
    ) {

        const conversation =
            conversations.find(
                function (
                    item
                ) {

                    return String(
                        item.id
                    ) ===
                    String(
                        conversationId
                    );

                }
            );


        if (!conversation) {
            return;
        }


        activeConversationId =
            conversation.id;


        conversation.unread =
            0;


        saveConversations();


        updateUnreadTotal();


        renderConversationList();


        renderActiveConversation(
            conversation
        );


        if (
            window.innerWidth <
            768
        ) {

            document
                .getElementById(
                    'buyerConversationSidebar'
                )
                .classList.add(
                    'hidden'
                );


            chatPanel.classList.remove(
                'hidden'
            );


            chatPanel.classList.add(
                'flex'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | RENDER ACTIVE CONVERSATION
    |--------------------------------------------------------------------------
    */

    function renderActiveConversation(
        conversation
    ) {

        buyerChatEmpty.classList.add(
            'hidden'
        );


        messageList.classList.remove(
            'hidden'
        );


        messageForm.classList.remove(
            'hidden'
        );


        activeSellerAvatar.textContent =
            conversation.initials;


        activeSellerName.textContent =
            conversation.seller;


        activeSellerSubtitle.textContent =
            conversation.online
                ? 'Online • Seller'
                : 'Seller';


        if (
            conversation.online
        ) {

            activeSellerStatus.classList.remove(
                'hidden'
            );

            activeSellerStatus.classList.add(
                'inline-flex'
            );

        } else {

            activeSellerStatus.classList.add(
                'hidden'
            );

            activeSellerStatus.classList.remove(
                'inline-flex'
            );

        }


        messageList.innerHTML =
            '';


        /*
        | Conversation separator
        */

        const separator =
            document.createElement(
                'div'
            );


        separator.className =
            'flex items-center gap-3 py-2';


        const separatorLineLeft =
            document.createElement(
                'div'
            );


        separatorLineLeft.className =
            'h-px flex-1 bg-[#e9e1d5]';


        const separatorText =
            document.createElement(
                'span'
            );


        separatorText.className =
            'text-[7px] font-semibold uppercase tracking-[0.1em] text-[#a1988d]';


        separatorText.textContent =
            'Conversation';


        const separatorLineRight =
            document.createElement(
                'div'
            );


        separatorLineRight.className =
            'h-px flex-1 bg-[#e9e1d5]';


        separator.appendChild(
            separatorLineLeft
        );


        separator.appendChild(
            separatorText
        );


        separator.appendChild(
            separatorLineRight
        );


        messageList.appendChild(
            separator
        );


        conversation.messages
            .forEach(
                function (
                    message
                ) {

                    appendMessageBubble(
                        message
                    );

                }
            );


        requestAnimationFrame(
            function () {

                messageList.scrollTop =
                    messageList.scrollHeight;

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | MESSAGE BUBBLE
    |--------------------------------------------------------------------------
    |
    | This is the important fix.
    |
    | We DO NOT put the message text inside a large HTML template.
    | Instead, textContent is used so indentation/newlines around
    | the HTML do not become whitespace inside the bubble.
    |
    | The bubble also uses:
    |
    |     w-fit
    |     max-w-[58%]
    |     sm:max-w-[52%]
    |     lg:max-w-[48%]
    |
    | so it behaves more like Messenger/Shopee.
    |
    */

    function appendMessageBubble(
        message
    ) {

        const isBuyer =
            message.sender ===
            'buyer';


        /*
        | Outer row
        */

        const wrapper =
            document.createElement(
                'div'
            );


        wrapper.className =
            isBuyer
                ? 'mb-2 flex w-full justify-end'
                : 'mb-2 flex w-full justify-start';


        /*
        | Bubble + timestamp container
        */

        const bubbleContainer =
            document.createElement(
                'div'
            );


        bubbleContainer.className =
            [
                'w-fit',
                'max-w-[58%]',
                'sm:max-w-[52%]',
                'lg:max-w-[48%]'
            ].join(' ');


        /*
        | Bubble
        */

        const bubble =
            document.createElement(
                'div'
            );


        if (isBuyer) {

            bubble.className =
                [
                    'rounded-[18px]',
                    'rounded-br-[6px]',
                    'bg-[#c99128]',
                    'px-4',
                    'py-2.5',
                    'text-white',
                    'shadow-[0_2px_7px_rgba(80,60,25,0.06)]'
                ].join(' ');

        } else {

            bubble.className =
                [
                    'rounded-[18px]',
                    'rounded-bl-[6px]',
                    'border',
                    'border-[#e8e0d5]',
                    'bg-white',
                    'px-4',
                    'py-2.5',
                    'text-[#514a41]',
                    'shadow-[0_2px_7px_rgba(60,47,28,0.05)]'
                ].join(' ');

        }


        /*
        | Message text
        */

        const messageText =
            document.createElement(
                'p'
            );


        messageText.className =
            [
                'whitespace-pre-wrap',
                'break-words',
                'text-[9px]',
                'leading-[1.5]'
            ].join(' ');


        /*
        | IMPORTANT:
        | trim() prevents accidental indentation/blank spaces.
        */

        messageText.textContent =
            String(
                message.text || ''
            ).trim();


        bubble.appendChild(
            messageText
        );


        /*
        | Timestamp
        */

        const timestamp =
            document.createElement(
                'p'
            );


        timestamp.className =
            isBuyer
                ? 'mt-1 px-1 text-right text-[7px] leading-3 text-[#a1988d]'
                : 'mt-1 px-1 text-left text-[7px] leading-3 text-[#a1988d]';


        timestamp.textContent =
            formatMessageTime(
                message.created_at
            );


        /*
        | Build
        */

        bubbleContainer.appendChild(
            bubble
        );


        bubbleContainer.appendChild(
            timestamp
        );


        wrapper.appendChild(
            bubbleContainer
        );


        messageList.appendChild(
            wrapper
        );

    }


    /*
    |--------------------------------------------------------------------------
    | SEND MESSAGE
    |--------------------------------------------------------------------------
    */

    messageForm.addEventListener(
        'submit',
        function (
            event
        ) {

            event.preventDefault();


            const text =
                messageInput.value.trim();


            if (!text) {
                return;
            }


            if (
                !activeConversationId
            ) {

                return;

            }


            const conversation =
                conversations.find(
                    function (
                        item
                    ) {

                        return String(
                            item.id
                        ) ===
                        String(
                            activeConversationId
                        );

                    }
                );


            if (!conversation) {
                return;
            }


            const message = {

                id:
                    Date.now(),

                sender:
                    'buyer',

                text:
                    text,

                created_at:
                    new Date().toISOString()

            };


            conversation.messages.push(
                message
            );


            conversation.last_message =
                text;


            conversation.time =
                'Just now';


            saveConversations();


            renderConversationList();


            renderActiveConversation(
                conversation
            );


            messageInput.value =
                '';


            autoResizeTextarea();


            showToast(
                'Your message has been sent.'
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | ENTER TO SEND
    |--------------------------------------------------------------------------
    */

    messageInput.addEventListener(
        'keydown',
        function (
            event
        ) {

            if (
                event.key ===
                'Enter' &&
                !event.shiftKey
            ) {

                event.preventDefault();

                messageForm.requestSubmit();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | TEXTAREA AUTO RESIZE
    |--------------------------------------------------------------------------
    */

    function autoResizeTextarea() {

        messageInput.style.height =
            'auto';


        messageInput.style.height =
            `${Math.min(
                messageInput.scrollHeight,
                120
            )}px`;

    }


    messageInput.addEventListener(
        'input',
        autoResizeTextarea
    );


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    conversationSearch.addEventListener(
        'input',
        function () {

            renderConversationList();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | MOBILE BACK
    |--------------------------------------------------------------------------
    */

    chatBack.addEventListener(
        'click',
        function () {

            chatPanel.classList.add(
                'hidden'
            );


            chatPanel.classList.remove(
                'flex'
            );


            document
                .getElementById(
                    'buyerConversationSidebar'
                )
                .classList.remove(
                    'hidden'
                );


            activeConversationId =
                null;


            renderConversationList();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | RESIZE
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'resize',
        function () {

            const conversationSidebar =
                document.getElementById(
                    'buyerConversationSidebar'
                );


            if (
                window.innerWidth >=
                768
            ) {

                conversationSidebar.classList.remove(
                    'hidden'
                );


                chatPanel.classList.remove(
                    'hidden'
                );


                chatPanel.classList.add(
                    'flex'
                );


                if (
                    activeConversationId
                ) {

                    const conversation =
                        conversations.find(
                            function (
                                item
                            ) {

                                return String(
                                    item.id
                                ) ===
                                String(
                                    activeConversationId
                                );

                            }
                        );


                    if (conversation) {

                        renderActiveConversation(
                            conversation
                        );

                    }

                }

            } else {

                if (
                    !activeConversationId
                ) {

                    chatPanel.classList.add(
                        'hidden'
                    );


                    chatPanel.classList.remove(
                        'flex'
                    );


                    conversationSidebar.classList.remove(
                        'hidden'
                    );

                }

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
                getConversationStorageKey()
            ) {

                loadConversations();


                updateUnreadTotal();


                renderConversationList();


                if (
                    activeConversationId
                ) {

                    const conversation =
                        conversations.find(
                            function (
                                item
                            ) {

                                return String(
                                    item.id
                                ) ===
                                String(
                                    activeConversationId
                                );

                            }
                        );


                    if (conversation) {

                        renderActiveConversation(
                            conversation
                        );

                    }

                }

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    loadConversations();


    updateUnreadTotal();


    renderConversationList();


    if (
        window.innerWidth >=
        768
    ) {

        chatPanel.classList.remove(
            'hidden'
        );


        chatPanel.classList.add(
            'flex'
        );

    }

});
</script>

@endsection