@php
    $isEdit = isset($supportPage) && $supportPage !== null;
    $sectionsData = old('sections', $isEdit ? ($supportPage->sections ?? []) : [
        [
            'heading' => '',
            'body' => '',
            'sub_heading' => '',
            'items' => [['term' => '', 'description' => '']],
            'note' => '',
        ],
    ]);
@endphp

<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-8">

    {{-- 1. HERO BANNER & PAGE SETTINGS --}}
    <div class="space-y-4">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
            <span class="w-2.5 h-2.5 rounded-full bg-[#0E4174]"></span>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">1. Hero Banner &amp; Page Settings</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="min-w-0">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Page Title / Hero Headline <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title" value="{{ old('title', $supportPage?->title) }}" required
                       placeholder="e.g. Warranty &amp; Replacement Terms"
                       class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}" />
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="min-w-0">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1.5">
                    URL Slug <span class="text-gray-400 font-normal">(auto-generated if blank)</span>
                </label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $supportPage?->slug) }}"
                       placeholder="e.g. warranty-replacement-terms"
                       class="w-full px-4 py-2.5 border rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('slug') ? 'border-red-400' : 'border-gray-300' }}" />
                <p class="mt-1 text-[11px] text-gray-500">
                    Public URL: <code>/support/<span id="slug-preview">{{ old('slug', $supportPage?->slug) ?: 'your-page-slug' }}</span></code>
                </p>
                @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2 min-w-0">
                <label for="hero_description" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Hero Description <span class="text-gray-400 font-normal">(displayed below the headline in the dark gradient banner)</span>
                </label>
                <textarea id="hero_description" name="hero_description" rows="3"
                          placeholder="Brief overview explaining the purpose and scope of this business support page…"
                          class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y {{ $errors->has('hero_description') ? 'border-red-400' : 'border-gray-300' }}">{{ old('hero_description', $supportPage?->hero_description) }}</textarea>
                @error('hero_description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-wrap items-center gap-6 sm:col-span-2 pt-1">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" id="is_published" name="is_published" value="1"
                           {{ old('is_published', $supportPage?->is_published ?? true) ? 'checked' : '' }}
                           class="sr-only peer">
                    <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#0E4174] rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0E4174]"></div>
                    <span class="text-sm font-medium text-gray-700">Published (accessible via public link)</span>
                </label>

                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="show_cta" value="0">
                    <input type="checkbox" id="show_cta" name="show_cta" value="1"
                           {{ old('show_cta', $supportPage?->show_cta ?? true) ? 'checked' : '' }}
                           class="sr-only peer">
                    <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#0E4174] rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0E4174]"></div>
                    <span class="text-sm font-medium text-gray-700">Show Bottom Call-to-Action Banner</span>
                </label>
            </div>
        </div>
    </div>

    {{-- 2. PAGE CONTENT SECTIONS (TERMS & CONDITIONS DESIGN) --}}
    <div class="pt-5 border-t border-gray-200 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">2. Page Content Sections</h3>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">
                    Matches the Terms &amp; Conditions layout: numbered or titled headings, paragraphs, optional sub-heading, bulleted points (with optional bold label), and optional closing note.
                </p>
            </div>
            <button type="button" id="add-support-section-btn"
                    class="px-3 py-1.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-xs font-semibold rounded-lg cursor-pointer shrink-0">
                + Add Section
            </button>
        </div>

        <div id="support-sections-container" class="space-y-4">
            @foreach ($sectionsData as $secIdx => $sec)
                <div class="support-section-block bg-blue-50/30 border border-blue-200 rounded-xl p-4 space-y-3" data-section-index="{{ $secIdx }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#0E4174] uppercase tracking-wider">Section #{{ $loop->iteration }}</span>
                        <button type="button" onclick="this.closest('.support-section-block').remove()"
                                class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                            Remove Section
                        </button>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Section Heading</label>
                            <input type="text" name="sections[{{ $secIdx }}][heading]" value="{{ $sec['heading'] ?? '' }}"
                                   placeholder="e.g. 1. Scope &amp; Applicability"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Body Paragraphs <span class="text-gray-400 font-normal">(separate multiple paragraphs with a blank line)</span>
                            </label>
                            <textarea name="sections[{{ $secIdx }}][body]" rows="3"
                                      placeholder="Opening explanation or policy terms for this section…"
                                      class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] resize-y">{{ $sec['body'] ?? '' }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Sub-Heading <span class="text-gray-400 font-normal">(optional, shown above bullets)</span>
                            </label>
                            <input type="text" name="sections[{{ $secIdx }}][sub_heading]" value="{{ $sec['sub_heading'] ?? '' }}"
                                   placeholder="e.g. Key Conditions Covered:"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        </div>

                        <div class="bg-white/80 border border-blue-100 rounded-lg p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-gray-700">Bulleted Points (Optional Bold Label &amp; Text)</span>
                                <button type="button" onclick="addSupportSectionItemRow(this)"
                                        class="px-2.5 py-1 text-xs font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 cursor-pointer">
                                    + Add Bullet
                                </button>
                            </div>
                            <div class="support-section-items space-y-2" data-next-item-index="{{ count($sec['items'] ?? []) }}">
                                @foreach ($sec['items'] ?? [] as $itemIdx => $item)
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-start">
                                        <input type="text" name="sections[{{ $secIdx }}][items][{{ $itemIdx }}][term]" value="{{ $item['term'] ?? '' }}"
                                               placeholder="Bold Label (optional)"
                                               class="sm:col-span-4 px-2.5 py-1.5 bg-white border border-gray-300 rounded text-xs font-medium" />
                                        <input type="text" name="sections[{{ $secIdx }}][items][{{ $itemIdx }}][description]" value="{{ $item['description'] ?? '' }}"
                                               placeholder="Bullet point text…"
                                               class="sm:col-span-7 px-2.5 py-1.5 bg-white border border-gray-300 rounded text-xs" />
                                        <button type="button" onclick="this.parentElement.remove()"
                                                class="sm:col-span-1 px-2 py-1.5 text-xs text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Concluding Note <span class="text-gray-400 font-normal">(optional paragraph below bullets)</span>
                            </label>
                            <textarea name="sections[{{ $secIdx }}][note]" rows="2"
                                      placeholder="Additional clarification or concluding note…"
                                      class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] resize-y">{{ $sec['note'] ?? '' }}</textarea>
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
            {{ $isEdit ? 'Save Page Changes' : 'Create Support Page' }}
        </button>
        <a href="{{ route('admin.support-pages.index') }}"
           class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
            Cancel
        </a>
    </div>

</div>

<script>
    (function () {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');
        const slugPreview = document.getElementById('slug-preview');
        const sectionsContainer = document.getElementById('support-sections-container');
        const addSectionBtn = document.getElementById('add-support-section-btn');

        function toSlug(value) {
            return (value || '')
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
        }

        function refreshSlugPreview() {
            if (!slugPreview) return;
            const rawSlug = slugInput ? slugInput.value.trim() : '';
            const candidate = rawSlug !== '' ? toSlug(rawSlug) : toSlug(titleInput ? titleInput.value : '');
            slugPreview.textContent = candidate || 'your-page-slug';
        }

        if (titleInput) {
            titleInput.addEventListener('input', refreshSlugPreview);
        }
        if (slugInput) {
            slugInput.addEventListener('input', refreshSlugPreview);
        }

        let nextSectionIndex = sectionsContainer ? sectionsContainer.querySelectorAll('.support-section-block').length : 0;

        if (addSectionBtn && sectionsContainer) {
            addSectionBtn.addEventListener('click', function () {
                const idx = nextSectionIndex++;
                const block = document.createElement('div');
                block.className = 'support-section-block bg-blue-50/30 border border-blue-200 rounded-xl p-4 space-y-3';
                block.setAttribute('data-section-index', String(idx));
                block.innerHTML = `
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#0E4174] uppercase tracking-wider">Section #${idx + 1}</span>
                        <button type="button" onclick="this.closest('.support-section-block').remove()"
                                class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                            Remove Section
                        </button>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Section Heading</label>
                            <input type="text" name="sections[${idx}][heading]" placeholder="e.g. ${idx + 1}. Key Terms &amp; Conditions"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Body Paragraphs <span class="text-gray-400 font-normal">(separate multiple paragraphs with a blank line)</span></label>
                            <textarea name="sections[${idx}][body]" rows="3" placeholder="Opening explanation or policy terms for this section…"
                                      class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] resize-y"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Sub-Heading <span class="text-gray-400 font-normal">(optional, shown above bullets)</span></label>
                            <input type="text" name="sections[${idx}][sub_heading]" placeholder="e.g. Key Conditions Covered:"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        </div>
                        <div class="bg-white/80 border border-blue-100 rounded-lg p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-gray-700">Bulleted Points (Optional Bold Label &amp; Text)</span>
                                <button type="button" onclick="addSupportSectionItemRow(this)"
                                        class="px-2.5 py-1 text-xs font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 cursor-pointer">
                                    + Add Bullet
                                </button>
                            </div>
                            <div class="support-section-items space-y-2" data-next-item-index="0"></div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Concluding Note <span class="text-gray-400 font-normal">(optional paragraph below bullets)</span></label>
                            <textarea name="sections[${idx}][note]" rows="2" placeholder="Additional clarification or concluding note…"
                                      class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] resize-y"></textarea>
                        </div>
                    </div>
                `;
                sectionsContainer.appendChild(block);
                addSupportSectionItemRow(block.querySelector('button[onclick="addSupportSectionItemRow(this)"]'));
            });
        }
    })();

    function addSupportSectionItemRow(btn) {
        const block = btn.closest('.support-section-block');
        const secIdx = block.getAttribute('data-section-index');
        const itemsContainer = block.querySelector('.support-section-items');
        const itemIdx = parseInt(itemsContainer.getAttribute('data-next-item-index') || String(itemsContainer.children.length), 10);
        itemsContainer.setAttribute('data-next-item-index', String(itemIdx + 1));

        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-start';
        row.innerHTML = `
            <input type="text" name="sections[${secIdx}][items][${itemIdx}][term]" placeholder="Bold Label (optional)"
                   class="sm:col-span-4 px-2.5 py-1.5 bg-white border border-gray-300 rounded text-xs font-medium" />
            <input type="text" name="sections[${secIdx}][items][${itemIdx}][description]" placeholder="Bullet point text…"
                   class="sm:col-span-7 px-2.5 py-1.5 bg-white border border-gray-300 rounded text-xs" />
            <button type="button" onclick="this.parentElement.remove()"
                    class="sm:col-span-1 px-2 py-1.5 text-xs text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                &times;
            </button>
        `;
        itemsContainer.appendChild(row);
    }
</script>
