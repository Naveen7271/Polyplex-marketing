<x-admin.layout :page-title="'Careers'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Careers' => route('admin.careers.index')]">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Career Job Postings</h2>
            <p class="text-sm text-gray-500 mt-0.5">Manage open positions and configure the HR email for resume submissions</p>
        </div>
        <a href="{{ route('admin.careers.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Add Job Posting
        </a>
    </div>

    {{-- HR Email Configuration --}}
    <div class="bg-white rounded-xl border border-blue-200/80 shadow-sm p-5 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-block px-2 py-0.5 bg-blue-50 text-[#0E4174] border border-blue-200 rounded-full text-[11px] font-semibold uppercase tracking-wide">HR Email</span>
                    <h3 class="text-sm font-bold text-gray-900">Resume Submission Email Address</h3>
                </div>
                <p class="text-xs text-gray-500 mt-1">
                    Clicking <span class="font-semibold text-gray-700">Click here to send us your resume</span> on any job listing opens an email to this HR address.
                </p>
            </div>

            <form action="{{ route('admin.careers.hr-email.update') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
                @csrf
                @method('PUT')
                <div class="w-full sm:w-80">
                    <input type="email" name="hr_email" id="hr_email" value="{{ old('hr_email', $hrEmail) }}" required
                           placeholder="careers@polyplex.com" aria-label="HR Resume Email Address"
                           class="w-full px-3.5 py-2 border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#0E4174] {{ $errors->has('hr_email') ? 'border-red-400' : 'border-gray-300' }}" />
                    @error('hr_email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-xs transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Save HR Email
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        @if($jobs->isEmpty())
            <div class="text-center py-16">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <h3 class="text-gray-500 font-medium mb-2">No job postings yet</h3>
                <p class="text-gray-400 text-sm mb-4">When no roles are published, the Careers page displays the default opportunities notice.</p>
                <a href="{{ route('admin.careers.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#0E4174] text-white text-sm font-medium rounded-lg hover:bg-[#0b3360] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Post First Job
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Position Title</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Details</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sort Order</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($jobs as $job)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-4 text-gray-400 text-xs">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-900">{{ $job->title }}</div>
                                @if($job->summary)
                                    <div class="text-xs text-gray-400 mt-0.5 line-clamp-1 max-w-md">{{ $job->summary }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 hidden md:table-cell text-center text-xs text-gray-500">
                                <span class="inline-block px-2 py-0.5 bg-blue-50 text-blue-700 rounded-full font-semibold">
                                    {{ count($job->responsibilities ?? []) }} resp.
                                </span>
                                <span class="inline-block px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-full font-semibold ml-1">
                                    {{ count($job->qualifications ?? []) }} qual.
                                </span>
                                <span class="inline-block px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded-full font-semibold ml-1">
                                    {{ count($job->benefits ?? []) }} offer
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center text-xs text-gray-600">{{ $job->sort_order }}</td>
                            <td class="px-5 py-4 text-center">
                                @if($job->is_published)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-gray-100 text-gray-500 rounded-full text-xs font-medium">
                                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.careers.edit', $job) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.careers.destroy', $job) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete &quot;{{ addslashes($job->title) }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</x-admin.layout>
