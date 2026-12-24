@php
    $isEdit = isset($galleryVideo) && $galleryVideo !== null;
@endphp

<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="sm:col-span-2 min-w-0">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">
                Video Name / Title <span class="text-red-500">*</span>
            </label>
            <input type="text" id="title" name="title" value="{{ old('title', $galleryVideo?->title) }}" required
                   placeholder="e.g. Polyplex DigiPrint Testimonials"
                   class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}" />
            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2 min-w-0">
            <label for="youtube_url" class="block text-sm font-medium text-gray-700 mb-1.5">
                YouTube Video Link <span class="text-red-500">*</span>
            </label>
            <input type="url" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $galleryVideo?->youtube_url) }}" required
                   placeholder="e.g. https://www.youtube.com/watch?v=dQw4w9WgXcQ or https://youtu.be/dQw4w9WgXcQ"
                   class="w-full px-4 py-2.5 border rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('youtube_url') ? 'border-red-400' : 'border-gray-300' }}" />
            <p class="mt-1 text-[11px] text-gray-500">Clicking the play icon on the Gallery card will redirect visitors to this YouTube URL.</p>
            @error('youtube_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="min-w-0">
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">
                Sort Order <span class="text-gray-400 font-normal">(lower appears first)</span>
            </label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $galleryVideo?->sort_order ?? 0) }}" min="0"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            @error('sort_order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-end pb-2">
            <label class="inline-flex items-center gap-3 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                       {{ old('is_active', $galleryVideo?->is_active ?? true) ? 'checked' : '' }}
                       class="sr-only peer">
                <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#0E4174] rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0E4174]"></div>
                <span class="text-sm font-medium text-gray-700">Active (visible in Gallery)</span>
            </label>
        </div>
    </div>

    <div class="pt-5 border-t border-gray-200 flex flex-wrap items-center gap-3">
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ $isEdit ? 'Save Video Changes' : 'Add Gallery Video' }}
        </button>
        <a href="{{ route('admin.gallery.index') }}"
           class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
            Cancel
        </a>
    </div>
</div>
