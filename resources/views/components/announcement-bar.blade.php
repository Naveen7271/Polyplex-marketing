@php
    $announcement = \App\Models\SiteSetting::announcement();
@endphp

@if ($announcement['enabled'] && $announcement['text'] !== '')
    <div id="site-announcement-bar" role="region" aria-label="Announcement"
        class="w-full bg-[#F2F2F2] border-b border-black/5 py-2.5">
        <div class="announcement-marquee">
            <div class="announcement-marquee__track gap-3.5 sm:gap-4">
                <span
                    class="w-[18px] h-[18px] sm:w-[18px] sm:h-[18px] rounded-full bg-[#FADCE0] flex items-center justify-center shrink-0"
                    aria-hidden="true">
                    <svg class="w-4 h-4 sm:w-[17px] sm:h-[17px] text-[#D6001C]" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </span>
                <p
                    class="font-sans text-[12px] font-[500] sm:text-[10px] tracking-[0.04em] uppercase leading-snug text-[#D6001C]">
                    {{ $announcement['text'] }}
                </p>
            </div>
        </div>
    </div>
@endif