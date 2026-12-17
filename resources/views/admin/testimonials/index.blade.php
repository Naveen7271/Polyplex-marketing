<x-admin.layout :page-title="'Testimonials'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Testimonials' => route('admin.testimonials.index')]">

    <div class="space-y-6">

        {{-- Header & Add Button --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Customer Testimonials</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Manage customer quotes featured on the home page and listed on the Testimonials page.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('testimonials') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    View Page
                </a>
                <a href="{{ route('admin.testimonials.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Testimonial
                </a>
            </div>
        </div>

        {{-- Section Headings Form --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="pb-4 border-b border-gray-100 mb-5">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Section Headings</h3>
                <p class="text-xs text-gray-500 mt-0.5">
                    Customize the eyebrow and heading text shown on the Home page Testimonials section and the Testimonials page hero banner.
                </p>
            </div>

            <form action="{{ route('admin.testimonials.headers.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="home_eyebrow" class="block text-xs font-medium text-gray-700 mb-1">
                            Home Section Eyebrow <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="home_eyebrow" name="home_eyebrow"
                               value="{{ old('home_eyebrow', $testimonialsMeta['home_eyebrow'] ?? 'TESTIMONIALS') }}"
                               required maxlength="120"
                               class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        @error('home_eyebrow') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="home_heading" class="block text-xs font-medium text-gray-700 mb-1">
                            Home Section Heading <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="home_heading" name="home_heading"
                               value="{{ old('home_heading', $testimonialsMeta['home_heading'] ?? '') }}"
                               required maxlength="255"
                               class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        @error('home_heading') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="page_eyebrow" class="block text-xs font-medium text-gray-700 mb-1">
                            Testimonials Page Eyebrow <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="page_eyebrow" name="page_eyebrow"
                               value="{{ old('page_eyebrow', $testimonialsMeta['page_eyebrow'] ?? 'TESTIMONIALS') }}"
                               required maxlength="120"
                               class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        @error('page_eyebrow') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="page_heading" class="block text-xs font-medium text-gray-700 mb-1">
                            Testimonials Page Heading <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="page_heading" name="page_heading"
                               value="{{ old('page_heading', $testimonialsMeta['page_heading'] ?? '') }}"
                               required maxlength="255"
                               class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174]" />
                        @error('page_heading') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-[#0E4174] hover:bg-[#0b3360] text-white text-xs font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
                        Save Section Headings
                    </button>
                </div>
            </form>
        </div>

        {{-- Testimonials List --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            @if($testimonials->isEmpty())
                <div class="text-center py-16">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    <h3 class="text-gray-500 font-medium mb-2">No testimonials yet</h3>
                    <p class="text-gray-400 text-sm mb-4">Add your first customer testimonial to display on the website.</p>
                    <a href="{{ route('admin.testimonials.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-[#0E4174] text-white text-sm font-medium rounded-lg hover:bg-[#0b3360] transition-colors">
                        Add First Testimonial
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Author</th>
                                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Quote</th>
                                <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Placement</th>
                                <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($testimonials as $testimonial)
                                @php
                                    $avatarUrl = \App\Models\Testimonial::resolveAvatarUrl($testimonial->avatar);
                                    $initials = \App\Models\Testimonial::deriveInitials($testimonial->author, $testimonial->initials);
                                @endphp
                                <tr class="hover:bg-gray-50/60 transition-colors">
                                    <td class="px-5 py-4 text-xs font-mono text-gray-500">
                                        {{ $testimonial->sort_order }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($avatarUrl)
                                                <img src="{{ $avatarUrl }}" alt="{{ $testimonial->author }}"
                                                     class="w-10 h-10 rounded-full object-cover border border-gray-200 shrink-0" />
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-[#0E4174] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                                    {{ $initials }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-semibold text-gray-900">{{ $testimonial->author }}</div>
                                                @if($testimonial->company)
                                                    <div class="text-xs text-gray-500">{{ $testimonial->company }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-gray-600 max-w-md">
                                        <p class="line-clamp-2 leading-relaxed">“{{ $testimonial->quote }}”</p>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if($testimonial->is_featured)
                                            <span class="inline-block px-2.5 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-[11px] font-semibold">
                                                Home + Page
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-0.5 bg-gray-100 text-gray-600 rounded-full text-[11px] font-medium">
                                                Page Only
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if($testimonial->is_active)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Hidden
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                                               class="px-3 py-1.5 text-xs font-semibold text-[#0E4174] bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST"
                                                  onsubmit="return confirm('Delete testimonial from {{ addslashes($testimonial->author) }}?');">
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
