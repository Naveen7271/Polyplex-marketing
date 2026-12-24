{{--
Product Key Benefits Section ("Where the Material Makes a Difference")
Displays a centered narrative block with an optional overline and a 3-column
row of benefit callouts accented with left vertical rules.

Customization:
Pass custom title, description, overline, or benefits array via props:
<x-product-benefits-section :title="$title" :description="$description" :overline="$overline" :benefits="$benefits" />
--}}
@props([
    'title' => null,
    'description' => null,
    'overline' => null,
    'benefits' => [],
])

@php
    $displayTitle = trim((string) ($title ?? ''));
    $displayDescription = trim((string) ($description ?? ''));
    $displayOverline = trim((string) ($overline ?? ''));
    $items = array_values(array_filter(
        is_array($benefits) ? $benefits : [],
        static fn ($benefit): bool => trim((string) $benefit) !== ''
    ));

    $hasContent = $displayTitle !== '' || $displayDescription !== '' || ! empty($items);
@endphp

@if ($hasContent)
    <section id="product-benefits" class="relative w-full py-14 sm:py-16 lg:py-[76px] bg-white select-none"
        aria-labelledby="{{ $displayTitle !== '' ? 'product-benefits-heading' : '' }}">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Heading --}}
            @if ($displayTitle !== '')
                <h2 id="product-benefits-heading"
                    class="font-heading font-[700] text-[26px] sm:text-[30px] lg:text-[32px] text-[#0E4174] tracking-tight leading-tight">
                    {{ $displayTitle }}
                </h2>
            @endif

            {{-- Supporting Narrative --}}
            @if ($displayDescription !== '')
                <p
                    class="{{ $displayTitle !== '' ? 'mt-3 sm:mt-4 ' : '' }}max-w-3xl font-sans font-normal text-[14px] sm:text-[15px] text-[#1E1E1E] leading-relaxed">
                    {{ $displayDescription }}
                </p>
            @endif

            {{-- Overline & 3-Column Benefits Row --}}
            @if (! empty($items))
                @if ($displayOverline !== '')
                    <div class="mt-9 sm:mt-11 mb-5 sm:mb-6">
                        <span class="font-heading font-[600] text-[12px] sm:text-[13px] tracking-[0.18em] uppercase text-[#0E4174]">
                            {{ $displayOverline }}
                        </span>
                    </div>
                @endif

                <div class="{{ $displayOverline === '' ? 'mt-9 sm:mt-11 ' : '' }}grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 lg:gap-10">
                    @foreach ($items as $benefit)
                        <div class="border-l-[1.5px] border-[#353535] pl-4 py-0.5">
                            <p class="font-sans font-normal text-[13.5px] sm:text-[14px] text-[#1E1E1E] leading-relaxed">
                                {{ $benefit }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>
@endif
