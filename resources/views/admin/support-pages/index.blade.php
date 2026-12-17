<x-admin.layout :page-title="'Support Pages'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Support Pages' => route('admin.support-pages.index')]">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Business Support Pages</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Create and manage business support pages using the Terms &amp; Conditions page design.
            </p>
        </div>
        <a href="{{ route('admin.support-pages.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Create Support Page
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        @if($supportPages->isEmpty())
            <div class="text-center py-16">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="text-gray-500 font-medium mb-2">No support pages created yet</h3>
                <p class="text-gray-400 text-sm mb-4">Create your first business support page using the Terms &amp; Conditions layout.</p>
                <a href="{{ route('admin.support-pages.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#0E4174] text-white text-sm font-medium rounded-lg hover:bg-[#0b3360] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Create First Support Page
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Page Title</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Shareable Link</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sections</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($supportPages as $supportPage)
                            @php
                                $pageUrl = $supportPage->publicUrl();
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition-colors">
                                <td class="px-5 py-4 text-gray-400 text-xs">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-900">{{ $supportPage->title }}</div>
                                    @if($supportPage->hero_description)
                                        <div class="text-xs text-gray-400 mt-0.5 line-clamp-1 max-w-md">{{ $supportPage->hero_description }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        @if($supportPage->is_published)
                                            <a href="{{ $pageUrl }}" target="_blank"
                                               class="font-mono text-xs text-[#0E4174] hover:underline inline-flex items-center gap-1">
                                                /support/{{ $supportPage->slug }}
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                            </a>
                                        @else
                                            <span class="font-mono text-xs text-gray-400">/support/{{ $supportPage->slug }}</span>
                                        @endif

                                        <button type="button"
                                                onclick="copySupportPageUrl(this, @js($pageUrl))"
                                                class="inline-flex items-center gap-1 px-2 py-1 text-[11px] font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 transition-colors cursor-pointer">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                            <span>Copy Link</span>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-center text-xs text-gray-500">
                                    <span class="inline-block px-2 py-0.5 bg-blue-50 text-blue-700 rounded-full font-semibold">
                                        {{ count($supportPage->sections ?? []) }} {{ Str::plural('section', count($supportPage->sections ?? [])) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($supportPage->is_published)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-gray-100 text-gray-500 rounded-full text-xs font-medium">
                                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.support-pages.edit', $supportPage) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.support-pages.destroy', $supportPage) }}" method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete &quot;{{ addslashes($supportPage->title) }}&quot;?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <script>
        function copySupportPageUrl(button, url) {
            const label = button.querySelector('span');
            const markCopied = () => {
                if (label) {
                    const original = label.textContent;
                    label.textContent = 'Copied!';
                    button.classList.remove('text-[#0E4174]', 'bg-blue-50', 'border-blue-200');
                    button.classList.add('text-green-700', 'bg-green-50', 'border-green-300');
                    setTimeout(() => {
                        label.textContent = original;
                        button.classList.remove('text-green-700', 'bg-green-50', 'border-green-300');
                        button.classList.add('text-[#0E4174]', 'bg-blue-50', 'border-blue-200');
                    }, 2000);
                }
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(markCopied);
                return;
            }

            const tempInput = document.createElement('input');
            tempInput.value = url;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            markCopied();
        }
    </script>

</x-admin.layout>
