<x-admin.layout :page-title="'Post New Blog'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Blogs' => route('admin.blogs.index'), 'Post New Blog' => '#']">

    <div class="max-w-5xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Post New Blog</h2>
            <p class="text-sm text-gray-500 mt-0.5">Fields are structured to match the individual blog article page (header, hero image, intro, sections, FAQs, and conclusion)</p>
        </div>

        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.blogs._form', ['blog' => null])
        </form>
    </div>

</x-admin.layout>
