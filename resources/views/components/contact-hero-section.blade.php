{{--
Contact Page Hero & Support Enquiry Section
1. Top Dark Atmospheric Banner: Polyplex crimson-to-blue radial gradient, eyebrow, headline, and narrative.
2. "How Can We Help ?" Form Section on #F3F3F3 background with multi-row underline inputs, selects, consent checkbox, and Submit button.
--}}
@props([
    'eyebrow' => null,
    'headline' => null,
    'description' => null,
    'formTitle' => null,
    'action' => null,
])

@php
    $contactInfo = \App\Models\SiteSetting::contactInfo();
    $resolvedEyebrow = $eyebrow ?? $contactInfo['hero_eyebrow'];
    $resolvedHeadline = $headline ?? $contactInfo['hero_headline'];
    $resolvedDescription = $description ?? $contactInfo['hero_description'];
    $resolvedFormTitle = $formTitle ?? $contactInfo['form_title'];
@endphp

<section id="contact-hero" class="relative w-full select-none" aria-label="{{ $resolvedHeadline }}">

    {{-- 1. Top Dark Atmospheric Hero Banner --}}
    <div class="relative w-full py-12 sm:py-16 md:py-20 overflow-hidden"
        style="background:
            radial-gradient(ellipse 55% 100% at 0% 90%, rgba(139, 0, 0, 0.75) 0%, rgba(100, 0, 0, 0.45) 40%, rgba(3, 7, 18, 0) 75%),
            radial-gradient(ellipse 55% 100% at 100% 10%, rgba(14, 65, 116, 0.85) 0%, rgba(10, 48, 86, 0.5) 40%, rgba(3, 7, 18, 0) 75%),
            #030712;">

        {{-- Left Crimson Ambient Blur --}}
        <div class="absolute -left-24 bottom-0 w-[480px] h-[480px] bg-red-700/25 rounded-full blur-[110px] pointer-events-none"
            aria-hidden="true"></div>

        {{-- Right Navy Ambient Blur --}}
        <div class="absolute -right-24 top-0 w-[520px] h-[520px] bg-[#0E4174]/35 rounded-full blur-[110px] pointer-events-none"
            aria-hidden="true"></div>

        {{-- Subtle Vignette / Edge Shading --}}
        <div class="absolute inset-0 bg-gradient-to-b from-black/25 via-transparent to-black/35 pointer-events-none"
            aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="block text-slate-300 text-xs sm:text-[13px] font-medium tracking-[0.2em] uppercase font-sans">
                {{ $resolvedEyebrow }}
            </span>

            <h1 class="mt-3 sm:mt-4 font-heading text-white font-bold text-2xl sm:text-3xl lg:text-[36px] tracking-tight leading-[1.2] max-w-4xl">
                {{ $resolvedHeadline }}
            </h1>

            @if (!empty($resolvedDescription))
                <p class="mt-4 sm:mt-5 text-slate-200/90 font-sans text-[13.5px] sm:text-[15px] leading-[1.65] max-w-4xl font-light">
                    {{ $resolvedDescription }}
                </p>
            @endif
        </div>
    </div>

    {{-- 2. "How Can We Help ?" Support Form Section --}}
    <div id="contact-form-section" class="w-full bg-[#F3F3F3] py-12 sm:py-16 lg:py-[60px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <h2 class="font-heading font-[600] text-[22px] sm:text-[26px] text-slate-900 tracking-tight mb-8 sm:mb-10">
                {{ $resolvedFormTitle }}
            </h2>

            {{-- Flash Success Message --}}
            @if (session('success'))
                <div class="mb-7 p-4 rounded-[6px] bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm flex items-center space-x-2.5 shadow-2xs" role="alert">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Validation Errors Summary --}}
            @if ($errors->any())
                <div class="mb-7 p-4 rounded-[6px] bg-red-50 border border-red-300 text-red-900 text-xs sm:text-sm shadow-2xs" role="alert">
                    <p class="font-semibold mb-1">Please fix the following errors:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $action ?? (Route::has('contact.submit') ? route('contact.submit') : '#') }}"
                method="POST"
                class="space-y-7 sm:space-y-8"
                id="contact-support-form">
                @csrf

                {{-- Anti-bot honeypot field (hidden from real users) --}}
                <div class="hidden" aria-hidden="true">
                    <label for="contact-website">Website</label>
                    <input type="text" name="website" id="contact-website" value="" tabindex="-1" autocomplete="off" />
                </div>

                {{-- Row 1: Full Name*, Company, Email Address*, Phone Number* --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 lg:gap-x-8 gap-y-6">
                    <div>
                        <label for="contact-name" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            Full Name*
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="contact-name"
                            value="{{ old('name') }}"
                            placeholder="Your Name"
                            minlength="2"
                            maxlength="120"
                            pattern="^[A-Za-zÀ-ÖØ-öø-ÿ][A-Za-zÀ-ÖØ-öø-ÿ\s.'\-]{1,119}$"
                            title="Please enter your full name using letters only (2–120 characters)."
                            required
                            class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                        />
                        @error('name')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-company" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            Company
                        </label>
                        <input
                            type="text"
                            name="company"
                            id="contact-company"
                            value="{{ old('company') }}"
                            placeholder="Company"
                            minlength="2"
                            maxlength="150"
                            class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                        />
                        @error('company')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-email" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            Email Address*
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="contact-email"
                            value="{{ old('email') }}"
                            placeholder="Email Address"
                            maxlength="255"
                            required
                            class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                        />
                        @error('email')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-phone" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            Phone Number*
                        </label>
                        <input
                            type="tel"
                            name="phone"
                            id="contact-phone"
                            value="{{ old('phone') }}"
                            placeholder="Phone Number"
                            minlength="7"
                            maxlength="25"
                            pattern="^\+?[\d\s\-()]{7,25}$"
                            title="Please enter a valid phone number (7–15 digits)."
                            required
                            class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                        />
                        @error('phone')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Row 2: City*, State*, Country*, Nature of Enquiry* --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 lg:gap-x-8 gap-y-6">
                    <div>
                        <label for="contact-city" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            City*
                        </label>
                        <input
                            type="text"
                            name="city"
                            id="contact-city"
                            value="{{ old('city') }}"
                            placeholder="City Name"
                            minlength="2"
                            maxlength="120"
                            title="Please enter a valid city name."
                            required
                            class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                        />
                        @error('city')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-state" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            State*
                        </label>
                        <input
                            type="text"
                            name="state"
                            id="contact-state"
                            value="{{ old('state') }}"
                            placeholder="State Name"
                            minlength="2"
                            maxlength="120"
                            title="Please enter a valid state name."
                            required
                            class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                        />
                        @error('state')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-country" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            Country*
                        </label>
                        <div class="relative">
                            <select
                                name="country"
                                id="contact-country"
                                required
                                class="w-full appearance-none bg-transparent border-0 border-b border-slate-300 {{ old('country') ? 'text-slate-900' : 'text-slate-400' }} text-[13.5px] pb-2 pt-1 pl-0 pr-7 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors cursor-pointer"
                            >
                                <option value="" disabled {{ old('country') ? '' : 'selected' }}>Your Country</option>
                                @foreach (\App\Http\Requests\StoreContactEnquiryRequest::ALLOWED_COUNTRIES as $country)
                                    <option value="{{ $country }}" class="text-slate-900" {{ old('country') === $country ? 'selected' : '' }}>{{ $country }}</option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 text-slate-500 pointer-events-none absolute right-1 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                        @error('country')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-nature" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            Nature of Enquiry*
                        </label>
                        <div class="relative">
                            <select
                                name="nature_of_enquiry"
                                id="contact-nature"
                                required
                                class="w-full appearance-none bg-transparent border-0 border-b border-slate-300 {{ old('nature_of_enquiry') ? 'text-slate-900' : 'text-slate-400' }} text-[13.5px] pb-2 pt-1 pl-0 pr-7 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors cursor-pointer"
                            >
                                <option value="" disabled {{ old('nature_of_enquiry') ? '' : 'selected' }}>Select</option>
                                @foreach (\App\Http\Requests\StoreContactEnquiryRequest::ALLOWED_ENQUIRY_NATURES as $nature)
                                    <option value="{{ $nature }}" class="text-slate-900" {{ old('nature_of_enquiry') === $nature ? 'selected' : '' }}>{{ $nature }}</option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 text-slate-500 pointer-events-none absolute right-1 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>
                        @error('nature_of_enquiry')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Row 3: Product Category, Printing Technology --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 lg:gap-x-8 gap-y-6">
                    <div>
                        <label for="contact-product-category" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            Product Category
                        </label>
                        <input
                            type="text"
                            name="product_category"
                            id="contact-product-category"
                            value="{{ old('product_category') }}"
                            placeholder="Type your message here"
                            minlength="2"
                            maxlength="255"
                            class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                        />
                        @error('product_category')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-printing-technology" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                            Printing Technology
                        </label>
                        <input
                            type="text"
                            name="printing_technology"
                            id="contact-printing-technology"
                            value="{{ old('printing_technology') }}"
                            placeholder="Type your message here"
                            minlength="2"
                            maxlength="255"
                            class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                        />
                        @error('printing_technology')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Row 4: Application / Requirement* --}}
                <div>
                    <label for="contact-application-requirement" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                        Application / Requirement*
                    </label>
                    <input
                        type="text"
                        name="application_requirement"
                        id="contact-application-requirement"
                        value="{{ old('application_requirement') }}"
                        placeholder="Type your message here"
                        minlength="3"
                        maxlength="500"
                        required
                        class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 transition-colors"
                    />
                    @error('application_requirement')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row 5: Additional Message Guidance --}}
                <div>
                    <label for="contact-message" class="block text-slate-900 text-[13px] font-medium font-sans mb-2">
                        Need help selecting a product? Include the printer model, print technology, required size or format, and intended application to help us guide you.
                    </label>
                    <textarea
                        name="message"
                        id="contact-message"
                        rows="1"
                        placeholder="Type your message here"
                        minlength="5"
                        maxlength="5000"
                        class="w-full bg-transparent border-0 border-b border-slate-300 text-slate-900 placeholder-slate-400 text-[13.5px] pb-2 pt-1 px-0 focus:outline-none focus:border-[#0E4174] focus:ring-0 resize-none transition-colors"
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row 6: Privacy Policy Consent Checkbox --}}
                <div>
                    <label for="contact-privacy" class="inline-flex items-start sm:items-center gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            name="privacy_agreed"
                            id="contact-privacy"
                            value="1"
                            {{ old('privacy_agreed') ? 'checked' : '' }}
                            required
                            class="mt-0.5 sm:mt-0 w-5 h-5 rounded-[4px] border border-slate-500 text-[#0E4174] focus:ring-[#0E4174] bg-white cursor-pointer shrink-0"
                        />
                        <span class="font-sans text-[12.5px] sm:text-[13px] font-medium text-slate-800 leading-relaxed">
                            I agree to the processing of my enquiry details for the purpose of responding to my request, in accordance with the
                            <a href="{{ route('privacy-transparency') }}" class="font-semibold text-slate-900 hover:text-[#0E4174] underline-offset-2 hover:underline">Privacy Policy</a>.
                        </span>
                    </label>
                    @error('privacy_agreed')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row 7: Submit Button --}}
                <div class="pt-1">
                    <button
                        type="submit"
                        id="contact-submit-btn"
                        class="inline-flex items-center justify-center bg-[#0E4174] hover:bg-[#092f55] active:bg-[#072442] text-white font-medium text-[13px] sm:text-sm px-14 sm:px-16 py-2.5 transition-all duration-200 shadow-xs cursor-pointer rounded-[4px] focus:outline-none focus:ring-2 focus:ring-[#0E4174] focus:ring-offset-2">
                        Submit
                    </button>
                </div>

            </form>

        </div>
    </div>
</section>
