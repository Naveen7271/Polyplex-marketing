{{--
Product Page Hero Section
Displays the atmospheric hero banner with "Print Media for Every Possibility" headline,
overlapping circular badge with red side arcs, and portfolio overview narrative on a #F3F3F3 strip.

Customization:
Pass custom background image, headline, circle text, description, or optional badge via props:
<x-product-hero-section background-image="images/product-hero-bg.png"
    headline="Print Media for Every Possibility"
    circle-text="Explore solutions by application, material and printing process."
    description="The Polyplex DigiPrint portfolio covers..." />
--}}
@props([
    'backgroundImage' => 'images/product-hero-bg.png',
    'badge' => null,
    'headline' => 'Print Media for Every Possibility',
    'circleText' => 'Explore solutions by application, material and printing process.',
    'description' => 'The Polyplex DigiPrint portfolio covers photographic, commercial, label, signage, reprographic and prepress applications. Browse a product category to understand its typical uses, explore available grades and request the right technical information for your printing workflow.',
    'alt' => 'Polyplex DigiPrint - Print Media for Every Possibility',
])

<section id="product-hero-section"
    class="product-hero-container relative w-full select-none"
    aria-label="{{ !empty($badge) ? $badge . ' - ' : '' }}{{ $headline }}">

    {{-- Top Banner Area with Product Hero Background Imagery --}}
    <div class="relative h-[300px] sm:h-auto min-h-[300px] sm:min-h-[420px] lg:min-h-[499px] pt-[48px] sm:pt-20 pb-0 sm:pb-44 lg:pb-48 bg-slate-950 overflow-hidden">
        {{-- Background Image --}}
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img src="{{ asset($backgroundImage) }}" alt="{{ $alt }}"
                class="relative -top-[28%] h-[148%] w-full object-cover object-[47%_50%] sm:top-0 sm:h-full sm:object-[50%_62%] sm:scale-[1.18] pointer-events-none"
                loading="eager" fetchpriority="high" />

            {{-- Subtle Contrast Gradient --}}
            <div class="absolute inset-0 bg-gradient-to-r from-black/25 via-transparent to-transparent pointer-events-none"
                aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent pointer-events-none"
                aria-hidden="true"></div>
        </div>

        {{-- Banner Headline Container --}}
        <div class="relative max-w-7xl mx-auto px-6 sm:px-6 lg:px-8 pt-0 sm:pt-[32px] z-10">
            <div class="max-w-[300px] sm:max-w-3xl">
                @if (!empty($badge))
                    <div class="inline-flex flex-col items-start mb-4 sm:mb-5">
                        <span
                            class="font-heading text-[14px] sm:text-sm font-[500] text-[#F3F3F3] tracking-[0.2em] uppercase">
                            {{ $badge }}
                        </span>
                        <span class="w-8 sm:w-10 h-[1.5px] bg-white/80 mt-1.5 sm:mt-2" aria-hidden="true"></span>
                    </div>
                @endif

                <h1
                    class="font-heading font-[700] sm:font-[600] text-[27px] min-[390px]:text-[29px] sm:text-4xl md:text-[40px] lg:text-[40px] text-white tracking-tight leading-[1.18] sm:leading-[1.15] drop-shadow-[0_2px_10px_rgba(0,0,0,0.35)]">
                    {{ $headline }}
                </h1>
            </div>
        </div>

        {{-- Slide Pagination Indicator (— • • • •) --}}
        <div class="hidden sm:flex absolute bottom-6 sm:bottom-8 left-1/2 -translate-x-1/2 items-center gap-2 z-10"
            aria-hidden="true">
            <span class="w-10 sm:w-12 h-1 bg-white rounded-full"></span>
            <span class="w-1.5 h-1.5 bg-white/80 rounded-full"></span>
            <span class="w-1.5 h-1.5 bg-white/80 rounded-full"></span>
            <span class="w-1.5 h-1.5 bg-white/80 rounded-full"></span>
            <span class="w-1.5 h-1.5 bg-white/80 rounded-full"></span>
        </div>
    </div>

    {{-- Bottom Section (#F3F3F3) with Overlapping Circle Badge & Narrative --}}
    <div class="relative bg-[#F3F3F3] pt-6 pb-10 sm:pb-[76px] lg:pb-[76px] border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-14 items-center">

                {{-- Left: Overlapping Circle Badge --}}
                <div
                    class="lg:col-span-5 flex justify-center lg:justify-start -mt-[154px] sm:-mt-40 lg:-mt-[212px] relative z-20">
                    <div
                        class="relative w-[268px] h-[268px] sm:w-[340px] sm:h-[340px] md:w-[400px] md:h-[400px] xl:w-[424px] xl:h-[424px] shrink-0 bg-white rounded-full shadow-2xl flex items-center justify-center p-8 sm:p-10 md:p-12 text-center border border-slate-100">

                        {{-- Red Side Borders / Arcs --}}
                        <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 424 424"
                            fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            {{-- Left Red Border Arc --}}
                            <path d="M 127 39.84 A 192 192 0 0 0 127 384.16 L 127 363.83 A 174 174 0 0 1 127 60.17 Z"
                                fill="#d6001c" />

                            {{-- Right Red Border Arc --}}
                            <path d="M 297 39.84 A 192 192 0 0 1 297 384.16 L 297 363.83 A 174 174 0 0 0 297 60.17 Z"
                                fill="#d6001c" />
                        </svg>

                        {{-- Circle Text Content --}}
                        @if (!empty($circleText))
                            <p
                                class="relative z-10 font-sans text-[14px] sm:text-[17px] md:text-[18px] lg:text-[19px] leading-[1.45] sm:leading-[1.55] text-[#003570] font-[600] tracking-normal max-w-[185px] sm:max-w-[270px]">
                                {{ $circleText }}
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Right: Portfolio Overview Narrative --}}
                <div class="lg:col-span-7 pt-1 sm:pt-2 lg:pt-0">
                    @if (!empty($description))
                        <p class="text-slate-900 text-[14px] sm:text-base lg:text-[16px] leading-[1.6] font-[500]">
                            {{ $description }}
                        </p>
                    @endif
                </div>

            </div>
        </div>
    </div>

</section>
