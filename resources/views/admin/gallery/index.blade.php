<x-admin.layout :page-title="'Video Gallery'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Video Gallery' => route('admin.gallery.index')]">

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Our Gallery — YouTube Videos</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Add YouTube video links and names displayed under the Gallery tab on the Blog &amp; News page.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('blog', ['tab' => 'gallery']) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    View Gallery
                </a>
                <a href="{{ route('admin.gallery.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Add YouTube Video
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            @if($videos->isEmpty())
                <div class="text-center py-16">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <h3 class="text-gray-500 font-medium mb-2">No gallery videos added yet</h3>
                    <p class="text-gray-400 text-sm mb-4">Add your first YouTube video link and title to display in the Gallery tab.</p>
                    <a href="{{ route('admin.gallery.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-[#0E4174] text-white text-sm font-medium rounded-lg hover:bg-[#0b3360] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Add First Video
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Video Name</th>
                                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">YouTube Link</th>
                                <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($videos as $video)
                                <tr class="hover:bg-gray-50/60 transition-colors">
                                    <td class="px-5 py-4 text-xs font-mono text-gray-500">{{ $video->sort_order }}</td>
                                    <td class="px-5 py-4 font-semibold text-gray-900">{{ $video->title }}</td>
                                    <td class="px-5 py-4 text-xs">
                                        <a href="{{ $video->youtube_url }}" target="_blank" rel="noopener noreferrer"
                                           class="font-mono text-[#0E4174] hover:underline inline-flex items-center gap-1 max-w-md truncate">
                                            {{ $video->youtube_url }}
                                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        </a>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if($video->is_active)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-gray-100 text-gray-500 rounded-full text-xs font-medium">
                                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Hidden
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.gallery.edit', $video) }}"
                                               class="px-3 py-1.5 text-xs font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.gallery.destroy', $video) }}" method="POST"
                                                  onsubmit="return confirm('Delete video &quot;{{ addslashes($video->title) }}&quot;?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors cursor-pointer">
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
    </div>

</x-admin.layout>
