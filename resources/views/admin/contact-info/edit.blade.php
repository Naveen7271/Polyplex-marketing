<x-admin.layout :page-title="'Contact Information'" :breadcrumbs="['Dashboard' => route('admin.dashboard'), 'Contact Information' => route('admin.contact-info.edit')]">

    @php
        $phonesText = old('phones', implode("\n", $contactInfo['phones'] ?? []));
    @endphp

    <div class="max-w-4xl space-y-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-gray-100">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Contact Page Details</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Edit the office addresses, phone numbers, email address, and Google Map displayed on the public Contact Us page.
                    </p>
                </div>
                <a href="{{ route('contact') }}#contact-details-section" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 text-[#0E4174] hover:bg-blue-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    View Contact Page
                </a>
            </div>

            <form action="{{ route('admin.contact-info.update') }}" method="POST" class="mt-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-5 pb-6 border-b border-gray-100">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-800">Hero Banner &amp; Support Form Header</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Configure the top banner copy and enquiry form heading shown on the Contact Us page.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="hero_eyebrow" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Hero Eyebrow <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="hero_eyebrow" name="hero_eyebrow"
                                   value="{{ old('hero_eyebrow', $contactInfo['hero_eyebrow'] ?? 'POLYPLEX DIGIPRINT SUPPORT') }}"
                                   required maxlength="120"
                                   class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('hero_eyebrow') ? 'border-red-400' : 'border-gray-300' }}" />
                            @error('hero_eyebrow')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="form_title" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Support Form Heading <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="form_title" name="form_title"
                                   value="{{ old('form_title', $contactInfo['form_title'] ?? 'How Can We Help ?') }}"
                                   required maxlength="120"
                                   class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('form_title') ? 'border-red-400' : 'border-gray-300' }}" />
                            @error('form_title')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="hero_headline" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Hero Headline <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="hero_headline" name="hero_headline"
                               value="{{ old('hero_headline', $contactInfo['hero_headline'] ?? '') }}"
                               required maxlength="255"
                               class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('hero_headline') ? 'border-red-400' : 'border-gray-300' }}" />
                        @error('hero_headline')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hero_description" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Hero Description <span class="text-gray-400 font-normal">(optional)</span>
                        </label>
                        <textarea id="hero_description" name="hero_description" rows="3" maxlength="1500"
                                  class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition resize-y {{ $errors->has('hero_description') ? 'border-red-400' : 'border-gray-300' }}">{{ old('hero_description', $contactInfo['hero_description'] ?? '') }}</textarea>
                        @error('hero_description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-800">Offices &amp; Contact Details</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Configure the office addresses, phone numbers, and email cards.</p>
                </div>

                <div>
                    <label for="section_title" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Offices Section Heading <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="section_title" name="section_title"
                           value="{{ old('section_title', $contactInfo['section_title'] ?? 'Our Offices') }}"
                           required maxlength="120"
                           class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('section_title') ? 'border-red-400' : 'border-gray-300' }}" />
                    @error('section_title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="corporate_address" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Corporate Office Address <span class="text-red-500">*</span>
                        </label>
                        <textarea id="corporate_address" name="corporate_address" rows="4" required maxlength="500"
                                  class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition resize-y {{ $errors->has('corporate_address') ? 'border-red-400' : 'border-gray-300' }}">{{ old('corporate_address', $contactInfo['corporate_address'] ?? '') }}</textarea>
                        @error('corporate_address')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Line breaks are preserved on the website.</p>
                    </div>

                    <div>
                        <label for="registered_address" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Registered Address <span class="text-red-500">*</span>
                        </label>
                        <textarea id="registered_address" name="registered_address" rows="4" required maxlength="500"
                                  class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition resize-y {{ $errors->has('registered_address') ? 'border-red-400' : 'border-gray-300' }}">{{ old('registered_address', $contactInfo['registered_address'] ?? '') }}</textarea>
                        @error('registered_address')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Line breaks are preserved on the website.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phones" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Phone Numbers <span class="text-red-500">*</span>
                        </label>
                        <textarea id="phones" name="phones" rows="3" required maxlength="500"
                                  placeholder="+91-8879792658&#10;+91-8879792659"
                                  class="w-full px-4 py-2.5 border rounded-lg text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition resize-y {{ $errors->has('phones') ? 'border-red-400' : 'border-gray-300' }}">{{ $phonesText }}</textarea>
                        @error('phones')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Enter one phone number per line. Each renders as a clickable call link.</p>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $contactInfo['email'] ?? '') }}"
                               required maxlength="255"
                               placeholder="corp@technovaprintrite.com"
                               class="w-full px-4 py-2.5 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }}" />
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Displayed in the Email card with a clickable mailto link.</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 space-y-5">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-800">Corporate Office Map</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Configure the embedded Google Map and external Google Maps link.</p>
                    </div>

                    <div>
                        <label for="google_maps_embed_url" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Google Maps Embed URL <span class="text-red-500">*</span>
                        </label>
                        <input type="url" id="google_maps_embed_url" name="google_maps_embed_url"
                               value="{{ old('google_maps_embed_url', $contactInfo['google_maps_embed_url'] ?? '') }}"
                               required maxlength="1000"
                               class="w-full px-4 py-2.5 border rounded-lg text-xs font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('google_maps_embed_url') ? 'border-red-400' : 'border-gray-300' }}" />
                        @error('google_maps_embed_url')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Use the embed <code class="font-mono">src</code> URL from Google Maps &rarr; Share &rarr; Embed a map.</p>
                    </div>

                    <div>
                        <label for="google_maps_url" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Google Maps Share Link <span class="text-gray-400 font-normal">(optional)</span>
                        </label>
                        <input type="url" id="google_maps_url" name="google_maps_url"
                               value="{{ old('google_maps_url', $contactInfo['google_maps_url'] ?? '') }}"
                               maxlength="1000"
                               class="w-full px-4 py-2.5 border rounded-lg text-xs font-mono focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:border-transparent transition {{ $errors->has('google_maps_url') ? 'border-red-400' : 'border-gray-300' }}" />
                        @error('google_maps_url')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0E4174] hover:bg-[#0b3360] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Save Contact Information
                    </button>
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-5 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
                        Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin.layout>
