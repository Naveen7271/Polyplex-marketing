{{-- Search Modal Dialog --}}
<div id="search-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4 transition-opacity duration-200" role="dialog" aria-modal="true" aria-labelledby="search-modal-title">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden border border-slate-100 transform transition-all duration-200">
        {{-- Search Header --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center gap-3">
            <h2 id="search-modal-title" class="sr-only">Search Polyplex DigiPrint</h2>
            <svg class="w-5 h-5 text-slate-400 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input
                id="search-input"
                type="search"
                autocomplete="off"
                data-search-url="{{ route('search') }}"
                placeholder="Search products, brands, applications, or insights..."
                class="w-full text-base sm:text-lg bg-transparent text-slate-900 placeholder:text-slate-400 focus:outline-none"
            >
            <button id="search-clear-btn" type="button" class="hidden text-xs font-medium text-slate-500 hover:text-slate-800 px-2 py-1 rounded-md hover:bg-slate-100 transition-colors cursor-pointer" aria-label="Clear search query">
                Clear
            </button>
            <button id="close-search-btn" type="button" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer" aria-label="Close search">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Popular Searches (Default state when input is empty) --}}
        <div id="search-popular-panel" class="p-4 sm:p-5 bg-slate-50/50">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Popular Searches</p>
            <div class="flex flex-wrap gap-2">
                @foreach (['Non-Tear Media', 'Gloss Art Paper', 'Digital Labels', 'Polyester Offset Plates', 'Wide-Format Media', 'NovaJet', 'NovaLife'] as $tag)
                    <button
                        type="button"
                        data-search-tag="{{ $tag }}"
                        class="search-suggestion-btn inline-flex items-center text-xs font-medium bg-white text-slate-700 px-3 py-1.5 rounded-full border border-slate-200 hover:border-[#0E4174] hover:text-[#0E4174] transition-colors cursor-pointer"
                    >
                        {{ $tag }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Live Search Results Panel --}}
        <div id="search-results-panel" class="hidden max-h-[60vh] overflow-y-auto bg-slate-50/40 divide-y divide-slate-100">
            <div id="search-loading" class="hidden p-6 text-center text-sm text-slate-500">
                Searching...
            </div>
            <div id="search-results-list" class="p-2 sm:p-3 space-y-1" role="listbox" aria-label="Search results"></div>
            <div id="search-empty" class="hidden p-6 text-center">
                <p id="search-empty-text" class="text-sm font-medium text-slate-700"></p>
                <p class="text-xs text-slate-500 mt-1">Try searching for a product category, brand name, application, or industry.</p>
                <div class="mt-4 flex items-center justify-center gap-3">
                    <a href="{{ route('products') }}" class="inline-flex items-center px-3.5 py-1.5 rounded-md bg-[#0E4174] text-white text-xs font-medium hover:bg-[#092f55] transition-colors">
                        Browse All Products
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-3.5 py-1.5 rounded-md border border-slate-300 bg-white text-slate-700 text-xs font-medium hover:bg-slate-50 transition-colors">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>

        {{-- Keyboard Navigation Hint Footer --}}
        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
            <span>Use <kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-slate-600 font-sans">&uarr;</kbd> <kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-slate-600 font-sans">&darr;</kbd> to navigate, <kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-slate-600 font-sans">Enter</kbd> to open</span>
            <span><kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-slate-600 font-sans">Esc</kbd> to close</span>
        </div>
    </div>
</div>
