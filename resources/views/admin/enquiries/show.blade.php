<x-admin.layout :page-title="'Enquiry Details'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Enquiries' => route('admin.enquiries.index'), $enquiry->name => route('admin.enquiries.show', $enquiry)]">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h2 class="text-xl font-bold text-gray-900">{{ $enquiry->name }}</h2>
                <span class="inline-block px-2.5 py-0.5 bg-blue-50 text-[#0E4174] rounded-full text-xs font-semibold">
                    {{ $enquiry->nature_of_enquiry }}
                </span>
                @if($enquiry->is_read)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Read
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-amber-50 text-amber-700 rounded-full text-xs font-medium">
                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span> Unread
                    </span>
                @endif
            </div>
            <p class="text-sm text-gray-500 mt-1">
                Submitted on {{ $enquiry->created_at?->format('d M Y, h:i A') }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.enquiries.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Enquiries
            </a>

            <form action="{{ route('admin.enquiries.toggle-read', $enquiry) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-[#0E4174] text-sm font-medium rounded-lg transition-colors cursor-pointer">
                    {{ $enquiry->is_read ? 'Mark as Unread' : 'Mark as Read' }}
                </button>
            </form>

            <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST"
                  onsubmit="return confirm('Delete enquiry from &quot;{{ addslashes($enquiry->name) }}&quot;?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-medium rounded-lg transition-colors cursor-pointer">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Contact & Location Details --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
            <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">
                Contact Information
            </h3>

            <dl class="space-y-4 text-sm">
                <div>
                    <dt class="text-xs font-medium text-gray-400 uppercase">Full Name</dt>
                    <dd class="text-gray-900 font-medium mt-0.5">{{ $enquiry->name }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-gray-400 uppercase">Company</dt>
                    <dd class="text-gray-900 mt-0.5">{{ $enquiry->company ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-gray-400 uppercase">Email Address</dt>
                    <dd class="mt-0.5">
                        <a href="mailto:{{ $enquiry->email }}" class="text-[#0E4174] hover:underline font-medium">
                            {{ $enquiry->email }}
                        </a>
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-gray-400 uppercase">Phone Number</dt>
                    <dd class="mt-0.5">
                        <a href="tel:{{ $enquiry->phone }}" class="text-[#0E4174] hover:underline font-medium">
                            {{ $enquiry->phone }}
                        </a>
                    </dd>
                </div>

                <div class="pt-3 border-t border-gray-100">
                    <dt class="text-xs font-medium text-gray-400 uppercase">City</dt>
                    <dd class="text-gray-900 mt-0.5">{{ $enquiry->city }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-gray-400 uppercase">State</dt>
                    <dd class="text-gray-900 mt-0.5">{{ $enquiry->state }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-gray-400 uppercase">Country</dt>
                    <dd class="text-gray-900 mt-0.5">{{ $enquiry->country }}</dd>
                </div>

                <div class="pt-3 border-t border-gray-100">
                    <dt class="text-xs font-medium text-gray-400 uppercase">Privacy Consent</dt>
                    <dd class="text-gray-700 mt-0.5">
                        {{ $enquiry->privacy_agreed ? 'Agreed to Privacy Policy' : 'Not Agreed' }}
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Right Column: Enquiry & Message Details --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6">
            <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">
                Enquiry Details
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 text-sm">
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400 uppercase">Nature of Enquiry</p>
                    <p class="text-gray-900 font-semibold mt-1">{{ $enquiry->nature_of_enquiry }}</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400 uppercase">Product Category</p>
                    <p class="text-gray-900 font-medium mt-1">{{ $enquiry->product_category ?: '—' }}</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400 uppercase">Printing Technology</p>
                    <p class="text-gray-900 font-medium mt-1">{{ $enquiry->printing_technology ?: '—' }}</p>
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Application / Requirement</p>
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-100 text-sm text-gray-900 whitespace-pre-line leading-relaxed">{{ $enquiry->application_requirement }}</div>
            </div>

            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Additional Message</p>
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-100 text-sm text-gray-800 whitespace-pre-line leading-relaxed min-h-[100px]">{{ $enquiry->message ?: 'No additional message provided.' }}</div>
            </div>
        </div>
    </div>

</x-admin.layout>
