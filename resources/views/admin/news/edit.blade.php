<x-admin.layout :page-title="'Edit: ' . $newsEvent->title" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'News & Events' => route('admin.news.index'), $newsEvent->title => '#']">

    <div class="max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Edit News / Event</h2>
                <p class="text-sm text-gray-500 mt-0.5">Update article details, images, event metadata, and featured status</p>
            </div>
            @if($newsEvent->is_published)
                <a href="{{ route('news.show', $newsEvent->slug) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition-colors">
                    View Live Page
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            @endif
        </div>

        <form action="{{ route('admin.news.update', $newsEvent) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.news._form', ['newsEvent' => $newsEvent])
        </form>
    </div>

</x-admin.layout>
