<header>
    <div
        data-test="header-bar"
        id="header"
        class="site-header relative z-30 w-full border-b bg-white"
    >
        <div class="container mx-auto flex flex-wrap items-center justify-between gap-4 px-4 py-5 lg:flex-nowrap lg:px-6">
            <!-- Logo -->
            <a class="site-logo shrink-0" href="{{ route('index') }}" title="Pineapple">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Pineapple"
                    class="h-8 w-auto md:h-10"
                >
            </a>

            <!-- Desktop Navigation -->
            <nav
                class="hidden flex-1 items-center justify-center gap-8 lg:flex"
                aria-label="Main navigation"
            >
                <a data-test="header-link" class="header-link" href="#" title="What's New">What's New</a>
                <a data-test="header-link" class="header-link" href="#" title="Women">Women</a>
                <a data-test="header-link" class="header-link" href="#" title="Men">Men</a>
                <a data-test="header-link" class="header-link" href="#" title="Gear">Gear</a>
                <a data-test="header-link" class="header-link" href="#" title="Training">Training</a>
                <a data-test="header-link" class="header-link" href="#" title="Sale">Sale</a>
            </nav>

            <!-- Right Icons -->
            <div class="flex shrink-0 items-center gap-4 md:gap-5">
                <a
                    data-test="header-icon"
                    href="#"
                    id="customer-menu"
                    class="header-icon inline-flex items-center justify-center"
                    aria-label="My Account"
                    aria-expanded="false"
                    title="My Account"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" class="h-6 w-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </a>

                <a
                    data-test="header-icon"
                    id="menu-cart-icon"
                    class="header-icon inline-flex items-center justify-center"
                    href="#"
                    aria-label="Cart"
                    title="Cart"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" class="h-6 w-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="border-t border-gray-200 lg:hidden">
            <nav class="container mx-auto flex flex-wrap items-center gap-x-5 gap-y-2 px-4 py-3" aria-label="Mobile navigation">
                <a class="header-link" href="#" title="What's New">What's New</a>
                <a class="header-link" href="#" title="Women">Women</a>
                <a class="header-link" href="#" title="Men">Men</a>
                <a class="header-link" href="#" title="Gear">Gear</a>
                <a class="header-link" href="#" title="Training">Training</a>
                <a class="header-link" href="#" title="Sale">Sale</a>
            </nav>
        </div>
    </div>
</header>