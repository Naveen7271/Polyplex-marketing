@php
    $publicUrl = session('created_page_url', $supportPage->publicUrl());
    $justCreated = session()->has('created_page_url');
@endphp

<x-admin.layout :page-title="'Edit: ' . $supportPage->title" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Support Pages' => route('admin.support-pages.index'), $supportPage->title => '#']">

    <div class="max-w-5xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Edit Support Page</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Update hero content, structured sections, and publishing settings.
                </p>
            </div>
            @if($supportPage->is_published)
                <a href="{{ $publicUrl }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-[#0E4174] hover:bg-blue-100 rounded-lg text-xs font-semibold transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    View Page
                </a>
            @endif
        </div>

        {{-- Copyable Link Card --}}
        <div id="copyable-link-card"
             class="rounded-xl border p-5 shadow-sm {{ $justCreated ? 'bg-emerald-50 border-emerald-200' : 'bg-blue-50/70 border-blue-200' }}">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                <div>
                    <h3 class="text-sm font-bold {{ $justCreated ? 'text-emerald-900' : 'text-[#0E4174]' }}">
                        {{ $justCreated ? 'Page Created — Shareable Link Ready' : 'Shareable Page Link' }}
                    </h3>
                    <p class="text-xs {{ $justCreated ? 'text-emerald-700' : 'text-slate-600' }} mt-0.5">
                        @if($supportPage->is_published)
                            Copy this link to share or embed the page across your website and customer communications.
                        @else
                            This page is currently saved as a <strong>Draft</strong>. Publish it below before sharing this link.
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <input type="text"
                       id="support-page-public-url"
                       readonly
                       value="{{ $publicUrl }}"
                       onclick="this.select()"
                       aria-label="Shareable support page link"
                       class="flex-1 px-3.5 py-2.5 bg-white border {{ $justCreated ? 'border-emerald-300' : 'border-blue-200' }} rounded-lg text-xs sm:text-sm font-mono text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />

                <button type="button"
                        id="copy-support-link-btn"
                        onclick="copySupportPageLink()"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-xs sm:text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span id="copy-support-link-label">Copy Link</span>
                </button>

                @if($supportPage->is_published)
                    <a href="{{ $publicUrl }}" target="_blank"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-white hover:bg-gray-50 text-[#0E4174] border border-blue-200 text-xs sm:text-sm font-semibold rounded-lg transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Open Page
                    </a>
                @endif
            </div>
        </div>

        <form action="{{ route('admin.support-pages.update', $supportPage) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.support-pages._form', ['supportPage' => $supportPage])
        </form>
    </div>

    <script>
        function copySupportPageLink() {
            const input = document.getElementById('support-page-public-url');
            const button = document.getElementById('copy-support-link-btn');
            const label = document.getElementById('copy-support-link-label');
            if (!input || !button || !label) {
                return;
            }

            const markCopied = () => {
                label.textContent = 'Copied!';
                button.classList.remove('bg-[#0E4174]', 'hover:bg-[#0b3360]');
                button.classList.add('bg-emerald-600', 'hover:bg-emerald-700');
                setTimeout(() => {
                    label.textContent = 'Copy Link';
                    button.classList.remove('bg-emerald-600', 'hover:bg-emerald-700');
                    button.classList.add('bg-[#0E4174]', 'hover:bg-[#0b3360]');
                }, 2000);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(input.value).then(markCopied);
                return;
            }

            input.select();
            input.setSelectionRange(0, 99999);
            document.execCommand('copy');
            markCopied();
        }
    </script>

</x-admin.layout>
