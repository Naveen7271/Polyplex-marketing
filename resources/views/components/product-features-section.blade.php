{{--
Product Features Section ("KEY FEATURES")
Displays an atmospheric crimson-to-black-to-navy radial gradient section with optional centered statement headline,
centered "KEY FEATURES" overline, and a 3-column grid of crisp white feature cards.

Customization:
<x-product-features-section overline="KEY FEATURES" :statement="$statement" :features="$features" />
--}}
@props([
    'overline' => 'KEY FEATURES',
    'statement' => null,
    'features' => null,
])

@php
    $defaultFeatures = [
        [
            'id' => 'durability-tear-resistance',
            'title' => 'Durability and Tear Resistance',
            'description' => 'Designed to withstand tearing during handling and use, helping printed materials maintain their usability across different applications.',
        ],
        [
            'id' => 'versatile-application-potential',
            'title' => 'Versatile Application Potential',
            'description' => 'Suitable for photographic and general commercial applications where durable and reliable printed media is required.',
        ],
        [
            'id' => 'digital-production-printing',
            'title' => 'Digital Production Printing',
            'description' => 'Developed for digital production printing environments, supporting different printing requirements and production workflows.',
        ],
        [
            'id' => 'multiple-printing-technology-support',
            'title' => 'Multiple Printing Technology Support',
            'description' => 'Compatible with HP Indigo, dry toner and inkjet technologies, offering flexibility across different digital printing systems.',
        ],
        [
            'id' => 'dye-pigment-ink-compatibility',
            'title' => 'Dye and Pigment Ink Compatibility',
            'description' => 'Supports inkjet printing with both dye and pigment inks, accommodating different inkjet printing requirements.',
        ],
    ];

    $items = $features ?? $defaultFeatures;
@endphp

<section id="product-features"
    class="relative w-full py-14 sm:py-16 lg:py-20 overflow-hidden select-none"
    style="background:
        radial-gradient(ellipse 55% 110% at 0% 80%, rgba(139, 0, 0, 0.85) 0%, rgba(100, 0, 0, 0.4) 40%, rgba(4, 7, 16, 0) 75%),
        radial-gradient(ellipse 55% 110% at 100% 35%, rgba(14, 65, 116, 0.9) 0%, rgba(10, 48, 86, 0.45) 45%, rgba(4, 7, 16, 0) 75%),
        #040710;"
    aria-label="{{ $overline }} Section">

    {{-- Ambient Radial Glows --}}
    <div class="absolute -bottom-24 -left-24 w-[460px] h-[460px] bg-red-700/20 rounded-full blur-[110px] pointer-events-none"
        aria-hidden="true"></div>
    <div class="absolute -top-24 -right-24 w-[460px] h-[460px] bg-[#0E4174]/30 rounded-full blur-[110px] pointer-events-none"
        aria-hidden="true"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Optional Centered Brand Overview Statement --}}
        @if (!empty($statement))
            <div class="max-w-5xl mx-auto text-center mb-6 sm:mb-8">
                <p class="font-heading font-[600] text-white text-[20px] sm:text-[24px] md:text-[27px] lg:text-[29px] leading-[1.35] tracking-tight drop-shadow-[0_2px_8px_rgba(0,0,0,0.5)]">
                    {{ $statement }}
                </p>
            </div>
        @endif

        {{-- Centered Overline: KEY FEATURES --}}
        @if (!empty($overline))
            <div class="text-center mb-8 sm:mb-10">
                <span class="font-heading font-[500] text-[12px] sm:text-[13px] text-white/95 uppercase tracking-[0.2em]">
                    {{ $overline }}
                </span>
            </div>
        @endif

        {{-- 3-Column Responsive White Feature Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
            @foreach ($items as $feature)
                <div id="feature-card-{{ $feature['id'] ?? \Illuminate\Support\Str::slug($feature['title']) }}"
                    class="bg-white rounded-[4px] sm:rounded-[6px] border border-white/15 p-6 sm:p-7 lg:p-8 flex flex-col justify-start shadow-lg transition-all duration-200 hover:shadow-xl">

                    {{-- Feature Title in Navy Montserrat --}}
                    <h3 class="font-heading font-[600] text-[17px] sm:text-[18px] lg:text-[19px] leading-[1.32] text-[#0E4174] tracking-tight mb-3">
                        {{ $feature['title'] }}
                    </h3>

                    {{-- Feature Description --}}
                    <p class="font-sans text-[13px] sm:text-[13.5px] leading-[1.6] text-slate-800 font-normal">
                        {{ $feature['description'] }}
                    </p>
                </div>
            @endforeach
        </div>

    </div>
</section>
