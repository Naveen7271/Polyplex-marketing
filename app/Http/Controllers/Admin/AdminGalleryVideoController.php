<?php

namespace App\Http\Controllers\Admin;

use App\Models\GalleryVideo;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminGalleryVideoController
{
    /**
     * Display a listing of all gallery YouTube videos.
     */
    public function index(): View
    {
        $videos = GalleryVideo::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.gallery.index', compact('videos'));
    }

    /**
     * Show the form for creating a new gallery video.
     */
    public function create(): View
    {
        return view('admin.gallery.create');
    }

    /**
     * Store a newly created gallery video in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        $video = GalleryVideo::create($attributes);

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Gallery video "'.$video->title.'" added successfully!');
    }

    /**
     * Show the form for editing the specified gallery video.
     */
    public function edit(GalleryVideo $galleryVideo): View
    {
        return view('admin.gallery.edit', compact('galleryVideo'));
    }

    /**
     * Update the specified gallery video in storage.
     */
    public function update(Request $request, GalleryVideo $galleryVideo): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        $galleryVideo->update($attributes);

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Gallery video "'.$galleryVideo->title.'" updated successfully!');
    }

    /**
     * Remove the specified gallery video from storage.
     */
    public function destroy(GalleryVideo $galleryVideo): RedirectResponse
    {
        $title = $galleryVideo->title;
        $galleryVideo->delete();

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Gallery video "'.$title.'" deleted successfully!');
    }

    /**
     * Validate and normalize request payload for creating or updating a gallery video.
     *
     * @return array<string, mixed>
     */
    private function validatedAttributes(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => [
                'required',
                'url',
                'max:500',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
                    $allowedHosts = [
                        'youtube.com',
                        'www.youtube.com',
                        'm.youtube.com',
                        'youtu.be',
                        'www.youtu.be',
                        'youtube-nocookie.com',
                        'www.youtube-nocookie.com',
                    ];

                    if (! in_array($host, $allowedHosts, true)) {
                        $fail('Please enter a valid YouTube link (youtube.com or youtu.be).');
                    }
                },
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'title' => trim($validated['title']),
            'youtube_url' => trim($validated['youtube_url']),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}
