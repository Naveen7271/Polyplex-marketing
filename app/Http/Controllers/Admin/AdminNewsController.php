<?php

namespace App\Http\Controllers\Admin;

use App\Models\NewsEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminNewsController
{
    /**
     * Display a listing of all news & event items.
     */
    public function index(): View
    {
        $newsEvents = NewsEvent::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $publishedNews = $newsEvents->where('is_published', true)->values();
        $featuredNews = $publishedNews->firstWhere('is_featured', true) ?? $publishedNews->first();

        return view('admin.news.index', compact('newsEvents', 'publishedNews', 'featuredNews'));
    }

    /**
     * Show the form for creating a new news or event item.
     */
    public function create(): View
    {
        return view('admin.news.create');
    }

    /**
     * Store a newly created news or event item in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        if ($attributes['is_featured']) {
            NewsEvent::query()->where('is_featured', true)->update(['is_featured' => false]);
        }

        $newsEvent = NewsEvent::create($attributes);

        return redirect()->route('admin.news.edit', $newsEvent)
            ->with('success', 'News & Event "'.$newsEvent->title.'" published successfully!');
    }

    /**
     * Show the form for editing the specified news or event item.
     */
    public function edit(NewsEvent $newsEvent): View
    {
        return view('admin.news.edit', compact('newsEvent'));
    }

    /**
     * Update the specified news or event item in storage.
     */
    public function update(Request $request, NewsEvent $newsEvent): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request, $newsEvent);

        if ($attributes['is_featured']) {
            NewsEvent::query()
                ->where('id', '!=', $newsEvent->id)
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $newsEvent->update($attributes);

        return redirect()->route('admin.news.edit', $newsEvent)
            ->with('success', 'News & Event "'.$newsEvent->title.'" updated successfully!');
    }

    /**
     * Update the custom Featured News selection from the index selector.
     */
    public function updateFeatured(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'featured_news_id' => ['nullable', 'integer', Rule::exists('news_events', 'id')],
        ]);

        NewsEvent::query()->where('is_featured', true)->update(['is_featured' => false]);

        $selectedId = $validated['featured_news_id'] ?? null;
        if ($selectedId !== null) {
            $selected = NewsEvent::find($selectedId);
            if ($selected) {
                $selected->update(['is_featured' => true]);

                return redirect()->route('admin.news.index')
                    ->with('success', 'Featured News updated to "'.$selected->title.'"!');
            }
        }

        return redirect()->route('admin.news.index')
            ->with('success', 'Featured News selection cleared. The first published item will be shown by default.');
    }

    /**
     * Remove the specified news or event item from storage.
     */
    public function destroy(NewsEvent $newsEvent): RedirectResponse
    {
        $title = $newsEvent->title;
        $this->deleteStoredImage($newsEvent->image);
        if ($newsEvent->card_image !== $newsEvent->image) {
            $this->deleteStoredImage($newsEvent->card_image);
        }
        $newsEvent->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'News & Event "'.$title.'" deleted successfully!');
    }

    /**
     * Validate and normalize request payload for creating or updating a news/event item.
     *
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request, ?NewsEvent $newsEvent = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('news_events', 'slug')->ignore($newsEvent?->id),
            ],
            'date_label' => ['nullable', 'string', 'max:120'],
            'event_dates_venue' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'file', 'image', 'max:6144'],
            'card_image' => ['nullable', 'string', 'max:500'],
            'card_image_file' => ['nullable', 'file', 'image', 'max:6144'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'tags_text' => ['nullable', 'string', 'max:1000'],
            'likes_count' => ['nullable', 'integer', 'min:0'],
            'sections' => ['nullable', 'array'],
            'sections.*.heading' => ['nullable', 'string', 'max:255'],
            'sections.*.paragraphs_text' => ['nullable', 'string'],
            'sections.*.details' => ['nullable', 'array'],
            'sections.*.details.*.label' => ['nullable', 'string', 'max:120'],
            'sections.*.details.*.value' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['title'], $newsEvent?->id);

        $oldImage = $newsEvent?->image;
        $oldCardImage = $newsEvent?->card_image;

        $image = $this->resolveImagePath(
            $request,
            'image_file',
            'remove_image',
            $validated['image'] ?? $oldImage,
            $oldImage,
            false
        );

        $cardImageInput = trim((string) ($validated['card_image'] ?? ''));
        $cardImageExplicitlyChanged = $request->hasFile('card_image_file')
            || $request->boolean('remove_card_image')
            || ($newsEvent !== null && $cardImageInput !== (string) $oldCardImage);

        if ($request->hasFile('image_file') && ! $cardImageExplicitlyChanged) {
            $cardImage = $image;
        } else {
            $cardImage = $this->resolveImagePath(
                $request,
                'card_image_file',
                'remove_card_image',
                $validated['card_image'] ?? $oldCardImage,
                $oldCardImage,
                false
            );
        }

        $finalImage = $image;
        $finalCardImage = $cardImage ?: $image;

        if ($oldImage && $oldImage !== $finalImage && $oldImage !== $finalCardImage) {
            $this->deleteStoredImage($oldImage);
        }
        if ($oldCardImage && $oldCardImage !== $oldImage && $oldCardImage !== $finalImage && $oldCardImage !== $finalCardImage) {
            $this->deleteStoredImage($oldCardImage);
        }

        return [
            'title' => trim($validated['title']),
            'slug' => $slug,
            'date_label' => trim((string) ($validated['date_label'] ?? '')) ?: strtoupper(now()->format('M Y')),
            'event_dates_venue' => trim((string) ($validated['event_dates_venue'] ?? '')) ?: null,
            'excerpt' => trim((string) ($validated['excerpt'] ?? '')) ?: null,
            'image' => $finalImage,
            'card_image' => $finalCardImage,
            'image_alt' => trim((string) ($validated['image_alt'] ?? '')) ?: trim($validated['title']),
            'tags' => $this->parseTags($validated['tags_text'] ?? ''),
            'likes_count' => (int) ($validated['likes_count'] ?? ($newsEvent?->likes_count ?? 0)),
            'sections' => $this->normalizeSections($request->input('sections', [])),
            'is_featured' => $request->boolean('is_featured', false),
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
            $base = 'news-event';
        }

        if (trim((string) $rawSlug) !== '') {
            return $base;
        }

        $candidate = $base;
        $suffix = 2;

        while (NewsEvent::query()
            ->where('slug', $candidate)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Resolve an image path, handling removals and uploads.
     */
    private function resolveImagePath(
        Request $request,
        string $fileInput,
        string $removeInput,
        ?string $fallbackPath,
        ?string $currentPath = null,
        bool $deleteReplaced = true
    ): ?string {
        $image = trim((string) $fallbackPath) ?: null;

        if ($currentPath !== null && $request->boolean($removeInput)) {
            if ($deleteReplaced) {
                $this->deleteStoredImage($currentPath);
            }
            $image = null;
        }

        if ($request->hasFile($fileInput)) {
            if ($deleteReplaced && $currentPath !== null) {
                $this->deleteStoredImage($currentPath);
            }
            $path = $request->file($fileInput)->store('news', 'public');
            $image = 'storage/'.$path;
        }

        return $image;
    }

    /**
     * Delete a locally stored public disk image if it starts with storage/.
     */
    private function deleteStoredImage(?string $path): void
    {
        if ($path && Str::startsWith($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }

    /**
     * Parse comma-separated tags into a clean list.
     *
     * @return list<string>
     */
    private function parseTags(string $tagsText): array
    {
        $parts = array_map('trim', explode(',', $tagsText));

        return array_values(array_filter($parts, static fn (string $tag): bool => $tag !== ''));
    }

    /**
     * Split textarea content into paragraphs separated by blank lines.
     *
     * @return list<string>
     */
    private function splitParagraphs(string $text): array
    {
        $trimmed = trim($text);
        if ($trimmed === '') {
            return [];
        }

        $chunks = preg_split('/\r?\n\s*\r?\n/', $trimmed) ?: [];

        return array_values(array_filter(
            array_map(static fn (string $p): string => trim($p), $chunks),
            static fn (string $p): bool => $p !== ''
        ));
    }

    /**
     * Normalize structured sections to match resources/views/news/show.blade.php.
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
            $paragraphs = $this->splitParagraphs((string) ($raw['paragraphs_text'] ?? ''));

            $details = [];
            foreach ($raw['details'] ?? [] as $rawDetail) {
                if (! is_array($rawDetail)) {
                    continue;
                }
                $label = trim((string) ($rawDetail['label'] ?? ''));
                $value = trim((string) ($rawDetail['value'] ?? ''));
                if ($label === '' || $value === '') {
                    continue;
                }
                $details[$label] = $value;
            }

            if ($heading === '' && empty($paragraphs) && empty($details)) {
                continue;
            }

            $section = ['heading' => $heading];
            if (! empty($paragraphs)) {
                $section['paragraphs'] = $paragraphs;
            }
            if (! empty($details)) {
                $section['details'] = $details;
            }

            $sections[] = $section;
        }

        return $sections;
    }
}
