<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAnnouncementController
{
    /**
     * Show the announcement bar settings form.
     */
    public function edit(): View
    {
        $announcement = SiteSetting::announcement();

        return view('admin.announcement.edit', compact('announcement'));
    }

    /**
     * Update the announcement bar settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $isEnabled = $request->boolean('is_enabled');

        $validated = $request->validate([
            'is_enabled' => ['nullable', 'boolean'],
            'text' => $isEnabled ? ['required', 'string', 'max:300'] : ['nullable', 'string', 'max:300'],
        ], [
            'text.required' => 'Please enter announcement text before enabling the announcement bar.',
        ]);

        SiteSetting::setValue(SiteSetting::ANNOUNCEMENT_ENABLED_KEY, $isEnabled ? '1' : '0');
        SiteSetting::setValue(SiteSetting::ANNOUNCEMENT_TEXT_KEY, trim((string) ($validated['text'] ?? '')));

        $statusMessage = $isEnabled
            ? 'Announcement bar enabled and updated successfully.'
            : 'Announcement bar turned off and settings saved.';

        return redirect()->route('admin.announcement.edit')->with('success', $statusMessage);
    }
}
