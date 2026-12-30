<x-admin.layout :page-title="'News & Events'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'News & Events' => route('admin.news.index')]">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">All News &amp; Events</h2>
            <p class="text-sm text-gray-500 mt-0.5">Manage exhibitions, events, and news articles displayed on the website</p>
        </div>
        <a href="{{ route('admin.news.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Post News / Event
        </a>
    </div>

    {{-- Custom Featured News Selector --}}
    @if($publishedNews->isNotEmpty())
        <div class="bg-white rounded-xl border border-amber-200/80 shadow-sm p-5 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-[11px] font-semibold uppercase tracking-wide">Featured News</span>
                        <h3 class="text-sm font-bold text-gray-900">Select Featured News for Hero Banner</h3>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        Choose which published news item appears in the <span class="font-semibold text-gray-700">FEATURED NEWS</span> hero banner on the Blog &amp; News page.
                    </p>
                </div>

                <form action="{{ route('admin.news.featured.update') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
                    @csrf
                    @method('PUT')
                    <select name="featured_news_id" id="featured_news_id" aria-label="Select Featured News"
                            class="w-full sm:w-80 px-3.5 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                        @foreach($publishedNews as $item)
                            <option value="{{ $item->id }}" {{ ($featuredNews && $featuredNews->id === $item->id) ? 'selected' : '' }}>
                                {{ $item->title }} ({{ $item->date_label ?: 'News' }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-lg shadow-xs transition-colors cursor-pointer shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Save Featured News
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        @if($newsEvents->isEmpty())
            <div class="text-center py-16">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                <h3 class="text-gray-500 font-medium mb-2">No news or events yet</h3>
                <p class="text-gray-400 text-sm mb-4">Get started by publishing your first news or event announcement.</p>
                <a href="{{ route('admin.news.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#0E4174] text-white text-sm font-medium rounded-lg hover:bg-[#0b3360] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Post First News / Event
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">News / Event</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Date &amp; Venue</th>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Slug</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sections</th>
                            <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($newsEvents as $newsEvent)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-5 py-4 text-gray-400 text-xs">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($newsEvent->card_image || $newsEvent->image)
                                        <img src="{{ asset($newsEvent->card_image ?: $newsEvent->image) }}" alt="{{ $newsEvent->title }}" class="w-14 h-10 object-cover rounded border border-gray-200 shrink-0 bg-gray-100" />
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-semibold text-gray-900 flex items-center gap-2 flex-wrap">
                                            <span>{{ $newsEvent->title }}</span>
                                            @if($newsEvent->is_featured)
                                                <span class="inline-block px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-[10px] font-semibold uppercase tracking-wide">Featured</span>
                                            @endif
                                        </div>
                                        @if($newsEvent->excerpt)
                                            <div class="text-xs text-gray-400 mt-0.5 line-clamp-1 max-w-md">{{ $newsEvent->excerpt }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 hidden md:table-cell text-xs text-gray-600 max-w-xs">
                                <div class="font-medium text-gray-800">{{ $newsEvent->date_label }}</div>
                                @if($newsEvent->event_dates_venue)
                                    <div class="text-gray-400 line-clamp-1">{{ $newsEvent->event_dates_venue }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 hidden lg:table-cell text-xs">
                                @if($newsEvent->is_published)
                                    <a href="{{ route('news.show', $newsEvent->slug) }}" target="_blank"
                                       class="font-mono text-[#0E4174] hover:underline inline-flex items-center gap-1">
                                        /news/{{ $newsEvent->slug }}
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                @else
                                    <span class="font-mono text-gray-400">/news/{{ $newsEvent->slug }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center text-xs text-gray-500">
                                <span class="inline-block px-2 py-0.5 bg-blue-50 text-blue-700 rounded-full font-semibold">
                                    {{ count($newsEvent->sections ?? []) }} {{ Str::plural('section', count($newsEvent->sections ?? [])) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($newsEvent->is_published)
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
                                    <a href="{{ route('admin.news.edit', $newsEvent) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $newsEvent) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete &quot;{{ addslashes($newsEvent->title) }}&quot;?')">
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
