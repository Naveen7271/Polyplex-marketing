{{--
Reusable Hero Media Stage
Renders single image, single looping video, or an interactive carousel of images and videos
behind the hero banner headline and overlays.
--}}
@props([
    'config' => [],
    'variant' => 'home',
])

@php
    $mode = ($config['mode'] ?? 'single') === 'carousel' && ! empty($config['slides']) ? 'carousel' : 'single';
    $slides = $mode === 'carousel'
        ? array_values($config['slides'])
        : [array_merge($config['single'] ?? ['media_type' => 'image', 'path' => '', 'alt' => ''], ['headline' => ''])];
    $hasMultiple = count($slides) > 1;
@endphp

<div class="absolute inset-0 z-0 overflow-hidden" data-hero-carousel="{{ $hasMultiple ? 'true' : 'false' }}">
    @foreach ($slides as $idx => $slide)
        @php
            $mediaType = ($slide['media_type'] ?? 'image') === 'video' ? 'video' : 'image';
            $path = (string) ($slide['path'] ?? '');
            $resolvedSrc = \App\Models\SiteSetting::resolveMediaUrl($path);
            $alt = (string) ($slide['alt'] ?? '');
            $slideHeadline = trim((string) ($slide['headline'] ?? ''));
            $isDefaultProductBg = $variant === 'products' && $path === 'images/product-hero-bg.png';
        @endphp

        <div data-hero-slide
             data-slide-index="{{ $idx }}"
             data-slide-headline="{{ $slideHeadline }}"
             class="hero-media-slide absolute inset-0 transition-opacity duration-500 {{ $idx === 0 ? 'opacity-100 z-0' : 'opacity-0 pointer-events-none z-0' }}">
            @if ($mediaType === 'video')
                <video
                    src="{{ $resolvedSrc }}"
                    {{ $idx === 0 ? 'autoplay' : '' }}
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    aria-label="{{ $alt }}"
                    class="w-full h-full object-cover object-center pointer-events-none">
                </video>
            @else
                <img
                    src="{{ $resolvedSrc }}"
                    alt="{{ $alt }}"
                    class="{{ $isDefaultProductBg
                        ? 'relative -top-[28%] h-[148%] w-full object-cover object-[47%_50%] sm:top-0 sm:h-full sm:object-[50%_62%] sm:scale-[1.18]'
                        : 'w-full h-full object-cover object-center' }} pointer-events-none"
                    loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                    @if ($idx === 0) fetchpriority="high" @endif />
            @endif
        </div>
    @endforeach

    {{-- Banner Contrast Overlay --}}
    @if ($variant === 'home')
        <div class="absolute inset-0 pointer-events-none z-10"
            style="background: linear-gradient(to right, rgba(11, 25, 44, 0.90) 0%, rgba(11, 25, 44, 0.5) 50%, rgba(11, 25, 44, 0.8) 100%);"
            aria-hidden="true"></div>
    @else
        <div class="absolute inset-0 bg-gradient-to-r from-black/25 via-transparent to-transparent pointer-events-none z-10"
            aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent pointer-events-none z-10"
            aria-hidden="true"></div>
    @endif
</div>

@if ($hasMultiple)
    {{-- Prev / Next Arrows for Carousel --}}
    <button type="button" data-hero-prev
        aria-label="Previous hero slide"
        class="hidden sm:flex absolute left-4 lg:left-6 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/35 hover:bg-black/60 text-white items-center justify-center backdrop-blur-xs transition-colors cursor-pointer focus:outline-hidden">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
    </button>

    <button type="button" data-hero-next
        aria-label="Next hero slide"
        class="hidden sm:flex absolute right-4 lg:right-6 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/35 hover:bg-black/60 text-white items-center justify-center backdrop-blur-xs transition-colors cursor-pointer focus:outline-hidden">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    </button>

    {{-- Interactive Carousel Pagination Dots --}}
    <div class="flex absolute bottom-5 sm:bottom-8 left-1/2 -translate-x-1/2 items-center gap-2 z-20"
        aria-label="Hero slider pagination">
        @foreach ($slides as $dotIdx => $_)
            <button type="button"
                data-hero-dot="{{ $dotIdx }}"
                aria-label="Go to slide {{ $dotIdx + 1 }}"
                aria-current="{{ $dotIdx === 0 ? 'true' : 'false' }}"
                class="transition-all duration-200 cursor-pointer focus:outline-hidden {{ $dotIdx === 0 ? 'w-10 sm:w-12 h-1 bg-white rounded-full' : 'w-2 h-2 bg-white/70 hover:bg-white rounded-full' }}">
            </button>
        @endforeach
    </div>
@endif
