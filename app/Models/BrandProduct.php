<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandProduct extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'brand_id',
        'brand_product_category_id',
        'name',
        'order_code',
        'tags',
        'headline',
        'description',
        'features',
        'specifications',
        'compatibility_notes',
        'durability_notes',
        'literature_url',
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
            'features' => 'array',
            'specifications' => 'array',
            'compatibility_notes' => 'array',
            'durability_notes' => 'array',
        ];
    }

    /**
     * Get the brand that owns this product.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the category that this product belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BrandProductCategory::class, 'brand_product_category_id');
    }

    /**
     * Format product data for the public catalog component.
     *
     * @return array{
     *     id: string,
     *     name: string,
     *     order_code: string|null,
     *     tags: list<string>,
     *     headline: string|null,
     *     description: string|null,
     *     features: list<string>,
     *     specifications: list<array{label: string, value: string}>,
     *     compatibility_notes: list<string>,
     *     durability_notes: list<string>,
     *     literature_url: string|null
     * }
     */
    public function toCatalogItem(): array
    {
        return [
            'id' => (string) $this->id,
            'name' => $this->name,
            'order_code' => $this->order_code,
            'tags' => array_values($this->tags ?? []),
            'headline' => $this->headline,
            'description' => $this->description,
            'features' => array_values($this->features ?? []),
            'specifications' => array_values($this->specifications ?? []),
            'compatibility_notes' => array_values($this->compatibility_notes ?? []),
            'durability_notes' => array_values($this->durability_notes ?? []),
            'literature_url' => $this->literature_url,
        ];
    }

    /**
     * Parse raw form input (textarea strings or arrays) into normalized catalog attributes.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function parseCatalogInput(array $input): array
    {
        $tags = isset($input['tags']) && is_array($input['tags'])
            ? array_values(array_filter(array_map('trim', $input['tags'])))
            : self::parseCommaSeparated((string) ($input['tags_text'] ?? ''));

        $features = isset($input['features']) && is_array($input['features'])
            ? array_values(array_filter(array_map('trim', $input['features'])))
            : self::parseLines((string) ($input['features_text'] ?? ''));

        $specifications = isset($input['specifications']) && is_array($input['specifications'])
            ? self::normalizeSpecificationsArray($input['specifications'])
            : self::parseSpecifications((string) ($input['specifications_text'] ?? ''));

        $compatibilityNotes = isset($input['compatibility_notes']) && is_array($input['compatibility_notes'])
            ? array_values(array_filter(array_map('trim', $input['compatibility_notes'])))
            : self::parseLines((string) ($input['compatibility_notes_text'] ?? ''));

        $durabilityNotes = isset($input['durability_notes']) && is_array($input['durability_notes'])
            ? array_values(array_filter(array_map('trim', $input['durability_notes'])))
            : self::parseLines((string) ($input['durability_notes_text'] ?? ''));

        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'order_code' => isset($input['order_code']) && trim((string) $input['order_code']) !== '' ? trim((string) $input['order_code']) : null,
            'tags' => $tags,
            'headline' => isset($input['headline']) && trim((string) $input['headline']) !== '' ? trim((string) $input['headline']) : null,
            'description' => isset($input['description']) && trim((string) $input['description']) !== '' ? trim((string) $input['description']) : null,
            'features' => $features,
            'specifications' => $specifications,
            'compatibility_notes' => $compatibilityNotes,
            'durability_notes' => $durabilityNotes,
            'literature_url' => isset($input['literature_url']) && trim((string) $input['literature_url']) !== '' ? trim((string) $input['literature_url']) : null,
        ];
    }

    /**
     * @return list<string>
     */
    private static function parseCommaSeparated(string $raw): array
    {
        if (trim($raw) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }

    /**
     * @return list<string>
     */
    private static function parseLines(string $raw): array
    {
        if (trim($raw) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private static function parseSpecifications(string $raw): array
    {
        $rows = [];
        foreach (self::parseLines($raw) as $line) {
            $separator = str_contains($line, '|') ? '|' : ':';
            if (! str_contains($line, $separator)) {
                continue;
            }
            [$label, $value] = explode($separator, $line, 2);
            $label = trim($label);
            $value = trim($value);
            if ($label !== '' && $value !== '') {
                $rows[] = ['label' => $label, 'value' => $value];
            }
        }

        return $rows;
    }

    /**
     * @param  array<int, array{label?: string|null, value?: string|null}>  $items
     * @return list<array{label: string, value: string}>
     */
    private static function normalizeSpecificationsArray(array $items): array
    {
        $rows = [];
        foreach ($items as $item) {
            $label = trim((string) ($item['label'] ?? ''));
            $value = trim((string) ($item['value'] ?? ''));
            if ($label !== '' && $value !== '') {
                $rows[] = ['label' => $label, 'value' => $value];
            }
        }

        return $rows;
    }
}
