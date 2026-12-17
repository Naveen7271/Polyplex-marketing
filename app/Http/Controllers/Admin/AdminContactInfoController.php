<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminContactInfoController
{
    /**
     * Show the contact page information editor.
     */
    public function edit(): View
    {
        $contactInfo = SiteSetting::contactInfo();

        return view('admin.contact-info.edit', compact('contactInfo'));
    }

    /**
     * Update the contact page information settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_eyebrow' => ['required', 'string', 'max:120'],
            'hero_headline' => ['required', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:1500'],
            'form_title' => ['required', 'string', 'max:120'],
            'section_title' => ['required', 'string', 'max:120'],
            'corporate_address' => ['required', 'string', 'max:500'],
            'registered_address' => ['required', 'string', 'max:500'],
            'phones' => ['required', 'string', 'max:500'],
            'email' => ['required', 'email', 'max:255'],
            'google_maps_embed_url' => ['required', 'url:http,https', 'max:1000'],
            'google_maps_url' => ['nullable', 'url:http,https', 'max:1000'],
        ]);

        $phones = SiteSetting::parsePhoneLines($validated['phones']);

        if ($phones === []) {
            return back()
                ->withInput()
                ->withErrors(['phones' => 'Please enter at least one phone number.']);
        }

        SiteSetting::setValue(SiteSetting::CONTACT_HERO_EYEBROW_KEY, trim($validated['hero_eyebrow']));
        SiteSetting::setValue(SiteSetting::CONTACT_HERO_HEADLINE_KEY, trim($validated['hero_headline']));
        SiteSetting::setValue(SiteSetting::CONTACT_HERO_DESCRIPTION_KEY, trim((string) ($validated['hero_description'] ?? '')));
        SiteSetting::setValue(SiteSetting::CONTACT_FORM_TITLE_KEY, trim($validated['form_title']));
        SiteSetting::setValue(SiteSetting::CONTACT_SECTION_TITLE_KEY, trim($validated['section_title']));
        SiteSetting::setValue(SiteSetting::CONTACT_CORPORATE_ADDRESS_KEY, trim($validated['corporate_address']));
        SiteSetting::setValue(SiteSetting::CONTACT_REGISTERED_ADDRESS_KEY, trim($validated['registered_address']));
        SiteSetting::setValue(SiteSetting::CONTACT_PHONES_KEY, json_encode($phones, JSON_THROW_ON_ERROR));
        SiteSetting::setValue(SiteSetting::CONTACT_EMAIL_KEY, trim($validated['email']));
        SiteSetting::setValue(SiteSetting::CONTACT_MAPS_EMBED_URL_KEY, trim($validated['google_maps_embed_url']));
        SiteSetting::setValue(SiteSetting::CONTACT_MAPS_URL_KEY, trim((string) ($validated['google_maps_url'] ?? '')));

        return redirect()->route('admin.contact-info.edit')
            ->with('success', 'Contact information updated successfully.');
    }
}
