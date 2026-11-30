{{--
Privacy & Transparency Page Hero Section
Displays the signature dark atmospheric hero banner with crimson-to-black-to-navy glow gradient,
centered bold headline and introductory statement.
--}}
@props([
    'headline' => 'Privacy & Transparency',
    'description' => 'Understand how we handle information and website use. Your trust matters. Please refer to our Privacy Policy to understand how information submitted through this website is handled, and our Terms of Use for important conditions regarding website content and product information.',
])

<section id="privacy-transparency-hero"
    class="relative w-full py-20 sm:py-24 md:py-28 lg:py-[115px] overflow-hidden select-none"
    style="background: radial-gradient(ellipse 50% 120% at 0% 50%, rgba(163, 14, 30, 0.95) 0%, rgba(135, 10, 25, 0.7) 35%, rgba(4, 7, 16, 0) 70%),
               radial-gradient(ellipse 50% 120% at 100% 50%, rgba(14, 65, 116, 0.95) 0%, rgba(10, 48, 86, 0.7) 35%, rgba(4, 7, 16, 0) 70%),
               #040710;"
    aria-label="{{ $headline }}">

    <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/30 pointer-events-none"
        aria-hidden="true"></div>

    <div class="absolute -left-20 top-1/2 -translate-y-1/2 w-96 h-96 bg-red-700/30 rounded-full blur-3xl pointer-events-none"
        aria-hidden="true"></div>
    <div class="absolute -right-20 top-1/2 -translate-y-1/2 w-96 h-96 bg-[#0E4174]/40 rounded-full blur-3xl pointer-events-none"
        aria-hidden="true"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            <h1
                class="font-heading text-[32px] sm:text-3xl md:text-4xl lg:text-[40px] font-bold text-[#F3F3F3] tracking-tight leading-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.8)]">
                {{ $headline }}
            </h1>

            @if (!empty($description))
                <p
                    class="mt-4 sm:mt-5 md:mt-6 font-sans text-[15px] sm:text-base md:text-[16px] text-slate-200/90 font-medium leading-relaxed sm:leading-[1.7] max-w-[780px] mx-auto drop-shadow-[0_1px_4px_rgba(0,0,0,0.6)]">
                    {{ $description }}
                </p>
            @endif
        </div>
    </div>
</section>
