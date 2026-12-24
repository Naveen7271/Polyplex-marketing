@php
    $requestedTab = strtolower((string) request()->query('tab', 'blogs'));
    $resolvedTab = match ($requestedTab) {
        'news', 'news-events' => 'news',
        'gallery' => 'gallery',
        default => 'blogs',
    };
@endphp

<x-layouts.app :title="'Blog & News | Polyplex DigiPrint - Synthetic Paper & Specialty Print Media'">
    {{-- Unified Blog & News Hero Section with Category Filter Tabs (Insights, News & Events, Gallery) --}}
    <x-blog-hero-section :active-tab="$resolvedTab" />

    {{-- Blogs View: "MORE TO EXPLORE" 2x2 Curated Grid with Pagination --}}
    <div id="blog-explore-container" class="{{ $resolvedTab === 'blogs' ? 'block' : 'hidden' }} transition-opacity duration-300">
        <x-blog-explore-section />
    </div>

    {{-- News & Events View: "Explore News About People and Technology" 3x2 Grid with Pagination --}}
    <div id="news-explore-container" class="{{ $resolvedTab === 'news' ? 'block' : 'hidden' }} transition-opacity duration-300">
        <x-news-section />
    </div>

    {{-- Gallery View: "Our Gallery" YouTube Video Cards --}}
    <div id="gallery-explore-container" role="tabpanel" aria-labelledby="blog-tab-gallery" class="{{ $resolvedTab === 'gallery' ? 'block' : 'hidden' }} transition-opacity duration-300">
        <x-blog-gallery-section />
    </div>

    {{-- Call to Action: Let's Build the Future Together --}}
    <x-cta-section />
</x-layouts.app>
