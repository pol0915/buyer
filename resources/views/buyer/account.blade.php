@extends('layouts.buyer')

@section('title', 'Account Management — SARI')

@section('page-title', 'Account Management')

@section('content')

@include('components.buyer.header')

@php
    $buyerEmail = session('buyer_email', 'buyer@gmail.com');
@endphp

<main class="mx-auto w-full max-w-[1800px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 xl:px-10">

    {{-- PAGE HEADER --}}
    <section class="rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <div class="inline-flex items-center gap-2 rounded-full border border-[#eadfc9] bg-[#fbf5e9] px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#a8731f]">
                    Buyer Profile
                </div>

                <h1 class="mt-3 text-[24px] font-bold tracking-[-0.035em] text-[#28221b] sm:text-[28px]">
                    Account Management
                </h1>

                <p class="mt-2 max-w-[720px] text-[10px] leading-5 text-[#91887d] sm:text-[11px]">
                    View and manage your personal information, contact details,
                    address, and account information.
                </p>

            </div>

            <div class="flex items-center gap-2">

                <span
                    id="buyerAccountStatus"
                    class="
                        inline-flex items-center gap-2
                        rounded-full
                        bg-[#eef6f1]
                        px-3 py-1.5
                        text-[8px] font-semibold
                        text-[#56816a]
                    "
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-[#56816a]"></span>
                    Verified Buyer
                </span>

            </div>

        </div>

    </section>


    {{-- PROFILE OVERVIEW --}}
    <section class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[330px_1fr]">

        {{-- PROFILE CARD --}}
        <aside class="h-fit rounded-[22px] border border-[#ebe4da] bg-white p-5 sm:p-6">

            <div class="flex flex-col items-center text-center">

                <div
                    id="buyerAccountAvatar"
                    class="
                        grid h-24 w-24
                        place-items-center
                        rounded-full
                        bg-[#d9930a]
                        text-[24px] font-bold
                        text-white
                        shadow-[0_12px_30px_rgba(217,147,10,0.18)]
                    "
                >
                    BU
                </div>

                <h2
                    id="buyerAccountName"
                    class="mt-4 text-[16px] font-bold text-[#2f2922]"
                >
                    Buyer Account
                </h2>

                <p
                    id="buyerAccountEmail"
                    class="mt-1 text-[9px] text-[#91887d]"
                >
                    {{ $buyerEmail }}
                </p>

                <div class="mt-4 rounded-full bg-[#fbf5e9] px-3 py-1.5 text-[8px] font-semibold text-[#a8731f]">
                    Buyer
                </div>

            </div>


            <div class="my-6 border-t border-[#eee8df]"></div>


            {{-- ACCOUNT QUICK INFO --}}
            <div class="space-y-4">

                <div>
                    <p class="text-[8px] uppercase tracking-[0.08em] text-[#a1988d]">
                        Account Status
                    </p>

                    <p class="mt-1 text-[10px] font-semibold text-[#56816a]">
                        Active
                    </p>
                </div>

                <div>
                    <p class="text-[8px] uppercase tracking-[0.08em] text-[#a1988d]">
                        E-mail
                    </p>

                    <p class="mt-1 truncate text-[10px] font-semibold text-[#4b443b]">
                        {{ $buyerEmail }}
                    </p>
                </div>

                <div>
                    <p class="text-[8px] uppercase tracking-[0.08em] text-[#a1988d]">
                        Account Type
                    </p>

                    <p class="mt-1 text-[10px] font-semibold text-[#4b443b]">
                        Buyer
                    </p>
                </div>

            </div>

        </aside>


        {{-- PROFILE FORM --}}
        <div class="min-w-0">

            <form
                id="buyerAccountForm"
                class="overflow-hidden rounded-[22px] border border-[#ebe4da] bg-white"
            >

                {{-- PERSONAL INFORMATION --}}
                <div class="border-b border-[#eee8df] p-5 sm:p-6">

                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <h2 class="text-[15px] font-bold text-[#28221b] sm:text-[16px]">
                                Personal Information
                            </h2>

                            <p class="mt-1 text-[9px] text-[#91887d]">
                                Keep your personal details updated.
                            </p>
                        </div>

                        <div class="grid h-10 w-10 place-items-center rounded-xl border border-[#eadfc8] bg-[#fbf6ec] text-[#b98020]">
                            <svg
                                viewBox="0 0 24 24"
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <circle cx="12" cy="8" r="3.5"></circle>
                                <path d="M5 20c.5-4.2 3-6.5 7-6.5s6.5 2.3 7 6.5"></path>
                            </svg>
                        </div>

                    </div>


                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">

                        {{-- LAST NAME --}}
                        <div>
                            <label
                                for="buyerLastName"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Last Name
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <input
                                id="buyerLastName"
                                name="last_name"
                                type="text"
                                placeholder="Enter last name"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#302a24]
                                    outline-none
                                    placeholder:text-[#a89f92]
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                        </div>


                        {{-- FIRST NAME --}}
                        <div>
                            <label
                                for="buyerFirstName"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                First Name
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <input
                                id="buyerFirstName"
                                name="first_name"
                                type="text"
                                placeholder="Enter first name"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#302a24]
                                    outline-none
                                    placeholder:text-[#a89f92]
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                        </div>


                        {{-- MIDDLE INITIAL --}}
                        <div>
                            <label
                                for="buyerMiddleInitial"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Middle Initial
                            </label>

                            <input
                                id="buyerMiddleInitial"
                                name="middle_initial"
                                type="text"
                                maxlength="1"
                                placeholder="M"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    uppercase
                                    text-[#302a24]
                                    outline-none
                                    placeholder:text-[#a89f92]
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                        </div>


                        {{-- SEX --}}
                        <div>
                            <label
                                for="buyerSex"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Sex
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <select
                                id="buyerSex"
                                name="sex"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#625a50]
                                    outline-none
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                                <option value="">
                                    Select sex
                                </option>

                                <option value="Male">
                                    Male
                                </option>

                                <option value="Female">
                                    Female
                                </option>

                            </select>
                        </div>


                        {{-- BIRTHDAY --}}
                        <div>
                            <label
                                for="buyerBirthday"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Birthday
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <input
                                id="buyerBirthday"
                                name="birthday"
                                type="date"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#302a24]
                                    outline-none
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                        </div>


                        {{-- AGE --}}
                        <div>
                            <label
                                for="buyerAge"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Age
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <input
                                id="buyerAge"
                                name="age"
                                type="number"
                                readonly
                                placeholder="Auto-generated"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-[#faf8f4]
                                    px-4 text-[10px]
                                    font-semibold
                                    text-[#6b6257]
                                    outline-none
                                "
                            >
                        </div>

                    </div>

                </div>


                {{-- CONTACT INFORMATION --}}
                <div class="border-b border-[#eee8df] p-5 sm:p-6">

                    <div>
                        <h2 class="text-[15px] font-bold text-[#28221b] sm:text-[16px]">
                            Contact Information
                        </h2>

                        <p class="mt-1 text-[9px] text-[#91887d]">
                            Make sure your contact information is accurate.
                        </p>
                    </div>


                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">

                        {{-- EMAIL --}}
                        <div>
                            <label
                                for="buyerEmail"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                E-mail
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <input
                                id="buyerEmail"
                                name="email"
                                type="email"
                                value="{{ $buyerEmail }}"
                                placeholder="you@example.com"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-[#faf8f4]
                                    px-4 text-[10px]
                                    text-[#625a50]
                                    outline-none
                                "
                            >

                            <p class="mt-1.5 text-[7px] text-[#9a9185]">
                                Current login email.
                            </p>
                        </div>


                        {{-- CONTACT --}}
                        <div>
                            <label
                                for="buyerContact"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Contact No.
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <input
                                id="buyerContact"
                                name="contact_no"
                                type="tel"
                                placeholder="09XXXXXXXXX"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#302a24]
                                    outline-none
                                    placeholder:text-[#a89f92]
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                        </div>

                    </div>

                </div>


                {{-- ADDRESS --}}
                <div class="border-b border-[#eee8df] p-5 sm:p-6">

                    <div>
                        <h2 class="text-[15px] font-bold text-[#28221b] sm:text-[16px]">
                            Address
                        </h2>

                        <p class="mt-1 text-[9px] text-[#91887d]">
                            Provide your complete delivery address.
                        </p>
                    </div>


                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">

                        {{-- PROVINCE --}}
                        <div>
                            <label
                                for="buyerProvince"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Province
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <select
                                id="buyerProvince"
                                name="province"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#625a50]
                                    outline-none
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                                <option value="">
                                    Select province
                                </option>

                                <option value="Metro Manila">
                                    Metro Manila
                                </option>

                                <option value="Cavite">
                                    Cavite
                                </option>

                                <option value="Laguna">
                                    Laguna
                                </option>

                                <option value="Rizal">
                                    Rizal
                                </option>

                                <option value="Batangas">
                                    Batangas
                                </option>
                            </select>

                            <p class="mt-1.5 text-[7px] text-[#9a9185]">
                                API dropdown placeholder.
                            </p>
                        </div>


                        {{-- MUNICIPALITY --}}
                        <div>
                            <label
                                for="buyerMunicipality"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Municipality / City
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <select
                                id="buyerMunicipality"
                                name="municipality"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#625a50]
                                    outline-none
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                                <option value="">
                                    Select municipality
                                </option>
                            </select>
                        </div>


                        {{-- BARANGAY --}}
                        <div>
                            <label
                                for="buyerBarangay"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Barangay
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <select
                                id="buyerBarangay"
                                name="barangay"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#625a50]
                                    outline-none
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                                <option value="">
                                    Select barangay
                                </option>
                            </select>
                        </div>


                        {{-- HOUSE NUMBER --}}
                        <div>
                            <label
                                for="buyerHouseNumber"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                House Number
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <input
                                id="buyerHouseNumber"
                                name="house_number"
                                type="text"
                                placeholder="House / Unit No."
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#302a24]
                                    outline-none
                                    placeholder:text-[#a89f92]
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                        </div>


                        {{-- STREET --}}
                        <div class="md:col-span-2">

                            <label
                                for="buyerStreet"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Street / Subdivision / Village
                                <span class="text-[#b97805]">*</span>
                            </label>

                            <input
                                id="buyerStreet"
                                name="street"
                                type="text"
                                placeholder="Street name, subdivision, village, etc."
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#302a24]
                                    outline-none
                                    placeholder:text-[#a89f92]
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >

                        </div>

                    </div>

                </div>


                {{-- ID INFORMATION --}}
                <div class="border-b border-[#eee8df] p-5 sm:p-6">

                    <div>
                        <h2 class="text-[15px] font-bold text-[#28221b] sm:text-[16px]">
                            Identification
                        </h2>

                        <p class="mt-1 text-[9px] text-[#91887d]">
                            Manage the identification document associated with your account.
                        </p>
                    </div>


                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">

                        {{-- ID TYPE --}}
                        <div>
                            <label
                                for="buyerIdType"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                ID Type
                            </label>

                            <select
                                id="buyerIdType"
                                name="id_type"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#625a50]
                                    outline-none
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                                <option value="">
                                    Select ID
                                </option>

                                <option value="National ID">
                                    National ID
                                </option>

                                <option value="Driver's License">
                                    Driver's License
                                </option>

                                <option value="Passport">
                                    Passport
                                </option>

                                <option value="School ID">
                                    School ID
                                </option>

                            </select>
                        </div>


                        {{-- ID NUMBER --}}
                        <div>
                            <label
                                for="buyerIdNumber"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                ID Number
                            </label>

                            <input
                                id="buyerIdNumber"
                                name="id_number"
                                type="text"
                                placeholder="Enter ID number"
                                class="
                                    mt-2 h-11 w-full rounded-xl
                                    border border-[#e6dfd5]
                                    bg-white
                                    px-4 text-[10px]
                                    text-[#302a24]
                                    outline-none
                                    placeholder:text-[#a89f92]
                                    focus:border-[#c99a3d]
                                    focus:ring-4 focus:ring-[#c99a3d]/10
                                "
                            >
                        </div>


                        {{-- UPLOAD ID --}}
                        <div class="md:col-span-2">

                            <label
                                for="buyerIdFile"
                                class="text-[9px] font-semibold text-[#514a41]"
                            >
                                Upload ID
                            </label>

                            <label
                                for="buyerIdFile"
                                class="
                                    mt-2 flex min-h-[110px]
                                    cursor-pointer flex-col
                                    items-center justify-center
                                    rounded-[16px]
                                    border border-dashed
                                    border-[#d9cdbb]
                                    bg-[#fcfaf7]
                                    px-5 py-6
                                    text-center
                                    transition
                                    hover:border-[#c99a3d]
                                    hover:bg-[#fbf6ec]
                                "
                            >
                                <div
                                    class="
                                        grid h-10 w-10
                                        place-items-center
                                        rounded-xl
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
                                        <path d="M12 16V4"></path>
                                        <path d="m7 9 5-5 5 5"></path>
                                        <path d="M5 20h14"></path>
                                    </svg>
                                </div>

                                <p class="mt-3 text-[9px] font-semibold text-[#4f473e]">
                                    Click to upload ID
                                </p>

                                <p
                                    id="buyerIdFileName"
                                    class="mt-1 text-[8px] text-[#958c80]"
                                >
                                    JPG, PNG, or PDF
                                </p>
                            </label>

                            <input
                                id="buyerIdFile"
                                name="id_file"
                                type="file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                class="hidden"
                            >

                        </div>

                    </div>

                </div>


                {{-- ACTIONS --}}
                <div class="flex flex-col gap-3 bg-[#fcfaf7] p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                    <button
                        id="buyerResetAccount"
                        type="button"
                        class="
                            inline-flex h-11
                            items-center justify-center
                            rounded-xl
                            border border-[#e1d7c8]
                            bg-white
                            px-5
                            text-[9px] font-semibold
                            text-[#62594e]
                            transition
                            hover:bg-[#fcf8f1]
                        "
                    >
                        Reset Changes
                    </button>

                    <button
                        id="buyerSaveAccount"
                        type="submit"
                        class="
                            inline-flex h-11
                            items-center justify-center
                            rounded-xl
                            bg-[#c99128]
                            px-6
                            text-[9px] font-semibold
                            text-white
                            shadow-[0_10px_24px_rgba(201,145,40,0.18)]
                            transition
                            hover:-translate-y-0.5
                            hover:bg-[#b47e1e]
                        "
                    >
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </section>

</main>


{{-- SUCCESS TOAST --}}
<div
    id="buyerAccountToast"
    class="
        pointer-events-none
        fixed right-4 top-24 z-[120]
        hidden
        w-[calc(100%-2rem)]
        max-w-[340px]
        translate-y-2
        rounded-[16px]
        border border-[#e8ddca]
        bg-white p-4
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

        <div>

            <p class="text-[9px] font-bold text-[#3d362d]">
                Account Updated
            </p>

            <p
                id="buyerAccountToastText"
                class="mt-1 text-[8px] leading-4 text-[#7f766a]"
            >
                Your changes have been saved.
            </p>

        </div>

    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | DEFAULT ACCOUNT DATA
    |--------------------------------------------------------------------------
    */

    const defaultBuyer = {
        last_name: '',
        first_name: '',
        middle_initial: '',
        sex: '',
        email: @json($buyerEmail),
        contact_no: '',
        birthday: '',
        age: '',
        province: '',
        municipality: '',
        barangay: '',
        house_number: '',
        street: '',
        id_type: '',
        id_number: '',
        id_file_name: ''
    };


    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const form =
        document.getElementById(
            'buyerAccountForm'
        );

    const birthday =
        document.getElementById(
            'buyerBirthday'
        );

    const age =
        document.getElementById(
            'buyerAge'
        );

    const fileInput =
        document.getElementById(
            'buyerIdFile'
        );

    const fileName =
        document.getElementById(
            'buyerIdFileName'
        );

    const avatar =
        document.getElementById(
            'buyerAccountAvatar'
        );

    const accountName =
        document.getElementById(
            'buyerAccountName'
        );

    const accountEmail =
        document.getElementById(
            'buyerAccountEmail'
        );

    const resetButton =
        document.getElementById(
            'buyerResetAccount'
        );

    const toast =
        document.getElementById(
            'buyerAccountToast'
        );

    const toastText =
        document.getElementById(
            'buyerAccountToastText'
        );


    let toastTimer = null;


    /*
    |--------------------------------------------------------------------------
    | LOAD ACCOUNT
    |--------------------------------------------------------------------------
    */

    function getBuyerAccount() {

        try {

            const saved =
                JSON.parse(
                    localStorage.getItem(
                        'sariBuyerAccount'
                    ) || 'null'
                );


            if (saved) {

                return {
                    ...defaultBuyer,
                    ...saved
                };

            }

        } catch (error) {
            // Fall back to defaults.
        }


        return {
            ...defaultBuyer
        };
    }


    /*
    |--------------------------------------------------------------------------
    | SAVE ACCOUNT
    |--------------------------------------------------------------------------
    */

    function saveBuyerAccount(account) {

        localStorage.setItem(
            'sariBuyerAccount',
            JSON.stringify(account)
        );
    }


    /*
    |--------------------------------------------------------------------------
    | AGE
    |--------------------------------------------------------------------------
    */

    function calculateAge(
        birthDate
    ) {

        if (!birthDate) {
            return '';
        }


        const birth =
            new Date(
                `${birthDate}T00:00:00`
            );

        const today =
            new Date();


        if (
            Number.isNaN(
                birth.getTime()
            )
        ) {
            return '';
        }


        let calculatedAge =
            today.getFullYear() -
            birth.getFullYear();


        const monthDifference =
            today.getMonth() -
            birth.getMonth();


        if (
            monthDifference < 0 ||
            (
                monthDifference === 0 &&
                today.getDate() < birth.getDate()
            )
        ) {
            calculatedAge--;
        }


        return Math.max(
            0,
            calculatedAge
        );
    }


    function updateAge() {

        const calculated =
            calculateAge(
                birthday.value
            );

        age.value =
            calculated === ''
                ? ''
                : calculated;
    }


    /*
    |--------------------------------------------------------------------------
    | FORM HELPERS
    |--------------------------------------------------------------------------
    */

    function getFormData() {

        return {
            last_name:
                document.getElementById(
                    'buyerLastName'
                ).value.trim(),

            first_name:
                document.getElementById(
                    'buyerFirstName'
                ).value.trim(),

            middle_initial:
                document.getElementById(
                    'buyerMiddleInitial'
                ).value.trim().toUpperCase(),

            sex:
                document.getElementById(
                    'buyerSex'
                ).value,

            email:
                document.getElementById(
                    'buyerEmail'
                ).value.trim(),

            contact_no:
                document.getElementById(
                    'buyerContact'
                ).value.trim(),

            birthday:
                document.getElementById(
                    'buyerBirthday'
                ).value,

            age:
                age.value,

            province:
                document.getElementById(
                    'buyerProvince'
                ).value,

            municipality:
                document.getElementById(
                    'buyerMunicipality'
                ).value,

            barangay:
                document.getElementById(
                    'buyerBarangay'
                ).value,

            house_number:
                document.getElementById(
                    'buyerHouseNumber'
                ).value.trim(),

            street:
                document.getElementById(
                    'buyerStreet'
                ).value.trim(),

            id_type:
                document.getElementById(
                    'buyerIdType'
                ).value,

            id_number:
                document.getElementById(
                    'buyerIdNumber'
                ).value.trim(),

            id_file_name:
                fileInput.files[0]?.name || ''
        };
    }


    function populateForm(
        data
    ) {

        document.getElementById(
            'buyerLastName'
        ).value =
            data.last_name || '';

        document.getElementById(
            'buyerFirstName'
        ).value =
            data.first_name || '';

        document.getElementById(
            'buyerMiddleInitial'
        ).value =
            data.middle_initial || '';

        document.getElementById(
            'buyerSex'
        ).value =
            data.sex || '';

        document.getElementById(
            'buyerEmail'
        ).value =
            data.email || '';

        document.getElementById(
            'buyerContact'
        ).value =
            data.contact_no || '';

        document.getElementById(
            'buyerBirthday'
        ).value =
            data.birthday || '';

        document.getElementById(
            'buyerAge'
        ).value =
            data.birthday
                ? calculateAge(
                    data.birthday
                )
                : '';

        document.getElementById(
            'buyerProvince'
        ).value =
            data.province || '';

        document.getElementById(
            'buyerMunicipality'
        ).value =
            data.municipality || '';

        document.getElementById(
            'buyerBarangay'
        ).value =
            data.barangay || '';

        document.getElementById(
            'buyerHouseNumber'
        ).value =
            data.house_number || '';

        document.getElementById(
            'buyerStreet'
        ).value =
            data.street || '';

        document.getElementById(
            'buyerIdType'
        ).value =
            data.id_type || '';

        document.getElementById(
            'buyerIdNumber'
        ).value =
            data.id_number || '';

        if (data.id_file_name) {
            fileName.textContent =
                data.id_file_name;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | PROFILE SUMMARY
    |--------------------------------------------------------------------------
    */

    function updateProfileSummary(
        data
    ) {

        const first =
            data.first_name || '';

        const middle =
            data.middle_initial
                ? ` ${data.middle_initial}.`
                : '';

        const last =
            data.last_name || '';


        const fullName =
            `${first}${middle} ${last}`.trim();


        accountName.textContent =
            fullName ||
            'Buyer Account';


        accountEmail.textContent =
            data.email ||
            '{{ $buyerEmail }}';


        const initials = (
            `${first.charAt(0)}${last.charAt(0)}`
        ).toUpperCase();


        avatar.textContent =
            initials || 'BU';
    }


    /*
    |--------------------------------------------------------------------------
    | TOAST
    |--------------------------------------------------------------------------
    */

    function showToast(
        message
    ) {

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
    | BIRTHDAY
    |--------------------------------------------------------------------------
    */

    birthday.addEventListener(
        'change',
        updateAge
    );


    /*
    |--------------------------------------------------------------------------
    | MIDDLE INITIAL
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerMiddleInitial'
        )
        .addEventListener(
            'input',
            function () {

                this.value =
                    this.value
                        .replace(
                            /[^a-zA-Z]/g,
                            ''
                        )
                        .slice(0, 1)
                        .toUpperCase();

            }
        );


    /*
    |--------------------------------------------------------------------------
    | ID FILE
    |--------------------------------------------------------------------------
    */

    fileInput.addEventListener(
        'change',
        function () {

            const file =
                fileInput.files[0];


            if (!file) {

                fileName.textContent =
                    'JPG, PNG, or PDF';

                return;
            }


            fileName.textContent =
                file.name;
        }
    );


    /*
    |--------------------------------------------------------------------------
    | MUNICIPALITY PLACEHOLDER
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'buyerProvince'
        )
        .addEventListener(
            'change',
            function () {

                const municipality =
                    document.getElementById(
                        'buyerMunicipality'
                    );

                const barangay =
                    document.getElementById(
                        'buyerBarangay'
                    );


                municipality.innerHTML = `
                    <option value="">
                        Select municipality
                    </option>

                    <option value="Sample Municipality">
                        Sample Municipality
                    </option>
                `;


                barangay.innerHTML = `
                    <option value="">
                        Select barangay
                    </option>
                `;
            }
        );


    document
        .getElementById(
            'buyerMunicipality'
        )
        .addEventListener(
            'change',
            function () {

                const barangay =
                    document.getElementById(
                        'buyerBarangay'
                    );


                barangay.innerHTML = `
                    <option value="">
                        Select barangay
                    </option>

                    <option value="Sample Barangay">
                        Sample Barangay
                    </option>
                `;
            }
        );


    /*
    |--------------------------------------------------------------------------
    | SAVE
    |--------------------------------------------------------------------------
    */

    form.addEventListener(
        'submit',
        function (event) {

            event.preventDefault();


            const data =
                getFormData();


            /*
            | Basic validation
            */

            if (!data.last_name) {

                alert(
                    'Please enter your last name.'
                );

                return;
            }


            if (!data.first_name) {

                alert(
                    'Please enter your first name.'
                );

                return;
            }


            if (!data.sex) {

                alert(
                    'Please select your sex.'
                );

                return;
            }


            if (!data.birthday) {

                alert(
                    'Please enter your birthday.'
                );

                return;
            }


            if (!data.contact_no) {

                alert(
                    'Please enter your contact number.'
                );

                return;
            }


            saveBuyerAccount(
                data
            );


            updateProfileSummary(
                data
            );


            showToast(
                'Your account information has been saved.'
            );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | RESET
    |--------------------------------------------------------------------------
    */

    resetButton.addEventListener(
        'click',
        function () {

            const confirmed =
                confirm(
                    'Reset your account changes?'
                );


            if (!confirmed) {
                return;
            }


            localStorage.removeItem(
                'sariBuyerAccount'
            );


            const freshAccount =
                getBuyerAccount();


            populateForm(
                freshAccount
            );

            updateProfileSummary(
                freshAccount
            );

            updateAge();


            showToast(
                'Your account form has been reset.'
            );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    const account =
        getBuyerAccount();


    populateForm(
        account
    );

    updateProfileSummary(
        account
    );

    updateAge();

});
</script>

@endsection