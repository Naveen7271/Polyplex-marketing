<x-admin.layout :page-title="'Contact Enquiries'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Enquiries' => route('admin.enquiries.index')]">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Contact Form Submissions</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Review and manage enquiries submitted through the website contact form
                <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-[#0E4174]">
                    {{ $totalCount }} total
                </span>
                @if($unreadCount > 0)
                    <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                        {{ $unreadCount }} unread
                    </span>
                @endif
            </p>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 mb-6">
        <form action="{{ route('admin.enquiries.index') }}" method="GET" class="flex flex-col md:flex-row md:items-center gap-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.enquiries.index', array_filter(['search' => $search])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $status === 'all' ? 'bg-[#0E4174] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    All ({{ $totalCount }})
                </a>
                <a href="{{ route('admin.enquiries.index', array_filter(['status' => 'unread', 'search' => $search])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $status === 'unread' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Unread ({{ $unreadCount }})
                </a>
                <a href="{{ route('admin.enquiries.index', array_filter(['status' => 'read', 'search' => $search])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $status === 'read' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Read ({{ max(0, $totalCount - $unreadCount) }})
                </a>
            </div>

            <div class="flex-1 flex items-center gap-2 md:justify-end">
                @if($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}" />
                @endif
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search name, email, company, city, requirement..."
                    class="w-full md:w-80 px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0E4174]/30 focus:border-[#0E4174]"
                />
                <button type="submit"
                        class="px-4 py-1.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-medium rounded-lg transition-colors cursor-pointer">
                    Search
                </button>
                @if($search !== '' || $status !== 'all')
                    <a href="{{ route('admin.enquiries.index') }}"
                       class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        @if($enquiries->isEmpty())
            <div class="text-center py-16 px-4">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <h3 class="text-gray-600 font-medium mb-1">No contact enquiries found</h3>
                <p class="text-gray-400 text-sm">
                    @if($search !== '' || $status !== 'all')
                        Try clearing your search or status filter to see all submissions.
                    @else
                        Submissions from the Contact page form will appear here automatically.
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sender</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Location</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Enquiry &amp; Requirement</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Submitted</th>
                            <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($enquiries as $enquiry)
                            <tr class="hover:bg-gray-50/70 transition-colors {{ ! $enquiry->is_read ? 'bg-blue-50/30' : '' }}">
                                <td class="px-5 py-4 align-top">
                                    <div class="font-semibold text-gray-900">
                                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="hover:text-[#0E4174] transition-colors">
                                            {{ $enquiry->name }}
                                        </a>
                                    </div>
                                    @if($enquiry->company)
                                        <div class="text-xs text-gray-600 font-medium">{{ $enquiry->company }}</div>
                                    @endif
                                    <div class="text-xs text-gray-500 mt-1">{{ $enquiry->email }}</div>
                                    <div class="text-xs text-gray-500">{{ $enquiry->phone }}</div>
                                </td>
                                <td class="px-5 py-4 align-top hidden md:table-cell text-xs text-gray-600">
                                    <div>{{ $enquiry->city }}, {{ $enquiry->state }}</div>
                                    <div class="text-gray-400">{{ $enquiry->country }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <span class="inline-block px-2 py-0.5 bg-blue-50 text-[#0E4174] rounded-full text-xs font-semibold mb-1">
                                        {{ $enquiry->nature_of_enquiry }}
                                    </span>
                                    @if($enquiry->product_category || $enquiry->printing_technology)
                                        <div class="text-xs text-gray-500 mb-1">
                                            {{ collect([$enquiry->product_category, $enquiry->printing_technology])->filter()->implode(' • ') }}
                                        </div>
                                    @endif
                                    <div class="text-xs text-gray-700 line-clamp-2 max-w-md">
                                        {{ $enquiry->application_requirement }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top text-center">
                                    @if($enquiry->is_read)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Read
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-xs font-semibold">
                                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span> New
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top hidden lg:table-cell text-xs text-gray-500 whitespace-nowrap">
                                    <div>{{ $enquiry->created_at?->format('d M Y') }}</div>
                                    <div class="text-gray-400">{{ $enquiry->created_at?->format('h:i A') }}</div>
                                </td>
                                <td class="px-5 py-4 align-top text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.enquiries.show', $enquiry) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-[#0E4174] hover:bg-blue-50 rounded-lg transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            View
                                        </a>
                                        <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST"
                                              onsubmit="return confirm('Delete enquiry from &quot;{{ addslashes($enquiry->name) }}&quot;?')">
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

            @if($enquiries->hasPages())
                <div class="px-5 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $enquiries->links() }}
                </div>
            @endif
        @endif
    </div>

</x-admin.layout>
