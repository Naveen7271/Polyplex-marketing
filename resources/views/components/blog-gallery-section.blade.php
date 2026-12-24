{{--
Blog & News Page - Gallery Section ("Our Gallery")
Displays YouTube video cards (390x387) added via the admin panel.
Clicking the play icon opens/redirects to the configured YouTube link.
--}}
@php
    $galleryVideos = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('gallery_videos')) {
            $galleryVideos = \App\Models\GalleryVideo::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->get();
        }
    } catch (\Throwable) {
        $galleryVideos = collect();
    }
@endphp

<section id="blog-gallery-section" class="w-full bg-white py-10 sm:py-14 lg:py-16 select-none" aria-label="Our Gallery">
    <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-heading font-[700] text-[26px] sm:text-[32px] lg:text-[36px] text-[#0E4174] text-center tracking-tight mb-8 sm:mb-12">
            Our Gallery
        </h2>

        @if ($galleryVideos->isEmpty())
            <div class="bg-[#FBFBFB] rounded-[6px] border border-slate-200/80 p-10 text-center max-w-xl mx-auto">
                <p class="font-sans text-sm text-slate-600">No gallery videos have been added yet.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 justify-items-center">
                @foreach ($galleryVideos as $video)
                    <article class="gallery-video-card bg-white w-full max-w-[390px] lg:w-[390px] h-[387px] rounded-[6px] border border-slate-300/90 p-3.5 sm:p-4 flex flex-col justify-between shadow-2xs hover:shadow-md transition-shadow">
                        {{-- Video Thumbnail with Brand Watermark & Play Redirect Link --}}
                        <div class="relative w-full h-[275px] bg-[#E8E8E8] rounded-[4px] overflow-hidden flex items-center justify-center shrink-0">
                            <img
                                src="{{ asset('images/Polyplex Digiprint_RGB_Colour 2.png') }}"
                                alt="{{ $video->title }}"
                                class="w-[68%] max-w-[235px] h-auto object-contain opacity-45 pointer-events-none select-none"
                                loading="lazy"
                            />
                            <a
                                href="{{ $video->youtube_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Play {{ $video->title }} on YouTube"
                                class="gallery-play-link absolute z-10 w-14 h-14 sm:w-[60px] sm:h-[60px] rounded-full bg-[#4A4A4A]/90 hover:bg-[#0E4174] text-white flex items-center justify-center shadow-lg transition-all duration-200 hover:scale-105 focus:outline-hidden focus:ring-2 focus:ring-[#0E4174] focus:ring-offset-2"
                            >
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 ml-0.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </a>
                        </div>

                        {{-- Video Name --}}
                        <div class="pt-3.5 pb-1 flex-1 flex items-center">
                            <h3 class="font-heading font-[600] text-[17px] sm:text-[18px] text-[#0E4174] leading-[1.3] line-clamp-2">
                                {{ $video->title }}
                            </h3>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
