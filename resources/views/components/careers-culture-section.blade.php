{{--
Careers Footprint Stats & Current Opportunities Notice Section
Based on Polyplex DigiPrint Design:
1. Full-Width Crimson Red Stat Bar:
   - 09 Manufacturing Locations
   - 02 R&D Facilities
   - 12 Distribution & Convention Centres
2. Current Opportunities Intro & Empty-State Notice Box
--}}
@props([
    'stats' => [
        [
            'number' => '09',
            'label' => 'Manufacturing Locations',
        ],
        [
            'number' => '02',
            'label' => 'R&D Facilities',
        ],
        [
            'number' => '12',
            'label' => 'Distribution & Convention Centres',
        ],
    ],
    'intro' => 'Our teams bring together different perspectives to solve real customer and application challenges. If you are interested in growing your career with us, explore the positions currently open.',
    'emptyNotice' => 'There are no roles listed at present. Please revisit this page for future opportunities.',
    'showEmptyNotice' => true,
])

<section id="careers-culture-section" class="relative w-full"
    aria-label="Global Footprint and Career Opportunities">

    {{-- 1. Full-Width Crimson Red Stat Bar --}}
    <div class="w-full bg-[#D80018] py-8 sm:py-10 lg:py-11">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-white/30">
                @foreach ($stats as $stat)
                    <div class="text-center py-4 sm:py-1 px-4 sm:px-6">
                        <div
                            class="font-heading font-[600] text-4xl sm:text-5xl lg:text-[48px] text-white leading-none tracking-tight">
                            {{ $stat['number'] }}
                        </div>
                        <p
                            class="font-sans text-xs sm:text-[13.5px] md:text-[14px] font-medium text-white/95 mt-2.5 leading-snug">
                            {{ $stat['label'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 2. Opportunities Intro & Empty Notice Block --}}
    @if ($showEmptyNotice)
        <div id="open-positions" class="w-full bg-white py-14 sm:py-16 md:py-20">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <p
                    class="max-w-3xl mx-auto text-center font-heading font-[600] text-[18px] sm:text-[20px] md:text-[22px] text-slate-900 leading-[1.45] tracking-tight">
                    {{ $intro }}
                </p>

                <div
                    class="mt-8 sm:mt-10 bg-[#F3F3F3] rounded-[6px] py-8 sm:py-10 px-5 sm:px-8 flex items-center justify-center gap-3 text-center sm:text-left">
                    <svg class="w-5 h-5 text-slate-800 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <p class="font-sans text-[13.5px] sm:text-[14px] font-normal text-slate-800 leading-relaxed">
                        {{ $emptyNotice }}
                    </p>
                </div>
            </div>
        </div>
    @endif

</section>
