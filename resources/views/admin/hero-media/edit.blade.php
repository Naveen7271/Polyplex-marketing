<x-admin.layout :page-title="'Hero Banners CMS'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Hero Banners' => route('admin.hero-media.edit')]">

    <div class="max-w-5xl space-y-8">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Home &amp; Product Page Hero Media</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Configure either a single image/video or a multi-slide carousel of images and videos for the Home page and Products page hero banners.
            </p>
        </div>

        @include('admin.hero-media._page_form', [
            'pageKey' => 'home',
            'heroConfig' => $homeHero,
            'sectionTitle' => '1. Home Page Hero Section (/)',
            'sectionDescription' => 'Controls the background image, video, or carousel shown on the main homepage hero banner.',
            'publicUrl' => url('/'),
        ])

        @include('admin.hero-media._page_form', [
            'pageKey' => 'products',
            'heroConfig' => $productsHero,
            'sectionTitle' => '2. Product Page Hero Section (/products)',
            'sectionDescription' => 'Controls the background image, video, or carousel shown on the Products portfolio hero banner.',
            'publicUrl' => route('products'),
        ])
    </div>

    <script>
        function toggleHeroMode(pageKey, mode) {
            const singlePanel = document.getElementById(`hero-single-panel-${pageKey}`);
            const carouselPanel = document.getElementById(`hero-carousel-panel-${pageKey}`);
            if (singlePanel) singlePanel.classList.toggle('hidden', mode !== 'single');
            if (carouselPanel) carouselPanel.classList.toggle('hidden', mode !== 'carousel');
        }

        function syncHeroMediaAccept(selectEl, fileInput, hintEl) {
            if (!fileInput) return;
            const isVideo = selectEl.value === 'video';
            fileInput.setAttribute('accept', isVideo ? 'video/mp4,video/webm,video/ogg' : 'image/*');
            if (hintEl) {
                hintEl.textContent = isVideo
                    ? 'Supports MP4, WebM, OGG video files or a path/URL on the right.'
                    : 'Supports JPG, PNG, WEBP up to 6MB.';
            }
        }

        function syncHeroSlideAccept(selectEl) {
            const block = selectEl.closest('.hero-slide-block');
            if (!block) return;
            const fileInput = block.querySelector('.hero-slide-file');
            if (!fileInput) return;
            fileInput.setAttribute('accept', selectEl.value === 'video' ? 'video/mp4,video/webm,video/ogg' : 'image/*');
        }

        function addHeroCarouselSlide(pageKey) {
            const container = document.getElementById(`hero-slides-container-${pageKey}`);
            if (!container) return;

            const idx = parseInt(container.getAttribute('data-next-slide-index') || String(container.children.length), 10);
            container.setAttribute('data-next-slide-index', String(idx + 1));

            const block = document.createElement('div');
            block.className = 'hero-slide-block bg-blue-50/30 border border-blue-200 rounded-xl p-4 space-y-3';
            block.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-[#0E4174] uppercase tracking-wider">Slide #${idx + 1}</span>
                    <button type="button" onclick="this.closest('.hero-slide-block').remove()"
                            class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                        Remove Slide
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Media Type</label>
                        <select name="slides[${idx}][media_type]" onchange="syncHeroSlideAccept(this)"
                                class="hero-slide-type w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm">
                            <option value="image" selected>Image</option>
                            <option value="video">Video (MP4 / WebM)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Upload File</label>
                        <input type="file" name="slides[${idx}][file]" accept="image/*"
                               class="hero-slide-file w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white border border-gray-300 rounded-lg p-1 bg-white cursor-pointer" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Or Media Path / URL</label>
                        <input type="text" name="slides[${idx}][path]" placeholder="images/hero-bg.jpg or storage/..."
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs font-mono" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Alt Text <span class="text-gray-400 font-normal">(optional)</span></label>
                        <input type="text" name="slides[${idx}][alt]" placeholder="Slide description"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Slide Headline <span class="text-gray-400 font-normal">(optional — overrides default headline on this slide)</span></label>
                        <input type="text" name="slides[${idx}][headline]" placeholder="Optional slide headline"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm" />
                    </div>
                </div>
            `;
            container.appendChild(block);
        }
    </script>

</x-admin.layout>
