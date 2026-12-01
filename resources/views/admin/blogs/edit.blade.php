<x-admin.layout :page-title="'Edit: ' . $blog->title" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Blogs' => route('admin.blogs.index'), $blog->title => '#']">

    <div class="max-w-5xl">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Edit Blog Post</h2>
                <p class="text-sm text-gray-500 mt-0.5">Update article content, featured image, structured body sections, FAQs, and visibility</p>
            </div>
            @if($blog->is_published)
                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-[#0E4174] hover:bg-blue-100 rounded-lg text-xs font-semibold transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    View on Website
                </a>
            @endif
        </div>

        <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.blogs._form', ['blog' => $blog])
        </form>
    </div>

</x-admin.layout>
