{{--
Product Key Benefits Section
Supports two layouts driven by CMS fields:
1. With top section heading / description / overline (e.g. "Why Choose a Gloss Finish?" + KEY BENEFITS + 3-column callouts).
2. Without top section heading (e.g. 2-column callout blocks, each with its own bold Title & Description accented with a left vertical rule).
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

    $items = [];
    foreach (is_array($benefits) ? $benefits : [] as $benefit) {
        if (is_array($benefit)) {
            $itemTitle = trim((string) ($benefit['title'] ?? ''));
            $itemContent = trim((string) ($benefit['content'] ?? ''));
        } else {
            $itemTitle = '';
            $itemContent = trim((string) $benefit);
        }

        if ($itemTitle === '' && $itemContent === '') {
            continue;
        }

        $items[] = [
            'title' => $itemTitle,
            'content' => $itemContent,
        ];
    }

    $hasTopHeader = $displayTitle !== '' || $displayDescription !== '';
    $showOverline = $displayOverline !== '' && ($hasTopHeader || ! collect($items)->contains(fn ($item) => $item['title'] !== ''));
    $hasTopBlock = $hasTopHeader || $showOverline;
    $hasContent = $hasTopHeader || ! empty($items);

    $itemCount = count($items);
    $gridColsClass = $itemCount === 1
        ? 'grid-cols-1'
        : ($itemCount === 2 ? 'grid-cols-1 md:grid-cols-2 gap-8 sm:gap-10 lg:gap-14' : 'grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 lg:gap-10');
@endphp

@if ($hasContent)
    <section id="product-benefits" class="relative w-full py-14 sm:py-16 lg:py-[76px] bg-white select-none"
        aria-labelledby="{{ $displayTitle !== '' ? 'product-benefits-heading' : '' }}">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Optional Top Section Heading --}}
            @if ($displayTitle !== '')
                <h2 id="product-benefits-heading"
                    class="font-heading font-[700] text-[26px] sm:text-[30px] lg:text-[32px] text-[#0E4174] tracking-tight leading-tight">
                    {{ $displayTitle }}
                </h2>
            @endif

            {{-- Optional Top Supporting Narrative --}}
            @if ($displayDescription !== '')
                <p
                    class="{{ $displayTitle !== '' ? 'mt-3 sm:mt-4 ' : '' }}max-w-3xl font-sans font-normal text-[14px] sm:text-[15px] text-[#1E1E1E] leading-relaxed">
                    {{ $displayDescription }}
                </p>
            @endif

            {{-- Benefits / Callout Items Grid --}}
            @if (! empty($items))
                @if ($showOverline)
                    <div class="{{ $hasTopHeader ? 'mt-9 sm:mt-11 ' : '' }}mb-5 sm:mb-6">
                        <span class="font-heading font-[600] text-[12px] sm:text-[13px] tracking-[0.18em] uppercase text-[#0E4174]">
                            {{ $displayOverline }}
                        </span>
                    </div>
                @endif

                <div class="{{ ($hasTopHeader && ! $showOverline) ? 'mt-9 sm:mt-11 ' : '' }}grid {{ $gridColsClass }}">
                    @foreach ($items as $item)
                        @php
                            $hasItemTitle = $item['title'] !== '';
                        @endphp
                        <div class="border-l-[1.5px] border-[#353535] {{ $hasItemTitle ? 'pl-5 sm:pl-6 py-1' : 'pl-4 py-0.5' }}">
                            @if ($hasItemTitle)
                                <h3 class="font-heading font-[700] text-[18px] sm:text-[20px] text-[#1E1E1E] tracking-tight leading-snug mb-2.5">
                                    {{ $item['title'] }}
                                </h3>
                            @endif

                            @if ($item['content'] !== '')
                                <p class="font-sans font-normal {{ $hasItemTitle ? 'text-[13.5px] sm:text-[14.5px]' : 'text-[13.5px] sm:text-[14px]' }} text-[#1E1E1E] leading-relaxed">
                                    {{ $item['content'] }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>
@endif
