<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminHeroMediaController
{
    /**
     * Show the CMS editor for Home and Product page hero media.
     */
    public function edit(): View
    {
        $homeHero = SiteSetting::heroMedia('home');
        $productsHero = SiteSetting::heroMedia('products');

        return view('admin.hero-media.edit', compact('homeHero', 'productsHero'));
    }

    /**
     * Update the hero media configuration for the specified page ('home' or 'products').
     */
    public function update(Request $request, string $page): RedirectResponse
    {
        abort_unless(in_array($page, ['home', 'products'], true), 404);

        $existing = SiteSetting::heroMedia($page);
        $defaults = SiteSetting::defaultHeroMedia($page);
        $settingKey = $page === 'products'
            ? SiteSetting::PRODUCTS_HERO_MEDIA_KEY
            : SiteSetting::HOME_HERO_MEDIA_KEY;

        $singleMediaType = $request->input('single_media_type') === 'video' ? 'video' : 'image';

        $rules = [
            'mode' => ['required', 'in:single,carousel'],
            'single_media_type' => ['required', 'in:image,video'],
            'single_path' => ['nullable', 'string', 'max:500'],
            'single_alt' => ['nullable', 'string', 'max:255'],
            'single_file' => $singleMediaType === 'video'
                ? ['nullable', 'file', 'mimes:mp4,webm,ogg', 'max:20480']
                : ['nullable', 'file', 'image', 'max:6144'],
            'slides' => ['nullable', 'array'],
            'slides.*.media_type' => ['nullable', 'in:image,video'],
            'slides.*.path' => ['nullable', 'string', 'max:500'],
            'slides.*.alt' => ['nullable', 'string', 'max:255'],
            'slides.*.headline' => ['nullable', 'string', 'max:255'],
        ];

        foreach ((array) $request->input('slides', []) as $idx => $rawSlide) {
            $slideType = is_array($rawSlide) && ($rawSlide['media_type'] ?? 'image') === 'video' ? 'video' : 'image';
            $rules["slides.{$idx}.file"] = $slideType === 'video'
                ? ['nullable', 'file', 'mimes:mp4,webm,ogg', 'max:20480']
                : ['nullable', 'file', 'image', 'max:6144'];
        }

        $validated = $request->validate($rules);

        $mode = $validated['mode'];

        // Resolve single media item
        $singlePath = trim((string) ($validated['single_path'] ?? ''));
        if ($request->boolean('reset_single_default')) {
            $singlePath = $defaults['single']['path'];
            $singleMediaType = $defaults['single']['media_type'];
        }
        if ($request->hasFile('single_file')) {
            $stored = $request->file('single_file')->store("hero/{$page}", 'public');
            $singlePath = 'storage/'.$stored;
        }
        if ($singlePath === '') {
            $singlePath = $defaults['single']['path'];
        }

        $singleAlt = trim((string) ($validated['single_alt'] ?? '')) ?: $defaults['single']['alt'];

        // Resolve carousel slides
        $slides = [];
        foreach ($request->input('slides', []) as $idx => $rawSlide) {
            if (! is_array($rawSlide)) {
                continue;
            }

            $slideType = ($rawSlide['media_type'] ?? 'image') === 'video' ? 'video' : 'image';
            $slidePath = trim((string) ($rawSlide['path'] ?? ''));

            if ($request->hasFile("slides.{$idx}.file")) {
                $stored = $request->file("slides.{$idx}.file")->store("hero/{$page}/slides", 'public');
                $slidePath = 'storage/'.$stored;
            }

            if ($slidePath === '') {
                continue;
            }

            $slides[] = [
                'media_type' => $slideType,
                'path' => $slidePath,
                'alt' => trim((string) ($rawSlide['alt'] ?? '')),
                'headline' => trim((string) ($rawSlide['headline'] ?? '')),
            ];
        }

        if ($mode === 'carousel' && $slides === []) {
            return back()
                ->withInput()
                ->withErrors(['slides' => 'Please add at least one slide image or video for Carousel mode.']);
        }

        $payload = [
            'mode' => $mode,
            'single' => [
                'media_type' => $singleMediaType,
                'path' => $singlePath,
                'alt' => $singleAlt,
            ],
            'slides' => $slides,
        ];

        $this->deleteRemovedStoredFiles($existing, $payload);

        SiteSetting::setValue($settingKey, json_encode($payload, JSON_THROW_ON_ERROR));

        $pageLabel = $page === 'products' ? 'Product Page' : 'Home Page';

        return redirect()
            ->route('admin.hero-media.edit')
            ->with('success', $pageLabel.' hero media updated successfully!');
    }

    /**
     * Delete any previously uploaded hero media files that are no longer referenced.
     *
     * @param  array{single: array{path: string}, slides: list<array{path: string}>}  $previous
     * @param  array{single: array{path: string}, slides: list<array{path: string}>}  $current
     */
    private function deleteRemovedStoredFiles(array $previous, array $current): void
    {
        $collectPaths = static function (array $config): array {
            $paths = [$config['single']['path'] ?? ''];
            foreach ($config['slides'] ?? [] as $slide) {
                $paths[] = $slide['path'] ?? '';
            }

            return array_values(array_filter(array_unique($paths)));
        };

        $oldPaths = $collectPaths($previous);
        $newPaths = $collectPaths($current);

        foreach (array_diff($oldPaths, $newPaths) as $removedPath) {
            if (Str::startsWith($removedPath, 'storage/hero/')) {
                Storage::disk('public')->delete(Str::after($removedPath, 'storage/'));
            }
        }
    }
}
