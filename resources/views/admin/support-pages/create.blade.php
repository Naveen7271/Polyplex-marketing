<x-admin.layout :page-title="'Create Support Page'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Support Pages' => route('admin.support-pages.index'), 'Create Support Page' => '#']">

    <div class="max-w-5xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Create Business Support Page</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Build a new support, policy, or terms page using the Terms &amp; Conditions page design. A copyable link will be shown after creation.
            </p>
        </div>

        <form action="{{ route('admin.support-pages.store') }}" method="POST">
            @csrf
            @include('admin.support-pages._form', ['supportPage' => null])
        </form>
    </div>

</x-admin.layout>
