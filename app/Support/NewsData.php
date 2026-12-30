<?php

namespace App\Support;

use App\Models\NewsEvent;
use Illuminate\Support\Facades\Schema;
use Throwable;

class NewsData
{
    /**
     * Get all published news and event articles.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        try {
            if (Schema::hasTable('news_events') && NewsEvent::query()->exists()) {
                $items = [];
                $records = NewsEvent::query()
                    ->where('is_published', true)
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->get();

                foreach ($records as $record) {
                    $items[$record->slug] = $record->toViewArray();
                }

                return $items;
            }
        } catch (Throwable) {
            return self::defaultItems();
        }

        return self::defaultItems();
    }

    /**
     * Get published news and event items formatted for card grids.
     *
     * @return list<array<string, mixed>>
     */
    public static function cards(): array
    {
        return array_values(self::all());
    }

    /**
     * Get the featured published news item, falling back to the first published item.
     *
     * @return array<string, mixed>|null
     */
    public static function featured(): ?array
    {
        try {
            if (Schema::hasTable('news_events') && NewsEvent::query()->exists()) {
                $featured = NewsEvent::query()
                    ->where('is_published', true)
                    ->where('is_featured', true)
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->first();

                if (! $featured) {
                    $featured = NewsEvent::query()
                        ->where('is_published', true)
                        ->orderBy('sort_order')
                        ->orderByDesc('id')
                        ->first();
                }

                return $featured?->toViewArray();
            }
        } catch (Throwable) {
            $defaults = array_values(self::defaultItems());

            return $defaults[0] ?? null;
        }

        $defaults = array_values(self::defaultItems());

        return $defaults[0] ?? null;
    }

    /**
     * Find a specific published news article by slug.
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
            if (Schema::hasTable('news_events') && NewsEvent::query()->exists()) {
                $record = NewsEvent::query()
                    ->where('slug', $normalized)
                    ->where('is_published', true)
                    ->first();

                return $record?->toViewArray();
            }
        } catch (Throwable) {
            $defaults = self::defaultItems();

            return $defaults[$normalized] ?? null;
        }

        $defaults = self::defaultItems();

        return $defaults[$normalized] ?? null;
    }

    /**
     * Default static news and event articles used before database seeding.
     *
     * @return array<string, array<string, mixed>>
     */
    private static function defaultItems(): array
    {
        return [
            'tamil-nadu-print-and-pack-2026' => [
                'id' => 1,
                'slug' => 'tamil-nadu-print-and-pack-2026',
                'date' => 'NOV 2026',
                'card_date' => '02–04 October 2026 | Codissia Trade Fair Centre, Coimbatore, Tamil Nadu',
                'title' => 'Tamil Nadu Print & Pack 2026',
                'excerpt' => 'Polyplex DigiPrint participated in Tamil Nadu Print & Pack 2026, held from 02–04 October 2026 at Codissia Trade Fair Centre, Coimbatore, Tamil Nadu.',
                'image' => 'images/blog/news-tamil-nadu-featured.jpg',
                'card_image' => 'images/news-1-tamil-nadu.png',
                'image_alt' => 'Tamil Nadu Print & Pack 2026 Polyplex DigiPrint Exhibition Pavilion',
                'alt' => 'Tamil Nadu Print & Pack 2026 exhibition booth crowd',
                'tags' => [
                    'Print Media',
                    'Printing Industry',
                    'Printing Materials',
                    'Digital Printing',
                    'Printing Applications',
                ],
                'likes_count' => 96,
                'is_featured' => true,
                'sections' => [
                    [
                        'heading' => 'Connecting with the Printing & Packaging Industry',
                        'paragraphs' => [
                            'Polyplex DigiPrint marked its presence at Tamil Nadu Print & Pack 2026, held from 02 to 04 October 2026 at the Codissia Trade Fair Centre, Coimbatore, Tamil Nadu. The event brings together businesses and professionals from the printing and packaging industry, providing an opportunity to explore industry developments, exchange knowledge and connect with stakeholders across the sector.',
                        ],
                    ],
                    [
                        'heading' => 'Exploring Industry Developments',
                        'paragraphs' => [
                            'With printing technologies and packaging requirements continuing to evolve, industry exhibitions offer an important platform to understand emerging trends, discover new possibilities and engage with developments shaping the sector. Tamil Nadu Print & Pack 2026 provides an opportunity to connect with the wider industry and explore the changing landscape of print and packaging applications.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'Tamil Nadu Print & Pack 2026',
                            'Dates' => '02–04 October 2026',
                            'Venue' => 'Codissia Trade Fair Centre, Coimbatore, Tamil Nadu',
                            'Stall' => 'A-5',
                        ],
                    ],
                ],
            ],
            'loupe-india-2026-toray' => [
                'id' => 2,
                'slug' => 'loupe-india-2026-toray',
                'date' => 'OCT 2026',
                'card_date' => '14–16 October 2026 | Bombay Exhibition Centre, NESCO, Mumbai',
                'title' => 'Loupe India 2026 – Toray',
                'excerpt' => 'Connecting with the Printing Industry',
                'image' => 'images/news-2-loupe-toray.png',
                'card_image' => 'images/news-2-loupe-toray.png',
                'image_alt' => 'Loupe India 2026 Toray Exhibition Floor',
                'alt' => 'Loupe India 2026 Toray trade show floor',
                'tags' => [
                    'Printing Industry',
                    'Commercial Printing',
                    'Synthetic Substrates',
                    'Print Media',
                ],
                'likes_count' => 64,
                'is_featured' => false,
                'sections' => [
                    [
                        'heading' => 'Connecting with the Printing Industry',
                        'paragraphs' => [
                            'Polyplex DigiPrint took part in Loupe India 2026 in collaboration with Toray, bringing forward advanced synthetic substrates and specialized media designed for modern commercial press environments. The summit offered print professionals firsthand insights into high-durability print materials.',
                        ],
                    ],
                    [
                        'heading' => 'Exploring High-Fidelity Substrates',
                        'paragraphs' => [
                            'As printing equipment becomes faster and more precise, synthetic substrates must match that performance with superior dimensional stability, tear resistance, and instant ink receptivity.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'Loupe India 2026 – Toray',
                            'Dates' => '14–16 October 2026',
                            'Venue' => 'Bombay Exhibition Centre, NESCO, Mumbai',
                            'Stall' => 'B-12',
                        ],
                    ],
                ],
            ],
            'loupe-india-2026-asahi' => [
                'id' => 3,
                'slug' => 'loupe-india-2026-asahi',
                'date' => 'OCT 2026',
                'card_date' => '14–16 October 2026 | Bombay Exhibition Centre, NESCO, Mumbai',
                'title' => 'Loupe India 2026 – Asahi',
                'excerpt' => 'Connecting with the Printing Industry',
                'image' => 'images/news-3-loupe-asahi.png',
                'card_image' => 'images/news-3-loupe-asahi.png',
                'image_alt' => 'Loupe India 2026 Asahi Technical Pavilion',
                'alt' => 'Loupe India 2026 Asahi discussion booth',
                'tags' => [
                    'Printing Industry',
                    'Flexo Printing',
                    'Packaging Materials',
                    'Non-Tear Paper',
                ],
                'likes_count' => 58,
                'is_featured' => false,
                'sections' => [
                    [
                        'heading' => 'Connecting with the Printing Industry',
                        'paragraphs' => [
                            'Showcasing sustainable and resilient print media at Loupe India 2026 alongside Asahi, Polyplex DigiPrint demonstrated how modern synthetic papers and film substrates enhance label converting, flexographic operations, and packaging applications.',
                        ],
                    ],
                    [
                        'heading' => 'Advancing Packaging & Labelling Solutions',
                        'paragraphs' => [
                            'The event hosted technical discussions on water-washable plates, ink adhesion on synthetic polymers, and reducing scrap rates during continuous web runs.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'Loupe India 2026 – Asahi',
                            'Dates' => '14–16 October 2026',
                            'Venue' => 'Bombay Exhibition Centre, NESCO, Mumbai',
                            'Stall' => 'C-08',
                        ],
                    ],
                ],
            ],
            'digital-yatra-2026-delhi' => [
                'id' => 4,
                'slug' => 'digital-yatra-2026-delhi',
                'date' => 'SEPT 2026',
                'card_date' => '22–24 September 2026 | Pragati Maidan, New Delhi',
                'title' => 'Digital Yatra 2026, Delhi',
                'excerpt' => 'Bringing Digital Printing Professionals Together',
                'image' => 'images/news-4-digital-yatra-delhi.png',
                'card_image' => 'images/news-4-digital-yatra-delhi.png',
                'image_alt' => 'Digital Yatra 2026 Delhi Keynote Presentation',
                'alt' => 'Digital Yatra 2026 Delhi presenter with microphone',
                'tags' => [
                    'Digital Printing',
                    'Commercial Printing',
                    'Print Media',
                    'Industry Events',
                ],
                'likes_count' => 79,
                'is_featured' => false,
                'sections' => [
                    [
                        'heading' => 'Bringing Digital Printing Professionals Together',
                        'paragraphs' => [
                            'Digital Yatra 2026 in New Delhi united digital press owners, designers, and converters to explore the frontier of digital printing substrates, on-demand personalization, and high-opacity non-tear papers.',
                        ],
                    ],
                    [
                        'heading' => 'Accelerating Digital Transformation in Print',
                        'paragraphs' => [
                            'Presentations highlighted short-run packaging, photo book grade synthetic media, and heat-stabilized polyester films engineered to withstand high fuser temperatures without warping.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'Digital Yatra 2026, Delhi',
                            'Dates' => '22–24 September 2026',
                            'Venue' => 'Pragati Maidan, New Delhi',
                            'Stall' => 'Hall 4, Stall 22',
                        ],
                    ],
                ],
            ],
            'media-expo-2026' => [
                'id' => 5,
                'slug' => 'media-expo-2026',
                'date' => 'SEPT 2026',
                'card_date' => '10–12 September 2026 | India Expo Centre & Mart, Greater Noida, Delhi NCR',
                'title' => 'Media Expo 2026',
                'excerpt' => 'Connecting with the Media & Printing Industry',
                'image' => 'images/news-5-media-expo.png',
                'card_image' => 'images/news-5-media-expo.png',
                'image_alt' => 'Media Expo 2026 Exhibition Floor',
                'alt' => 'Media Expo 2026 attendee crowd',
                'tags' => [
                    'Signage',
                    'Large Format Printing',
                    'Advertising Media',
                    'Print Media',
                ],
                'likes_count' => 112,
                'is_featured' => false,
                'sections' => [
                    [
                        'heading' => 'Connecting with the Media & Printing Industry',
                        'paragraphs' => [
                            'Media Expo 2026 was a vibrant gathering for the advertising, signage, and display industry. Polyplex DigiPrint demonstrated its premier range of backlit films, roll-up banner media, and self-adhesive graphics films.',
                        ],
                    ],
                    [
                        'heading' => 'Innovations for Visual Communications',
                        'paragraphs' => [
                            'Attendees experienced live test prints showcasing extreme color vibrancy, scratch resistance, and uniform light diffusion across wide-format solvent, eco-solvent, UV, and latex printers.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'Media Expo 2026',
                            'Dates' => '10–12 September 2026',
                            'Venue' => 'India Expo Centre & Mart, Greater Noida, Delhi NCR',
                            'Stall' => 'Hall 3, Stall H-15',
                        ],
                    ],
                ],
            ],
            'digital-yatra-2026-kolhapur' => [
                'id' => 6,
                'slug' => 'digital-yatra-2026-kolhapur',
                'date' => 'AUG 2026',
                'card_date' => '26–28 August 2026 | Pavilion Ground, Kolhapur, Maharashtra',
                'title' => 'Digital Yatra 2026, Kolhapur',
                'excerpt' => 'TechNova Imaging Systems organised Digital Yatra 2026 in Kolhapur to highlight innovations.',
                'image' => 'images/news-6-digital-yatra-kolhapur.png',
                'card_image' => 'images/news-6-digital-yatra-kolhapur.png',
                'image_alt' => 'Digital Yatra 2026 Kolhapur Nikon and TechNova Pavilion',
                'alt' => 'Digital Yatra 2026 Kolhapur Nikon pavilion display',
                'tags' => [
                    'Regional Printing',
                    'Digital Printing',
                    'Printing Innovations',
                    'Synthetic Paper',
                ],
                'likes_count' => 51,
                'is_featured' => false,
                'sections' => [
                    [
                        'heading' => 'Highlighting Innovations in Western India',
                        'paragraphs' => [
                            'TechNova Imaging Systems organised Digital Yatra 2026 in Kolhapur to highlight innovations and equip regional commercial print businesses with state-of-the-art synthetic media solutions.',
                        ],
                    ],
                    [
                        'heading' => 'Empowering Regional Print Hubs',
                        'paragraphs' => [
                            'Demonstrations highlighted affordable, premium-quality synthetic papers for certificates, wedding albums, restaurant menus, and industrial tagging.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'Digital Yatra 2026, Kolhapur',
                            'Dates' => '26–28 August 2026',
                            'Venue' => 'Pavilion Ground, Kolhapur, Maharashtra',
                            'Stall' => 'TechNova & Nikon Pavilion',
                        ],
                    ],
                ],
            ],
        ];
    }
}
