<?php

namespace App\Http\Controllers\Admin;

use App\Models\CareerJob;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCareerController
{
    /**
     * Display a listing of all career job postings and HR email settings.
     */
    public function index(): View
    {
        $jobs = CareerJob::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $hrEmail = SiteSetting::careersHrEmail();

        return view('admin.careers.index', compact('jobs', 'hrEmail'));
    }

    /**
     * Show the form for creating a new job posting.
     */
    public function create(): View
    {
        return view('admin.careers.create');
    }

    /**
     * Store a newly created job posting in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        $job = CareerJob::create($attributes);

        return redirect()->route('admin.careers.edit', $job)
            ->with('success', 'Job posting "'.$job->title.'" created successfully!');
    }

    /**
     * Show the form for editing the specified job posting.
     */
    public function edit(CareerJob $careerJob): View
    {
        return view('admin.careers.edit', compact('careerJob'));
    }

    /**
     * Update the specified job posting in storage.
     */
    public function update(Request $request, CareerJob $careerJob): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request, $careerJob);

        $careerJob->update($attributes);

        return redirect()->route('admin.careers.edit', $careerJob)
            ->with('success', 'Job posting "'.$careerJob->title.'" updated successfully!');
    }

    /**
     * Update the HR email address used by "Click here to send us your resume".
     */
    public function updateHrEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hr_email' => ['required', 'email', 'max:255'],
        ]);

        SiteSetting::setValue('careers_hr_email', trim($validated['hr_email']));

        return redirect()->route('admin.careers.index')
            ->with('success', 'HR resume email updated to "'.trim($validated['hr_email']).'"!');
    }

    /**
     * Remove the specified job posting from storage.
     */
    public function destroy(CareerJob $careerJob): RedirectResponse
    {
        $title = $careerJob->title;
        $careerJob->delete();

        return redirect()->route('admin.careers.index')
            ->with('success', 'Job posting "'.$title.'" deleted successfully!');
    }

    /**
     * Validate and normalize request payload for creating or updating a job posting.
     *
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request, ?CareerJob $careerJob = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('career_jobs', 'slug')->ignore($careerJob?->id),
            ],
            'summary' => ['nullable', 'string', 'max:5000'],
            'responsibilities_text' => ['nullable', 'string'],
            'qualifications_text' => ['nullable', 'string'],
            'benefits_text' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['title'], $careerJob?->id);

        return [
            'title' => trim($validated['title']),
            'slug' => $slug,
            'summary' => trim((string) ($validated['summary'] ?? '')) ?: null,
            'responsibilities' => $this->splitLines((string) ($validated['responsibilities_text'] ?? '')),
            'qualifications' => $this->splitLines((string) ($validated['qualifications_text'] ?? '')),
            'benefits' => $this->splitLines((string) ($validated['benefits_text'] ?? '')),
            'is_published' => $request->boolean('is_published', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    /**
     * Resolve a unique URL slug, generating one from title when omitted.
     */
    private function resolveUniqueSlug(?string $rawSlug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim((string) $rawSlug) !== '' ? (string) $rawSlug : $title);
        if ($base === '') {
            $base = 'career-role';
        }

        if (trim((string) $rawSlug) !== '') {
            return $base;
        }

        $candidate = $base;
        $suffix = 2;

        while (CareerJob::query()
            ->where('slug', $candidate)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Split newline-separated bullet items into a clean list of strings.
     *
     * @return list<string>
     */
    private function splitLines(string $text): array
    {
        $lines = preg_split('/\r?\n/', $text) ?: [];

        $cleaned = [];
        foreach ($lines as $line) {
            $item = trim(preg_replace('/^\s*[•\-*]+\s*/u', '', $line) ?? '');
            if ($item !== '') {
                $cleaned[] = $item;
            }
        }

        return $cleaned;
    }
}
