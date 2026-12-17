<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminTestimonialController
{
    /**
     * Display the testimonials management page with section headers and entries.
     */
    public function index(): View
    {
        Testimonial::ensureSeededDefaults();

        $testimonials = Testimonial::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $testimonialsMeta = SiteSetting::testimonialsMeta();

        return view('admin.testimonials.index', compact('testimonials', 'testimonialsMeta'));
    }

    /**
     * Update the homepage and testimonials page section headings.
     */
    public function updateHeaders(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'home_eyebrow' => ['required', 'string', 'max:120'],
            'home_heading' => ['required', 'string', 'max:255'],
            'page_eyebrow' => ['required', 'string', 'max:120'],
            'page_heading' => ['required', 'string', 'max:255'],
        ]);

        SiteSetting::setValue(SiteSetting::TESTIMONIALS_HOME_EYEBROW_KEY, trim($validated['home_eyebrow']));
        SiteSetting::setValue(SiteSetting::TESTIMONIALS_HOME_HEADING_KEY, trim($validated['home_heading']));
        SiteSetting::setValue(SiteSetting::TESTIMONIALS_PAGE_EYEBROW_KEY, trim($validated['page_eyebrow']));
        SiteSetting::setValue(SiteSetting::TESTIMONIALS_PAGE_HEADING_KEY, trim($validated['page_heading']));

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonials section headings updated successfully.');
    }

    /**
     * Show the form for creating a new testimonial.
     */
    public function create(): View
    {
        return view('admin.testimonials.create');
    }

    /**
     * Store a newly created testimonial in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        $testimonial = Testimonial::create($attributes);
        SiteSetting::setValue(SiteSetting::TESTIMONIALS_MANAGED_KEY, '1');

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial from "'.$testimonial->author.'" added successfully.');
    }

    /**
     * Show the form for editing the specified testimonial.
     */
    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update the specified testimonial in storage.
     */
    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request, $testimonial);

        $testimonial->update($attributes);
        SiteSetting::setValue(SiteSetting::TESTIMONIALS_MANAGED_KEY, '1');

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial from "'.$testimonial->author.'" updated successfully.');
    }

    /**
     * Remove the specified testimonial from storage.
     */
    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $author = $testimonial->author;
        $this->deleteStoredAvatar($testimonial->avatar);
        $testimonial->delete();
        SiteSetting::setValue(SiteSetting::TESTIMONIALS_MANAGED_KEY, '1');

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial from "'.$author.'" deleted successfully.');
    }

    /**
     * Validate and normalize request payload for creating or updating a testimonial.
     *
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request, ?Testimonial $testimonial = null): array
    {
        $validated = $request->validate([
            'author' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:2000'],
            'avatar' => ['nullable', 'string', 'max:500'],
            'avatar_file' => ['nullable', 'file', 'image', 'max:5120'],
            'initials' => ['nullable', 'string', 'max:10'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $author = trim($validated['author']);
        $avatar = $this->resolveAvatarPath($request, $validated['avatar'] ?? $testimonial?->avatar, $testimonial);

        return [
            'author' => $author,
            'company' => trim((string) ($validated['company'] ?? '')) ?: null,
            'quote' => trim($validated['quote']),
            'avatar' => $avatar,
            'initials' => Testimonial::deriveInitials($author, $validated['initials'] ?? null),
            'is_featured' => $request->boolean('is_featured', false),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    /**
     * Resolve avatar path, handling removal checkbox and new uploads.
     */
    private function resolveAvatarPath(Request $request, ?string $fallbackPath, ?Testimonial $testimonial = null): ?string
    {
        $avatar = trim((string) $fallbackPath) ?: null;

        if ($testimonial && $request->boolean('remove_avatar')) {
            $this->deleteStoredAvatar($testimonial->avatar);
            $avatar = null;
        }

        if ($request->hasFile('avatar_file')) {
            if ($testimonial) {
                $this->deleteStoredAvatar($testimonial->avatar);
            }
            $path = $request->file('avatar_file')->store('testimonials', 'public');
            $avatar = 'storage/'.$path;
        }

        return $avatar;
    }

    /**
     * Delete a locally stored public disk avatar if it starts with storage/.
     */
    private function deleteStoredAvatar(?string $path): void
    {
        if ($path && Str::startsWith($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }
}
