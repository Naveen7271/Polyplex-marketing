@php
    $isHome = $pageKey === 'home';
    $modeValue = old('mode', $heroConfig['mode'] ?? 'single');
    $single = $heroConfig['single'] ?? ['media_type' => 'image', 'path' => '', 'alt' => ''];
    $singleType = old('single_media_type', $single['media_type'] ?? 'image');
    $singlePath = old('single_path', $single['path'] ?? '');
    $singleAlt = old('single_alt', $single['alt'] ?? '');

    $slidesData = old('slides', ! empty($heroConfig['slides']) ? $heroConfig['slides'] : [
        ['media_type' => 'image', 'path' => $singlePath, 'alt' => $singleAlt, 'headline' => ''],
    ]);
@endphp

<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6" data-hero-cms-card="{{ $pageKey }}">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-gray-100">
        <div>
            <h3 class="text-base font-bold text-gray-900">{{ $sectionTitle }}</h3>
            <p class="text-xs text-gray-500 mt-0.5">{{ $sectionDescription }}</p>
        </div>
        <a href="{{ $publicUrl }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-medium transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            Preview Page
        </a>
    </div>

    <form action="{{ route('admin.hero-media.update', $pageKey) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Display Mode --}}
        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700">Display Mode</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition-colors {{ $modeValue === 'single' ? 'border-[#0E4174] bg-blue-50/40' : 'border-gray-200 hover:border-gray-300' }}">
                    <input type="radio" name="mode" value="single" {{ $modeValue === 'single' ? 'checked' : '' }}
                           onchange="toggleHeroMode('{{ $pageKey }}', 'single')"
                           class="text-[#0E4174] focus:ring-[#0E4174]" />
                    <div>
                        <span class="block text-sm font-semibold text-gray-900">Single Image / Video</span>
                        <span class="block text-xs text-gray-500">Show one background image or looping video.</span>
                    </div>
                </label>

                <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition-colors {{ $modeValue === 'carousel' ? 'border-[#0E4174] bg-blue-50/40' : 'border-gray-200 hover:border-gray-300' }}">
                    <input type="radio" name="mode" value="carousel" {{ $modeValue === 'carousel' ? 'checked' : '' }}
                           onchange="toggleHeroMode('{{ $pageKey }}', 'carousel')"
                           class="text-[#0E4174] focus:ring-[#0E4174]" />
                    <div>
                        <span class="block text-sm font-semibold text-gray-900">Carousel (Images &amp; Videos)</span>
                        <span class="block text-xs text-gray-500">Cycle through multiple image and video slides.</span>
                    </div>
                </label>
            </div>
        </div>

        {{-- Single Media Panel --}}
        <div id="hero-single-panel-{{ $pageKey }}" class="{{ $modeValue === 'single' ? '' : 'hidden ' }}bg-gray-50/70 border border-gray-200 rounded-xl p-5 space-y-4">
            <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Single Hero Media</h4>

            @if ($singlePath !== '')
                <div class="rounded-lg overflow-hidden border border-gray-200 bg-slate-950">
                    @if ($singleType === 'video')
                        <video src="{{ \App\Models\SiteSetting::resolveMediaUrl($singlePath) }}" controls muted playsinline class="w-full h-44 object-cover"></video>
                    @else
                        <img src="{{ \App\Models\SiteSetting::resolveMediaUrl($singlePath) }}" alt="{{ $singleAlt }}" class="w-full h-44 object-cover" />
                    @endif
                    <div class="px-3 py-2 bg-white border-t border-gray-200 text-xs flex items-center justify-between gap-2">
                        <span class="font-mono text-gray-500 truncate">{{ $singlePath }}</span>
                        <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0E4174] font-semibold uppercase text-[10px]">{{ $singleType }}</span>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="single_media_type_{{ $pageKey }}" class="block text-xs font-medium text-gray-700 mb-1">Media Type</label>
                    <select id="single_media_type_{{ $pageKey }}" name="single_media_type"
                            onchange="syncHeroMediaAccept(this, document.getElementById('single_file_{{ $pageKey }}'), document.getElementById('single_hint_{{ $pageKey }}'))"
                            class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]">
                        <option value="image" {{ $singleType === 'image' ? 'selected' : '' }}>Image (JPG, PNG, WEBP)</option>
                        <option value="video" {{ $singleType === 'video' ? 'selected' : '' }}>Video (MP4, WebM, OGG)</option>
                    </select>
                </div>

                <div>
                    <label for="single_alt_{{ $pageKey }}" class="block text-xs font-medium text-gray-700 mb-1">Alt / Accessibility Label</label>
                    <input type="text" id="single_alt_{{ $pageKey }}" name="single_alt" value="{{ $singleAlt }}"
                           placeholder="Descriptive label for image/video"
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                </div>

                <div>
                    <label for="single_file_{{ $pageKey }}" class="block text-xs font-medium text-gray-700 mb-1">Upload Image or Video</label>
                    <input type="file" id="single_file_{{ $pageKey }}" name="single_file"
                           accept="{{ $singleType === 'video' ? 'video/mp4,video/webm,video/ogg' : 'image/*' }}"
                           class="w-full text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white hover:file:bg-[#0b3360] border border-gray-300 rounded-lg p-1 bg-white cursor-pointer" />
                    <p id="single_hint_{{ $pageKey }}" class="text-[11px] text-gray-500 mt-1">
                        {{ $singleType === 'video' ? 'Supports MP4, WebM, OGG video files or a path/URL on the right.' : 'Supports JPG, PNG, WEBP up to 6MB.' }}
                    </p>
                </div>

                <div>
                    <label for="single_path_{{ $pageKey }}" class="block text-xs font-medium text-gray-700 mb-1">Or Direct Path / URL</label>
                    <input type="text" id="single_path_{{ $pageKey }}" name="single_path" value="{{ $singlePath }}"
                           placeholder="{{ $isHome ? 'images/hero-bg.jpg' : 'images/product-hero-bg.png' }}"
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                </div>
            </div>
        </div>

        {{-- Carousel Slides Panel --}}
        <div id="hero-carousel-panel-{{ $pageKey }}" class="{{ $modeValue === 'carousel' ? '' : 'hidden ' }}space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Carousel Slides (Images &amp; Videos)</h4>
                    <p class="text-xs text-gray-500 mt-0.5">Add multiple slides mixing images and videos. Leave slide headline blank to use the default hero headline.</p>
                </div>
                <button type="button" onclick="addHeroCarouselSlide('{{ $pageKey }}')"
                        class="px-3 py-1.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-xs font-semibold rounded-lg cursor-pointer shrink-0">
                    + Add Slide
                </button>
            </div>

            <div id="hero-slides-container-{{ $pageKey }}" class="space-y-3" data-next-slide-index="{{ count($slidesData) }}">
                @foreach ($slidesData as $slideIdx => $slide)
                    @php
                        $sType = ($slide['media_type'] ?? 'image') === 'video' ? 'video' : 'image';
                        $sPath = trim((string) ($slide['path'] ?? ''));
                    @endphp
                    <div class="hero-slide-block bg-blue-50/30 border border-blue-200 rounded-xl p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-[#0E4174] uppercase tracking-wider">Slide #{{ $loop->iteration }}</span>
                            <button type="button" onclick="this.closest('.hero-slide-block').remove()"
                                    class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                                Remove Slide
                            </button>
                        </div>

                        @if ($sPath !== '')
                            <div class="rounded-lg overflow-hidden border border-gray-200 bg-slate-950">
                                @if ($sType === 'video')
                                    <video src="{{ \App\Models\SiteSetting::resolveMediaUrl($sPath) }}" controls muted playsinline class="w-full h-32 object-cover"></video>
                                @else
                                    <img src="{{ \App\Models\SiteSetting::resolveMediaUrl($sPath) }}" alt="{{ $slide['alt'] ?? '' }}" class="w-full h-32 object-cover" />
                                @endif
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Media Type</label>
                                <select name="slides[{{ $slideIdx }}][media_type]"
                                        onchange="syncHeroSlideAccept(this)"
                                        class="hero-slide-type w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm">
                                    <option value="image" {{ $sType === 'image' ? 'selected' : '' }}>Image</option>
                                    <option value="video" {{ $sType === 'video' ? 'selected' : '' }}>Video (MP4 / WebM)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Upload File</label>
                                <input type="file" name="slides[{{ $slideIdx }}][file]"
                                       accept="{{ $sType === 'video' ? 'video/mp4,video/webm,video/ogg' : 'image/*' }}"
                                       class="hero-slide-file w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white border border-gray-300 rounded-lg p-1 bg-white cursor-pointer" />
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Or Media Path / URL</label>
                                <input type="text" name="slides[{{ $slideIdx }}][path]" value="{{ $sPath }}"
                                       placeholder="images/hero-bg.jpg or storage/..."
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs font-mono" />
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Alt Text <span class="text-gray-400 font-normal">(optional)</span></label>
                                <input type="text" name="slides[{{ $slideIdx }}][alt]" value="{{ $slide['alt'] ?? '' }}"
                                       placeholder="Slide description"
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm" />
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Slide Headline <span class="text-gray-400 font-normal">(optional — overrides default headline on this slide)</span></label>
                                <input type="text" name="slides[{{ $slideIdx }}][headline]" value="{{ $slide['headline'] ?? '' }}"
                                       placeholder="{{ $isHome ? 'Built on two legacies. Designed for the future.' : 'Print Media for Every Possibility' }}"
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm" />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pt-4 border-t border-gray-200 flex items-center gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                Save {{ $isHome ? 'Home' : 'Product' }} Hero Media
            </button>
        </div>
    </form>
</div>
