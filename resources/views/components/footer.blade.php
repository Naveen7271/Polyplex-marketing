{{-- Footer Component matching official Polyplex DigiPrint design --}}
<footer class="relative bg-[#0C0D0D] text-slate-300 pt-14 sm:pt-16 select-none overflow-hidden">

    {{-- Main Footer Content Directory --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:justify-between gap-12 lg:gap-12">

            {{-- Left Column: Brand & Description --}}
            <div class="lg:max-w-[400px] shrink-0 space-y-4">
                <div>
                    <a href="{{ url('/') }}" class="inline-block" aria-label="Polyplex DigiPrint">
                        <img src="{{ asset('images/Polyplex Digiprint_RGB_Colour 1.png') }}" alt="Polyplex DigiPrint"
                            class="h-10 w-auto object-contain">
                    </a>
                </div>

                <p
                    class="text-[#F3F3F3] font-heading font-[400] text-[14px] sm:text-[15px] leading-snug max-w-[370px] pt-1">
                    Formerly known as <br> <span class="text-white font-[700] text-[16px]">TechNova Printrite Products
                        Private Limited</span>
                </p>

                <p
                    class="text-[#F3F3F3] font-heading font-[400] text-[12px] sm:text-[12px] leading-[1.6] max-w-[310px]">
                    Polyplex DigiPrint brings together materials expertise and print-industry know-how to develop
                    and supply application-focused print media. Explore our products or connect with our team for
                    product-specific guidance.
                </p>
            </div>

            {{-- Right Columns: Company, Products & Brands --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex lg:items-start gap-10 lg:gap-12 xl:gap-16">

                {{-- Column 2: Company Links --}}
                <div class="min-w-0">
                    <h3
                        class="font-heading font-bold text-white text-[16px] sm:text-[17px] border-b border-white/80 pb-3 mb-5">
                        Company
                    </h3>
                    <ul class="space-y-3 font-sans text-[13px] sm:text-[14px] font-normal text-[#E5E5E5]">
                        <li><a href="{{ url('/') }}" class="hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="{{ route('products') }}" class="hover:text-white transition-colors">Products</a>
                        </li>
                        <li><a href="{{ route('industries') }}"
                                class="hover:text-white transition-colors">Industries</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-white transition-colors">Insights &amp;
                                News</a></li>
                        <li><a href="{{ route('careers') }}" class="hover:text-white transition-colors">Careers</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact Us</a>
                        </li>
                        <li><a href="{{ route('privacy-transparency') }}"
                                class="hover:text-white transition-colors whitespace-nowrap">Privacy Policy &amp; Terms
                                of Use</a></li>
                        <li><a href="{{ route('testimonials') }}"
                                class="hover:text-white transition-colors">Testimonials</a></li>
                    </ul>
                </div>

                {{-- Column 3: Products Links --}}
                @php
                    $footerProducts = collect();
                    $footerBrands = collect();
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('products')) {
                            $footerProducts = \App\Models\Product::where('is_active', true)
                                ->orderBy('sort_order')
                                ->orderBy('id')
                                ->get();
                        }
                        if (\Illuminate\Support\Facades\Schema::hasTable('brands')) {
                            $footerBrands = \App\Models\Brand::orderBy('id')->get();
                        }
                    } catch (\Throwable) {
                        $footerProducts = collect();
                        $footerBrands = collect();
                    }
                @endphp
                <div class="min-w-0">
                    <h3
                        class="font-heading font-bold text-white text-[16px] sm:text-[17px] border-b border-white/80 pb-3 mb-5">
                        <a href="{{ route('products') }}" class="hover:text-blue-300 transition-colors">Products</a>
                    </h3>
                    <ul class="space-y-3 font-sans text-[12.5px] sm:text-[14px] font-normal text-[#E5E5E5]">
                        @if ($footerProducts->isNotEmpty())
                            @foreach ($footerProducts as $footerProduct)
                                <li><a href="{{ route('products.show', $footerProduct->slug) }}"
                                        class="hover:text-white transition-colors whitespace-nowrap">{{ $footerProduct->name }}</a>
                                </li>
                            @endforeach
                        @else
                            <li><a href="{{ route('products.show', 'non-tear-media') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Non-Tear Media</a></li>
                            <li><a href="{{ route('products.show', 'gloss-art-paper-media') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Gloss Art Paper Media</a>
                            </li>
                            <li><a href="{{ route('products.show', 'inkjet-photo-media') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Inkjet Photo Media</a></li>
                            <li><a href="{{ route('products.show', 'digital-labels') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Digital Labels</a></li>
                            <li><a href="{{ route('products.show', 'multi-purpose-labels') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Multi-Purpose Labels</a>
                            </li>
                            <li><a href="{{ route('products.show', 'digital-wide-format-media') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Digital Wide-Format
                                    Media</a></li>
                            <li><a href="{{ route('products.show', 'reprographic-media') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Reprographic Media</a></li>
                            <li><a href="{{ route('products.show', 'polyester-offset-plates') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Polyester Offset Plates</a>
                            </li>
                            <li><a href="{{ route('products.show', 'laser-and-inkjet-positive-films') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Laser &amp; Inkjet Positive
                                    Films</a></li>
                        @endif
                    </ul>
                </div>

                {{-- Column 4: Brands Links --}}
                <div class="min-w-0">
                    <h3
                        class="font-heading font-bold text-white text-[16px] sm:text-[17px] border-b border-white/80 pb-3 mb-5">
                        Brands
                    </h3>
                    <ul class="space-y-2.5 font-sans text-[12.5px] sm:text-[14px] font-normal text-[#E5E5E5]">
                        @if ($footerBrands->isNotEmpty())
                            @foreach ($footerBrands as $footerBrand)
                                @php
                                    $brandRawUrl = trim((string) ($footerBrand->url ?? ''));
                                    $brandHref = str_starts_with($brandRawUrl, 'http')
                                        ? $brandRawUrl
                                        : route('products.show', $footerBrand->slug);
                                @endphp
                                <li><a href="{{ $brandHref }}"
                                        class="hover:text-white transition-colors whitespace-nowrap">{{ $footerBrand->name }}</a>
                                </li>
                            @endforeach
                        @else
                            <li><a href="{{ route('products.show', 'saraprint') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">Saraprint</a></li>
                            <li><a href="{{ route('products.show', 'novalife') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaLife</a></li>
                            <li><a href="{{ route('products.show', 'novacad') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaCad</a></li>
                            <li><a href="{{ route('products.show', 'novadom') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaDom</a></li>
                            <li><a href="{{ route('products.show', 'novajet') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaJet MPL</a></li>
                            <li><a href="{{ route('products.show', 'novajet') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaJet</a></li>
                            <li><a href="{{ route('products.show', 'novasharp') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaSharp</a></li>
                            <li><a href="{{ route('products.show', 'novastick') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaStick</a></li>
                            <li><a href="{{ route('products.show', 'polijet') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">PoliJet</a></li>
                            <li><a href="{{ route('products.show', 'novasign') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaSign</a></li>
                            <li><a href="{{ route('products.show', 'posijet') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">PosiJet</a></li>
                            <li><a href="{{ route('products.show', 'novatrace') }}"
                                    class="hover:text-white transition-colors whitespace-nowrap">NovaTrace</a></li>
                        @endif
                    </ul>
                </div>

            </div>

        </div>

        {{-- Bottom Divider + Social Icons & Copyright Bar --}}
        <div
            class="mt-10 sm:mt-12 pt-6 pb-10 border-t border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            {{-- Social Icons --}}
            <div class="flex items-center gap-5 text-white">
                {{-- LinkedIn --}}
                <a href="https://www.linkedin.com/company/polyplexdigiprint/" target="_blank" rel="noopener noreferrer"
                    class="hover:text-slate-300 transition-colors" aria-label="LinkedIn">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                    </svg>
                </a>
                {{-- Instagram --}}
                <a href="https://www.instagram.com/polyplexdigiprint/?hl=en" target="_blank" rel="noopener noreferrer"
                    class="hover:text-slate-300 transition-colors" aria-label="Instagram">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg>
                </a>
                {{-- X (Twitter) --}}
                <a href="https://x.com" target="_blank" rel="noopener noreferrer"
                    class="hover:text-slate-300 transition-colors" aria-label="X">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                    </svg>
                </a>
                {{-- Facebook --}}
                <a href="https://www.facebook.com/polyplexdigiprint" target="_blank" rel="noopener noreferrer"
                    class="hover:text-slate-300 transition-colors" aria-label="Facebook">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                    </svg>
                </a>
                {{-- YouTube --}}
                <a href="https://www.youtube.com/@polyplexdigiprint" target="_blank" rel="noopener noreferrer"
                    class="hover:text-slate-300 transition-colors" aria-label="YouTube">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                    </svg>
                </a>
            </div>

            {{-- Copyright & Legal Line --}}
            <div class="space-y-1 sm:text-right">
                <p class="font-sans text-[12px] text-[#E5E5E5]">
                    &copy; {{ date('Y') }} Polyplex DigiPrint. All rights reserved.
                </p>
                <p class="font-sans text-[11px] text-[#A3A3A3]">
                    Use of this website is subject to our
                    <a href="{{ route('privacy-transparency') }}" class="hover:text-white transition-colors">Privacy
                        Policy
                        &amp; Terms of Use</a>.
                </p>
            </div>
        </div>
    </div>

    {{-- Bottom Brand Color Stripe Bar (CMYK/Brand Spectrum) --}}
    <div class="w-full h-2 flex" aria-hidden="true">
        <div class="w-1/4 h-full bg-[#0e4175]"></div>
        <div class="w-1/4 h-full bg-[#d6001c]"></div>
        <div class="w-1/4 h-full bg-[#78aa00]"></div>
        <div class="w-1/4 h-full bg-[#3d3935]"></div>
    </div>
</footer>