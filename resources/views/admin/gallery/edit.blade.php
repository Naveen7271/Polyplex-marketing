<x-admin.layout :page-title="'Edit: ' . $galleryVideo->title" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Video Gallery' => route('admin.gallery.index'), $galleryVideo->title => '#']">

    <div class="max-w-3xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Edit Gallery Video</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Update the video title, YouTube URL, sort order, or visibility.
            </p>
        </div>

        <form action="{{ route('admin.gallery.update', $galleryVideo) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.gallery._form', ['galleryVideo' => $galleryVideo])
        </form>
    </div>

</x-admin.layout>
