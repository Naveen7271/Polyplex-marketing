@php
    $isEdit = isset($newsEvent) && $newsEvent !== null;
    $tagsValue = old('tags_text', $isEdit ? implode(', ', $newsEvent->tags ?? []) : '');

    $rawSections = old('sections', $isEdit ? ($newsEvent->sections ?? []) : [
        [
            'heading' => '',
            'paragraphs_text' => '',
            'details' => [],
        ],
    ]);

    $sectionsData = [];
    foreach ($rawSections as $sec) {
        if (! is_array($sec)) {
            continue;
        }
        $paragraphsText = $sec['paragraphs_text'] ?? (is_array($sec['paragraphs'] ?? null) ? implode("\n\n", $sec['paragraphs']) : '');
        $detailsList = [];
        if (is_array($sec['details'] ?? null)) {
            foreach ($sec['details'] as $k => $v) {
                if (is_array($v)) {
                    $detailsList[] = [
                        'label' => $v['label'] ?? '',
                        'value' => $v['value'] ?? '',
                    ];
                } else {
                    $detailsList[] = [
                        'label' => (string) $k,
                        'value' => (string) $v,
                    ];
                }
            }
        }
        $sectionsData[] = [
            'heading' => $sec['heading'] ?? '',
            'paragraphs_text' => $paragraphsText,
            'details' => $detailsList,
        ];
    }
@endphp

<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-8">

    {{-- 1. HEADER, META & CARD DETAILS --}}
    <div class="space-y-4">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
            <span class="w-2.5 h-2.5 rounded-full bg-[#0E4174]"></span>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">1. News / Event Header, Meta &amp; Listing Card</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2 min-w-0">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Headline / Event Title <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $newsEvent?->title) }}" required placeholder="e.g. Tamil Nadu Print & Pack 2026"
                       class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}" />
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="min-w-0">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1.5">Slug <span class="text-gray-400 font-normal">(auto-generated if blank)</span></label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $newsEvent?->slug) }}" placeholder="e.g. tamil-nadu-print-and-pack-2026"
                       class="w-full px-4 py-2.5 border rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('slug') ? 'border-red-400' : 'border-gray-300' }}" />
                <p class="mt-1 text-[11px] text-gray-500">Article URL: <code>/news/{slug}</code></p>
                @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="min-w-0">
                <label for="date_label" class="block text-sm font-medium text-gray-700 mb-1.5">Eyebrow Date</label>
                <input type="text" id="date_label" name="date_label" value="{{ old('date_label', $newsEvent?->date_label ?? strtoupper(now()->format('M Y'))) }}" placeholder="e.g. NOV 2026"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
                <p class="mt-1 text-[11px] text-gray-500">Shown above the headline on the news detail page.</p>
            </div>

            <div class="sm:col-span-2 min-w-0">
                <label for="event_dates_venue" class="block text-sm font-medium text-gray-700 mb-1.5">Event Dates &amp; Venue <span class="text-gray-400 font-normal">(card &amp; hero subtitle)</span></label>
                <input type="text" id="event_dates_venue" name="event_dates_venue" value="{{ old('event_dates_venue', $newsEvent?->event_dates_venue) }}" placeholder="e.g. 02–04 October 2026 | Codissia Trade Fair Centre, Coimbatore, Tamil Nadu"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="sm:col-span-2 min-w-0">
                <label for="tags_text" class="block text-sm font-medium text-gray-700 mb-1.5">Tags <span class="text-gray-400 font-normal">(comma-separated pills displayed below title)</span></label>
                <input type="text" id="tags_text" name="tags_text" value="{{ $tagsValue }}" placeholder="e.g. Print Media, Printing Industry, Digital Printing"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="sm:col-span-2 min-w-0">
                <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1.5">Card Excerpt / Summary</label>
                <textarea id="excerpt" name="excerpt" rows="2" placeholder="Concise summary displayed on news cards and the Featured News hero banner…"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y">{{ old('excerpt', $newsEvent?->excerpt) }}</textarea>
            </div>

            <div class="min-w-0">
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">Sort Order <span class="text-gray-400 font-normal">(lower appears first)</span></label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $newsEvent?->sort_order ?? 0) }}" min="0"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="min-w-0">
                <label for="likes_count" class="block text-sm font-medium text-gray-700 mb-1.5">Initial Likes Count</label>
                <input type="number" id="likes_count" name="likes_count" value="{{ old('likes_count', $newsEvent?->likes_count ?? 0) }}" min="0"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="flex flex-wrap items-center gap-6 sm:col-span-2 pt-1">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $newsEvent?->is_published ?? true) ? 'checked' : '' }}
                           class="sr-only peer">
                    <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#0E4174] rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0E4174]"></div>
                    <span class="text-sm font-medium text-gray-700">Published (visible on website)</span>
                </label>

                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $newsEvent?->is_featured ?? false) ? 'checked' : '' }}
                           class="sr-only peer">
                    <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-amber-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600"></div>
                    <span class="text-sm font-medium text-gray-700">Feature in News &amp; Events Hero Banner</span>
                </label>
            </div>
        </div>
    </div>

    {{-- 2. HERO & CARD IMAGES --}}
    <div class="pt-5 border-t border-gray-200 space-y-4">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">2. Hero Banner &amp; Card Thumbnail Images</h3>
        </div>

        <div class="bg-gray-50/70 p-4 rounded-xl border border-gray-200 space-y-4">
            @if($isEdit && !empty($newsEvent->image))
                <div class="rounded-lg overflow-hidden border border-gray-200 bg-white">
                    <img src="{{ asset($newsEvent->image) }}" alt="{{ $newsEvent->image_alt ?? $newsEvent->title }}" class="w-full h-40 object-cover" />
                    <div class="p-2.5 bg-white/95 border-t border-gray-200 text-xs flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2 min-w-0 flex-1">
                            <span class="inline-block px-2 py-0.5 bg-blue-50 text-[#0E4174] font-semibold rounded text-[11px] shrink-0">Current Hero Image</span>
                            <span class="font-mono text-gray-500 text-[11px] truncate">{{ $newsEvent->image }}</span>
                        </div>
                        <label class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-lg border border-red-200 cursor-pointer transition-colors shrink-0">
                            <input type="checkbox" name="remove_image" value="1" class="rounded text-red-600 focus:ring-red-500">
                            <span>Remove Hero Image</span>
                        </label>
                    </div>
                </div>
            @endif

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="image_file" class="block text-xs font-medium text-gray-700">
                        {{ ($isEdit && !empty($newsEvent->image)) ? 'Upload New Hero Image to Replace:' : 'Upload Hero Image from Device:' }}
                    </label>
                    <button type="button" onclick="document.getElementById('image_file').value=''" class="text-[11px] text-gray-400 hover:text-red-600 cursor-pointer">Clear chosen file</button>
                </div>
                <input type="file" id="image_file" name="image_file" accept="image/*"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white hover:file:bg-[#0b3360] cursor-pointer border border-gray-300 rounded-lg p-1.5 bg-white" />
                <p class="text-[11px] text-gray-500 mt-1">Used for the article detail hero and the Featured News banner. Supports JPG, PNG, WEBP up to 6MB.</p>
                @error('image_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="image" class="block text-xs text-gray-500 mb-1">Or existing hero image path (optional):</label>
                    <input type="text" id="image" name="image" value="{{ old('image', $newsEvent?->image) }}" placeholder="images/blog/news-tamil-nadu-featured.jpg"
                           class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs font-mono focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
                </div>
                <div>
                    <label for="image_alt" class="block text-xs text-gray-500 mb-1">Image Alt Text (optional):</label>
                    <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $newsEvent?->image_alt) }}" placeholder="Descriptive alt text (defaults to title)"
                           class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
                </div>
            </div>

            <div class="pt-3 border-t border-gray-200 space-y-3">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="card_image_file" class="block text-xs font-medium text-gray-700">Card Thumbnail Image <span class="text-gray-400 font-normal">(optional — defaults to Hero Image if blank)</span></label>
                        <button type="button" onclick="document.getElementById('card_image_file').value=''" class="text-[11px] text-gray-400 hover:text-red-600 cursor-pointer">Clear chosen file</button>
                    </div>
                    <input type="file" id="card_image_file" name="card_image_file" accept="image/*"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gray-700 file:text-white hover:file:bg-gray-800 cursor-pointer border border-gray-300 rounded-lg p-1.5 bg-white" />
                    @error('card_image_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="card_image" class="block text-xs text-gray-500 mb-1">Or existing card image path (optional):</label>
                    <input type="text" id="card_image" name="card_image" value="{{ old('card_image', $newsEvent?->card_image) }}" placeholder="images/news-1-tamil-nadu.png"
                           class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs font-mono focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
                </div>
            </div>
        </div>
    </div>

    {{-- 3. CONTENT SECTIONS --}}
    <div class="pt-5 border-t border-gray-200 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">3. Article Sections &amp; Event Details</h3>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Add narrative sections and optional key/value Event Details (Event, Dates, Venue, Stall).</p>
            </div>
            <button type="button" id="add-news-section-btn"
                    class="px-3 py-1.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-xs font-semibold rounded-lg cursor-pointer shrink-0">
                + Add Section
            </button>
        </div>

        <div id="news-sections-container" class="space-y-4">
            @foreach ($sectionsData as $secIdx => $section)
                <div class="news-section-block bg-gray-50/70 border border-gray-200 rounded-xl p-4 space-y-3" data-section-index="{{ $secIdx }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-700 uppercase tracking-wide">Section #{{ $loop->iteration }}</span>
                        <button type="button" onclick="this.closest('.news-section-block').remove()"
                                class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                            Remove Section
                        </button>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Section Heading</label>
                        <input type="text" name="sections[{{ $secIdx }}][heading]" value="{{ $section['heading'] }}" placeholder="e.g. Connecting with the Printing & Packaging Industry or Event Details"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Paragraphs <span class="text-gray-400 font-normal">(separate multiple paragraphs with a blank line)</span></label>
                        <textarea name="sections[{{ $secIdx }}][paragraphs_text]" rows="3" placeholder="Section body paragraphs…"
                                  class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm resize-y">{{ $section['paragraphs_text'] }}</textarea>
                    </div>

                    <div class="pt-2 border-t border-gray-200/80 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-gray-600">Event Details List (optional key/value rows)</span>
                            <button type="button" onclick="addNewsDetailRow(this, {{ $secIdx }})"
                                    class="px-2.5 py-1 bg-white hover:bg-gray-100 text-[#0E4174] border border-gray-300 rounded text-[11px] font-semibold cursor-pointer">
                                + Add Detail Row
                            </button>
                        </div>
                        <div class="news-details-list space-y-2" data-next-detail-index="{{ count($section['details']) }}">
                            @foreach ($section['details'] as $detIdx => $detail)
                                <div class="news-detail-row grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                    <input type="text" name="sections[{{ $secIdx }}][details][{{ $detIdx }}][label]" value="{{ $detail['label'] }}" placeholder="Label (e.g. Venue)"
                                           class="sm:col-span-4 px-3 py-1.5 bg-white border border-gray-300 rounded text-xs font-medium" />
                                    <input type="text" name="sections[{{ $secIdx }}][details][{{ $detIdx }}][value]" value="{{ $detail['value'] }}" placeholder="Value (e.g. Pragati Maidan, New Delhi)"
                                           class="sm:col-span-7 px-3 py-1.5 bg-white border border-gray-300 rounded text-xs" />
                                    <button type="button" onclick="this.closest('.news-detail-row').remove()"
                                            class="sm:col-span-1 px-2 py-1.5 text-xs text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                                        &times;
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- SUBMIT ACTIONS --}}
    <div class="pt-5 border-t border-gray-200 flex flex-wrap items-center gap-3">
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ $isEdit ? 'Save News Changes' : 'Publish News / Event' }}
        </button>
        <a href="{{ route('admin.news.index') }}"
           class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
            Cancel
        </a>
    </div>

</div>

<script>
    function addNewsDetailRow(button, secIdx) {
        const list = button.closest('.news-section-block').querySelector('.news-details-list');
        if (!list) return;
        const detIdx = parseInt(list.dataset.nextDetailIndex || list.children.length, 10);
        list.dataset.nextDetailIndex = String(detIdx + 1);

        const row = document.createElement('div');
        row.className = 'news-detail-row grid grid-cols-1 sm:grid-cols-12 gap-2 items-center';
        row.innerHTML = `
            <input type="text" name="sections[${secIdx}][details][${detIdx}][label]" placeholder="Label (e.g. Venue)" class="sm:col-span-4 px-3 py-1.5 bg-white border border-gray-300 rounded text-xs font-medium" />
            <input type="text" name="sections[${secIdx}][details][${detIdx}][value]" placeholder="Value (e.g. Pragati Maidan, New Delhi)" class="sm:col-span-7 px-3 py-1.5 bg-white border border-gray-300 rounded text-xs" />
            <button type="button" onclick="this.closest('.news-detail-row').remove()" class="sm:col-span-1 px-2 py-1.5 text-xs text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">&times;</button>
        `;
        list.appendChild(row);
    }

    (function () {
        const sectionsContainer = document.getElementById('news-sections-container');
        const addSectionBtn = document.getElementById('add-news-section-btn');
        if (!sectionsContainer || !addSectionBtn) return;

        let nextSectionIndex = sectionsContainer.querySelectorAll('.news-section-block').length;

        addSectionBtn.addEventListener('click', function () {
            const secIdx = nextSectionIndex++;
            const block = document.createElement('div');
            block.className = 'news-section-block bg-gray-50/70 border border-gray-200 rounded-xl p-4 space-y-3';
            block.dataset.sectionIndex = String(secIdx);
            block.innerHTML = `
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wide">Section #${secIdx + 1}</span>
                    <button type="button" onclick="this.closest('.news-section-block').remove()" class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">Remove Section</button>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Section Heading</label>
                    <input type="text" name="sections[${secIdx}][heading]" placeholder="e.g. Event Details" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Paragraphs <span class="text-gray-400 font-normal">(separate multiple paragraphs with a blank line)</span></label>
                    <textarea name="sections[${secIdx}][paragraphs_text]" rows="3" placeholder="Section body paragraphs…" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm resize-y"></textarea>
                </div>
                <div class="pt-2 border-t border-gray-200/80 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-600">Event Details List (optional key/value rows)</span>
                        <button type="button" onclick="addNewsDetailRow(this, ${secIdx})" class="px-2.5 py-1 bg-white hover:bg-gray-100 text-[#0E4174] border border-gray-300 rounded text-[11px] font-semibold cursor-pointer">+ Add Detail Row</button>
                    </div>
                    <div class="news-details-list space-y-2" data-next-detail-index="0"></div>
                </div>
            `;
            sectionsContainer.appendChild(block);
        });
    })();
</script>
