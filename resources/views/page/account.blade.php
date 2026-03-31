@extends('layout.default')

@section('content')
    <div class="container mx-auto px-4 py-8 lg:px-6 lg:py-12">
        <h1 class="sr-only">Customer Account</h1>

        @if (session('success'))
            <div class="mt-2 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-2 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-8 grid grid-cols-1 gap-x-3 gap-y-6 lg:grid-cols-2">
            <section aria-labelledby="customer-login-heading">
                <h2
                    id="customer-login-heading"
                    class="section-heading page-title title-font text-[32px] font-normal uppercase tracking-[0.14em] text-[#02170E]"
                >
                    Customer Login
                </h2>

                <div class="card border border-gray-200 bg-white p-6 lg:p-8">
                    <form
                        class="form form-login"
                        action="{{ route('login') }}"
                        method="post"
                        id="customer-login-form"
                        novalidate
                    >
                        @csrf

                        <fieldset class="fieldset login">
                            <legend class="mb-4 text-xl font-medium uppercase tracking-[0.18em] text-[#02170E]">Login</legend>

                            <div class="mb-6 max-w-[360px] text-lg text-[#02170E]">
                                If you have an account, sign in with your email address.
                            </div>

                            <div class="field mb-4 max-w-[360px]">
                                <label class="label mb-2 block text-base text-[#02170E]" for="login_email">
                                    <span>Email</span>
                                </label>
                                <div class="control">
                                    <input
                                        data-test="login-email"
                                        name="email"
                                        class="form-input w-full"
                                        value="{{ old('email') }}"
                                        autocomplete="off"
                                        id="login_email"
                                        type="email"
                                        title="Email"
                                    >
                                </div>
                                <p class="field-message mt-2 text-sm text-red-600" data-message-for="login_email">
                                    {{ $errors->login->first('email') }}
                                </p>
                            </div>

                            <div class="field mb-4 max-w-[360px]">
                                <label for="login_password" class="label mb-2 block text-base text-[#02170E]">
                                    <span>Password</span>
                                </label>
                                <div class="control flex items-center gap-3">
                                    <input
                                        data-test="login-password"
                                        name="password"
                                        class="form-input w-full"
                                        autocomplete="off"
                                        id="login_password"
                                        title="Password"
                                        type="password"
                                    >
                                    <span
                                        class="header-icon inline-flex h-6 w-6 items-center justify-center text-[#02170E]"
                                        aria-label="Show Password"
                                        title="Show Password"
                                        role="img"
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                             fill="currentColor" class="h-5 w-5" width="24" height="24" aria-hidden="true">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                            <path fill-rule="evenodd"
                                                  d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </span>
                                </div>
                                <p class="field-message mt-2 text-sm text-red-600" data-message-for="login_password">
                                    {{ $errors->login->first('password') }}
                                </p>
                            </div>

                            <div class="form-divider mt-6">
                                <div class="flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <a class="forgot-password-link text-base text-[#6D6D6D]" href="#">
                                        <span>Forgot Your Password?</span>
                                    </a>

                                    <button
                                        data-test="login-submit"
                                        type="submit"
                                        class="btn btn-primary min-w-[160px] disabled:opacity-75"
                                        name="send"
                                    >
                                        <span>Sign In</span>
                                    </button>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </section>

            <section aria-labelledby="customer-register-heading">
                <h2
                    id="customer-register-heading"
                    class="section-heading page-title title-font text-[32px] font-normal uppercase tracking-[0.14em] text-[#02170E]"
                >
                    Create New Customer Account
                </h2>

                <div class="card border border-gray-200 bg-white p-6 lg:p-8">
                    <form
                        class="form form-register"
                        action="{{ route('register') }}"
                        method="post"
                        id="customer-register-form"
                        novalidate
                    >
                        @csrf

                        <fieldset class="fieldset register">
                            <div>
                                <h3 class="mb-4 text-sm font-semibold uppercase tracking-[0.2em] text-[#02170E]">
                                    Personal Information
                                </h3>

                                <div class="field mb-4 max-w-[360px]">
                                    <label class="label mb-2 block text-base text-[#02170E]" for="register_firstname">
                                        <span>First Name</span>
                                    </label>
                                    <div class="control">
                                        <input
                                            data-test="register-firstName"
                                            name="firstname"
                                            class="form-input w-full"
                                            value="{{ old('firstname') }}"
                                            autocomplete="off"
                                            id="register_firstname"
                                            type="text"
                                            title="First Name"
                                        >
                                    </div>
                                    <p class="field-message mt-2 text-sm text-red-600" data-message-for="register_firstname">
                                        {{ $errors->register->first('firstname') }}
                                    </p>
                                </div>

                                <div class="field mb-4 max-w-[360px]">
                                    <label class="label mb-2 block text-base text-[#02170E]" for="register_lastname">
                                        <span>Last Name</span>
                                    </label>
                                    <div class="control">
                                        <input
                                            data-test="register-lastName"
                                            name="lastname"
                                            class="form-input w-full"
                                            value="{{ old('lastname') }}"
                                            autocomplete="off"
                                            id="register_lastname"
                                            type="text"
                                            title="Last Name"
                                        >
                                    </div>
                                    <p class="field-message mt-2 text-sm text-red-600" data-message-for="register_lastname">
                                        {{ $errors->register->first('lastname') }}
                                    </p>
                                </div>
                            </div>

                            <div class="form-divider mt-6">
                                <h3 class="mb-4 text-sm font-semibold uppercase tracking-[0.2em] text-[#02170E]">
                                    Sign-in Information
                                </h3>

                                <div class="field mb-4 max-w-[360px]">
                                    <label class="label mb-2 block text-base text-[#02170E]" for="register_email">
                                        <span>Email</span>
                                    </label>
                                    <div class="control">
                                        <input
                                            data-test="register-email"
                                            name="email"
                                            class="form-input w-full"
                                            value="{{ old('email') }}"
                                            autocomplete="off"
                                            id="register_email"
                                            type="email"
                                            title="Email"
                                        >
                                    </div>
                                    <p class="field-message mt-2 text-sm text-red-600" data-message-for="register_email">
                                        {{ $errors->register->first('email') }}
                                    </p>
                                </div>

                                <div class="field mb-4 max-w-[360px]">
                                    <label class="label mb-2 block text-base text-[#02170E]" for="register_password">
                                        <span>Password</span>
                                    </label>
                                    <div class="control">
                                        <input
                                            data-test="register-password"
                                            name="password"
                                            class="form-input w-full"
                                            autocomplete="off"
                                            id="register_password"
                                            type="password"
                                            title="Password"
                                        >
                                    </div>
                                    <p class="field-message mt-2 text-sm text-red-600" data-message-for="register_password">
                                        {{ $errors->register->first('password') }}
                                    </p>
                                </div>

                                <div class="field mb-4 max-w-[360px]">
                                    <label class="label mb-2 block text-base text-[#02170E]" for="register_password_confirmation">
                                        <span>Confirm Password</span>
                                    </label>
                                    <div class="control">
                                        <input
                                            data-test="register-passwordConfirm"
                                            name="password_confirmation"
                                            class="form-input w-full"
                                            autocomplete="off"
                                            id="register_password_confirmation"
                                            type="password"
                                            title="Confirm Password"
                                        >
                                    </div>
                                    <p class="field-message mt-2 text-sm text-red-600" data-message-for="register_password_confirmation">
                                        {{ $errors->register->first('password') ?: '' }}
                                    </p>
                                </div>

                                <div class="field mb-6 mt-6">
                                    <label class="inline-flex items-center gap-3 text-base text-[#02170E]" for="register_newsletter">
                                        <input
                                            data-test="register-newsletter"
                                            id="register_newsletter"
                                            name="subscribed"
                                            type="checkbox"
                                            value="1"
                                            {{ old('subscribed') ? 'checked' : '' }}
                                        >
                                        <span>Sign Up for Newsletter</span>
                                    </label>
                                    <p class="field-message mt-2 text-sm text-red-600" data-message-for="register_newsletter">
                                        {{ $errors->register->first('subscribed') }}
                                    </p>
                                </div>
                            </div>

                            <div class="form-divider mt-4 flex justify-end">
                                <button
                                    data-test="register-submit"
                                    type="submit"
                                    class="btn btn-primary min-w-[220px]"
                                >
                                    <span>Create an Account</span>
                                </button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </section>
        </div>
    </div>
@stop
