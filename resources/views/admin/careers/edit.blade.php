<x-admin.layout :page-title="'Edit: ' . $careerJob->title" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Careers' => route('admin.careers.index'), $careerJob->title => '#']">

    <div class="max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Edit Job Posting</h2>
                <p class="text-sm text-gray-500 mt-0.5">Update job summary, responsibilities, qualifications, and publishing status</p>
            </div>
            <a href="{{ route('careers') }}#open-positions" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition-colors">
                View Careers Page
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>

        <form action="{{ route('admin.careers.update', $careerJob) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.careers._form', ['careerJob' => $careerJob])
        </form>
    </div>

</x-admin.layout>
