<footer class="site-footer border-t border-gray-200 bg-white">
    <div class="container mx-auto px-4 py-12 lg:px-6">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2">
            <div>
                <h4 class="footer-title">Company</h4>
                <ul class="mt-5 space-y-4">
                    <li><a data-test="footer-link" href="#" class="footer-link">About</a></li>
                    <li><a data-test="footer-link" href="#" class="footer-link">My Account</a></li>
                    <li><a data-test="footer-link" href="#" class="footer-link">Orders and Returns</a></li>
                    <li><a data-test="footer-link" href="#" class="footer-link">Search Terms</a></li>
                    <li><a data-test="footer-link" href="#" class="footer-link">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title">Legal</h4>
                <ul class="mt-5 space-y-4">
                    <li><a data-test="footer-link" href="#" class="footer-link">Privacy</a></li>
                    <li><a data-test="footer-link" href="#" class="footer-link">Terms and Conditions</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-gray-200">
        <div class="container mx-auto flex flex-col items-start justify-between gap-4 px-4 py-6 md:flex-row md:items-center lg:px-6">
            <a href="{{ route('index') }}" class="inline-flex items-center" title="Pineapple">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Pineapple"
                    class="h-8 w-auto"
                >
            </a>

            <small class="text-sm text-gray-600">
                © 2023 Pineapple Ltd.
            </small>
        </div>
    </div>
</footer>