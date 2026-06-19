<footer class="bg-brand-950 text-brand-100 mt-16">
    <div class="mx-auto max-w-7xl px-4 py-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4 text-sm">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="grid place-items-center w-8 h-8 rounded-lg bg-brand-600 text-white font-bold">S</span>
                <span class="text-lg font-bold text-white">PU</span>
            </div>
            <p class="text-brand-200/80">B2B commerce for retail customers, dealers, distributors and corporate procurement teams.</p>
        </div>
        <div>
            <h3 class="font-semibold text-white mb-3">Company</h3>
            <ul class="space-y-2 text-brand-200/80">
                <li><a href="{{ url('/page/about-us') }}" class="hover:text-white">About Us</a></li>
                <li><a href="{{ url('/page/certifications') }}" class="hover:text-white">Certifications</a></li>
                <li><a href="{{ url('/page/warranty') }}" class="hover:text-white">Warranty</a></li>
                <li><a href="{{ url('/page/contact') }}" class="hover:text-white">Contact</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-semibold text-white mb-3">Policies</h3>
            <ul class="space-y-2 text-brand-200/80">
                <li><a href="{{ url('/page/returns-policy') }}" class="hover:text-white">Returns Policy</a></li>
                <li><a href="{{ url('/page/privacy-policy') }}" class="hover:text-white">Privacy Policy</a></li>
                <li><a href="{{ url('/page/dpdp-notice') }}" class="hover:text-white">DPDP Notice</a></li>
                <li><a href="{{ url('/page/gdpr-notice') }}" class="hover:text-white">GDPR Notice</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-semibold text-white mb-3">Support</h3>
            <ul class="space-y-2 text-brand-200/80">
                <li><a href="{{ url('/support') }}" class="hover:text-white">Support Centre</a></li>
                <li><a href="{{ url('/page/faq') }}" class="hover:text-white">FAQ</a></li>
                <li><a href="{{ url('/rfq') }}" class="hover:text-white">Request a Quote</a></li>
                <li><a href="{{ url('/blog') }}" class="hover:text-white">Blog</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-4 text-xs text-brand-200/70 flex flex-col sm:flex-row justify-between gap-2">
            <span>© {{ date('Y') }} PU. All rights reserved.</span>
            <span>DPDP 2023 · GDPR-ready · CERT-In aligned · WCAG 2.1 AA</span>
        </div>
    </div>
</footer>
