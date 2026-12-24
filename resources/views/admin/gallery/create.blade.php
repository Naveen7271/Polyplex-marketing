<x-admin.layout :page-title="'Add Gallery Video'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Video Gallery' => route('admin.gallery.index'), 'Add Video' => '#']">

    <div class="max-w-3xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Add YouTube Video</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Add a video name and YouTube link to showcase in the Gallery tab on the Blog &amp; News page.
            </p>
        </div>

        <form action="{{ route('admin.gallery.store') }}" method="POST">
            @csrf
            @include('admin.gallery._form', ['galleryVideo' => null])
        </form>
    </div>

</x-admin.layout>
