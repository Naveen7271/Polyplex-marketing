{{--
About Us Hero Section with Smooth Split-Image Hover Expand Effect

Background Images:
Replace 'images/about-hero-1.png' and 'images/about-hero-2.png' in public/images/
or pass custom paths via props:
<x-about-hero-section image-left="images/your-left.png" image-right="images/your-right.png" />
--}}
@props([
    'imageLeft' => 'images/about-hero-1.png',
    'imageRight' => 'images/about-hero-2.png',
    'altLeft' => 'Polyplex DigiPrint Manufacturing Facility',
    'altRight' => 'Polyplex DigiPrint Technology & Innovation Hub',
    'headline' => 'Two Legacies. One Purpose: Better Possibilities in Print.',
])

@php
    $formattedHeadline = str_replace('Two Legacies. ', 'Two Legacies.<br class="md:hidden"> ', e($headline));
@endphp

{{-- About Us Hero Section with Smooth Split-Image Hover Expand Effect --}}
<section id="about-hero-section"
    class="about-hero-container relative w-full h-[320px] sm:h-[400px] md:h-[499px] lg:h-[499px] bg-slate-950 overflow-hidden select-none flex flex-row"
    aria-label="About Polyplex DigiPrint">
    {{-- Left Panel (Manufacturing Legacy) --}}
    <div id="about-hero-panel-left"
        class="about-hero-panel about-hero-panel-left group relative h-full w-1/2 flex-1 overflow-hidden md:cursor-pointer"
        tabindex="0" role="region" aria-label="Manufacturing and Production Legacy">
        {{-- Background Image 1 (User can update $imageLeft or replace public/images/about-hero-1.png) --}}
        <img src="{{ asset($imageLeft) }}" alt="{{ $altLeft }}"
            class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-1000 ease-[cubic-bezier(0.25,1,0.5,1)] md:group-hover:scale-105 will-change-transform"
            loading="eager" />

        {{-- Tint Overlay --}}
        <div class="absolute inset-0 bg-[#010B15]/55 md:bg-[#010B15B0]"></div>
    </div>

    {{-- Center Vertical Dividing Seam --}}
    <div id="about-hero-divider"
        class="about-hero-divider absolute top-0 bottom-0 left-1/2 -translate-x-1/2 w-[1px] md:w-[1.5px] h-full bg-white/10 md:bg-white/20 z-15 pointer-events-none transition-opacity duration-500 shadow-[0_0_8px_rgba(255,255,255,0.2)]"
        aria-hidden="true"></div>

    {{-- Right Panel (Corporate and Global Reach) --}}
    <div id="about-hero-panel-right"
        class="about-hero-panel about-hero-panel-right group relative h-full w-1/2 flex-1 overflow-hidden md:cursor-pointer"
        tabindex="0" role="region" aria-label="Corporate and Global Reach">
        {{-- Background Image 2 (User can update $imageRight or replace public/images/about-hero-2.png) --}}
        <img src="{{ asset($imageRight) }}" alt="{{ $altRight }}"
            class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-1000 ease-[cubic-bezier(0.25,1,0.5,1)] md:group-hover:scale-105 will-change-transform"
            loading="eager" />

        {{-- Tint Overlay --}}
        <div class="absolute inset-0 bg-[#010B15]/55 md:bg-[#010B15B0]"></div>
    </div>

    {{-- Floating Text Content Overlay (pointer-events-none ensures hover passes through to background images) --}}
    <div class="absolute inset-0 z-20 flex items-center justify-center pointer-events-none">
        <div class="w-full max-w-full px-6 py-8 sm:px-8 md:px-[108px] md:py-[174px]">
            <div class="w-fit max-w-[300px] sm:max-w-[440px] md:w-full md:max-w-[1255px] mx-auto text-left md:text-center">
                <h1
                    class="font-heading font-[700] md:font-[600] text-[26px] min-[390px]:text-[28px] sm:text-3xl md:text-[36px] lg:text-[40px] xl:text-[40px] text-[#F3F3F3] tracking-tight leading-[1.24] sm:leading-[1.28] drop-shadow-[0_2px_12px_rgba(0,0,0,0.7)]">
                    {!! $formattedHeadline !!}
                </h1>
            </div>
        </div>
    </div>
</section>
