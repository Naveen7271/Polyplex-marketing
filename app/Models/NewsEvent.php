<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsEvent extends Model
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
        'date_label',
        'event_dates_venue',
        'excerpt',
        'image',
        'card_image',
        'image_alt',
        'tags',
        'likes_count',
        'sections',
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
            'sections' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Format the news/event item into the structured array expected by public views.
     *
     * @return array{
     *     id: int,
     *     slug: string,
     *     date: string,
     *     card_date: string,
     *     title: string,
     *     excerpt: string,
     *     image: string,
     *     card_image: string,
     *     image_alt: string,
     *     alt: string,
     *     tags: list<string>,
     *     likes_count: int,
     *     sections: list<array<string, mixed>>,
     *     is_featured: bool,
     * }
     */
    public function toViewArray(): array
    {
        $heroImage = (string) ($this->image ?: ($this->card_image ?: 'images/blog/news-hero-bg.jpg'));
        $thumbnailImage = (string) ($this->card_image ?: ($this->image ?: 'images/news-1-tamil-nadu.png'));
        $altText = $this->image_alt ?: $this->title;
        $dateLabel = $this->date_label ?: ($this->created_at?->format('M Y') ?? '');
        $cardDate = $this->event_dates_venue ?: $dateLabel;

        return [
            'id' => (int) $this->id,
            'slug' => (string) $this->slug,
            'date' => (string) $dateLabel,
            'card_date' => (string) $cardDate,
            'title' => (string) $this->title,
            'excerpt' => (string) ($this->excerpt ?? ''),
            'image' => $heroImage,
            'card_image' => $thumbnailImage,
            'image_alt' => (string) $altText,
            'alt' => (string) $altText,
            'tags' => array_values(array_filter(is_array($this->tags) ? $this->tags : [])),
            'likes_count' => (int) ($this->likes_count ?? 0),
            'sections' => array_values(is_array($this->sections) ? $this->sections : []),
            'is_featured' => (bool) $this->is_featured,
        ];
    }
}
