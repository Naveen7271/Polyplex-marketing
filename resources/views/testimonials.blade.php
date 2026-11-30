@php
    $testimonials = [
        [
            'quote' => 'DBM-350M Booklet making system from Duplo has helped me eliminate human labour for the collation process. I thank TechNova for introducing me for this fantastic solution.',
            'author' => "Chetan Purshottam Gautam's",
            'company' => 'Bangalore',
            'avatar' => 'images/avatar-chetan.png',
            'initials' => 'CG',
        ],
        [
            'quote' => 'We acquired Duplo DDC 810 embellishment set-up, Konica Minolta digital press with finishing solutions Duplo DC series and JWEI LST series from TechNova. They helped us to automate and integrate our entire digital press and post-press productions.',
            'author' => 'Partha Sarathi Mondal',
            'company' => 'Sri Jagannath Digital World, Bhubaneshwar',
            'avatar' => 'images/avatar-partha.png',
            'initials' => 'PM',
        ],
        [
            'quote' => 'We have been able to keep maximum uptime for our CB, LST03 JWEI digital cutting tables due to TechNova exemplary on-time service support.',
            'author' => 'Ramesh Babu',
            'company' => 'Xpress Digital, Hyderabad',
            'avatar' => 'images/avatar-ramesh.png',
            'initials' => 'RB',
        ],
        [
            'quote' => 'Five years of quality service from TechNova with KM devices gave me the confidence to invest in the high-end Duplo DDC 810 for sport UV, foiling and a JWEI digital cutter.',
            'author' => 'CP Devnath',
            'company' => 'Digital Colour Press',
            'avatar' => 'images/avatar-cp-devnath.png',
            'initials' => 'CD',
        ],
    ];
@endphp

<x-layouts.app :title="'Testimonials | Polyplex DigiPrint - Synthetic Paper & Specialty Print Media'">
    {{-- Testimonials Hero Header Banner --}}
    <section id="testimonials-hero"
        class="relative min-h-[351px] w-full py-14 sm:py-16 lg:py-20 flex items-center justify-center overflow-hidden select-none"
        style="background: linear-gradient(249.42deg, #0E4174 0%, #000000 56.28%, #D6001C 112.56%);"
        aria-label="Testimonials">
        <div class="relative z-10 w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center justify-center text-center">
            <p class="font-heading text-xs sm:text-[13px] font-medium uppercase tracking-[0.2em] text-white/90 mb-3">
                TESTIMONIALS
            </p>
            <h1 class="font-heading font-[700] text-2xl sm:text-3xl lg:text-[32px] text-white tracking-tight leading-snug">
                Trusted by Customers. Proven in Applications.
            </h1>
        </div>
    </section>

    {{-- Vertical Customer Testimonials List --}}
    <section class="relative w-full bg-white py-14 sm:py-16 lg:py-20 select-none" aria-label="Customer Testimonials">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-9 sm:space-y-10">
            @foreach ($testimonials as $testimonial)
                <div class="space-y-5">
                    {{-- Quote --}}
                    <p class="font-sans text-[#1E1E1E] text-[15px] sm:text-[16px] font-[400] leading-relaxed">
                        {{ $testimonial['quote'] }}
                    </p>

                    {{-- Author Details --}}
                    <div class="flex items-center gap-3.5 pt-1">
                        @if (!empty($testimonial['avatar']) && file_exists(public_path($testimonial['avatar'])))
                            <img
                                src="{{ asset($testimonial['avatar']) }}"
                                alt="{{ $testimonial['author'] }}"
                                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full object-cover shrink-0 border border-slate-200"
                                loading="lazy"
                            />
                        @else
                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-[#0E4174] text-white font-heading font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $testimonial['initials'] }}
                            </div>
                        @endif
                        <div>
                            <h2 class="font-heading font-[600] text-[#111111] text-[15px] sm:text-[16px] leading-tight">
                                {{ $testimonial['author'] }}
                            </h2>
                            <p class="font-sans text-[11px] sm:text-[11.5px] text-slate-500 font-normal mt-0.5">
                                {{ $testimonial['company'] }}
                            </p>
                        </div>
                    </div>
                </div>

                @if (!$loop->last)
                    <div class="border-b border-[#E5E7EB]"></div>
                @endif
            @endforeach
        </div>
    </section>

    {{-- Call to Action --}}
    <x-cta-section />
</x-layouts.app>
