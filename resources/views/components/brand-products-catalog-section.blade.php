{{--
Brand Products Catalog Section
Displays category filter pills (tabs) and expandable product SKU accordion rows with full technical specifications.

Usage:
<x-brand-products-catalog-section :categories="$brand['productCatalog']" />
--}}
@props([
    'categories' => [],
    'brandName' => 'Brand',
])

@php
    $normalizedCategories = collect($categories ?? [])
        ->filter(fn ($cat) => !empty($cat['items']))
        ->values()
        ->map(function ($cat, $idx) {
            return [
                'id' => $cat['id'] ?? ('cat-' . $idx),
                'name' => $cat['name'] ?? '',
                'items' => array_values($cat['items'] ?? []),
            ];
        })
        ->all();

    $hasNamedTabs = collect($normalizedCategories)->contains(fn ($cat) => trim((string) $cat['name']) !== '');
@endphp

@if (!empty($normalizedCategories))
    <section id="brand-products-catalog"
        class="relative w-full bg-white py-14 sm:py-16 lg:py-20"
        aria-label="{{ $brandName }} Product Range">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Category Filter Tabs --}}
            @if ($hasNamedTabs)
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-3.5 mb-10 sm:mb-12"
                    role="tablist" aria-label="{{ $brandName }} product categories">
                    @foreach ($normalizedCategories as $catIndex => $category)
                        @if (trim((string) $category['name']) !== '')
                            <button type="button"
                                role="tab"
                                id="catalog-tab-{{ $category['id'] }}"
                                data-catalog-tab="{{ $category['id'] }}"
                                aria-selected="{{ $catIndex === 0 ? 'true' : 'false' }}"
                                aria-controls="catalog-panel-{{ $category['id'] }}"
                                class="catalog-tab-btn px-4 sm:px-5 py-2 sm:py-2.5 rounded-[4px] border text-[13.5px] sm:text-[14.5px] transition-colors duration-150 cursor-pointer {{ $catIndex === 0 ? 'bg-[#E8F2FC] border-[#7FB3E5] text-[#0E4174] font-semibold' : 'bg-white border-slate-300 text-[#1E1E1E] font-medium hover:border-[#7FB3E5] hover:text-[#0E4174]' }}">
                                {{ $category['name'] }}
                            </button>
                        @endif
                    @endforeach
                </div>
            @endif

            {{-- Category Panels --}}
            @foreach ($normalizedCategories as $catIndex => $category)
                <div id="catalog-panel-{{ $category['id'] }}"
                    data-catalog-panel="{{ $category['id'] }}"
                    role="tabpanel"
                    aria-labelledby="catalog-tab-{{ $category['id'] }}"
                    class="catalog-panel {{ $catIndex === 0 ? '' : 'hidden' }} border-t border-slate-200">

                    @foreach ($category['items'] as $itemIndex => $item)
                        @php
                            $itemId = $item['id'] ?? ($category['id'] . '-item-' . $itemIndex);
                            $tags = array_values($item['tags'] ?? []);
                            $features = array_values($item['features'] ?? []);
                            $specifications = array_values($item['specifications'] ?? []);
                            $compatibilityNotes = array_values($item['compatibility_notes'] ?? []);
                            $durabilityNotes = array_values($item['durability_notes'] ?? []);
                            $literatureUrl = $item['literature_url'] ?? null;
                        @endphp

                        <div id="catalog-item-{{ $itemId }}"
                            data-catalog-item
                            class="catalog-item border-b border-slate-200 transition-all duration-200">

                            {{-- Collapsed Row Header --}}
                            <div data-catalog-collapsed
                                class="border border-transparent rounded-[4px] py-5 sm:py-6 px-5 sm:px-8 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors cursor-pointer"
                                role="button"
                                tabindex="0"
                                aria-expanded="false"
                                aria-controls="catalog-expanded-{{ $itemId }}">
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-heading font-semibold text-[16px] sm:text-[18px] text-[#0E4174] leading-snug mb-3">
                                        {{ $item['name'] }}
                                    </h3>

                                    @if (!empty($item['order_code']) || !empty($tags))
                                        <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                                            @if (!empty($item['order_code']))
                                                <span class="inline-flex items-center px-3 py-1 rounded-[4px] border border-slate-300 bg-white text-[12px] sm:text-[12.5px] font-medium text-[#1E1E1E]">
                                                    Order code: {{ $item['order_code'] }}
                                                </span>
                                            @endif

                                            @foreach ($tags as $tag)
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-[4px] border border-slate-300 bg-white text-[12px] sm:text-[12.5px] font-medium text-[#1E1E1E]">
                                                    <svg class="w-3.5 h-3.5 text-slate-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.25c-2.9 3.6-5.75 7.05-5.75 10.25a5.75 5.75 0 0 0 11.5 0c0-3.2-2.85-6.65-5.75-10.25Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 14.25a2.5 2.5 0 0 0 2.5 2.5" />
                                                    </svg>
                                                    <span>{{ $tag }}</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#D6001C] text-white flex items-center justify-center shrink-0 shadow-xs hover:bg-[#b50018] transition-colors"
                                    aria-hidden="true">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </span>
                            </div>

                            {{-- Expanded Spec Card --}}
                            <div id="catalog-expanded-{{ $itemId }}"
                                data-catalog-expanded
                                class="hidden border border-slate-200 rounded-[4px] shadow-sm overflow-hidden bg-white">

                                {{-- Expanded Navy Header --}}
                                <div data-catalog-collapse-trigger
                                    class="bg-[#0E4174] px-5 sm:px-8 py-5 sm:py-6 flex items-center justify-between gap-4 cursor-pointer"
                                    role="button"
                                    tabindex="0"
                                    aria-expanded="true">
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-heading font-semibold text-[16px] sm:text-[18px] text-white leading-snug mb-3">
                                            {{ $item['name'] }}
                                        </h3>

                                        @if (!empty($item['order_code']) || !empty($tags))
                                            <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                                                @if (!empty($item['order_code']))
                                                    <span class="inline-flex items-center px-3 py-1 rounded-[4px] border border-transparent bg-white text-[12px] sm:text-[12.5px] font-medium text-[#1E1E1E]">
                                                        Order code: {{ $item['order_code'] }}
                                                    </span>
                                                @endif

                                                @foreach ($tags as $tag)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-[4px] border border-transparent bg-white text-[12px] sm:text-[12.5px] font-medium text-[#1E1E1E]">
                                                        <svg class="w-3.5 h-3.5 text-slate-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.25c-2.9 3.6-5.75 7.05-5.75 10.25a5.75 5.75 0 0 0 11.5 0c0-3.2-2.85-6.65-5.75-10.25Z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 14.25a2.5 2.5 0 0 0 2.5 2.5" />
                                                        </svg>
                                                        <span>{{ $tag }}</span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border border-white/60 text-white flex items-center justify-center shrink-0 hover:bg-white/10 transition-colors"
                                        aria-label="Collapse product details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                        </svg>
                                    </span>
                                </div>

                                {{-- Expanded Content Body --}}
                                <div class="px-5 sm:px-8 lg:px-10 py-7 sm:py-8 space-y-6 bg-white">

                                    {{-- Headline & Summary Description --}}
                                    @if (!empty($item['headline']) || !empty($item['description']))
                                        <div class="space-y-3">
                                            @if (!empty($item['headline']))
                                                <h4 class="font-heading font-semibold text-[19px] sm:text-[22px] md:text-[23px] leading-[1.35] text-[#0E4174]">
                                                    {{ $item['headline'] }}
                                                </h4>
                                            @endif
                                            @if (!empty($item['description']))
                                                <p class="font-sans text-[13.5px] sm:text-[14px] leading-[1.68] text-slate-700">
                                                    {{ $item['description'] }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Features --}}
                                    @if (!empty($features))
                                        <div class="border-t border-slate-200 pt-6">
                                            <h5 class="font-heading font-semibold text-[13.5px] sm:text-[14px] text-[#0E4174] mb-3">
                                                Features:
                                            </h5>
                                            <ul class="list-disc pl-5 space-y-1.5 font-sans text-[13px] sm:text-[13.5px] leading-[1.6] text-slate-700">
                                                @foreach ($features as $featureLine)
                                                    <li>
                                                        @if (str_contains($featureLine, ':'))
                                                            @php
                                                                [$featLead, $featBody] = explode(':', $featureLine, 2);
                                                            @endphp
                                                            <strong class="font-semibold text-slate-900">{{ trim($featLead) }}:</strong> {{ trim($featBody) }}
                                                        @else
                                                            {{ $featureLine }}
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    {{-- Specification Table --}}
                                    @if (!empty($specifications))
                                        <div class="border-t border-slate-200 pt-6">
                                            <h5 class="font-heading font-semibold text-[13.5px] sm:text-[14px] text-[#0E4174] mb-4">
                                                Specification:
                                            </h5>
                                            <div class="space-y-2.5 font-sans text-[13px] sm:text-[13.5px]">
                                                @foreach ($specifications as $specRow)
                                                    <div class="grid grid-cols-1 sm:grid-cols-[230px_18px_1fr] md:grid-cols-[260px_20px_1fr] gap-y-0.5 items-baseline">
                                                        <span class="font-semibold text-slate-900">{{ $specRow['label'] ?? '' }}</span>
                                                        <span class="hidden sm:inline text-slate-500">:</span>
                                                        <span class="text-slate-700">{{ $specRow['value'] ?? '' }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Ink & Printer Compatibility --}}
                                    @if (!empty($compatibilityNotes))
                                        @php
                                            $isNovaLife = strtolower(trim((string) $brandName)) === 'novalife';
                                            $hasStructuredCompatibility = $isNovaLife && collect($compatibilityNotes)->contains(function ($note) {
                                                $trimmed = trim((string) $note);
                                                return preg_match('/^[A-Z]\.\s+/u', $trimmed) === 1
                                                    || preg_match('/^[•◦]\s*/u', $trimmed) === 1;
                                            });
                                        @endphp
                                        <div class="border-t border-slate-200 pt-6">
                                            <h5 class="font-heading font-semibold text-[13.5px] sm:text-[14px] text-[#0E4174] mb-3">
                                                Ink &amp; Printer Compatibility:
                                            </h5>
                                            @if ($hasStructuredCompatibility)
                                                <ul class="list-disc pl-5 space-y-1.5 font-sans text-[13px] sm:text-[13.5px] leading-[1.6] text-slate-700">
                                                    @foreach ($compatibilityNotes as $note)
                                                        @php
                                                            $rawNote = trim((string) $note);
                                                            if (preg_match('/^(?:[•◦]\s*|[\-\*]\s+)/u', $rawNote) === 1) {
                                                                $indentClass = 'ml-12 list-[circle]';
                                                                $displayNote = trim((string) preg_replace('/^(?:[•◦]\s*|[\-\*]\s+)/u', '', $rawNote));
                                                            } elseif (preg_match('/^[A-Z]\.\s+/u', $rawNote) === 1) {
                                                                $indentClass = 'ml-0 list-disc';
                                                                $displayNote = $rawNote;
                                                            } else {
                                                                $indentClass = 'ml-6 list-[circle]';
                                                                $displayNote = $rawNote;
                                                            }
                                                        @endphp
                                                        <li class="{{ $indentClass }}">{{ $displayNote }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <ul class="list-disc pl-5 space-y-1.5 font-sans text-[13px] sm:text-[13.5px] leading-[1.6] text-slate-700">
                                                    @foreach ($compatibilityNotes as $note)
                                                        <li>{{ $note }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Media Durability, Usage & Storage --}}
                                    @if (!empty($durabilityNotes))
                                        <div class="border-t border-slate-200 pt-6">
                                            <h5 class="font-heading font-semibold text-[13.5px] sm:text-[14px] text-[#0E4174] mb-3">
                                                Media Durability, Usage &amp; Storage
                                            </h5>
                                            <ul class="list-disc pl-5 space-y-1.5 font-sans text-[13px] sm:text-[13.5px] leading-[1.6] text-slate-700">
                                                @foreach ($durabilityNotes as $note)
                                                    <li>{{ $note }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    {{-- Footer Action Bar --}}
                                    <div class="border-t border-slate-200 pt-6 flex items-center justify-between gap-4">
                                        <div>
                                            @if (!empty($literatureUrl))
                                                @php
                                                    $resolvedUrl = (str_starts_with($literatureUrl, 'http://') || str_starts_with($literatureUrl, 'https://') || str_starts_with($literatureUrl, '#'))
                                                        ? $literatureUrl
                                                        : asset($literatureUrl);
                                                @endphp
                                                <a href="{{ $resolvedUrl }}"
                                                    @if (!str_starts_with($literatureUrl, '#')) target="_blank" rel="noopener" @endif
                                                    class="inline-flex items-center gap-2.5 px-5 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-[13px] font-semibold rounded-[4px] shadow-xs transition-colors">
                                                    <span>Download Product Information Literature</span>
                                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>

                                        <button type="button"
                                            data-catalog-collapse-trigger
                                            aria-label="Close product specification"
                                            class="w-8 h-8 rounded-full border border-slate-400 text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endforeach

        </div>
    </section>

    <script>
        (function () {
            const root = document.getElementById('brand-products-catalog');
            if (!root) return;

            const tabButtons = Array.from(root.querySelectorAll('[data-catalog-tab]'));
            const panels = Array.from(root.querySelectorAll('[data-catalog-panel]'));

            function closeAllItems() {
                root.querySelectorAll('[data-catalog-item]').forEach((item) => {
                    const collapsed = item.querySelector('[data-catalog-collapsed]');
                    const expanded = item.querySelector('[data-catalog-expanded]');
                    if (collapsed && expanded) {
                        collapsed.classList.remove('hidden');
                        collapsed.setAttribute('aria-expanded', 'false');
                        expanded.classList.add('hidden');
                    }
                });
            }

            function openItem(item) {
                closeAllItems();
                const collapsed = item.querySelector('[data-catalog-collapsed]');
                const expanded = item.querySelector('[data-catalog-expanded]');
                if (collapsed && expanded) {
                    collapsed.classList.add('hidden');
                    collapsed.setAttribute('aria-expanded', 'true');
                    expanded.classList.remove('hidden');
                }
            }

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-catalog-tab');

                    tabButtons.forEach((other) => {
                        const isActive = other === btn;
                        other.setAttribute('aria-selected', isActive ? 'true' : 'false');
                        other.classList.toggle('bg-[#E8F2FC]', isActive);
                        other.classList.toggle('border-[#7FB3E5]', isActive);
                        other.classList.toggle('text-[#0E4174]', isActive);
                        other.classList.toggle('font-semibold', isActive);

                        other.classList.toggle('bg-white', !isActive);
                        other.classList.toggle('border-slate-300', !isActive);
                        other.classList.toggle('text-[#1E1E1E]', !isActive);
                        other.classList.toggle('font-medium', !isActive);
                    });

                    panels.forEach((panel) => {
                        panel.classList.toggle('hidden', panel.getAttribute('data-catalog-panel') !== targetId);
                    });

                    closeAllItems();
                });
            });

            root.querySelectorAll('[data-catalog-item]').forEach((item) => {
                const collapsed = item.querySelector('[data-catalog-collapsed]');
                const collapseTriggers = item.querySelectorAll('[data-catalog-collapse-trigger]');

                if (collapsed) {
                    collapsed.addEventListener('click', () => openItem(item));
                    collapsed.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            openItem(item);
                        }
                    });
                }

                collapseTriggers.forEach((trigger) => {
                    trigger.addEventListener('click', () => closeAllItems());
                    trigger.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            closeAllItems();
                        }
                    });
                });
            });
        })();
    </script>
@endif
