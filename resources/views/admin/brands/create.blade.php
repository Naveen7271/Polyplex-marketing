<x-admin.layout :page-title="'Add Brand'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Brands' => route('admin.brands.index'), 'Add Brand' => '#']">

    <div class="max-w-4xl space-y-6">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Add New Brand</h2>
            <p class="text-sm text-gray-500 mt-0.5">Configure all brand profile details, features, compatibility technologies, and product catalog spec sheets in one place.</p>
        </div>

        <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- Card 1: Brand Profile & Identity --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-700">1. Brand Profile &amp; Identity</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Brand Name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. NovaLife"
                               class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }}" />
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1.5">Slug <span class="text-gray-400 font-normal">(auto-generated)</span></label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug') }}" placeholder="e.g. novalife"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
                        @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="subtitle" class="block text-sm font-medium text-gray-700 mb-1.5">Subtitle / Tagline</label>
                        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle') }}" placeholder="e.g. Premium Non-tear Media"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
                    </div>

                    {{-- Logo Upload --}}
                    <div class="sm:col-span-2 bg-gray-50/70 p-4 rounded-xl border border-gray-200 space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="logo_file" class="block text-sm font-medium text-gray-800">
                                Brand Logo Image <span class="text-xs text-gray-500 font-normal">(Upload from device)</span>
                            </label>
                            <button type="button" onclick="document.getElementById('logo_file').value=''" class="text-[11px] text-gray-400 hover:text-red-600 cursor-pointer">Clear chosen file</button>
                        </div>
                        <input type="file" id="logo_file" name="logo_file" accept="image/*"
                               class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white hover:file:bg-[#0b3360] cursor-pointer border border-gray-300 rounded-lg p-1.5 bg-white" />
                        <p class="text-[11px] text-gray-500">Supports PNG, JPG, WEBP, SVG up to 10MB.</p>
                        <div class="pt-1">
                            <label for="logo" class="block text-xs text-gray-500 mb-1">Or direct logo path (optional):</label>
                            <input type="text" id="logo" name="logo" value="{{ old('logo') }}" placeholder="images/brands/logos/novalife.png"
                                   class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs font-mono focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
                        </div>
                    </div>

                    {{-- Target URL Auto-Generated --}}
                    <div class="sm:col-span-2 bg-blue-50/50 p-3.5 rounded-lg border border-blue-100 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-0.5">
                            <span class="text-xs font-semibold text-[#0E4174] uppercase tracking-wider">Target URL (Auto-Generated)</span>
                            <p class="text-xs text-gray-600">Destination link for this brand (defaults to <code>/{slug}</code>). You can optionally override it:</p>
                        </div>
                        <input type="text" id="url" name="url" value="{{ old('url') }}" placeholder="Default: /{slug}"
                               class="sm:max-w-xs w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs font-mono bg-white focus:outline-none focus:ring-1 focus:ring-[#0E4174]" />
                    </div>

                    <div class="sm:col-span-2">
                        <label for="alt" class="block text-sm font-medium text-gray-700 mb-1.5">Logo Alt Text</label>
                        <input type="text" id="alt" name="alt" value="{{ old('alt') }}" placeholder="NovaLife - Premium Non-tear Media"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
                    </div>
                </div>
            </div>

            {{-- Card 2: Dedicated Brand Page Content (Hero & Narrative) --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-[#0E4174]">2. Brand Page Content (Hero &amp; Narrative)</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Page Hero Banner Upload --}}
                    <div class="sm:col-span-2 bg-gray-50/70 p-4 rounded-xl border border-gray-200 space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="banner_file" class="block text-sm font-medium text-gray-800">
                                Page Hero Banner Image <span class="text-xs text-gray-500 font-normal">(Upload from device)</span>
                            </label>
                            <button type="button" onclick="document.getElementById('banner_file').value=''" class="text-[11px] text-gray-400 hover:text-red-600 cursor-pointer">Clear chosen file</button>
                        </div>
                        <input type="file" id="banner_file" name="banner_file" accept="image/*"
                               class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white hover:file:bg-[#0b3360] cursor-pointer border border-gray-300 rounded-lg p-1.5 bg-white" />
                        <p class="text-[11px] text-gray-500">Banner displayed at top of dedicated brand page. Supports PNG, JPG, WEBP up to 10MB.</p>
                        <div class="pt-1">
                            <label for="banner" class="block text-xs text-gray-500 mb-1">Or banner image path (optional):</label>
                            <input type="text" id="banner" name="banner" value="{{ old('banner') }}" placeholder="images/products/banner-non-tear.jpg"
                                   class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs font-mono focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
                        </div>
                    </div>

                    {{-- Brochure Upload --}}
                    <div class="sm:col-span-2 bg-gray-50/70 p-4 rounded-xl border border-gray-200 space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="brochure_file" class="block text-sm font-medium text-gray-800">
                                Brochure Document File <span class="text-xs text-gray-500 font-normal">(Upload PDF / Doc)</span>
                            </label>
                            <button type="button" onclick="document.getElementById('brochure_file').value=''" class="text-[11px] text-gray-400 hover:text-red-600 cursor-pointer">Clear chosen file</button>
                        </div>
                        <input type="file" id="brochure_file" name="brochure_file" accept=".pdf,.doc,.docx,.zip"
                               class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white hover:file:bg-[#0b3360] cursor-pointer border border-gray-300 rounded-lg p-1.5 bg-white" />
                        <p class="text-[11px] text-gray-500">Supports PDF, DOC, DOCX up to 20MB.</p>
                        <div class="pt-1">
                            <label for="brochure_url" class="block text-xs text-gray-500 mb-1">Or external brochure link (optional):</label>
                            <input type="text" id="brochure_url" name="brochure_url" value="{{ old('brochure_url') }}" placeholder="#download-brochure or https://..."
                                   class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs font-mono focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="badge_description" class="block text-sm font-medium text-gray-700 mb-1.5">Badge Summary Description</label>
                        <textarea id="badge_description" name="badge_description" rows="2" placeholder="Brief summary under the badge logo on hero banner…"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-none">{{ old('badge_description') }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="paragraphs" class="block text-sm font-medium text-gray-700 mb-1.5">Narrative Paragraphs (separate with double Enter)</label>
                        <textarea id="paragraphs" name="paragraphs" rows="3" placeholder="Detailed brand overview paragraphs…"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-none">{{ old('paragraphs') }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="statement" class="block text-sm font-medium text-gray-700 mb-1.5">Callout Statement Banner Text</label>
                        <input type="text" id="statement" name="statement" value="{{ old('statement') }}" placeholder="e.g. NovaLife synthetic paper blends the high visual reproduction..."
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
                    </div>

                    <div class="sm:col-span-2">
                        <label for="compatibility_headline" class="block text-sm font-medium text-gray-700 mb-1.5">Compatibility Section Headline</label>
                        <input type="text" id="compatibility_headline" name="compatibility_headline" value="{{ old('compatibility_headline') }}" placeholder="e.g. NovaJet supports multiple digital printing technologies, providing flexibility across different production environments."
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
                    </div>
                </div>
            </div>

            {{-- Card 3: Featured Under Products --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-700">3. Featured Under Products</h3>
                <p class="text-xs text-gray-500">Select which products should display this brand in their "Explore our Brands" section:</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($products as $p)
                        <label class="flex items-center gap-2.5 p-2.5 border border-gray-200 rounded-lg hover:bg-blue-50/50 cursor-pointer text-xs text-gray-800 transition-colors">
                            <input type="checkbox" name="product_ids[]" value="{{ $p->id }}"
                                   class="rounded text-[#0E4174] focus:ring-[#0E4174]" />
                            <span class="font-medium">{{ $p->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Card 4: Brand Features (FEATURES Section) --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-800">4. Brand Features (FEATURES Section)</h3>
                    </div>
                    <button type="button" onclick="addBrandFeatureRow()"
                            class="px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg cursor-pointer">
                        + Add Custom Feature
                    </button>
                </div>

                <div class="bg-gradient-to-r from-emerald-50/80 to-teal-50/80 border border-emerald-200 rounded-xl p-4 flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-center">
                    <select id="create-feature-preset-selector"
                            class="flex-1 px-3.5 py-2 bg-white border border-emerald-300 rounded-lg text-sm text-gray-800 font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        <option value="">-- Select a Common Feature Preset to Add --</option>
                        @foreach($presetFeatures as $key => $preset)
                            <option value="{{ $key }}">{{ $preset['title'] }} — ({{ Str::limit($preset['description'], 50) }})</option>
                        @endforeach
                    </select>
                    <button type="button" onclick="addPresetFeatureRow()"
                            class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg transition-colors cursor-pointer shrink-0">
                        + Add Preset Feature
                    </button>
                </div>

                <div id="create-brand-features-list" class="space-y-3"></div>
            </div>

            {{-- Card 5: Brand Compatibility (COMPATIBILITY Section) --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-800">5. Brand Compatibility (COMPATIBILITY Section)</h3>
                    </div>
                    <button type="button" onclick="addBrandCompatibilityRow()"
                            class="px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold rounded-lg cursor-pointer">
                        + Add Custom Technology
                    </button>
                </div>

                <div class="bg-gradient-to-r from-blue-50/80 to-indigo-50/80 border border-blue-200 rounded-xl p-4 flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-center">
                    <select id="create-compatibility-preset-selector"
                            class="flex-1 px-3.5 py-2 bg-white border border-blue-300 rounded-lg text-sm text-gray-800 font-medium focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">-- Select a Printing Technology Preset to Add --</option>
                        @foreach($presetCompatibilities as $key => $preset)
                            <option value="{{ $key }}">{{ $preset['title'] }} — ({{ Str::limit($preset['description'], 50) }})</option>
                        @endforeach
                    </select>
                    <button type="button" onclick="addPresetCompatibilityRow()"
                            class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold rounded-lg transition-colors cursor-pointer shrink-0">
                        + Add Preset Technology
                    </button>
                </div>

                <div id="create-brand-compatibilities-list" class="space-y-3"></div>
            </div>

            {{-- Card 6: Brand Product Catalog (Categories & Expandable Spec Sheets) --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-800">6. Brand Product Catalog (Categories &amp; Expandable Spec Sheets)</h3>
                </div>
                <p class="text-xs text-gray-500">Add filter tab categories and expandable product specification sheets displayed after Key Features.</p>

                {{-- 6A. Catalog Categories --}}
                <div class="bg-gray-50/70 border border-gray-200 rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-indigo-900">Catalog Categories (Filter Tabs)</h4>
                        <button type="button" onclick="addCatalogCategoryRow()"
                                class="px-3 py-1.5 bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-semibold rounded-lg cursor-pointer">
                            + Add Category
                        </button>
                    </div>
                    <div id="create-catalog-categories-list" class="space-y-2"></div>
                </div>

                {{-- 6B. Brand Products / Spec Sheets --}}
                <div class="bg-indigo-50/50 border border-indigo-200 rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-indigo-900">Brand Products / Spec Sheets</h4>
                        <button type="button" onclick="addCatalogProductRow()"
                                class="px-3 py-1.5 bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-semibold rounded-lg cursor-pointer">
                            + Add Brand Product
                        </button>
                    </div>
                    <div id="create-catalog-products-list" class="space-y-4"></div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Create Brand
                </button>
                <a href="{{ route('admin.brands.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        const brandPresetFeatures = @json($presetFeatures);
        const brandPresetCompatibilities = @json($presetCompatibilities);

        let nextFeatureIndex = 0;
        let nextCompatibilityIndex = 0;
        let nextCatalogCategoryIndex = 0;
        let nextCatalogProductIndex = 0;

        function escapeAttr(val) {
            return String(val ?? '')
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function addBrandFeatureRow(title = '', description = '') {
            const idx = nextFeatureIndex++;
            const container = document.getElementById('create-brand-features-list');
            const row = document.createElement('div');
            row.className = 'p-4 bg-emerald-50/40 border border-emerald-200 rounded-xl space-y-2.5';
            row.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-emerald-900">Feature #${idx + 1}</span>
                    <button type="button" onclick="this.closest('.p-4').remove()"
                            class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">Remove</button>
                </div>
                <input type="text" name="features[${idx}][title]" value="${escapeAttr(title)}" placeholder="Feature Title (e.g. Exceptional Tear Resistance)"
                       class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm" />
                <textarea name="features[${idx}][description]" rows="2" placeholder="Feature description..."
                          class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm resize-none">${escapeAttr(description)}</textarea>
            `;
            container.appendChild(row);
        }

        function addPresetFeatureRow() {
            const selector = document.getElementById('create-feature-preset-selector');
            const key = selector.value;
            if (!key || !brandPresetFeatures[key]) return;
            const preset = brandPresetFeatures[key];
            addBrandFeatureRow(preset.title || '', preset.description || '');
            selector.value = '';
        }

        function addBrandCompatibilityRow(title = '', description = '', image = '') {
            const idx = nextCompatibilityIndex++;
            const container = document.getElementById('create-brand-compatibilities-list');
            const row = document.createElement('div');
            row.className = 'p-4 bg-blue-50/40 border border-blue-200 rounded-xl space-y-2.5';
            row.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-blue-900">Compatibility Technology #${idx + 1}</span>
                    <button type="button" onclick="this.closest('.p-4').remove()"
                            class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">Remove</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div class="sm:col-span-2">
                        <input type="text" name="compatibilities[${idx}][title]" value="${escapeAttr(title)}" placeholder="Technology Title (e.g. HP Indigo)"
                               class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm" />
                    </div>
                    <div class="sm:col-span-2">
                        <textarea name="compatibilities[${idx}][description]" rows="2" placeholder="Compatibility description..."
                                  class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm resize-none">${escapeAttr(description)}</textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] text-gray-600 mb-1">Upload Card Image</label>
                        <input type="file" name="compatibilities[${idx}][image_file]" accept="image/*"
                               class="w-full text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700 border border-gray-300 rounded p-1 bg-white" />
                    </div>
                    <div>
                        <label class="block text-[11px] text-gray-600 mb-1">Or Direct Image Path</label>
                        <input type="text" name="compatibilities[${idx}][image]" value="${escapeAttr(image)}" placeholder="images/products/technologies/hp-indigo.png"
                               class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-xs font-mono" />
                    </div>
                </div>
            `;
            container.appendChild(row);
        }

        function addPresetCompatibilityRow() {
            const selector = document.getElementById('create-compatibility-preset-selector');
            const key = selector.value;
            if (!key || !brandPresetCompatibilities[key]) return;
            const preset = brandPresetCompatibilities[key];
            addBrandCompatibilityRow(preset.title || '', preset.description || '', preset.image || '');
            selector.value = '';
        }

        function syncProductCategorySelects() {
            const categoryRows = Array.from(document.querySelectorAll('#create-catalog-categories-list [data-cat-key]'));
            const categories = categoryRows.map((row) => ({
                key: row.getAttribute('data-cat-key'),
                name: row.querySelector('.create-cat-name-input')?.value.trim() || `Category #${Number(row.getAttribute('data-cat-key')) + 1}`,
            }));

            document.querySelectorAll('.create-product-cat-select').forEach((select) => {
                const currentVal = select.value;
                select.innerHTML = '<option value="">-- Uncategorized --</option>';
                categories.forEach((cat) => {
                    const opt = document.createElement('option');
                    opt.value = cat.key;
                    opt.textContent = cat.name;
                    if (cat.key === currentVal) opt.selected = true;
                    select.appendChild(opt);
                });
            });
        }

        function addCatalogCategoryRow(name = '') {
            const idx = nextCatalogCategoryIndex++;
            const container = document.getElementById('create-catalog-categories-list');
            const row = document.createElement('div');
            row.setAttribute('data-cat-key', String(idx));
            row.className = 'flex flex-col sm:flex-row gap-2 items-stretch sm:items-center bg-white p-2.5 rounded-lg border border-gray-200';
            row.innerHTML = `
                <input type="number" name="product_categories[${idx}][sort_order]" value="${idx + 1}" min="0"
                       class="w-full sm:w-16 px-2.5 py-1.5 border border-gray-300 rounded text-xs text-center" />
                <input type="text" name="product_categories[${idx}][name]" value="${escapeAttr(name)}" placeholder="Category Name (e.g. Matte Non-Tear Media)"
                       oninput="syncProductCategorySelects()"
                       class="create-cat-name-input flex-1 min-w-0 px-3 py-1.5 border border-gray-300 rounded text-sm" />
                <button type="button" onclick="this.closest('[data-cat-key]').remove(); syncProductCategorySelects();"
                        class="px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer shrink-0">Remove</button>
            `;
            container.appendChild(row);
            syncProductCategorySelects();
        }

        function addCatalogProductRow() {
            const idx = nextCatalogProductIndex++;
            const container = document.getElementById('create-catalog-products-list');
            const block = document.createElement('div');
            block.className = 'p-4 bg-white border border-indigo-200 rounded-xl space-y-3';
            block.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-indigo-900">Brand Product #${idx + 1}</span>
                    <button type="button" onclick="this.closest('.p-4').remove()"
                            class="px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200 cursor-pointer">Remove</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Product Name</label>
                        <input type="text" name="brand_products[${idx}][name]" placeholder="e.g. NovaLife Matte 125"
                               class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Category</label>
                        <select name="brand_products[${idx}][category_index]" class="create-product-cat-select w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm">
                            <option value="">-- Uncategorized --</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Order Code</label>
                        <input type="text" name="brand_products[${idx}][order_code]" placeholder="e.g. NLM 125"
                               class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Compatibility Badges (comma-separated)</label>
                        <input type="text" name="brand_products[${idx}][tags_text]" placeholder="e.g. HP Indigo, Dry Toner, Offset"
                               class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Sort Order</label>
                        <input type="number" name="brand_products[${idx}][sort_order]" value="${idx + 1}" min="0"
                               class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm" />
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Expanded Headline</label>
                        <input type="text" name="brand_products[${idx}][headline]" placeholder="e.g. Tear-Resistant Matte Synthetic Film..."
                               class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm" />
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Overview Description</label>
                        <textarea name="brand_products[${idx}][description]" rows="2" class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-sm resize-y"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Features (one bullet per line)</label>
                        <textarea name="brand_products[${idx}][features_text]" rows="3" placeholder="Bright White Matte Coating: Delivers sharp text."
                                  class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-xs font-mono resize-y"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Specifications (<code>Label | Value</code> per line)</label>
                        <textarea name="brand_products[${idx}][specifications_text]" rows="3" placeholder="Base | Polyester Film&#10;Thickness | 125 micron"
                                  class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-xs font-mono resize-y"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Ink &amp; Printer Compatibility (one bullet per line)</label>
                        <textarea name="brand_products[${idx}][compatibility_notes_text]" rows="2" class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-xs resize-y"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Media Durability, Usage &amp; Storage (one bullet per line)</label>
                        <textarea name="brand_products[${idx}][durability_notes_text]" rows="2" class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-xs resize-y"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Upload Literature PDF</label>
                        <input type="file" name="brand_products[${idx}][literature_file]" accept=".pdf,.doc,.docx,.zip"
                               class="w-full text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-xs file:bg-indigo-50 file:text-indigo-700 border border-gray-300 rounded p-1 bg-white" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Or Literature Link / Path</label>
                        <input type="text" name="brand_products[${idx}][literature_url]" placeholder="#download-brochure or https://..."
                               class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded text-xs font-mono" />
                    </div>
                </div>
            `;
            container.appendChild(block);
            syncProductCategorySelects();
        }
    </script>

</x-admin.layout>
