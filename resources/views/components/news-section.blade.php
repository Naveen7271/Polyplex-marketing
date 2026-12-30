@php
    $newsItems = \App\Support\NewsData::cards();
    $newsPages = array_chunk($newsItems, 3);
@endphp

{{-- News & Technology Section --}}
<section id="news" class="relative w-full py-12 sm:py-16 lg:py-[60px] bg-[#F3F3F3] select-none" aria-labelledby="news-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Heading --}}
        <div class="text-center max-w-4xl mx-auto mb-8 sm:mb-10 lg:mb-12">
            <h2 id="news-heading"
                class="font-heading font-[700] text-[32px] sm:text-3xl lg:text-[32px] text-[#0E4174] tracking-tight leading-tight">
                Insights and News
            </h2>
        </div>

        @if (empty($newsItems))
            <div class="bg-white rounded-[8px] border border-slate-200/80 p-10 text-center max-w-xl mx-auto">
                <p class="font-sans text-sm text-slate-600">No news or events published yet.</p>
            </div>
        @endif

        {{-- Paginated 3x1 Grids of News Cards (3 per page) --}}
        @foreach ($newsPages as $pageIndex => $pageItems)
            <div
                id="news-grid-page-{{ $pageIndex + 1 }}"
                class="{{ $pageIndex > 0 ? 'hidden ' : '' }}grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-[24px] justify-items-center sm:justify-items-stretch"
            >
                @foreach ($pageItems as $item)
                    @php
                        $cardImage = $item['card_image'] ?? $item['image'] ?? '';
                        $imgSrc = null;
                        if ($cardImage !== '' && file_exists(public_path($cardImage))) {
                            $imgSrc = asset($cardImage);
                        }
                    @endphp
                    <article class="bg-white w-full max-w-[400px] sm:max-w-none rounded-[8px] shadow-xs border border-slate-200/70 p-4 flex flex-col justify-between hover:shadow-md transition-shadow group">
                        <div>
                            {{-- Card Thumbnail Image --}}
                            <a href="{{ route('news.show', $item['slug']) }}" class="block w-full aspect-[16/10] rounded-[4px] overflow-hidden bg-slate-100 mb-3.5 relative">
                                @if ($imgSrc)
                                    <img
                                        src="{{ $imgSrc }}"
                                        alt="{{ $item['alt'] ?? $item['title'] }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        loading="lazy"
                                    />
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center">
                                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">News Image</span>
                                    </div>
                                @endif
                            </a>

                            {{-- Date & Venue --}}
                            <p class="font-sans text-[12px] font-normal text-slate-500 leading-[1.45] mb-2">
                                {{ $item['card_date'] ?? $item['date'] ?? '' }}
                            </p>

                            {{-- Title --}}
                            <h3 class="font-heading font-[600] text-[17px] sm:text-[18px] text-[#0E4174] leading-snug mb-2 line-clamp-1 group-hover:text-blue-900 transition-colors">
                                <a href="{{ route('news.show', $item['slug']) }}" class="hover:underline">
                                    {{ $item['title'] }}
                                </a>
                            </h3>

                            {{-- Excerpt --}}
                            <p class="font-sans text-[12.5px] sm:text-[13px] font-normal text-slate-600 leading-[1.55] line-clamp-3">
                                {{ $item['excerpt'] ?? '' }}
                            </p>
                        </div>

                        {{-- Read more Link --}}
                        <div class="pt-5 mt-auto">
                            <a
                                href="{{ route('news.show', $item['slug']) }}"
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

        {{-- Pagination Prev Arrow, Dots & Next Arrow --}}
        @if (count($newsPages) > 1)
            <div class="flex items-center justify-center gap-2 mt-10 sm:mt-12" aria-label="News pagination">
                <button
                    id="news-prev-btn"
                    type="button"
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-slate-300 hover:border-[#0b2b4e] text-slate-600 hover:text-[#0b2b4e] flex items-center justify-center transition-colors mr-3 cursor-pointer focus:outline-hidden"
                    aria-label="Previous news items"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </button>

                <div class="flex items-center gap-2">
                    @foreach ($newsPages as $pageIndex => $_)
                        <button
                            id="news-dot-{{ $pageIndex + 1 }}"
                            type="button"
                            class="{{ $pageIndex === 0 ? 'w-2 h-2 rounded-full bg-[#0b2b4e]' : 'w-1.5 h-1.5 rounded-full bg-slate-300 hover:bg-slate-400' }} transition-all cursor-pointer focus:outline-hidden"
                            aria-label="Go to news page {{ $pageIndex + 1 }}"
                            @if ($pageIndex === 0) aria-current="true" @endif
                        ></button>
                    @endforeach
                </div>

                <button
                    id="news-next-btn"
                    type="button"
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-slate-300 hover:border-[#0b2b4e] text-slate-600 hover:text-[#0b2b4e] flex items-center justify-center transition-colors ml-3 cursor-pointer focus:outline-hidden"
                    aria-label="Next news items"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>
            </div>
        @endif

        {{-- Centered "View More" CTA Button --}}
        <div class="mt-8 sm:mt-10 flex justify-center">
            <a
                href="{{ route('blog', ['tab' => 'news']) }}"
                class="inline-flex items-center justify-center px-5 py-2.5 rounded-[3px] bg-[#0E4174] hover:bg-[#092f55] text-white font-sans font-semibold text-sm sm:text-[15px] transition-colors shadow-xs focus:outline-hidden focus:ring-2 focus:ring-[#0E4174] focus:ring-offset-2 focus:ring-offset-[#F3F3F3]"
            >
                View More
            </a>
        </div>

    </div>
</section>
