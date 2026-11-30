{{--
Product Impact Banner ("Applications That Make an Impact")
Displays a full-width dark-to-blue gradient banner with an optional background image
and left-aligned white headline and narrative copy.

Customization:
Pass custom title, description, or bannerImage props:
<x-product-impact-banner :title="$title" :description="$description" :banner-image="$bannerImage" />
--}}
@props([
    'title' => 'Applications That Make an Impact',
    'description' => 'Engineered to meet varied printing requirements, our media supports diverse applications across commercial, industrial, retail and specialised environments with consistent performance and reliability.',
    'bannerImage' => '/images/applicationthat.png',
    'bannerAlt' => 'Applications That Make an Impact',
])

@php
    $resolvedBannerUrl = null;

    if (!empty($bannerImage)) {
        if (str_starts_with($bannerImage, 'http://') || str_starts_with($bannerImage, 'https://')) {
            $resolvedBannerUrl = $bannerImage;
        } elseif (
            file_exists(public_path($bannerImage))
            || (str_starts_with($bannerImage, 'storage/')
                && \Illuminate\Support\Facades\Storage::disk('public')->exists(\Illuminate\Support\Str::after($bannerImage, 'storage/')))
        ) {
            $resolvedBannerUrl = asset(implode('/', array_map('rawurlencode', explode('/', ltrim($bannerImage, '/')))));
        }
    }

    if ($resolvedBannerUrl === null) {
        $applicationsImageDir = public_path('images/products/applications');
        if (is_dir($applicationsImageDir)) {
            $allowedExtensions = ['png', 'jpg', 'jpeg', 'webp', 'avif', 'svg'];
            $normalizedTitle = strtolower((string) preg_replace('/[^a-z0-9]/i', '', $title));
            $candidates = array_unique(array_filter([
                $normalizedTitle,
                'applicationsimpactbanner',
            ]));

            foreach (scandir($applicationsImageDir) ?: [] as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowedExtensions, true)) {
                    continue;
                }
                $normalizedFile = strtolower((string) preg_replace('/[^a-z0-9]/i', '', pathinfo($file, PATHINFO_FILENAME)));
                if (in_array($normalizedFile, $candidates, true)) {
                    $resolvedBannerUrl = asset('images/products/applications/' . rawurlencode($file));
                    break;
                }
            }
        }
    }
@endphp

<section id="product-impact-banner"
    class="relative w-full min-h-[514px] md:min-h-[315px] flex items-start md:items-center bg-[#020812] md:bg-[#000000] overflow-hidden select-none"
    aria-labelledby="product-impact-heading">

    {{-- Optional Background Image: Bottom-aligned on Mobile, Right-anchored on Desktop --}}
    @if ($resolvedBannerUrl)
        {{-- Mobile Image (Bottom Half Framed on Boy & House) --}}
        <div class="md:hidden absolute inset-x-0 bottom-0 h-[62%] overflow-hidden pointer-events-none">
            <img src="{{ $resolvedBannerUrl }}" alt="{{ $bannerAlt }}"
                class="w-full h-full object-cover object-[42%_60%] scale-[1.55] origin-[40%_65%]"
                loading="lazy" />
        </div>

        {{-- Desktop Image (Right Side Anchored, Cropped Past Right Edge Margin) --}}
        <div
            class="hidden md:block absolute inset-y-0 right-0 md:w-[60%] lg:w-[56%] overflow-hidden pointer-events-none">
            <img src="{{ $resolvedBannerUrl }}" alt="{{ $bannerAlt }}" class="h-full max-w-none object-cover object-center"
                style="width: 116%;" loading="lazy" />
        </div>
    @endif

    {{-- Mobile Gradient Overlay (Top Dark Navy fading cleanly into Bottom Image) --}}
    <div class="md:hidden absolute inset-0 pointer-events-none"
        style="background: linear-gradient(180deg, #020812 0%, #0A2E52 38%, rgba(14, 65, 116, 0.72) 56%, rgba(14, 65, 116, 0.28) 100%);"
        aria-hidden="true"></div>

    {{-- Desktop Gradient Overlay (Exact Right-to-Left Gradient) --}}
    <div class="hidden md:block absolute inset-0 pointer-events-none"
        style="background: linear-gradient(270deg, rgba(14, 65, 116, 0) 21.15%, #0E4174 50.01%, #000000 100%);"
        aria-hidden="true"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-8 md:py-16">
        <div class="max-w-xl">
            <h2 id="product-impact-heading"
                class="font-heading font-[700] text-[32px] sm:text-[32px] lg:text-[24px] text-white tracking-tight leading-snug">
                {{ $title }}
            </h2>

            @if (!empty($description))
                <p class="mt-3 sm:mt-4 font-sans font-[500] text-[14px] sm:text-[16px] text-white/90 leading-relaxed">
                    {{ $description }}
                </p>
            @endif
        </div>
    </div>
</section>