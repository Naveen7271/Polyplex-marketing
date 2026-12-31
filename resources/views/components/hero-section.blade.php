@php
    $homeHeroMedia = \App\Models\SiteSetting::heroMedia('home');
@endphp

{{-- Hero Section --}}
    <section class="relative w-full select-none" data-hero-root>

            {{-- Top Banner Area with CMS Single Image/Video or Carousel --}}
            <div
                class="relative h-[320px] sm:h-auto min-h-[320px] sm:min-h-[420px] lg:min-h-[499px] pt-[84px] sm:pt-20 pb-0 sm:pb-44 lg:pb-48 bg-slate-950 overflow-hidden">
                <x-hero-media-stage :config="$homeHeroMedia" variant="home" />

                {{-- Banner Content Container --}}
                    <div
                        class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-[10px] pt-0 sm:pt-[40px] z-10 pointer-events-none">
                        <div class="max-w-3xl">
                            <h1 data-hero-headline
                                data-default-headline="Built on two legacies.&lt;br&gt;Designed for the future."
                                class="font-heading font-[600] text-[26px] min-[390px]:text-[28px] sm:text-4xl md:text-5xl lg:text-[40px] text-white tracking-tight leading-[1.18] sm:leading-[1.15]">
                                Built on two legacies.<br>
                                Designed for the future.
                            </h1>
                        </div>
                    </div>
                </div>

                {{-- Bottom White Section with Overlapping Circle Badge & Narrative --}}
                <div class="relative bg-[#F3F3F3] pt-6 pb-12 sm:pb-[76px] lg:pb-[76px] border-b border-slate-200/80">
                    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 sm:gap-8 lg:gap-14 items-center">

                            {{-- Left: Overlapping Circle Badge --}}
                            <div
                                class="lg:col-span-5 flex justify-start -mt-[122px] sm:-mt-40 md:-mt-[175px] lg:-mt-[212px] pl-1.5 sm:pl-0 relative z-20">
                                <div class="relative w-[224px] h-[224px] sm:w-[320px] sm:h-[320px] md:w-[350px] md:h-[350px] lg:w-[424px] lg:h-[424px]
                        shrink-0 bg-white rounded-full shadow-2xl flex items-center justify-center p-6 sm:p-9 md:p-10 lg:p-12
                        text-center border border-slate-100">

                                    {{-- Red Side Borders / Arcs --}}
                                    <svg class="absolute inset-0 w-full h-full pointer-events-none"
                                        viewBox="0 0 424 424" fill="none" xmlns="http://www.w3.org/2000/svg"
                                        aria-hidden="true">
                                        {{-- Left Red Border Arc --}}
                                        <path
                                            d="M 127 39.84 A 192 192 0 0 0 127 384.16 L 127 363.83 A 174 174 0 0 1 127 60.17 Z"
                                            fill="#d6001c" />

                                        {{-- Right Red Border Arc --}}
                                        <path
                                            d="M 297 39.84 A 192 192 0 0 1 297 384.16 L 297 363.83 A 174 174 0 0 0 297 60.17 Z"
                                            fill="#d6001c" />
                                    </svg>

                                    {{-- Circle Narrative Content --}}
                                    <p
                                        class="relative z-10 font-sans text-[12.5px] sm:text-[17px] md:text-[18px] lg:text-[20px] leading-[1.4] sm:leading-[1.6] lg:leading-[1.65] text-[#003570] font-[600] tracking-normal max-w-[155px] sm:max-w-[230px] md:max-w-[250px] lg:max-w-[285px]">
                                        Materials expertise meets print application know-how.
                                    </p>
                                </div>
                            </div>

                            {{-- Right: Narrative Text & CTA Button --}}
                            <div class="lg:col-span-7 space-y-6 pt-0 sm:pt-2 lg:pt-0">
                                <p
                                    class="text-slate-800 text-[14.5px] sm:text-base lg:text-[16px] leading-relaxed font-[500]">
                                    Polyplex DigiPrint is a strategic joint venture between Polyplex and TechNova,
                                    bringing together
                                    complementary strengths in materials, coated substrates and printing applications.
                                    We focus on
                                    media solutions that help print businesses create high-quality work across a wide
                                    range of
                                    applications.
                                </p>

                                <div class="flex flex-col items-start sm:flex-row sm:flex-wrap sm:items-center gap-4">
                                    <a href="{{ route('products') }}"
                                        class="inline-flex items-center justify-center px-11 sm:px-[20px] py-[10px] rounded-sm bg-[#003570] hover:bg-[#071d36] text-white font-[500] text-[15px] sm:text-[16px] transition-colors shadow-xs focus:outline-hidden focus:ring-2 focus:ring-[#0b2b4e] focus:ring-offset-2">
                                        Explore Products
                                    </a>

                                    <button type="button" id="hero-find-media-btn" data-open-search
                                        class="inline-flex items-center gap-2.5 px-5 sm:px-6 py-[10px] rounded-full bg-white border border-[#D4D4D4] hover:border-[#003570] hover:bg-slate-50 text-[#003570] font-[500] text-[14.5px] sm:text-[16px] transition-colors shadow-2xs cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[#0b2b4e] focus:ring-offset-2"
                                        aria-label="Find Media by Applications">
                                        <svg class="w-5 h-5 shrink-0 text-[#003570]" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                            aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                        </svg>
                                        <span>Find Media by Applications</span>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
    </section>