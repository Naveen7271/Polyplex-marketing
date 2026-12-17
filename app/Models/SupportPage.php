<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportPage extends Model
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
        'hero_description',
        'sections',
        'show_cta',
        'is_published',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'show_cta' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Build the public URL for this support page.
     */
    public function publicUrl(): string
    {
        return route('support-pages.show', $this->slug);
    }
}
