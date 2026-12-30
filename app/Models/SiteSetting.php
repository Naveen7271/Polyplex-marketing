<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SiteSetting extends Model
{
    public const ANNOUNCEMENT_ENABLED_KEY = 'announcement_enabled';

    public const ANNOUNCEMENT_TEXT_KEY = 'announcement_text';

    public const CONTACT_HERO_EYEBROW_KEY = 'contact_hero_eyebrow';

    public const CONTACT_HERO_HEADLINE_KEY = 'contact_hero_headline';

    public const CONTACT_HERO_DESCRIPTION_KEY = 'contact_hero_description';

    public const CONTACT_FORM_TITLE_KEY = 'contact_form_title';

    public const CONTACT_SECTION_TITLE_KEY = 'contact_section_title';

    public const CONTACT_CORPORATE_ADDRESS_KEY = 'contact_corporate_address';

    public const CONTACT_REGISTERED_ADDRESS_KEY = 'contact_registered_address';

    public const CONTACT_PHONES_KEY = 'contact_phones';

    public const CONTACT_EMAIL_KEY = 'contact_email';

    public const CONTACT_MAPS_EMBED_URL_KEY = 'contact_maps_embed_url';

    public const CONTACT_MAPS_URL_KEY = 'contact_maps_url';

    public const TESTIMONIALS_HOME_EYEBROW_KEY = 'testimonials_home_eyebrow';

    public const TESTIMONIALS_HOME_HEADING_KEY = 'testimonials_home_heading';

    public const TESTIMONIALS_PAGE_EYEBROW_KEY = 'testimonials_page_eyebrow';

    public const TESTIMONIALS_PAGE_HEADING_KEY = 'testimonials_page_heading';

    public const TESTIMONIALS_MANAGED_KEY = 'testimonials_managed';

    public const HOME_HERO_MEDIA_KEY = 'home_hero_media';

    public const PRODUCTS_HERO_MEDIA_KEY = 'products_hero_media';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Retrieve a single setting value by key.
     */
    public static function getValue(string $key, ?string $default = null): ?string
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return $default;
            }

            $value = static::query()->where('key', $key)->value('value');

            return $value !== null ? (string) $value : $default;
        } catch (Throwable) {
            return $default;
        }
    }

    /**
     * Persist a single setting value by key.
     */
    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get the announcement bar configuration.
     *
     * @return array{enabled: bool, text: string}
     */
    public static function announcement(): array
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return [
                    'enabled' => false,
                    'text' => '',
                ];
            }

            $settings = static::query()
                ->whereIn('key', [
                    self::ANNOUNCEMENT_ENABLED_KEY,
                    self::ANNOUNCEMENT_TEXT_KEY,
                ])
                ->pluck('value', 'key');

            return [
                'enabled' => filter_var($settings->get(self::ANNOUNCEMENT_ENABLED_KEY), FILTER_VALIDATE_BOOLEAN),
                'text' => trim((string) ($settings->get(self::ANNOUNCEMENT_TEXT_KEY) ?? '')),
            ];
        } catch (Throwable) {
            return [
                'enabled' => false,
                'text' => '',
            ];
        }
    }

    /**
     * Get the default contact page office and contact details.
     *
     * @return array{
     *     hero_eyebrow: string,
     *     hero_headline: string,
     *     hero_description: string,
     *     form_title: string,
     *     section_title: string,
     *     corporate_address: string,
     *     registered_address: string,
     *     phones: list<string>,
     *     email: string,
     *     google_maps_embed_url: string,
     *     google_maps_url: string,
     * }
     */
    public static function defaultContactInfo(): array
    {
        return [
            'hero_eyebrow' => 'POLYPLEX DIGIPRINT SUPPORT',
            'hero_headline' => "Let's Find the Right Media for Your Next Project.",
            'hero_description' => 'Tell us what you want to print. We will help you take the next step. Whether you are exploring a product, seeking a sample or looking for technical information, the Polyplex DigiPrint team would be pleased to hear from you. Share your printing process, application and location so we can direct your enquiry appropriately.',
            'form_title' => 'How Can We Help ?',
            'section_title' => 'Our Offices',
            'corporate_address' => "Plot No. C2, M.I.D.C. Taloja,\nDistrict Raigad, Maharashtra\n410208, India",
            'registered_address' => "F-5, 1st Floor, Laxmi Woollen Mills Estate,\nDr. E. Moses Road, Shakti Mill Lane, Mahalaxmi,\nMumbai, Maharashtra 400011, India",
            'phones' => [
                '+91-8879792658',
                '+91-8879792659',
            ],
            'email' => 'corp@technovaprintrite.com',
            'google_maps_embed_url' => 'https://www.google.com/maps/embed?origin=mfe&pb=!1m3!2m1!1sTechNova+Printrite+Products+(P)+Limited,+PLOT+NO.-+88,+C2,+MIDC+Rd,+Taloja,+Panvel,+Maharashtra+410208!6i15',
            'google_maps_url' => 'https://maps.app.goo.gl/WgwMPJy9MLgZNgET7?g_st=aw',
        ];
    }

    /**
     * Get the contact page details with defaults applied for any unset values.
     *
     * @return array{
     *     hero_eyebrow: string,
     *     hero_headline: string,
     *     hero_description: string,
     *     form_title: string,
     *     section_title: string,
     *     corporate_address: string,
     *     registered_address: string,
     *     phones: list<string>,
     *     email: string,
     *     google_maps_embed_url: string,
     *     google_maps_url: string,
     * }
     */
    public static function contactInfo(): array
    {
        $defaults = self::defaultContactInfo();

        try {
            if (! Schema::hasTable('site_settings')) {
                return $defaults;
            }

            $keys = [
                self::CONTACT_HERO_EYEBROW_KEY,
                self::CONTACT_HERO_HEADLINE_KEY,
                self::CONTACT_HERO_DESCRIPTION_KEY,
                self::CONTACT_FORM_TITLE_KEY,
                self::CONTACT_SECTION_TITLE_KEY,
                self::CONTACT_CORPORATE_ADDRESS_KEY,
                self::CONTACT_REGISTERED_ADDRESS_KEY,
                self::CONTACT_PHONES_KEY,
                self::CONTACT_EMAIL_KEY,
                self::CONTACT_MAPS_EMBED_URL_KEY,
                self::CONTACT_MAPS_URL_KEY,
            ];

            $settings = static::query()->whereIn('key', $keys)->pluck('value', 'key');

            $phonesRaw = $settings->get(self::CONTACT_PHONES_KEY);
            $phones = $defaults['phones'];
            if ($phonesRaw !== null) {
                $decoded = json_decode((string) $phonesRaw, true);
                if (is_array($decoded)) {
                    $phones = array_values(array_filter(array_map(
                        static fn (mixed $item): string => trim((string) $item),
                        $decoded
                    ), static fn (string $phone): bool => $phone !== ''));
                } else {
                    $phones = self::parsePhoneLines((string) $phonesRaw);
                }
            }

            $resolveString = static function (?string $stored, string $fallback): string {
                $trimmed = trim((string) ($stored ?? ''));

                return $trimmed !== '' ? $trimmed : $fallback;
            };

            return [
                'hero_eyebrow' => $resolveString($settings->get(self::CONTACT_HERO_EYEBROW_KEY), $defaults['hero_eyebrow']),
                'hero_headline' => $resolveString($settings->get(self::CONTACT_HERO_HEADLINE_KEY), $defaults['hero_headline']),
                'hero_description' => $settings->has(self::CONTACT_HERO_DESCRIPTION_KEY)
                    ? trim((string) ($settings->get(self::CONTACT_HERO_DESCRIPTION_KEY) ?? ''))
                    : $defaults['hero_description'],
                'form_title' => $resolveString($settings->get(self::CONTACT_FORM_TITLE_KEY), $defaults['form_title']),
                'section_title' => $resolveString($settings->get(self::CONTACT_SECTION_TITLE_KEY), $defaults['section_title']),
                'corporate_address' => $resolveString($settings->get(self::CONTACT_CORPORATE_ADDRESS_KEY), $defaults['corporate_address']),
                'registered_address' => $resolveString($settings->get(self::CONTACT_REGISTERED_ADDRESS_KEY), $defaults['registered_address']),
                'phones' => $phones !== [] ? $phones : $defaults['phones'],
                'email' => $resolveString($settings->get(self::CONTACT_EMAIL_KEY), $defaults['email']),
                'google_maps_embed_url' => $resolveString($settings->get(self::CONTACT_MAPS_EMBED_URL_KEY), $defaults['google_maps_embed_url']),
                'google_maps_url' => $settings->has(self::CONTACT_MAPS_URL_KEY)
                    ? trim((string) ($settings->get(self::CONTACT_MAPS_URL_KEY) ?? ''))
                    : $defaults['google_maps_url'],
            ];
        } catch (Throwable) {
            return $defaults;
        }
    }

    /**
     * Parse newline-separated phone numbers into a normalized list.
     *
     * @return list<string>
     */
    public static function parsePhoneLines(string $rawPhones): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $rawPhones) ?: [];

        return array_values(array_filter(array_map(
            static fn (string $line): string => trim($line),
            $lines
        ), static fn (string $line): bool => $line !== ''));
    }

    /**
     * Get the testimonials section and page headings with defaults.
     *
     * @return array{
     *     home_eyebrow: string,
     *     home_heading: string,
     *     page_eyebrow: string,
     *     page_heading: string,
     * }
     */
    public static function testimonialsMeta(): array
    {
        $defaults = [
            'home_eyebrow' => 'TESTIMONIALS',
            'home_heading' => 'Real Applications. Customer Experiences.',
            'page_eyebrow' => 'TESTIMONIALS',
            'page_heading' => 'Trusted by Customers. Proven in Applications.',
        ];

        try {
            if (! Schema::hasTable('site_settings')) {
                return $defaults;
            }

            $keys = [
                self::TESTIMONIALS_HOME_EYEBROW_KEY,
                self::TESTIMONIALS_HOME_HEADING_KEY,
                self::TESTIMONIALS_PAGE_EYEBROW_KEY,
                self::TESTIMONIALS_PAGE_HEADING_KEY,
            ];

            $settings = static::query()->whereIn('key', $keys)->pluck('value', 'key');

            $resolveString = static function (?string $stored, string $fallback): string {
                $trimmed = trim((string) ($stored ?? ''));

                return $trimmed !== '' ? $trimmed : $fallback;
            };

            return [
                'home_eyebrow' => $resolveString($settings->get(self::TESTIMONIALS_HOME_EYEBROW_KEY), $defaults['home_eyebrow']),
                'home_heading' => $resolveString($settings->get(self::TESTIMONIALS_HOME_HEADING_KEY), $defaults['home_heading']),
                'page_eyebrow' => $resolveString($settings->get(self::TESTIMONIALS_PAGE_EYEBROW_KEY), $defaults['page_eyebrow']),
                'page_heading' => $resolveString($settings->get(self::TESTIMONIALS_PAGE_HEADING_KEY), $defaults['page_heading']),
            ];
        } catch (Throwable) {
            return $defaults;
        }
    }

    /**
     * Get default hero media configuration for the given page ('home' or 'products').
     *
     * @return array{
     *     mode: string,
     *     single: array{media_type: string, path: string, alt: string},
     *     slides: list<array{media_type: string, path: string, alt: string, headline: string}>
     * }
     */
    public static function defaultHeroMedia(string $page): array
    {
        $isProducts = $page === 'products';

        return [
            'mode' => 'single',
            'single' => [
                'media_type' => 'image',
                'path' => $isProducts ? 'images/product-hero-bg.png' : 'images/hero-bg.jpg',
                'alt' => $isProducts
                    ? 'Polyplex DigiPrint - Print Media for Every Possibility'
                    : 'Polyplex DigiPrint - Built on two legacies. Designed for the future.',
            ],
            'slides' => [],
        ];
    }

    /**
     * Get hero media configuration for the given page ('home' or 'products').
     *
     * @return array{
     *     mode: string,
     *     single: array{media_type: string, path: string, alt: string},
     *     slides: list<array{media_type: string, path: string, alt: string, headline: string}>
     * }
     */
    public static function heroMedia(string $page): array
    {
        $defaults = self::defaultHeroMedia($page);
        $key = $page === 'products' ? self::PRODUCTS_HERO_MEDIA_KEY : self::HOME_HERO_MEDIA_KEY;

        try {
            if (! Schema::hasTable('site_settings')) {
                return $defaults;
            }

            $raw = static::query()->where('key', $key)->value('value');
            if ($raw === null || trim((string) $raw) === '') {
                return $defaults;
            }

            $decoded = json_decode((string) $raw, true);
            if (! is_array($decoded)) {
                return $defaults;
            }

            $mode = ($decoded['mode'] ?? 'single') === 'carousel' ? 'carousel' : 'single';

            $rawSingle = is_array($decoded['single'] ?? null) ? $decoded['single'] : [];
            $singleType = ($rawSingle['media_type'] ?? 'image') === 'video' ? 'video' : 'image';
            $singlePath = trim((string) ($rawSingle['path'] ?? ''));
            $singleAlt = trim((string) ($rawSingle['alt'] ?? ''));

            $slides = [];
            foreach ($decoded['slides'] ?? [] as $rawSlide) {
                if (! is_array($rawSlide)) {
                    continue;
                }
                $path = trim((string) ($rawSlide['path'] ?? ''));
                if ($path === '') {
                    continue;
                }
                $slides[] = [
                    'media_type' => ($rawSlide['media_type'] ?? 'image') === 'video' ? 'video' : 'image',
                    'path' => $path,
                    'alt' => trim((string) ($rawSlide['alt'] ?? '')),
                    'headline' => trim((string) ($rawSlide['headline'] ?? '')),
                ];
            }

            if ($mode === 'carousel' && $slides === []) {
                $mode = 'single';
            }

            return [
                'mode' => $mode,
                'single' => [
                    'media_type' => $singleType,
                    'path' => $singlePath !== '' ? $singlePath : $defaults['single']['path'],
                    'alt' => $singleAlt !== '' ? $singleAlt : $defaults['single']['alt'],
                ],
                'slides' => $slides,
            ];
        } catch (Throwable) {
            return $defaults;
        }
    }

    /**
     * Resolve the configured HR email address for career applications.
     */
    public static function careersHrEmail(): string
    {
        $email = trim((string) self::getValue('careers_hr_email', 'careers@polyplex.com'));

        return $email !== '' ? $email : 'careers@polyplex.com';
    }

    /**
     * Resolve a stored public disk or public-relative media URL.
     */
    public static function resolveMediaUrl(string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }
}
