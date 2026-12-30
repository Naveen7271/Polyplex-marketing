@php
    $isEdit = isset($careerJob) && $careerJob !== null;
    $responsibilitiesValue = old('responsibilities_text', $isEdit ? implode("\n", $careerJob->responsibilities ?? []) : '');
    $qualificationsValue = old('qualifications_text', $isEdit ? implode("\n", $careerJob->qualifications ?? []) : '');
    $benefitsValue = old('benefits_text', $isEdit ? implode("\n", $careerJob->benefits ?? []) : '');
@endphp

<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="sm:col-span-2 min-w-0">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Job Title <span class="text-red-500">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $careerJob?->title) }}" required placeholder="e.g. Account Manager"
                   class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}" />
            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="min-w-0">
            <label for="slug" class="block text-sm font-medium text-gray-700 mb-1.5">Slug <span class="text-gray-400 font-normal">(auto-generated if blank)</span></label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $careerJob?->slug) }}" placeholder="e.g. account-manager"
                   class="w-full px-4 py-2.5 border rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('slug') ? 'border-red-400' : 'border-gray-300' }}" />
            @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="min-w-0">
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">Sort Order <span class="text-gray-400 font-normal">(lower appears first)</span></label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $careerJob?->sort_order ?? 0) }}" min="0"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition" />
        </div>

        <div class="sm:col-span-2 pt-1">
            <label class="inline-flex items-center gap-3 cursor-pointer">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $careerJob?->is_published ?? true) ? 'checked' : '' }}
                       class="sr-only peer">
                <div class="relative w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#0E4174] rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0E4174]"></div>
                <span class="text-sm font-medium text-gray-700">Published (visible on Careers page)</span>
            </label>
        </div>
    </div>

    <div class="pt-4 border-t border-gray-200">
        <label for="summary" class="block text-sm font-medium text-gray-700 mb-1.5">Job Summary</label>
        <textarea id="summary" name="summary" rows="3" placeholder="Brief overview of the role and key objectives…"
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y">{{ old('summary', $careerJob?->summary) }}</textarea>
    </div>

    <div class="pt-4 border-t border-gray-200">
        <label for="responsibilities_text" class="block text-sm font-medium text-gray-700 mb-1">Key Responsibilities <span class="text-gray-400 font-normal">(one bullet point per line)</span></label>
        <textarea id="responsibilities_text" name="responsibilities_text" rows="6" placeholder="Build and maintain strong client relationships with clear, consistent communication.&#10;Manage project timelines, budgets, and deliverables to ensure timely execution."
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y">{{ $responsibilitiesValue }}</textarea>
    </div>

    <div class="pt-4 border-t border-gray-200">
        <label for="qualifications_text" class="block text-sm font-medium text-gray-700 mb-1">Qualifications <span class="text-gray-400 font-normal">(one bullet point per line)</span></label>
        <textarea id="qualifications_text" name="qualifications_text" rows="5" placeholder="2–4 years of experience in client servicing/account management&#10;Strong project management and organizational skills"
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y">{{ $qualificationsValue }}</textarea>
    </div>

    <div class="pt-4 border-t border-gray-200">
        <label for="benefits_text" class="block text-sm font-medium text-gray-700 mb-1">What We Offer / Additional Qualifications <span class="text-gray-400 font-normal">(one bullet point per line)</span></label>
        <textarea id="benefits_text" name="benefits_text" rows="4" placeholder="A dynamic and creative workplace that values collaboration and innovation.&#10;Opportunities for professional growth and career development."
                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] transition resize-y">{{ $benefitsValue }}</textarea>
    </div>

    <div class="pt-5 border-t border-gray-200 flex flex-wrap items-center gap-3">
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ $isEdit ? 'Save Job Changes' : 'Publish Job Posting' }}
        </button>
        <a href="{{ route('admin.careers.index') }}"
           class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
            Cancel
        </a>
    </div>

</div>
