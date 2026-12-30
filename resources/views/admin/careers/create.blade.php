<x-admin.layout :page-title="'Add Job Posting'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Careers' => route('admin.careers.index'), 'Add Job Posting' => '#']">

    <div class="max-w-4xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Add Job Posting</h2>
            <p class="text-sm text-gray-500 mt-0.5">Create a new open position for the Careers page</p>
        </div>

        <form action="{{ route('admin.careers.store') }}" method="POST">
            @csrf
            @include('admin.careers._form', ['careerJob' => null])
        </form>
    </div>

</x-admin.layout>
