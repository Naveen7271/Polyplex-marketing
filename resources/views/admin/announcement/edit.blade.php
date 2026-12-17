<x-admin.layout :page-title="'Announcement Bar'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Announcement Bar' => route('admin.announcement.edit')]">

    @php
        $isEnabled = (bool) old('is_enabled', $announcement['enabled'] ?? false);
        $textValue = (string) old('text', $announcement['text'] ?? '');
        $isVisibleOnSite = ($announcement['enabled'] ?? false) && ($announcement['text'] ?? '') !== '';
    @endphp

    <div class="max-w-3xl space-y-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-gray-100">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Website Announcement Bar</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Display an optional announcement banner at the very top of the website, above the navigation bar.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $isVisibleOnSite ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                    <span class="w-2 h-2 rounded-full {{ $isVisibleOnSite ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                    {{ $isVisibleOnSite ? 'Active on Website' : 'Currently Hidden' }}
                </span>
            </div>

            <form action="{{ route('admin.announcement.update') }}" method="POST" class="mt-6 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="inline-flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="is_enabled" value="0">
                        <input type="checkbox" id="is_enabled" name="is_enabled" value="1"
                               {{ $isEnabled ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#0E4174] rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0E4174]"></div>
                        <span class="text-sm font-medium text-gray-800">Enable announcement bar on website</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1.5 ml-14">
                        Turn this toggle on to display the announcement bar above the navigation bar across public pages.
                    </p>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="announcement-text" class="block text-sm font-medium text-gray-700">
                            Announcement Text
                        </label>
                        <span id="announcement-char-count" class="text-xs text-gray-400">
                            {{ mb_strlen($textValue) }} / 300
                        </span>
                    </div>
                    <textarea id="announcement-text" name="text" rows="3" maxlength="300"
                              placeholder="e.g. Visit Polyplex DigiPrint at PrintPack India 2027 — Hall 4, Stall B12!"
                              class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition resize-y {{ $errors->has('text') ? 'border-red-400' : 'border-gray-300' }}">{{ $textValue }}</textarea>
                    @error('text')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1.5">
                        Keep the message concise so it fits cleanly on a single line on desktop and wraps neatly on mobile screens.
                    </p>
                </div>

                {{-- Live Preview --}}
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Live Preview</span>
                        <span id="announcement-preview-badge" class="text-[11px] font-medium {{ $isEnabled ? 'text-green-700' : 'text-gray-500' }}">
                            {{ $isEnabled ? 'Shown above navbar' : 'Hidden from visitors' }}
                        </span>
                    </div>
                    <div class="rounded-lg overflow-hidden border border-gray-200 bg-white">
                        <div id="announcement-preview-bar"
                             class="w-full bg-[#F2F2F2] border-b border-black/5 py-2.5 transition-opacity {{ $isEnabled ? '' : 'opacity-40' }}">
                            <div class="announcement-marquee">
                                <div class="announcement-marquee__track gap-3">
                                    <span class="w-8 h-8 rounded-full bg-[#FADCE0] flex items-center justify-center shrink-0" aria-hidden="true">
                                        <svg class="w-4 h-4 text-[#D6001C]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                        </svg>
                                    </span>
                                    <p id="announcement-preview-text" class="text-xs sm:text-[13px] font-medium tracking-[0.04em] uppercase leading-snug text-[#D6001C]">
                                        {{ $textValue !== '' ? $textValue : 'Your announcement text will appear here.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="px-4 py-3 flex items-center justify-between bg-white">
                            <span class="text-xs font-semibold text-gray-400">Navigation Bar</span>
                            <span class="text-[11px] text-gray-400">Home &middot; About Us &middot; Products &middot; Industries</span>
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Save Announcement Settings
                    </button>
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
                        Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const toggle = document.getElementById('is_enabled');
            const textarea = document.getElementById('announcement-text');
            const charCount = document.getElementById('announcement-char-count');
            const previewBar = document.getElementById('announcement-preview-bar');
            const previewText = document.getElementById('announcement-preview-text');
            const previewBadge = document.getElementById('announcement-preview-badge');

            const syncPreview = () => {
                if (!textarea) {
                    return;
                }

                const value = textarea.value.trim();
                if (charCount) {
                    charCount.textContent = `${textarea.value.length} / 300`;
                }
                if (previewText) {
                    previewText.textContent = value !== '' ? value : 'Your announcement text will appear here.';
                }
                if (toggle && previewBar && previewBadge) {
                    const enabled = toggle.checked;
                    previewBar.classList.toggle('opacity-40', !enabled);
                    previewBadge.textContent = enabled ? 'Shown above navbar' : 'Hidden from visitors';
                    previewBadge.className = `text-[11px] font-medium ${enabled ? 'text-green-700' : 'text-gray-500'}`;
                }
            };

            if (toggle) {
                toggle.addEventListener('change', syncPreview);
            }
            if (textarea) {
                textarea.addEventListener('input', syncPreview);
            }
        })();
    </script>

</x-admin.layout>
