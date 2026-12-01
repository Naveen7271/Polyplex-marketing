{{--
Blog & News Page - Curated Articles Grid Section: "MORE TO EXPLORE" / "LATEST BLOGS"
Displays:
1. Centered Section Eyebrow ("MORE TO EXPLORE" / "LATEST BLOGS") & Navy Intro Heading
2. 3-Column Grid of Curated Article Cards (3 cards per page across 4 pages)
3. Each Card features: Media preview, Author & Date row, Navy Title, Description, and "Read more ->" link
4. Interactive Pagination Controls: Prev Arrow, 4 Dots & Next Arrow
--}}
@props([
    'title' => 'MORE TO EXPLORE',
    'subtitle' => 'From choosing substrates for photobooks to understanding media for labels and wide-format displays, find approachable guides that connect technical knowledge to everyday printing challenges.',
    'excludeSlug' => null,
])

@php
    $exploreItems = \App\Support\BlogData::explore($excludeSlug);
    $explorePages = array_chunk($exploreItems, 3);
@endphp

@if (!empty($exploreItems) || empty($excludeSlug))
<section id="more-to-explore" class="w-full bg-[#F3F3F3] py-12 sm:py-16 lg:py-[60px] select-none" aria-label="{{ $title }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header: Eyebrow & Centered Lead Copy --}}
        <div class="text-center max-w-4xl mx-auto mb-10 sm:mb-12">
            <p class="font-heading font-[500] text-xs sm:text-[13px] text-slate-900 tracking-[0.22em] uppercase mb-3">
                {{ $title }}
            </p>
            <h2 class="font-heading font-[600] text-[18px] sm:text-[21px] lg:text-[23px] text-[#0E4174] leading-[1.4] max-w-3xl mx-auto">
                {{ $subtitle }}
            </h2>
        </div>

        @if (empty($exploreItems))
            <div class="bg-white rounded-[4px] border border-slate-200/80 p-10 text-center max-w-xl mx-auto">
                <p class="font-sans text-sm text-slate-600">No blog posts published yet.</p>
            </div>
        @endif

        {{-- Paginated 3-Column Grids of Article Cards (3 per page) --}}
        @foreach ($explorePages as $pageIndex => $pageItems)
            <div
                id="explore-grid-page-{{ $pageIndex + 1 }}"
                class="{{ $pageIndex > 0 ? 'hidden ' : '' }}grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-[24px] justify-items-center sm:justify-items-stretch transition-opacity duration-300"
            >
                @foreach ($pageItems as $item)
                    @php
                        $imgSrc = asset($item['card_image'] ?? $item['image'] ?? 'images/blog/blog-hero-bg.jpg');
                        $cardUrl = route('blog.show', $item['slug']);
                    @endphp
                    <article class="bg-white w-full max-w-[400px] sm:max-w-none rounded-[4px] shadow-xs border border-slate-200/70 p-4 flex flex-col justify-between hover:shadow-md transition-shadow group">
                        <div>
                            {{-- Card Thumbnail Image --}}
                            <a href="{{ $cardUrl }}" class="block w-full aspect-[16/10] rounded-[2px] overflow-hidden bg-slate-100 mb-3.5 relative">
                                <img
                                    src="{{ $imgSrc }}"
                                    alt="{{ $item['alt'] ?? $item['image_alt'] ?? $item['title'] }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    loading="lazy"
                                />
                            </a>

                            {{-- Author & Date --}}
                            <div class="flex items-center justify-between gap-3 font-sans text-[12px] font-normal text-slate-500 leading-[1.45] mb-2">
                                <span>{{ $item['author'] ?? 'Polyplex DigiPrint' }}</span>
                                <span>{{ $item['date'] ?? '' }}</span>
                            </div>

                            {{-- Title --}}
                            <h3 class="font-heading font-[600] text-[17px] sm:text-[18px] text-[#0E4174] leading-snug mb-2 group-hover:text-blue-900 transition-colors">
                                <a href="{{ $cardUrl }}" class="hover:underline">
                                    {{ $item['title'] }}
                                </a>
                            </h3>

                            {{-- Description --}}
                            <p class="font-sans text-[12.5px] sm:text-[13px] font-normal text-slate-600 leading-[1.55] line-clamp-3">
                                {{ $item['description'] ?? $item['excerpt'] ?? '' }}
                            </p>
                        </div>

                        {{-- Read more Link --}}
                        <div class="pt-5 mt-auto">
                            <a
                                href="{{ $cardUrl }}"
                                class="font-sans text-[13px] font-[500] text-[#D6001C] hover:text-[#b00017] inline-flex items-center gap-1.5 transition-colors"
                            >
                                <span>Read more</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endforeach

        {{-- Pagination Prev Arrow, Dots & Next Arrow Controls --}}
        @if (count($explorePages) > 1)
            <div class="flex items-center justify-center gap-2 mt-10 sm:mt-12" aria-label="Explore articles pagination">
                <button
                    id="explore-prev-btn"
                    type="button"
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-slate-300 hover:border-[#0E4174] text-slate-600 hover:text-[#0E4174] flex items-center justify-center transition-colors mr-3 cursor-pointer focus:outline-hidden"
                    aria-label="Previous explore articles"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </button>

                <div class="flex items-center gap-2">
                    @foreach ($explorePages as $pageIndex => $_)
                        <button
                            id="explore-dot-{{ $pageIndex + 1 }}"
                            type="button"
                            class="{{ $pageIndex === 0 ? 'w-2 h-2 rounded-full bg-[#0E4174]' : 'w-1.5 h-1.5 rounded-full bg-slate-300 hover:bg-slate-400' }} transition-all cursor-pointer focus:outline-hidden"
                            aria-label="Go to explore page {{ $pageIndex + 1 }}"
                            @if ($pageIndex === 0) aria-current="true" @endif
                        ></button>
                    @endforeach
                </div>

                <button
                    id="explore-next-btn"
                    type="button"
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-slate-300 hover:border-[#0E4174] text-slate-600 hover:text-[#0E4174] flex items-center justify-center transition-colors ml-3 cursor-pointer focus:outline-hidden"
                    aria-label="Next explore articles"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>
            </div>
        @endif

    </div>
</section>
@endif
