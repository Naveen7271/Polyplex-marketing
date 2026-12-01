@php
    $isEdit = isset($blog) && $blog !== null;
    $tagsValue = old('tags_text', $isEdit ? implode(', ', $blog->tags ?? []) : '');
    $introValue = old('intro_text', $isEdit ? implode("\n\n", $blog->intro ?? []) : '');
    $sectionsData = old('sections', $isEdit ? ($blog->sections ?? []) : [
        [
            'heading' => '',
            'lead' => '',
            'list_title' => '',
            'items' => [['term' => '', 'description' => '']],
            'note' => '',
        ],
    ]);
    $faqsData = old('faqs', $isEdit ? ($blog->faqs ?? []) : []);
    $conclusionHeading = old('conclusion_heading', $isEdit ? ($blog->conclusion['heading'] ?? '') : '');
    $conclusionParagraphs = old('conclusion_paragraphs_text', $isEdit ? implode("\n\n", $blog->conclusion['paragraphs'] ?? []) : '');
@endphp

<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-8">

    {{-- 1. HEADER, META & CARD DETAILS --}}
    <div class="space-y-4">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
            <span class="w-2.5 h-2.5 rounded-full bg-[#0E4174]"></span>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">1. Article Header, Meta &amp; Listing Card</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2 min-w-0">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Article Title <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $blog?->title) }}" required placeholder="e.g. Choosing the Right Non-Tear Media for Photobooks"
                       class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}" />
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="min-w-0">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1.5">Slug <span class="text-gray-400 font-normal">(auto-generated if blank)</span></label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $blog?->slug) }}" placeholder="e.g. choosing-non-tear-media-photobooks"
                       class="w-full px-4 py-2.5 border rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('slug') ? 'border-red-400' : 'border-gray-300' }}" />
                <p class="mt-1 text-[11px] text-gray-500">Article URL: <code>/blog/{slug}</code></p>
                @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="min-w-0">
                <label for="author" class="block text-sm font-medium text-gray-700 mb-1.5">Author Name</label>
                <input type="text" id="author" name="author" value="{{ old('author', $blog?->author ?? 'Rahul Sharma') }}" placeholder="e.g. Rahul Sharma"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="min-w-0">
                <label for="published_date" class="block text-sm font-medium text-gray-700 mb-1.5">Display Date</label>
                <input type="text" id="published_date" name="published_date" value="{{ old('published_date', $blog?->published_date ?? now()->format('d M, Y')) }}" placeholder="e.g. 01 Dec, 2026 or NOV 2026"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
                <p class="mt-1 text-[11px] text-gray-500">Shown as the date eyebrow on the article page and on blog cards.</p>
            </div>

            <div class="min-w-0">
                <label for="read_time" class="block text-sm font-medium text-gray-700 mb-1.5">Read Time <span class="text-gray-400 font-normal">(optional)</span></label>
                <input type="text" id="read_time" name="read_time" value="{{ old('read_time', $blog?->read_time ?? '5 min read') }}" placeholder="e.g. 5 min read"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="sm:col-span-2 min-w-0">
                <label for="tags_text" class="block text-sm font-medium text-gray-700 mb-1.5">Tags <span class="text-gray-400 font-normal">(comma-separated pills displayed below title)</span></label>
                <input type="text" id="tags_text" name="tags_text" value="{{ $tagsValue }}" placeholder="e.g. Non-Tear Media, Synthetic Paper, Photobooks, Digital Printing"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="sm:col-span-2 min-w-0">
                <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1.5">Card Excerpt / Summary</label>
                <textarea id="excerpt" name="excerpt" rows="2" placeholder="Concise summary displayed on the Blog &amp; News cards and featured hero card…"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y">{{ old('excerpt', $blog?->excerpt) }}</textarea>
            </div>

            <div class="min-w-0">
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">Sort Order <span class="text-gray-400 font-normal">(lower appears first)</span></label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $blog?->sort_order ?? 0) }}" min="0"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="min-w-0">
                <label for="likes_count" class="block text-sm font-medium text-gray-700 mb-1.5">Initial Likes Count</label>
                <input type="number" id="likes_count" name="likes_count" value="{{ old('likes_count', $blog?->likes_count ?? 0) }}" min="0"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>

            <div class="flex flex-wrap items-center gap-6 sm:col-span-2 pt-1">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $blog?->is_published ?? true) ? 'checked' : '' }}
                           class="sr-only peer">
                    <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#0E4174] rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0E4174]"></div>
                    <span class="text-sm font-medium text-gray-700">Published (visible on website)</span>
                </label>

                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $blog?->is_featured ?? false) ? 'checked' : '' }}
                           class="sr-only peer">
                    <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-amber-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600"></div>
                    <span class="text-sm font-medium text-gray-700">Feature in Blog Hero Banner</span>
                </label>
            </div>
        </div>
    </div>

    {{-- 2. FEATURED IMAGE --}}
    <div class="pt-5 border-t border-gray-200 space-y-4">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">2. Featured Hero &amp; Card Image</h3>
        </div>

        <div class="bg-gray-50/70 p-4 rounded-xl border border-gray-200 space-y-3">
            @if($isEdit && !empty($blog->image))
                <div class="rounded-lg overflow-hidden border border-gray-200 bg-white">
                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->image_alt ?? $blog->title }}" class="w-full h-40 object-cover" />
                    <div class="p-2.5 bg-white/95 border-t border-gray-200 text-xs flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2 min-w-0 flex-1">
                            <span class="inline-block px-2 py-0.5 bg-blue-50 text-[#0E4174] font-semibold rounded text-[11px] shrink-0">Current Image</span>
                            <span class="font-mono text-gray-500 text-[11px] truncate">{{ $blog->image }}</span>
                        </div>
                        <label class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-lg border border-red-200 cursor-pointer transition-colors shrink-0">
                            <input type="checkbox" name="remove_image" value="1" class="rounded text-red-600 focus:ring-red-500">
                            <span>Remove Image</span>
                        </label>
                    </div>
                </div>
            @endif

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="image_file" class="block text-xs font-medium text-gray-700">
                        {{ ($isEdit && !empty($blog->image)) ? 'Upload New Image to Replace:' : 'Upload Featured Image from Device:' }}
                    </label>
                    <button type="button" onclick="document.getElementById('image_file').value=''" class="text-[11px] text-gray-400 hover:text-red-600 cursor-pointer">Clear chosen file</button>
                </div>
                <input type="file" id="image_file" name="image_file" accept="image/*"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white hover:file:bg-[#0b3360] cursor-pointer border border-gray-300 rounded-lg p-1.5 bg-white" />
                <p class="text-[11px] text-gray-500 mt-1">Used for both the article hero banner and the blog listing card. Supports JPG, PNG, WEBP up to 10MB.</p>
                @error('image_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div>
                    <label for="image" class="block text-xs text-gray-500 mb-1">Or existing image path (optional):</label>
                    <input type="text" id="image" name="image" value="{{ old('image', $blog?->image) }}" placeholder="images/blog/beyond-traditional-photo-paper.png"
                           class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs font-mono focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
                </div>
                <div>
                    <label for="image_alt" class="block text-xs text-gray-500 mb-1">Image Alt Text (optional):</label>
                    <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $blog?->image_alt) }}" placeholder="Descriptive alt text (defaults to title)"
                           class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
                </div>
            </div>
        </div>
    </div>

    {{-- 3. INTRO LEAD PARAGRAPHS --}}
    <div class="pt-5 border-t border-gray-200 space-y-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">3. Intro Lead Paragraphs</h3>
        </div>
        <p class="text-xs text-gray-500">Opening paragraphs shown directly beneath the hero image. Separate multiple paragraphs with a blank line (press Enter twice).</p>
        <textarea id="intro_text" name="intro_text" rows="4" placeholder="First opening paragraph…&#10;&#10;Second opening paragraph…"
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y">{{ $introValue }}</textarea>
    </div>

    {{-- 4. MAIN BODY SECTIONS --}}
    <div class="pt-5 border-t border-gray-200 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">4. Main Body Sections</h3>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Each section has a heading, optional lead paragraph, optional bulleted list (Term + Description), and optional concluding note.</p>
            </div>
            <button type="button" id="add-blog-section-btn"
                    class="px-3 py-1.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-xs font-semibold rounded-lg cursor-pointer shrink-0">
                + Add Body Section
            </button>
        </div>

        <div id="blog-sections-container" class="space-y-4">
            @foreach ($sectionsData as $secIdx => $sec)
                <div class="blog-section-block bg-blue-50/30 border border-blue-200 rounded-xl p-4 space-y-3" data-section-index="{{ $secIdx }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#0E4174] uppercase tracking-wider">Section #{{ $loop->iteration }}</span>
                        <button type="button" onclick="this.closest('.blog-section-block').remove()"
                                class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                            Remove Section
                        </button>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Section Heading</label>
                            <input type="text" name="sections[{{ $secIdx }}][heading]" value="{{ $sec['heading'] ?? '' }}" placeholder="e.g. What Makes Paper Coloured?"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Lead Paragraph</label>
                            <textarea name="sections[{{ $secIdx }}][lead]" rows="2" placeholder="Introductory explanation for this section…"
                                      class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] resize-y">{{ $sec['lead'] ?? '' }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">List Sub-Title <span class="text-gray-400 font-normal">(optional, shown above bullets)</span></label>
                            <input type="text" name="sections[{{ $secIdx }}][list_title]" value="{{ $sec['list_title'] ?? '' }}" placeholder="e.g. Some common methods include:"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        </div>

                        <div class="bg-white/80 border border-blue-100 rounded-lg p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-gray-700">Bulleted Points (Term &amp; Description)</span>
                                <button type="button" onclick="addBlogSectionItemRow(this)"
                                        class="px-2.5 py-1 text-xs font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 cursor-pointer">
                                    + Add Bullet
                                </button>
                            </div>
                            <div class="blog-section-items space-y-2" data-next-item-index="{{ count($sec['items'] ?? []) }}">
                                @foreach ($sec['items'] ?? [] as $itemIdx => $item)
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-start">
                                        <input type="text" name="sections[{{ $secIdx }}][items][{{ $itemIdx }}][term]" value="{{ $item['term'] ?? '' }}" placeholder="Bold Term (optional)"
                                               class="sm:col-span-4 px-2.5 py-1.5 bg-white border border-gray-300 rounded text-xs font-medium" />
                                        <input type="text" name="sections[{{ $secIdx }}][items][{{ $itemIdx }}][description]" value="{{ $item['description'] ?? '' }}" placeholder="Bullet description…"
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
                            <label class="block text-xs font-medium text-gray-700 mb-1">Section Concluding Note <span class="text-gray-400 font-normal">(optional)</span></label>
                            <textarea name="sections[{{ $secIdx }}][note]" rows="2" placeholder="Closing takeaway paragraph for this section…"
                                      class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] resize-y">{{ $sec['note'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 5. FREQUENTLY ASKED QUESTIONS (FAQs) --}}
    <div class="pt-5 border-t border-gray-200 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">5. Frequently Asked Questions (FAQs)</h3>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Optional Q&amp;A section rendered before the conclusion.</p>
            </div>
            <button type="button" id="add-blog-faq-btn"
                    class="px-3 py-1.5 bg-purple-700 hover:bg-purple-800 text-white text-xs font-semibold rounded-lg cursor-pointer shrink-0">
                + Add FAQ
            </button>
        </div>

        <div id="blog-faqs-container" class="space-y-3" data-next-faq-index="{{ count($faqsData) }}">
            @foreach ($faqsData as $faqIdx => $faq)
                <div class="blog-faq-block bg-purple-50/30 border border-purple-200 rounded-xl p-4 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-purple-900">FAQ #{{ $loop->iteration }}</span>
                        <button type="button" onclick="this.closest('.blog-faq-block').remove()"
                                class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                            Remove
                        </button>
                    </div>
                    <input type="text" name="faqs[{{ $faqIdx }}][question]" value="{{ $faq['question'] ?? '' }}" placeholder="Question (e.g. Is coloured paper recyclable?)"
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium" />
                    <textarea name="faqs[{{ $faqIdx }}][answer]" rows="2" placeholder="Answer…"
                              class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm resize-y">{{ $faq['answer'] ?? '' }}</textarea>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 6. CONCLUSION SECTION --}}
    <div class="pt-5 border-t border-gray-200 space-y-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">6. Conclusion Section</h3>
        </div>
        <div class="space-y-3">
            <div>
                <label for="conclusion_heading" class="block text-xs font-medium text-gray-700 mb-1">Conclusion Heading</label>
                <input type="text" id="conclusion_heading" name="conclusion_heading" value="{{ $conclusionHeading }}" placeholder="e.g. Conclusion: Colour Is Not the Enemy of Recycling"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            </div>
            <div>
                <label for="conclusion_paragraphs_text" class="block text-xs font-medium text-gray-700 mb-1">Conclusion Paragraphs <span class="text-gray-400 font-normal">(separate multiple paragraphs with a blank line)</span></label>
                <textarea id="conclusion_paragraphs_text" name="conclusion_paragraphs_text" rows="4" placeholder="Closing summary paragraph…"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y">{{ $conclusionParagraphs }}</textarea>
            </div>
        </div>
    </div>

    {{-- SUBMIT ACTIONS --}}
    <div class="pt-5 border-t border-gray-200 flex flex-wrap items-center gap-3">
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ $isEdit ? 'Save Blog Changes' : 'Publish Blog Post' }}
        </button>
        <a href="{{ route('admin.blogs.index') }}"
           class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
            Cancel
        </a>
    </div>

</div>

<script>
    (function () {
        const sectionsContainer = document.getElementById('blog-sections-container');
        const addSectionBtn = document.getElementById('add-blog-section-btn');
        const faqsContainer = document.getElementById('blog-faqs-container');
        const addFaqBtn = document.getElementById('add-blog-faq-btn');

        let nextSectionIndex = sectionsContainer ? sectionsContainer.querySelectorAll('.blog-section-block').length : 0;
        let nextFaqIndex = faqsContainer ? parseInt(faqsContainer.getAttribute('data-next-faq-index') || '0', 10) : 0;

        if (addSectionBtn && sectionsContainer) {
            addSectionBtn.addEventListener('click', function () {
                const idx = nextSectionIndex++;
                const block = document.createElement('div');
                block.className = 'blog-section-block bg-blue-50/30 border border-blue-200 rounded-xl p-4 space-y-3';
                block.setAttribute('data-section-index', String(idx));
                block.innerHTML = `
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#0E4174] uppercase tracking-wider">Section #${idx + 1}</span>
                        <button type="button" onclick="this.closest('.blog-section-block').remove()"
                                class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                            Remove Section
                        </button>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Section Heading</label>
                            <input type="text" name="sections[${idx}][heading]" placeholder="e.g. Key Material Properties"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Lead Paragraph</label>
                            <textarea name="sections[${idx}][lead]" rows="2" placeholder="Introductory explanation for this section…"
                                      class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] resize-y"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">List Sub-Title <span class="text-gray-400 font-normal">(optional, shown above bullets)</span></label>
                            <input type="text" name="sections[${idx}][list_title]" placeholder="e.g. Some common methods include:"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        </div>
                        <div class="bg-white/80 border border-blue-100 rounded-lg p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-gray-700">Bulleted Points (Term &amp; Description)</span>
                                <button type="button" onclick="addBlogSectionItemRow(this)"
                                        class="px-2.5 py-1 text-xs font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 cursor-pointer">
                                    + Add Bullet
                                </button>
                            </div>
                            <div class="blog-section-items space-y-2" data-next-item-index="0"></div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Section Concluding Note <span class="text-gray-400 font-normal">(optional)</span></label>
                            <textarea name="sections[${idx}][note]" rows="2" placeholder="Closing takeaway paragraph for this section…"
                                      class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] resize-y"></textarea>
                        </div>
                    </div>
                `;
                sectionsContainer.appendChild(block);
                addBlogSectionItemRow(block.querySelector('button[onclick="addBlogSectionItemRow(this)"]'));
            });
        }

        if (addFaqBtn && faqsContainer) {
            addFaqBtn.addEventListener('click', function () {
                const idx = nextFaqIndex++;
                const block = document.createElement('div');
                block.className = 'blog-faq-block bg-purple-50/30 border border-purple-200 rounded-xl p-4 space-y-2.5';
                block.innerHTML = `
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-purple-900">FAQ #${idx + 1}</span>
                        <button type="button" onclick="this.closest('.blog-faq-block').remove()"
                                class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                            Remove
                        </button>
                    </div>
                    <input type="text" name="faqs[${idx}][question]" placeholder="Question (e.g. Is synthetic paper waterproof?)"
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium" />
                    <textarea name="faqs[${idx}][answer]" rows="2" placeholder="Answer…"
                              class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm resize-y"></textarea>
                `;
                faqsContainer.appendChild(block);
            });
        }
    })();

    function addBlogSectionItemRow(btn) {
        const block = btn.closest('.blog-section-block');
        const secIdx = block.getAttribute('data-section-index');
        const itemsContainer = block.querySelector('.blog-section-items');
        const itemIdx = parseInt(itemsContainer.getAttribute('data-next-item-index') || String(itemsContainer.children.length), 10);
        itemsContainer.setAttribute('data-next-item-index', String(itemIdx + 1));

        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2 items-start';
        row.innerHTML = `
            <input type="text" name="sections[${secIdx}][items][${itemIdx}][term]" placeholder="Bold Term (optional)"
                   class="sm:col-span-4 px-2.5 py-1.5 bg-white border border-gray-300 rounded text-xs font-medium" />
            <input type="text" name="sections[${secIdx}][items][${itemIdx}][description]" placeholder="Bullet description…"
                   class="sm:col-span-7 px-2.5 py-1.5 bg-white border border-gray-300 rounded text-xs" />
            <button type="button" onclick="this.parentElement.remove()"
                    class="sm:col-span-1 px-2 py-1.5 text-xs text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">
                &times;
            </button>
        `;
        itemsContainer.appendChild(row);
    }
</script>
