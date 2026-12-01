<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminBlogController
{
    /**
     * Display a listing of all blog posts.
     */
    public function index(): View
    {
        $blogs = Blog::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new blog post.
     */
    public function create(): View
    {
        return view('admin.blogs.create');
    }

    /**
     * Store a newly created blog post in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        if ($attributes['is_featured']) {
            Blog::query()->where('is_featured', true)->update(['is_featured' => false]);
        }

        $blog = Blog::create($attributes);

        return redirect()->route('admin.blogs.edit', $blog)
            ->with('success', 'Blog post "'.$blog->title.'" published successfully!');
    }

    /**
     * Show the form for editing the specified blog post.
     */
    public function edit(Blog $blog): View
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    /**
     * Update the specified blog post in storage.
     */
    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request, $blog);

        if ($attributes['is_featured']) {
            Blog::query()
                ->where('id', '!=', $blog->id)
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $blog->update($attributes);

        return redirect()->route('admin.blogs.edit', $blog)
            ->with('success', 'Blog post "'.$blog->title.'" updated successfully!');
    }

    /**
     * Remove the specified blog post from storage.
     */
    public function destroy(Blog $blog): RedirectResponse
    {
        $title = $blog->title;
        $this->deleteStoredImage($blog->image);
        $this->deleteStoredImage($blog->card_image);
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post "'.$title.'" deleted successfully!');
    }

    /**
     * Validate and normalize request payload for creating or updating a blog post.
     *
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request, ?Blog $blog = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($blog?->id),
            ],
            'author' => ['nullable', 'string', 'max:255'],
            'published_date' => ['nullable', 'string', 'max:120'],
            'read_time' => ['nullable', 'string', 'max:60'],
            'excerpt' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'file', 'image', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'tags_text' => ['nullable', 'string', 'max:1000'],
            'likes_count' => ['nullable', 'integer', 'min:0'],
            'intro_text' => ['nullable', 'string'],
            'sections' => ['nullable', 'array'],
            'sections.*.heading' => ['nullable', 'string', 'max:255'],
            'sections.*.lead' => ['nullable', 'string'],
            'sections.*.list_title' => ['nullable', 'string', 'max:500'],
            'sections.*.note' => ['nullable', 'string'],
            'sections.*.items' => ['nullable', 'array'],
            'sections.*.items.*.term' => ['nullable', 'string', 'max:255'],
            'sections.*.items.*.description' => ['nullable', 'string'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['nullable', 'string', 'max:500'],
            'faqs.*.answer' => ['nullable', 'string'],
            'conclusion_heading' => ['nullable', 'string', 'max:255'],
            'conclusion_paragraphs_text' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['title'], $blog?->id);
        $image = $this->resolveImagePath($request, $validated['image'] ?? ($blog?->image), $blog);

        return [
            'title' => trim($validated['title']),
            'slug' => $slug,
            'author' => trim((string) ($validated['author'] ?? '')) ?: 'Rahul Sharma',
            'published_date' => trim((string) ($validated['published_date'] ?? '')) ?: now()->format('d M, Y'),
            'read_time' => trim((string) ($validated['read_time'] ?? '')) ?: null,
            'excerpt' => trim((string) ($validated['excerpt'] ?? '')) ?: null,
            'image' => $image,
            'card_image' => $image,
            'image_alt' => trim((string) ($validated['image_alt'] ?? '')) ?: trim($validated['title']),
            'tags' => $this->parseTags($validated['tags_text'] ?? ''),
            'likes_count' => (int) ($validated['likes_count'] ?? ($blog?->likes_count ?? 0)),
            'intro' => $this->splitParagraphs($validated['intro_text'] ?? ''),
            'sections' => $this->normalizeSections($request->input('sections', [])),
            'faqs' => $this->normalizeFaqs($request->input('faqs', [])),
            'conclusion' => $this->normalizeConclusion(
                $validated['conclusion_heading'] ?? '',
                $validated['conclusion_paragraphs_text'] ?? ''
            ),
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
            $base = 'blog-post';
        }

        if (trim((string) $rawSlug) !== '') {
            return $base;
        }

        $candidate = $base;
        $suffix = 2;

        while (Blog::query()
            ->where('slug', $candidate)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Resolve featured image path, handling removals and uploads.
     */
    private function resolveImagePath(Request $request, ?string $fallbackPath, ?Blog $blog = null): ?string
    {
        $image = trim((string) $fallbackPath) ?: null;

        if ($blog && $request->boolean('remove_image')) {
            $this->deleteStoredImage($blog->image);
            $image = null;
        }

        if ($request->hasFile('image_file')) {
            if ($blog) {
                $this->deleteStoredImage($blog->image);
            }
            $path = $request->file('image_file')->store('blogs', 'public');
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
     * Normalize structured body sections to match resources/views/blog/show.blade.php.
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
            $lead = trim((string) ($raw['lead'] ?? ''));
            $listTitle = trim((string) ($raw['list_title'] ?? ''));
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

            if ($heading === '' && $lead === '' && $listTitle === '' && empty($items) && $note === '') {
                continue;
            }

            $section = ['heading' => $heading];
            if ($lead !== '') {
                $section['lead'] = $lead;
            }
            if ($listTitle !== '') {
                $section['list_title'] = $listTitle;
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

    /**
     * Normalize FAQ entries.
     *
     * @param  array<mixed>  $rawFaqs
     * @return list<array{question: string, answer: string}>
     */
    private function normalizeFaqs(array $rawFaqs): array
    {
        $faqs = [];

        foreach ($rawFaqs as $raw) {
            if (! is_array($raw)) {
                continue;
            }

            $question = trim((string) ($raw['question'] ?? ''));
            $answer = trim((string) ($raw['answer'] ?? ''));

            if ($question === '' && $answer === '') {
                continue;
            }

            $faqs[] = [
                'question' => $question,
                'answer' => $answer,
            ];
        }

        return $faqs;
    }

    /**
     * Normalize conclusion block.
     *
     * @return array{heading: string, paragraphs: list<string>}|null
     */
    private function normalizeConclusion(string $heading, string $paragraphsText): ?array
    {
        $cleanHeading = trim($heading);
        $paragraphs = $this->splitParagraphs($paragraphsText);

        if ($cleanHeading === '' && empty($paragraphs)) {
            return null;
        }

        return [
            'heading' => $cleanHeading !== '' ? $cleanHeading : 'Conclusion',
            'paragraphs' => $paragraphs,
        ];
    }
}
