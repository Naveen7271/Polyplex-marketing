@php
    $products = [
        [
            'id' => 'non-tear-media',
            'title' => 'Non-Tear Media',
            'title_lines' => ['Non-Tear', 'Media'],
            'description' => 'Durable Print Media for Demanding Digital Applications',
            'default_img' => 'images/product-non-tear.jpg',
            'alt' => 'Non-Tear Media luggage tag application',
            'category' => 'High Durability Synthetic Substrates',
            'link' => route('products.show', 'non-tear-media'),
        ],
        [
            'id' => 'digital-labels',
            'title' => 'Digital Labels',
            'title_lines' => ['Digital Labels'],
            'description' => 'Self-Adhesive Solutions for High-Impact Packaging & Branding',
            'default_img' => 'images/product-digital-labels.jpg',
            'alt' => 'Digital Labels gourmet jar packaging application',
            'category' => 'Self-Adhesive Digital Press Labels',
            'link' => route('products.show', 'digital-labels'),
        ],
        [
            'id' => 'inkjet-photo-media',
            'title' => 'Inkjet Photo Media',
            'title_lines' => ['Inkjet Photo', 'Media'],
            'description' => 'Gallery-Grade Archival Substrates for High-Fidelity Prints',
            'default_img' => 'images/product-inkjet-photo.jpg',
            'alt' => 'Inkjet Photo Media fine art gallery canvas display',
            'category' => 'Gallery-Grade Archival Photo Substrates',
            'link' => route('products.show', 'inkjet-photo-media'),
        ],
        [
            'id' => 'multi-purpose-labels',
            'title' => 'Multi-Purpose Labels',
            'title_lines' => ['Multi-Purpose', 'Labels'],
            'description' => 'Versatile Self-Adhesive Solutions for Commercial & Retail Applications',
            'default_img' => 'images/products/multi-purpose-labels.jpg',
            'alt' => 'Multi-Purpose Labels commercial and retail price tags',
            'category' => 'Versatile Commercial & Retail Labels',
            'link' => route('products.show', 'multi-purpose-labels'),
            'tablet_only' => true,
        ],
    ];

@endphp

{{-- Products Showcase Section --}}
<section id="products" class="relative w-full pt-8 pb-12 sm:py-12 lg:py-[69px] bg-[#0c0e14] overflow-hidden">
    {{-- Background Image (cropped to hide outer black frame and fill edge-to-edge) --}}
    <div class="absolute -top-[24%] bottom-0 -left-[10%] -right-[10%] z-0 pointer-events-none">
        <img src="{{ asset('images/products-showcase-bg.png') }}" alt="Products background"
            class="w-full h-full object-cover object-bottom">
    </div>

    {{-- Content Container --}}
    <div class="relative z-10 max-w-[1352px] mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Headline: Eyebrow, Montserrat Bold Centered Heading & Subtitle --}}
        <div class="text-center max-w-4xl mx-auto">
            <p class="font-heading text-xs sm:text-sm font-[500] uppercase tracking-[0.22em] text-white/95 mb-3">
                OUR PRODUCTS
            </p>
            <h2
                class="font-heading font-[700] text-[25px] min-[390px]:text-[28px] sm:text-3xl lg:text-[32px] text-white tracking-tight leading-snug drop-shadow-sm">
                One Portfolio.<br class="sm:hidden"> More Possibilities in Print.
            </h2>
            <p
                class="mt-3 sm:mt-4 font-sans text-[12.5px] sm:text-[15px] lg:text-[16px] font-normal text-white/90 leading-relaxed max-w-2xl mx-auto">
                Explore specialised media for photo printing, commercial print, labels, wide-format graphics,
                reprographics and prepress. Each category has its own application needs, finishes and compatible
                printing processes.
            </p>
        </div>

        {{-- Product Cards: Mobile Slider / Desktop Grid --}}
        <div class="mt-8 sm:mt-12 lg:mt-14 relative max-w-[363px] sm:max-w-none mx-auto">
            {{-- Mobile Left Arrow --}}
            <button type="button" id="products-showcase-prev-btn"
                class="sm:hidden absolute left-0 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white text-slate-900 shadow-lg flex items-center justify-center hover:bg-slate-100 active:scale-95 transition cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-white/70"
                aria-label="Previous product">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>

            {{-- Mobile Right Arrow --}}
            <button type="button" id="products-showcase-next-btn"
                class="sm:hidden absolute right-0 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white text-slate-900 shadow-lg flex items-center justify-center hover:bg-slate-100 active:scale-95 transition cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-white/70"
                aria-label="Next product">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>

            <div id="products-showcase-viewport" class="overflow-hidden sm:overflow-visible w-full">
                <div id="products-showcase-track"
                    class="flex sm:grid sm:grid-cols-2 lg:grid-cols-3 sm:gap-5 lg:gap-[20px] sm:justify-items-center transition-transform duration-300 ease-out sm:!transform-none">
                    @foreach ($products as $prod)
                        @php
                            // Check if custom uploaded product image exists
                            $customImg = null;
                            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                                $candidate = "images/product-{$prod['id']}.{$ext}";
                                if (file_exists(public_path($candidate))) {
                                    $customImg = asset($candidate);
                                    break;
                                }
                            }
                            $cardImg = $customImg ?? asset($prod['default_img']);
                        @endphp

                        <div
                            class="products-showcase-slide w-full shrink-0 px-5 sm:px-0 sm:w-full sm:shrink flex justify-center {{ !empty($prod['tablet_only']) ? 'lg:hidden' : '' }}">
                            <a href="{{ $prod['link'] }}"
                                class="relative w-full max-w-[323px] h-[392px] sm:h-[260px] md:h-[290px] lg:h-[392px] rounded-[5px] overflow-hidden border-[1px] border-[#FFFFFF] shadow-xl block bg-slate-950 focus:outline-none focus:ring-2 focus:ring-white/60">
                                {{-- Product Image --}}
                                <img src="{{ $cardImg }}" alt="{{ $prod['alt'] }}" class="w-full h-full object-cover"
                                    loading="lazy">

                                {{-- Subtle Dark Vignette Overlay for Text Legibility --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/10 to-black/35 pointer-events-none">
                                </div>

                                {{-- Product Title Overlay (Top-Left, Montserrat Bold, White Text) --}}
                                <div class="absolute top-0 left-0 pt-[32px] sm:pt-5 md:pt-6 lg:pt-[32px] px-[28px] sm:px-5 md:px-6 lg:px-[28px] z-10 text-left pointer-events-none">
                                    <h3
                                        class="font-heading font-[700] text-[28px] sm:text-xl md:text-2xl lg:text-[28px] text-white tracking-tight leading-tight drop-shadow-md">
                                        @foreach ($prod['title_lines'] as $line)
                                            <span class="block">{{ $line }}</span>
                                        @endforeach
                                    </h3>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Centered Explore All Products Button (Desktop / Tablet) --}}
        <div class="mt-10 sm:mt-12 lg:mt-14 hidden sm:flex justify-center">
            <a href="/products"
                class="inline-flex items-center justify-center bg-white text-slate-900 font-sans font-semibold text-sm sm:text-base px-8 sm:px-10 py-3 rounded-md shadow-md hover:bg-slate-100">
                Explore All Products
            </a>
        </div>

    </div>
</section>