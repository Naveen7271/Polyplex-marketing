<x-admin.layout :page-title="'Post News / Event'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'News & Events' => route('admin.news.index'), 'Post News / Event' => '#']">

    <div class="max-w-4xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Post News / Event</h2>
            <p class="text-sm text-gray-500 mt-0.5">Publish a new exhibition, event, or news announcement to the News &amp; Events section</p>
        </div>

        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.news._form', ['newsEvent' => null])
        </form>
    </div>

</x-admin.layout>
