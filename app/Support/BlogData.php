<?php

namespace App\Support;

use App\Models\Blog;
use Illuminate\Support\Facades\Schema;
use Throwable;

class BlogData
{
    /**
     * Get all published blog posts from the database.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        try {
            if (! Schema::hasTable('blogs')) {
                return [];
            }

            $posts = [];
            $blogs = Blog::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->get();

            foreach ($blogs as $blog) {
                $posts[$blog->slug] = $blog->toViewArray();
            }

            return $posts;
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Get published blog posts formatted for explore/latest grids.
     *
     * @return list<array<string, mixed>>
     */
    public static function explore(?string $excludeSlug = null): array
    {
        $items = array_values(self::all());

        if ($excludeSlug !== null && $excludeSlug !== '') {
            $normalized = strtolower(trim($excludeSlug));
            $items = array_values(array_filter(
                $items,
                static fn (array $item): bool => strtolower((string) ($item['slug'] ?? '')) !== $normalized
            ));
        }

        return $items;
    }

    /**
     * Get the featured published blog post, falling back to the latest published post.
     *
     * @return array<string, mixed>|null
     */
    public static function featured(): ?array
    {
        try {
            if (! Schema::hasTable('blogs')) {
                return null;
            }

            $featured = Blog::query()
                ->where('is_published', true)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->first();

            if (! $featured) {
                $featured = Blog::query()
                    ->where('is_published', true)
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->first();
            }

            return $featured?->toViewArray();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Find a published blog post by slug from the database.
     *
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        $normalized = strtolower(trim($slug));

        if ($normalized === '') {
            return null;
        }

        try {
            if (! Schema::hasTable('blogs')) {
                return null;
            }

            $blog = Blog::query()
                ->where('slug', $normalized)
                ->where('is_published', true)
                ->first();

            return $blog?->toViewArray();
        } catch (Throwable) {
            return null;
        }
    }
}
