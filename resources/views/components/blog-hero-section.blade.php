{{--
Blog & News Page - First Section Component
Displays:
1. Top Category Filter Tabs: [ INSIGHTS ] [ NEWS & EVENTS ]
2. Insights Hero Split Section (Active under INSIGHTS tab):
- Left Intro Column: "Ideas, Insights & Innovations in Print.", subtitle & supporting description
- Right Featured Card Banner: Flat-lay Open Art Book Background with Centered White "FEATURED BLOG" Card
3. News & Events Hero Full-Bleed Banner (Active under NEWS & EVENTS tab):
- Full-Width Polyplex DigiPrint Exhibition Pavilion Booth Background
- Left Overlaid White Card with "FEATURED NEWS", Crimson Accent Line, Title, Date & Venue, Summary, and "Read More"
Button
--}}
@props([
    'activeTab' => 'blogs',
    'introTitle' => "Ideas, Insights &\nInnovations in Print.",
    'introSubtitle' => 'Product knowledge, applications and industry perspectives.',
    'introDescription' => 'Explore practical insights on print media, materials, applications and printing workflows. Our articles are designed to help customers understand choices, discover possibilities and select products more confidently.',
    'blogBadge' => 'FEATURED BLOG',
    'blogBgImage' => 'images/blog/blog-hero-bg.jpg',
    'newsBadge' => 'FEATURED NEWS',
    'newsTitle' => 'Tamil Nadu Print & Pack 2026',
    'newsDates' => '02–04 October 2026 | Codissia Trade Fair Centre, Coimbatore, Tamil Nadu',
    'newsExcerpt' => 'Polyplex DigiPrint participated in Tamil Nadu Print & Pack 2026, held from 02–04 October 2026 at Codissia Trade Fair Centre, Coimbatore, Tamil Nadu.',
    'newsSlug' => 'tamil-nadu-print-and-pack-2026',
    'newsBgImage' => 'images/blog/news-hero-bg.jpg',
])

@php
    $requestedTab = strtolower((string) request()->query('tab', $activeTab));
    $resolvedTab = match ($requestedTab) {
        'news', 'news-events' => 'news',
        'gallery' => 'gallery',
        default => 'blogs',
    };

    $featuredBlog = \App\Support\BlogData::featured();
    $blogTitle = $featuredBlog['title'] ?? null;
    $blogExcerpt = $featuredBlog
        ? ($featuredBlog['excerpt'] ?: \Illuminate\Support\Str::limit(implode(' ', $featuredBlog['intro'] ?? []), 150))
        : null;
    $blogSlug = $featuredBlog['slug'] ?? null;
    if ($featuredBlog && ! empty($featuredBlog['image'])) {
        $blogBgImage = $featuredBlog['image'];
    }

    $featuredNews = \App\Support\NewsData::featured();
    $resolvedNewsTitle = $featuredNews['title'] ?? null;
    $resolvedNewsDates = $featuredNews['card_date'] ?? ($featuredNews['date'] ?? null);
    $resolvedNewsExcerpt = $featuredNews['excerpt'] ?? null;
    $resolvedNewsSlug = $featuredNews['slug'] ?? null;
    if ($featuredNews && ! empty($featuredNews['image'])) {
        $newsBgImage = $featuredNews['image'];
    }
@endphp

<section id="blog-hero-section" class="w-full bg-[#FBFBFB] pt-6 sm:pt-8 md:pt-10 select-none"
    aria-label="Blog and News Portal">

    {{-- 1. Category Filter Navigation Tabs --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-2 sm:gap-3.5 {{ $resolvedTab === 'gallery' ? 'pb-6 sm:pb-8' : 'mb-6 sm:mb-8' }}"
            id="blog-tabs-wrapper"
            role="tablist"
            aria-label="Blog and News categories">
            {{-- Insights Tab --}}
            <button type="button" id="blog-tab-blogs" role="tab" aria-selected="{{ $resolvedTab === 'blogs' ? 'true' : 'false' }}" aria-controls="blog-panel-blogs"
                data-tab="blogs"
                class="blog-category-tab px-3.5 sm:px-6 py-2 sm:py-2.5 rounded-[4px] text-[11px] sm:text-[13px] font-[600] tracking-wider uppercase transition-all duration-200 cursor-pointer {{ $resolvedTab === 'blogs' ? 'bg-[#0E4174] text-white shadow-xs' : 'bg-[#DFDFE7] hover:bg-[#d0dbe6] text-[#0E4174]' }}">
                INSIGHTS
            </button>

            {{-- News & Events Tab --}}
            <button type="button" id="blog-tab-news" role="tab" aria-selected="{{ $resolvedTab === 'news' ? 'true' : 'false' }}" aria-controls="blog-panel-news"
                data-tab="news"
                class="blog-category-tab px-3.5 sm:px-6 py-2 sm:py-2.5 rounded-[4px] text-[11px] sm:text-[13px] font-[600] tracking-wider uppercase transition-all duration-200 cursor-pointer {{ $resolvedTab === 'news' ? 'bg-[#0E4174] text-white shadow-xs' : 'bg-[#DFDFE7] hover:bg-[#d0dbe6] text-[#0E4174]' }}">
                NEWS &amp; EVENTS
            </button>

            {{-- Gallery Tab --}}
            <button type="button" id="blog-tab-gallery" role="tab" aria-selected="{{ $resolvedTab === 'gallery' ? 'true' : 'false' }}" aria-controls="gallery-explore-container"
                data-tab="gallery"
                class="blog-category-tab px-3.5 sm:px-6 py-2 sm:py-2.5 rounded-[4px] text-[11px] sm:text-[13px] font-[600] tracking-wider uppercase transition-all duration-200 cursor-pointer {{ $resolvedTab === 'gallery' ? 'bg-[#0E4174] text-white shadow-xs' : 'bg-[#DFDFE7] hover:bg-[#d0dbe6] text-[#0E4174]' }}">
                GALLERY
            </button>
        </div>
    </div>

    {{-- 2. Tab Panel 1: Insights (Split Intro + Featured Blog Hero Card) --}}
    <div id="blog-panel-blogs" role="tabpanel" aria-labelledby="blog-tab-blogs"
        class="{{ $resolvedTab === 'blogs' ? 'block ' : 'hidden ' }}transition-opacity duration-300 border-b border-slate-200/80 pb-10 sm:pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 xl:gap-12 items-start">

                {{-- Left Column: Editorial Intro --}}
                <div class="lg:col-span-4 lg:pt-10 xl:pt-12">
                    <h1
                        class="font-heading font-[600] text-[24px] sm:text-[27px] lg:text-[29px] text-slate-900 leading-[1.24] tracking-tight whitespace-pre-line">
                        {{ $introTitle }}
                    </h1>

                    <p
                        class="mt-3.5 sm:mt-4 font-heading font-[600] text-[14.5px] sm:text-[15.5px] text-slate-800 leading-[1.45]">
                        {{ $introSubtitle }}
                    </p>

                    <p
                        class="mt-3.5 sm:mt-4 font-sans text-[13px] sm:text-[13.5px] text-slate-600 font-normal leading-[1.6] max-w-md">
                        {{ $introDescription }}
                    </p>
                </div>

                {{-- Right Column: Background Image + Centered Featured Blog Card --}}
                <div class="lg:col-span-8">
                    <div
                        class="relative w-full overflow-hidden min-h-[380px] sm:min-h-[430px] lg:min-h-[460px] flex items-center justify-center p-5 sm:p-8 lg:p-12 shadow-sm border border-slate-200/70 bg-slate-100">

                        {{-- Background Image --}}
                        <div class="absolute inset-0 z-0">
                            <img src="{{ asset($blogBgImage) }}" alt="{{ $blogTitle ? 'Featured Blog - ' . $blogTitle : 'Polyplex DigiPrint Insights' }}"
                                class="w-full h-full object-cover object-center pointer-events-none" loading="eager"
                                fetchpriority="high" />
                        </div>

                        {{-- Centered Overlaid White Card --}}
                        <article
                            class="relative z-10 bg-white rounded-[4px] shadow-xl border border-slate-100/90 p-7 sm:p-9 lg:p-11 w-full max-w-[490px]">
                            {{-- Eyebrow & Crimson Accent Line --}}
                            <div class="mb-4">
                                <span
                                    class="text-[#D6001C] font-heading font-[600] text-[11px] sm:text-[12px] tracking-[0.18em] uppercase inline-block">
                                    {{ $blogBadge }}
                                </span>
                                <span class="block w-8 sm:w-9 h-[1.5px] bg-[#D6001C] mt-2" aria-hidden="true"></span>
                            </div>

                            @if ($featuredBlog && $blogTitle && $blogSlug)
                                {{-- Main Headline --}}
                                <h2
                                    class="font-heading font-[600] text-[22px] sm:text-[26px] lg:text-[28px] text-[#0E4174] leading-[1.24] tracking-tight">
                                    {{ $blogTitle }}
                                </h2>

                                {{-- Excerpt --}}
                                @if ($blogExcerpt)
                                    <p
                                        class="font-sans text-[13px] sm:text-[13.5px] lg:text-[14px] text-slate-600 font-normal leading-relaxed mt-3.5 sm:mt-4 mb-6">
                                        {{ $blogExcerpt }}
                                    </p>
                                @endif

                                {{-- CTA Button: "Read More" --}}
                                <div class="mt-6">
                                    <a href="{{ route('blog.show', $blogSlug) }}" id="btn-read-more-blog"
                                        class="inline-flex items-center justify-center px-6 sm:px-7 py-2.5 bg-[#0E4174] hover:bg-[#092f55] active:bg-[#072442] text-white text-[13px] sm:text-[13.5px] font-[500] rounded-[4px] transition-all duration-150 shadow-xs cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[#0E4174] focus:ring-offset-2">
                                        Read More
                                    </a>
                                </div>
                            @else
                                <h2
                                    class="font-heading font-[600] text-[22px] sm:text-[26px] lg:text-[28px] text-[#0E4174] leading-[1.24] tracking-tight">
                                    Insights Coming Soon
                                </h2>
                                <p
                                    class="font-sans text-[13px] sm:text-[13.5px] lg:text-[14px] text-slate-600 font-normal leading-relaxed mt-3.5 sm:mt-4">
                                    No blog articles have been published yet. New insights will appear here once posted.
                                </p>
                            @endif
                        </article>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- 3. Tab Panel 2: News & Events (Full-Width Exhibition Hero Banner + Left Overlaid White Card) --}}
    <div id="blog-panel-news" role="tabpanel" aria-labelledby="blog-tab-news"
        class="{{ $resolvedTab === 'news' ? 'block ' : 'hidden ' }}transition-opacity duration-300">
        <div
            class="relative w-full overflow-hidden min-h-[430px] sm:min-h-[470px] lg:min-h-[500px] flex items-center bg-slate-900">

            {{-- Full-Bleed Background Image: Polyplex DigiPrint Exhibition Pavilion Booth --}}
            <div class="absolute inset-0 z-0">
                <img src="{{ asset($newsBgImage) }}" alt="{{ $resolvedNewsTitle ? 'Featured News - ' . $resolvedNewsTitle : 'Polyplex DigiPrint News & Events' }}"
                    class="w-full h-full object-cover object-center pointer-events-none" loading="lazy" />
                <div class="md:hidden absolute inset-0 bg-gradient-to-t from-black/60 via-black/25 to-transparent pointer-events-none"
                    aria-hidden="true"></div>
            </div>

            {{-- Left Overlaid White Card inside max-w-7xl container --}}
            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
                <article
                    class="bg-white rounded-[4px] shadow-xl border border-slate-100/90 p-7 sm:p-9 lg:p-11 max-w-full sm:max-w-[500px] lg:max-w-[520px]">
                    {{-- Eyebrow & Crimson Accent Line --}}
                    <div class="mb-4">
                        <span
                            class="text-[#D6001C] font-heading font-[600] text-[11px] sm:text-[12px] tracking-[0.18em] uppercase inline-block">
                            {{ $newsBadge }}
                        </span>
                        <span class="block w-8 sm:w-9 h-[1.5px] bg-[#D6001C] mt-2" aria-hidden="true"></span>
                    </div>

                    @if ($featuredNews && $resolvedNewsTitle && $resolvedNewsSlug)
                        {{-- Main Headline --}}
                        <h2
                            class="font-heading font-[600] text-[24px] sm:text-[28px] lg:text-[32px] text-[#0E4174] leading-[1.2] tracking-tight">
                            {{ $resolvedNewsTitle }}
                        </h2>

                        {{-- Date Range & Venue Subtitle --}}
                        @if ($resolvedNewsDates)
                            <p class="font-sans text-[12.5px] sm:text-[13px] text-slate-500 font-normal leading-relaxed mt-3.5">
                                {{ $resolvedNewsDates }}
                            </p>
                        @endif

                        {{-- Participation Description --}}
                        @if ($resolvedNewsExcerpt)
                            <p
                                class="font-sans text-[13px] sm:text-[13.5px] lg:text-[14px] text-slate-700 font-normal leading-relaxed mt-3.5 mb-6">
                                {{ $resolvedNewsExcerpt }}
                            </p>
                        @endif

                        {{-- CTA Button: "Read More" --}}
                        <div>
                            <a href="{{ route('news.show', $resolvedNewsSlug) }}" id="btn-read-more-news"
                                class="inline-flex items-center justify-center px-6 sm:px-7 py-2.5 bg-[#0E4174] hover:bg-[#092f55] active:bg-[#072442] text-white text-[13px] sm:text-[13.5px] font-[500] rounded-[4px] transition-all duration-150 shadow-xs cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[#0E4174] focus:ring-offset-2">
                                Read More
                            </a>
                        </div>
                    @else
                        <h2
                            class="font-heading font-[600] text-[24px] sm:text-[28px] lg:text-[32px] text-[#0E4174] leading-[1.2] tracking-tight">
                            News &amp; Events Coming Soon
                        </h2>
                        <p
                            class="font-sans text-[13px] sm:text-[13.5px] lg:text-[14px] text-slate-700 font-normal leading-relaxed mt-3.5">
                            No news or events have been published yet. Updates will appear here once posted.
                        </p>
                    @endif
                </article>
            </div>

        </div>
    </div>

</section>