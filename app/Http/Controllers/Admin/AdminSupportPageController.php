<?php

namespace App\Http\Controllers\Admin;

use App\Models\SupportPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminSupportPageController
{
    /**
     * Display a listing of all business support pages.
     */
    public function index(): View
    {
        $supportPages = SupportPage::query()
            ->orderByDesc('id')
            ->get();

        return view('admin.support-pages.index', compact('supportPages'));
    }

    /**
     * Show the form for creating a new business support page.
     */
    public function create(): View
    {
        return view('admin.support-pages.create');
    }

    /**
     * Store a newly created business support page in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        $supportPage = SupportPage::create($attributes);

        return redirect()
            ->route('admin.support-pages.edit', $supportPage)
            ->with('success', 'Support page "'.$supportPage->title.'" created successfully!')
            ->with('created_page_url', $supportPage->publicUrl());
    }

    /**
     * Show the form for editing the specified business support page.
     */
    public function edit(SupportPage $supportPage): View
    {
        return view('admin.support-pages.edit', compact('supportPage'));
    }

    /**
     * Update the specified business support page in storage.
     */
    public function update(Request $request, SupportPage $supportPage): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request, $supportPage);

        $supportPage->update($attributes);

        return redirect()
            ->route('admin.support-pages.edit', $supportPage)
            ->with('success', 'Support page "'.$supportPage->title.'" updated successfully!');
    }

    /**
     * Remove the specified business support page from storage.
     */
    public function destroy(SupportPage $supportPage): RedirectResponse
    {
        $title = $supportPage->title;
        $supportPage->delete();

        return redirect()
            ->route('admin.support-pages.index')
            ->with('success', 'Support page "'.$title.'" deleted successfully!');
    }

    /**
     * Validate and normalize request payload for creating or updating a support page.
     *
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request, ?SupportPage $supportPage = null): array
    {
        $normalizedInputSlug = trim((string) $request->input('slug', ''));
        if ($normalizedInputSlug !== '') {
            $request->merge(['slug' => Str::slug($normalizedInputSlug)]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('support_pages', 'slug')->ignore($supportPage?->id),
            ],
            'hero_description' => ['nullable', 'string', 'max:3000'],
            'sections' => ['nullable', 'array'],
            'sections.*.heading' => ['nullable', 'string', 'max:255'],
            'sections.*.body' => ['nullable', 'string'],
            'sections.*.sub_heading' => ['nullable', 'string', 'max:255'],
            'sections.*.items' => ['nullable', 'array'],
            'sections.*.items.*.term' => ['nullable', 'string', 'max:255'],
            'sections.*.items.*.description' => ['nullable', 'string'],
            'sections.*.note' => ['nullable', 'string'],
            'show_cta' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $slug = $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['title'], $supportPage?->id);

        return [
            'title' => trim($validated['title']),
            'slug' => $slug,
            'hero_description' => trim((string) ($validated['hero_description'] ?? '')) ?: null,
            'sections' => $this->normalizeSections($request->input('sections', [])),
            'show_cta' => $request->boolean('show_cta', true),
            'is_published' => $request->boolean('is_published', true),
        ];
    }

    /**
     * Resolve a unique URL slug, generating one from title when omitted.
     */
    private function resolveUniqueSlug(?string $rawSlug, string $title, ?int $ignoreId = null): string
    {
        $trimmedRaw = trim((string) $rawSlug);
        $base = Str::slug($trimmedRaw !== '' ? $trimmedRaw : $title);

        if ($base === '') {
            $base = 'support-page';
        }

        if ($trimmedRaw !== '') {
            return $base;
        }

        $candidate = $base;
        $suffix = 2;

        while (SupportPage::query()
            ->where('slug', $candidate)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Normalize structured content sections matching the Terms & Conditions page design.
     *
     * @param  array<mixed>  $rawSections
     * @return list<array<string, mixed>>
     */
    private function normalizeSections(array $rawSections): array
    {
        $sections = [];

        foreach ($rawSections as $raw) {
            if (! is_array($raw)) {
                continue;
            }

            $heading = trim((string) ($raw['heading'] ?? ''));
            $body = trim((string) ($raw['body'] ?? ''));
            $subHeading = trim((string) ($raw['sub_heading'] ?? ''));
            $note = trim((string) ($raw['note'] ?? ''));

            $items = [];
            foreach ($raw['items'] ?? [] as $rawItem) {
                if (! is_array($rawItem)) {
                    continue;
                }

                $term = trim((string) ($rawItem['term'] ?? ''));
                $description = trim((string) ($rawItem['description'] ?? ''));

                if ($term === '' && $description === '') {
                    continue;
                }

                $items[] = [
                    'term' => $term,
                    'description' => $description,
                ];
            }

            if ($heading === '' && $body === '' && $subHeading === '' && empty($items) && $note === '') {
                continue;
            }

            $section = [];
            if ($heading !== '') {
                $section['heading'] = $heading;
            }
            if ($body !== '') {
                $section['body'] = $body;
            }
            if ($subHeading !== '') {
                $section['sub_heading'] = $subHeading;
            }
            if (! empty($items)) {
                $section['items'] = $items;
            }
            if ($note !== '') {
                $section['note'] = $note;
            }

            $sections[] = $section;
        }

        return $sections;
    }
}
