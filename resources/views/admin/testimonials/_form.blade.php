@php
    $isEdit = isset($testimonial) && $testimonial !== null;
    $avatarUrl = $isEdit ? \App\Models\Testimonial::resolveAvatarUrl($testimonial->avatar) : null;
@endphp

<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6 max-w-3xl">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="author" class="block text-sm font-medium text-gray-700 mb-1.5">
                Author Name <span class="text-red-500">*</span>
            </label>
            <input type="text" id="author" name="author"
                   value="{{ old('author', $testimonial?->author) }}"
                   required maxlength="255"
                   placeholder="e.g. Partha Sarathi Mondal"
                   class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('author') ? 'border-red-400' : 'border-gray-300' }}" />
            @error('author') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="company" class="block text-sm font-medium text-gray-700 mb-1.5">
                Company / City
            </label>
            <input type="text" id="company" name="company"
                   value="{{ old('company', $testimonial?->company) }}"
                   maxlength="255"
                   placeholder="e.g. Sri Jagannath Digital World, Bhubaneshwar"
                   class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('company') ? 'border-red-400' : 'border-gray-300' }}" />
            @error('company') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="quote" class="block text-sm font-medium text-gray-700 mb-1.5">
            Testimonial Quote <span class="text-red-500">*</span>
        </label>
        <textarea id="quote" name="quote" rows="4" required maxlength="2000"
                  placeholder="Enter the customer's testimonial quote…"
                  class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition resize-y {{ $errors->has('quote') ? 'border-red-400' : 'border-gray-300' }}">{{ old('quote', $testimonial?->quote) }}</textarea>
        @error('quote') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="initials" class="block text-sm font-medium text-gray-700 mb-1.5">
                Fallback Initials <span class="text-gray-400 font-normal">(optional)</span>
            </label>
            <input type="text" id="initials" name="initials"
                   value="{{ old('initials', $testimonial?->initials) }}"
                   maxlength="10"
                   placeholder="Auto-generated if blank (e.g. PM)"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
            <p class="text-[11px] text-gray-500 mt-1">Shown in a circle badge when no avatar image is set.</p>
        </div>

        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">
                Sort Order <span class="text-gray-400 font-normal">(lower appears first)</span>
            </label>
            <input type="number" id="sort_order" name="sort_order" min="0"
                   value="{{ old('sort_order', $testimonial?->sort_order ?? 0) }}"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
        </div>
    </div>

    {{-- Avatar Upload --}}
    <div class="bg-gray-50/70 p-4 rounded-xl border border-gray-200 space-y-3">
        <label class="block text-sm font-medium text-gray-700">Customer Photo / Avatar <span class="text-gray-400 font-normal">(optional)</span></label>

        @if($isEdit && !empty($testimonial->avatar))
            <div class="flex flex-wrap items-center justify-between gap-3 p-3 bg-white rounded-lg border border-gray-200">
                <div class="flex items-center gap-3 min-w-0">
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $testimonial->author }}" class="w-12 h-12 rounded-full object-cover border border-gray-200 shrink-0" />
                    @endif
                    <div class="min-w-0">
                        <span class="inline-block px-2 py-0.5 bg-blue-50 text-[#0E4174] font-semibold rounded text-[11px]">Current Avatar</span>
                        <p class="font-mono text-gray-500 text-[11px] truncate mt-0.5">{{ $testimonial->avatar }}</p>
                    </div>
                </div>
                <label class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-lg border border-red-200 cursor-pointer">
                    <input type="checkbox" name="remove_avatar" value="1" class="rounded text-red-600 focus:ring-red-500">
                    <span>Remove Avatar</span>
                </label>
            </div>
        @endif

        <div>
            <input type="file" id="avatar_file" name="avatar_file" accept="image/*"
                   class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0E4174] file:text-white hover:file:bg-[#0b3360] cursor-pointer border border-gray-300 rounded-lg p-1.5 bg-white" />
            <p class="text-[11px] text-gray-500 mt-1">Supports JPG, PNG, WEBP up to 5MB.</p>
            @error('avatar_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="avatar" class="block text-xs text-gray-500 mb-1">Or existing image path (optional):</label>
            <input type="text" id="avatar" name="avatar" value="{{ old('avatar', $testimonial?->avatar) }}"
                   placeholder="images/avatar-chetan.png"
                   class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-xs font-mono focus:outline-none focus:ring-1 focus:ring-[#0E4174] transition" />
        </div>
    </div>

    {{-- Visibility & Placement Toggles --}}
    <div class="flex flex-wrap items-center gap-6 pt-1">
        <label class="inline-flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1"
                   {{ old('is_active', $testimonial?->is_active ?? true) ? 'checked' : '' }}
                   class="sr-only peer">
            <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#0E4174] rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0E4174]"></div>
            <span class="text-sm font-medium text-gray-700">Active (visible on website)</span>
        </label>

        <label class="inline-flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" id="is_featured" name="is_featured" value="1"
                   {{ old('is_featured', $testimonial?->is_featured ?? false) ? 'checked' : '' }}
                   class="sr-only peer">
            <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-amber-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600"></div>
            <span class="text-sm font-medium text-gray-700">Feature on Home Page Section</span>
        </label>
    </div>

    <div class="pt-4 border-t border-gray-200 flex flex-wrap items-center gap-3">
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ $isEdit ? 'Save Changes' : 'Add Testimonial' }}
        </button>
        <a href="{{ route('admin.testimonials.index') }}"
           class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
            Cancel
        </a>
    </div>
</div>
