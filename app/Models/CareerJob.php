<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerJob extends Model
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
        'summary',
        'responsibilities',
        'qualifications',
        'benefits',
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
            'responsibilities' => 'array',
            'qualifications' => 'array',
            'benefits' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Format the career job into the structured array expected by public views.
     *
     * @return array{
     *     id: int,
     *     slug: string,
     *     title: string,
     *     summary: string,
     *     responsibilities: list<string>,
     *     qualifications: list<string>,
     *     benefits: list<string>,
     * }
     */
    public function toViewArray(): array
    {
        return [
            'id' => (int) $this->id,
            'slug' => (string) $this->slug,
            'title' => (string) $this->title,
            'summary' => (string) ($this->summary ?? ''),
            'responsibilities' => array_values(array_filter(is_array($this->responsibilities) ? $this->responsibilities : [])),
            'qualifications' => array_values(array_filter(is_array($this->qualifications) ? $this->qualifications : [])),
            'benefits' => array_values(array_filter(is_array($this->benefits) ? $this->benefits : [])),
        ];
    }
}
