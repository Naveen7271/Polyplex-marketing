@php
    $capabilities = [
        [
            'index' => 0,
            'id' => 'advanced-polymer',
            'title' => 'Polyester Films & Surface Coating Expertise',
            'description' => 'Materials and coating knowledge supports the development of specialised print media for different applications and finishing needs.',
            'icon_image' => 'images/icons/advanced.png',
            'img_a' => 'images/PolyplexDigiPrintMedia.png',
            'img_b' => 'images/PolyplexDigiPrintMedia2.png',
            'tag_a' => 'Polymer Synthesis &amp; Fluid Mechanics',
            'tag_b' => 'Hydrophobic Top-Coat &amp; Contact Angle',
            'placeholder_a_color' => 'from-slate-700 via-slate-800 to-slate-900',
            'placeholder_b_color' => 'from-slate-900 via-zinc-800 to-red-950',
            'never_collapse' => false,
        ],
        [
            'index' => 1,
            'id' => 'media-innovation',
            'title' => 'Print Technology Understanding',
            'description' => 'Media performance depends on the printing process. We consider the demands of print technologies and application workflows while developing and recommending products.',
            'icon_image' => 'images/icons/digital.png',
            'img_a' => 'images/capability-2a.png',
            'img_b' => 'images/capability-2b.jpg',
            'tag_a' => 'High-Speed Precision Press Cylinder',
            'tag_b' => 'Pantone &amp; Extended Gamut Proofing',
            'placeholder_a_color' => 'from-amber-900 via-amber-800 to-yellow-950',
            'placeholder_b_color' => 'from-rose-900 via-red-800 to-emerald-950',
            'never_collapse' => false,
        ],
        [
            'index' => 2,
            'id' => 'application-knowledge',
            'title' => 'Application-Led Product Development',
            'description' => 'From photobooks and labels to display graphics and technical drawings, end-use requirements guide media selection and development.',
            'icon_image' => 'images/icons/print.png',
            'img_a' => 'images/capability-3a.png',
            'img_b' => 'images/capability-3b.jpg',
            'tag_a' => 'Technical Formulations Symposium',
            'tag_b' => 'Optical Printhead Carriage Assembly',
            'placeholder_a_color' => 'from-blue-950 via-slate-800 to-slate-900',
            'placeholder_b_color' => 'from-zinc-900 via-neutral-800 to-zinc-950',
            'never_collapse' => false,
        ],
        [
            'index' => 3,
            'id' => 'precision-manufacturing',
            'title' => 'Manufacturing & Quality Focus',
            'description' => 'We emphasise consistent product quality and controlled processes to support reliable results for customers.',
            'icon_image' => 'images/icons/pricision.png',
            'img_a' => 'images/capability-4a.jpg',
            'img_b' => 'images/capability-4b.jpg',
            'tag_a' => 'Fine Art Archival Inspection',
            'tag_b' => 'Commercial Waterproof Publishing',
            'placeholder_a_color' => 'from-slate-800 via-blue-950 to-indigo-950',
            'placeholder_b_color' => 'from-orange-950 via-amber-900 to-stone-900',
            'never_collapse' => false,
        ],
        [
            'index' => 4,
            'id' => 'customer-centric',
            'title' => 'Customer-Focused Solutions',
            'description' => 'Our teams help connect product selection with actual customer requirements, from print process to final application.',
            'icon_image' => 'images/icons/customer.png',
            'img_a' => 'images/capability-5a.jpg',
            'img_b' => 'images/capability-5b.jpg',
            'tag_a' => 'Collaborative Application Engineering',
            'tag_b' => 'Long-Term Converter Partnerships',
            'placeholder_a_color' => 'from-blue-900 via-slate-800 to-sky-950',
            'placeholder_b_color' => 'from-stone-900 via-amber-950 to-neutral-900',
            'never_collapse' => false,
        ],
        [
            'index' => 5,
            'id' => 'distribution-network',
            'title' => 'Market Reach & Support',
            'description' => 'Through established industry relationships and channels, we aim to make products, application information and customer support more accessible.',
            'icon_image' => 'images/icons/widespread.png',
            'img_a' => 'images/capability-6a.jpg',
            'img_b' => 'images/capability-6b.jpg',
            'tag_a' => 'Global Logistics Hubs &amp; Fulfillment',
            'tag_b' => 'Multi-Modal Export Container Port',
            'placeholder_a_color' => 'from-amber-950 via-orange-900 to-stone-900',
            'placeholder_b_color' => 'from-teal-950 via-blue-950 to-slate-900',
            'never_collapse' => true,
        ],
    ];
@endphp

{{-- Capabilities Sticky Stacking Scroll Section --}}
<section 
    id="capabilities-scroll-section" 
    class="relative w-full bg-white border-b border-slate-200"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-6 pb-24 sm:pb-36 lg:pb-48">
        
        {{-- Cards Container: Cards stack and cover each other as user scrolls --}}
        <div id="capabilities-cards-list" class="relative w-full">
            @foreach ($capabilities as $cap)
                @php
                    // Resolve Image A: check defined img_a first, then fall back to capability-Xa.*
                    $customImgA = null;
                    if (!empty($cap['img_a']) && file_exists(public_path($cap['img_a']))) {
                        $customImgA = asset($cap['img_a']);
                    } else {
                        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                            $candidate = "images/capability-".($cap['index'] + 1)."a.{$ext}";
                            if (file_exists(public_path($candidate))) {
                                $customImgA = asset($candidate);
                                break;
                            }
                        }
                    }

                    // Resolve Image B: check defined img_b first, then fall back to capability-Xb.*
                    $customImgB = null;
                    if (!empty($cap['img_b']) && file_exists(public_path($cap['img_b']))) {
                        $customImgB = asset($cap['img_b']);
                    } else {
                        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                            $candidate = "images/capability-".($cap['index'] + 1)."b.{$ext}";
                            if (file_exists(public_path($candidate))) {
                                $customImgB = asset($candidate);
                                break;
                            }
                        }
                    }
                @endphp

                {{-- Sticky Capability Card: Entire card sticks and subsequent cards slide OVER it --}}
                <div 
                    class="capability-card sticky w-full bg-white {{ $cap['index'] > 0 ? 'border-t border-slate-200' : '' }}"
                    data-index="{{ $cap['index'] }}"
                    data-never-collapse="{{ $cap['never_collapse'] ? 'true' : 'false' }}"
                    style="top: {{ 80 + ($cap['index'] * 72) }}px; z-index: {{ 10 + $cap['index'] }};"
                >
                    {{-- Header Row --}}
                    <div 
                        class="capability-header bg-white py-3 sm:py-3.5 cursor-pointer flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-5 group transition-colors select-none"
                        data-index="{{ $cap['index'] }}"
                        tabindex="0"
                        role="button"
                        aria-expanded="true"
                    >
                        {{-- Icon Container --}}
                        <div class="shrink-0 w-10 h-10 sm:w-11 sm:h-11 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                            <img
                                src="{{ asset($cap['icon_image']) }}"
                                alt="{{ $cap['title'] }} icon"
                                class="w-9 h-9 sm:w-11 sm:h-11 object-contain"
                                loading="lazy"
                            />
                        </div>

                        {{-- Text Container --}}
                        <div class="grow">
                            <h3 class="font-heading text-[21px] sm:text-[22px] lg:text-[28px] font-[600] text-[#0E4174] tracking-tight leading-snug">
                                {{ $cap['title'] }}
                            </h3>
                            <p class="font-sans text-[14px] sm:text-[15px] lg:text-[16px] font-[500] text-[#000000] mt-2 sm:mt-0.5 max-w-[729px] leading-relaxed">
                                {{ $cap['description'] }}
                            </p>
                        </div>
                    </div>

                    {{-- Images Container: Aligned with heading/description left edge; side-by-side on mobile too --}}
                    <div 
                        class="capability-images bg-white pt-2 pb-6 sm:pb-8 sm:pl-16"
                        data-index="{{ $cap['index'] }}"
                    >
                        <div class="grid grid-cols-2 gap-3 sm:gap-6">
                            
                            {{-- Image A --}}
                            <div class="relative w-full max-w-[546px] aspect-[16/10] lg:aspect-auto lg:h-[282px] overflow-hidden shadow-xs bg-slate-100 group">
                                @if ($customImgA)
                                    <img src="{{ $customImgA }}" alt="{{ $cap['title'] }} specimen 1" width="546" height="282" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-linear-to-tr {{ $cap['placeholder_a_color'] }} flex flex-col justify-end p-4 text-white">
                                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
                                        <span class="text-xs font-semibold uppercase tracking-wider text-white/70">Polyplex DigiPrint Media</span>
                                        <p class="font-heading font-bold text-sm sm:text-base text-white">{!! $cap['tag_a'] !!}</p>
                                    </div>
                                @endif
                            </div>

                            {{-- Image B --}}
                            <div class="relative w-full max-w-[546px] aspect-[16/10] lg:aspect-auto lg:h-[282px] overflow-hidden shadow-xs bg-slate-100 group">
                                @if ($customImgB)
                                    <img src="{{ $customImgB }}" alt="{{ $cap['title'] }} specimen 2" width="546" height="282" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-linear-to-tr {{ $cap['placeholder_b_color'] }} flex flex-col justify-end p-4 text-white">
                                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
                                        <span class="text-xs font-semibold uppercase tracking-wider text-white/70">Application Technology</span>
                                        <p class="font-heading font-bold text-sm sm:text-base text-white">{!! $cap['tag_b'] !!}</p>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
