<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'author',
        'published_date',
        'read_time',
        'excerpt',
        'image',
        'card_image',
        'image_alt',
        'tags',
        'likes_count',
        'intro',
        'sections',
        'faqs',
        'conclusion',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'likes_count' => 'integer',
            'intro' => 'array',
            'sections' => 'array',
            'faqs' => 'array',
            'conclusion' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Format the blog post into the structured array expected by public views.
     *
     * @return array{
     *     id: int,
     *     slug: string,
     *     author: string,
     *     date: string,
     *     title: string,
     *     excerpt: string,
     *     description: string,
     *     image: string,
     *     card_image: string,
     *     image_alt: string,
     *     alt: string,
     *     tags: list<string>,
     *     likes_count: int,
     *     read_time: string,
     *     intro: list<string>,
     *     sections: list<array<string, mixed>>,
     *     faqs: list<array{question: string, answer: string}>,
     *     conclusion: array{heading: string, paragraphs: list<string>}|null,
     *     is_featured: bool,
     * }
     */
    public function toViewArray(): array
    {
        $heroImage = (string) ($this->image ?? '');
        $thumbnailImage = (string) ($this->card_image ?: ($this->image ?: 'images/blog/blog-hero-bg.jpg'));
        $altText = $this->image_alt ?: $this->title;
        $dateLabel = $this->published_date ?: ($this->created_at?->format('d M, Y') ?? '');

        return [
            'id' => (int) $this->id,
            'slug' => (string) $this->slug,
            'author' => (string) ($this->author ?: 'Polyplex DigiPrint'),
            'date' => (string) $dateLabel,
            'title' => (string) $this->title,
            'excerpt' => (string) ($this->excerpt ?? ''),
            'description' => (string) ($this->excerpt ?? ''),
            'image' => (string) $heroImage,
            'card_image' => (string) $thumbnailImage,
            'image_alt' => (string) $altText,
            'alt' => (string) $altText,
            'tags' => array_values(array_filter(is_array($this->tags) ? $this->tags : [])),
            'likes_count' => (int) ($this->likes_count ?? 0),
            'read_time' => (string) ($this->read_time ?? ''),
            'intro' => array_values(array_filter(is_array($this->intro) ? $this->intro : [])),
            'sections' => array_values(is_array($this->sections) ? $this->sections : []),
            'faqs' => array_values(is_array($this->faqs) ? $this->faqs : []),
            'conclusion' => is_array($this->conclusion) && (! empty($this->conclusion['heading']) || ! empty($this->conclusion['paragraphs']))
                ? $this->conclusion
                : null,
            'is_featured' => (bool) $this->is_featured,
        ];
    }
}
