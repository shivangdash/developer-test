@extends('layout.default')

@section('content')
    <div class="container mx-auto px-4 py-10 lg:px-6 lg:py-14">
        <div class="mx-auto max-w-3xl border border-gray-200 bg-white p-8 text-center shadow-sm">
            <h1 class="title-font text-3xl font-bold uppercase tracking-[0.18em] text-[#02170E]">
                Welcome
            </h1>

            <p class="mt-6 text-lg text-[#02170E]">
                Hello, <strong>{{ $firstname }} {{ $lastname }}</strong>!
            </p>

            <p class="mt-3 text-base text-gray-700">
                You are successfully logged in to your Pineapple account.
            </p>

            <div class="mt-8">
                <a
                    data-test="logout"
                    href="{{ route('logout') }}"
                    class="btn btn-primary inline-flex items-center justify-center"
                >
                    Logout
                </a>
            </div>
        </div>
    </div>
@stop