<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class Testimonial extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'author',
        'company',
        'quote',
        'avatar',
        'initials',
        'is_featured',
        'is_active',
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
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Default testimonials matching the original site copy.
     *
     * @return list<array{
     *     author: string,
     *     company: string,
     *     quote: string,
     *     avatar: string|null,
     *     initials: string,
     *     is_featured: bool,
     *     is_active: bool,
     *     sort_order: int,
     * }>
     */
    public static function defaultItems(): array
    {
        return [
            [
                'quote' => 'DBM-350M Booklet making system from Duplo has helped me eliminate human labour for the collation process. I thank TechNova for introducing me for this fantastic solution.',
                'author' => "Chetan Purshottam Gautam's",
                'company' => 'Bangalore',
                'avatar' => 'images/avatar-chetan.png',
                'initials' => 'CG',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'quote' => 'We acquired Duplo DDC 810 embellishment set-up, Konica Minolta digital press with finishing solutions Duplo DC series and JWEI LST series from TechNova. They helped us to automate and integrate our entire digital press and post-press productions.',
                'author' => 'Partha Sarathi Mondal',
                'company' => 'Sri Jagannath Digital World, Bhubaneshwar',
                'avatar' => 'images/avatar-partha.png',
                'initials' => 'PM',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'quote' => 'We have been able to keep maximum uptime for our CB, LST03 JWEI digital cutting tables due to TechNova exemplary on-time service support.',
                'author' => 'Ramesh Babu',
                'company' => 'Xpress Digital, Hyderabad',
                'avatar' => 'images/avatar-ramesh.png',
                'initials' => 'RB',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'quote' => 'Five years of quality service from TechNova with KM devices gave me the confidence to invest in the high-end Duplo DDC 810 for sport UV, foiling and a JWEI digital cutter.',
                'author' => 'CP Devnath',
                'company' => 'Digital Colour Press',
                'avatar' => 'images/avatar-cp-devnath.png',
                'initials' => 'CD',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];
    }

    /**
     * Seed default testimonials once if the table is empty and not yet customized.
     */
    public static function ensureSeededDefaults(): void
    {
        if (! Schema::hasTable('testimonials')) {
            return;
        }

        if (static::query()->count() > 0 || SiteSetting::getValue(SiteSetting::TESTIMONIALS_MANAGED_KEY) === '1') {
            return;
        }

        foreach (self::defaultItems() as $item) {
            static::create($item);
        }
    }

    /**
     * Derive uppercase initials from an author name when explicit initials are empty.
     */
    public static function deriveInitials(string $author, ?string $explicit = null): string
    {
        $trimmedExplicit = trim((string) $explicit);
        if ($trimmedExplicit !== '') {
            return Str::upper(Str::substr($trimmedExplicit, 0, 4));
        }

        $words = preg_split('/\s+/', trim($author)) ?: [];
        $letters = '';
        foreach ($words as $word) {
            $clean = preg_replace('/[^A-Za-z0-9]/', '', $word) ?? '';
            if ($clean !== '') {
                $letters .= Str::upper(Str::substr($clean, 0, 1));
            }
            if (strlen($letters) >= 2) {
                break;
            }
        }

        return $letters !== '' ? $letters : 'PD';
    }

    /**
     * Resolve a public URL for an avatar path if the file exists.
     */
    public static function resolveAvatarUrl(?string $avatarPath): ?string
    {
        $path = trim((string) $avatarPath);
        if ($path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');
        $existsInPublic = file_exists(public_path($normalized));
        $existsInStorage = Str::startsWith($normalized, 'storage/')
            && Storage::disk('public')->exists(Str::after($normalized, 'storage/'));

        if (! $existsInPublic && ! $existsInStorage) {
            return null;
        }

        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $normalized)));

        return asset($encodedPath);
    }

    /**
     * Format this testimonial into the array expected by public Blade views.
     *
     * @return array{
     *     id: int,
     *     quote: string,
     *     author: string,
     *     company: string,
     *     avatar: string|null,
     *     avatar_url: string|null,
     *     initials: string,
     *     is_featured: bool,
     *     is_active: bool,
     *     sort_order: int,
     * }
     */
    public function toViewArray(): array
    {
        return [
            'id' => (int) $this->id,
            'quote' => (string) $this->quote,
            'author' => (string) $this->author,
            'company' => (string) ($this->company ?? ''),
            'avatar' => $this->avatar,
            'avatar_url' => self::resolveAvatarUrl($this->avatar),
            'initials' => self::deriveInitials((string) $this->author, $this->initials),
            'is_featured' => (bool) $this->is_featured,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
        ];
    }

    /**
     * Get testimonials featured on the home page section.
     *
     * @return list<array{
     *     id: int,
     *     quote: string,
     *     author: string,
     *     company: string,
     *     avatar: string|null,
     *     avatar_url: string|null,
     *     initials: string,
     *     is_featured: bool,
     *     is_active: bool,
     *     sort_order: int,
     * }>
     */
    public static function homeFeatured(): array
    {
        try {
            if (! Schema::hasTable('testimonials')) {
                return self::formatDefaults(true);
            }

            if (! static::query()->exists() && SiteSetting::getValue(SiteSetting::TESTIMONIALS_MANAGED_KEY) !== '1') {
                return self::formatDefaults(true);
            }

            $featured = static::query()
                ->where('is_active', true)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($featured->isEmpty()) {
                $featured = static::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->take(2)
                    ->get();
            }

            return $featured->map(static fn (self $item): array => $item->toViewArray())->values()->all();
        } catch (Throwable) {
            return self::formatDefaults(true);
        }
    }

    /**
     * Get all active testimonials for the dedicated Testimonials page.
     *
     * @return list<array{
     *     id: int,
     *     quote: string,
     *     author: string,
     *     company: string,
     *     avatar: string|null,
     *     avatar_url: string|null,
     *     initials: string,
     *     is_featured: bool,
     *     is_active: bool,
     *     sort_order: int,
     * }>
     */
    public static function publicAll(): array
    {
        try {
            if (! Schema::hasTable('testimonials')) {
                return self::formatDefaults(false);
            }

            if (! static::query()->exists() && SiteSetting::getValue(SiteSetting::TESTIMONIALS_MANAGED_KEY) !== '1') {
                return self::formatDefaults(false);
            }

            return static::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(static fn (self $item): array => $item->toViewArray())
                ->values()
                ->all();
        } catch (Throwable) {
            return self::formatDefaults(false);
        }
    }

    /**
     * Format fallback defaults for views when no database records are stored yet.
     *
     * @return list<array{
     *     id: int,
     *     quote: string,
     *     author: string,
     *     company: string,
     *     avatar: string|null,
     *     avatar_url: string|null,
     *     initials: string,
     *     is_featured: bool,
     *     is_active: bool,
     *     sort_order: int,
     * }>
     */
    private static function formatDefaults(bool $featuredOnly): array
    {
        $items = self::defaultItems();
        if ($featuredOnly) {
            $items = array_values(array_filter($items, static fn (array $item): bool => $item['is_featured']));
        }

        $formatted = [];
        foreach ($items as $index => $item) {
            $formatted[] = [
                'id' => $index + 1,
                'quote' => $item['quote'],
                'author' => $item['author'],
                'company' => $item['company'],
                'avatar' => $item['avatar'],
                'avatar_url' => self::resolveAvatarUrl($item['avatar']),
                'initials' => $item['initials'],
                'is_featured' => $item['is_featured'],
                'is_active' => $item['is_active'],
                'sort_order' => $item['sort_order'],
            ];
        }

        return $formatted;
    }
}
