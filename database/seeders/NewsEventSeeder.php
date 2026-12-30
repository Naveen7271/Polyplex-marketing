<?php

namespace Database\Seeders;

use App\Models\NewsEvent;
use Illuminate\Database\Seeder;

class NewsEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'slug' => 'tamil-nadu-print-and-pack-2026',
                'title' => 'Tamil Nadu Print & Pack 2026',
                'date_label' => 'NOV 2026',
                'event_dates_venue' => '02–04 October 2026 | Codissia Trade Fair Centre, Coimbatore, Tamil Nadu',
                'excerpt' => 'Polyplex DigiPrint participated in Tamil Nadu Print & Pack 2026, held from 02–04 October 2026 at Codissia Trade Fair Centre, Coimbatore, Tamil Nadu.',
                'image' => 'images/blog/news-tamil-nadu-featured.jpg',
                'card_image' => 'images/news-1-tamil-nadu.png',
                'image_alt' => 'Tamil Nadu Print & Pack 2026 Polyplex DigiPrint Exhibition Pavilion',
                'tags' => [
                    'Print Media',
                    'Printing Industry',
                    'Printing Materials',
                    'Digital Printing',
                    'Printing Applications',
                ],
                'likes_count' => 96,
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1,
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
            [
                'slug' => 'loupe-india-2026-toray',
                'title' => 'Loupe India 2026 – Toray',
                'date_label' => 'OCT 2026',
                'event_dates_venue' => '14–16 October 2026 | Bombay Exhibition Centre, NESCO, Mumbai',
                'excerpt' => 'Connecting with the Printing Industry',
                'image' => 'images/news-2-loupe-toray.png',
                'card_image' => 'images/news-2-loupe-toray.png',
                'image_alt' => 'Loupe India 2026 Toray Exhibition Floor',
                'tags' => [
                    'Printing Industry',
                    'Commercial Printing',
                    'Synthetic Substrates',
                    'Print Media',
                ],
                'likes_count' => 64,
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 2,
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
            [
                'slug' => 'loupe-india-2026-asahi',
                'title' => 'Loupe India 2026 – Asahi',
                'date_label' => 'OCT 2026',
                'event_dates_venue' => '14–16 October 2026 | Bombay Exhibition Centre, NESCO, Mumbai',
                'excerpt' => 'Connecting with the Printing Industry',
                'image' => 'images/news-3-loupe-asahi.png',
                'card_image' => 'images/news-3-loupe-asahi.png',
                'image_alt' => 'Loupe India 2026 Asahi Technical Pavilion',
                'tags' => [
                    'Printing Industry',
                    'Flexo Printing',
                    'Packaging Materials',
                    'Non-Tear Paper',
                ],
                'likes_count' => 58,
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 3,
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
            [
                'slug' => 'digital-yatra-2026-delhi',
                'title' => 'Digital Yatra 2026, Delhi',
                'date_label' => 'SEPT 2026',
                'event_dates_venue' => '22–24 September 2026 | Pragati Maidan, New Delhi',
                'excerpt' => 'Bringing Digital Printing Professionals Together',
                'image' => 'images/news-4-digital-yatra-delhi.png',
                'card_image' => 'images/news-4-digital-yatra-delhi.png',
                'image_alt' => 'Digital Yatra 2026 Delhi Keynote Presentation',
                'tags' => [
                    'Digital Printing',
                    'Commercial Printing',
                    'Print Media',
                    'Industry Events',
                ],
                'likes_count' => 79,
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 4,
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
            [
                'slug' => 'media-expo-2026',
                'title' => 'Media Expo 2026',
                'date_label' => 'SEPT 2026',
                'event_dates_venue' => '10–12 September 2026 | India Expo Centre & Mart, Greater Noida, Delhi NCR',
                'excerpt' => 'Connecting with the Media & Printing Industry',
                'image' => 'images/news-5-media-expo.png',
                'card_image' => 'images/news-5-media-expo.png',
                'image_alt' => 'Media Expo 2026 Exhibition Floor',
                'tags' => [
                    'Signage',
                    'Large Format Printing',
                    'Advertising Media',
                    'Print Media',
                ],
                'likes_count' => 112,
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 5,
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
            [
                'slug' => 'digital-yatra-2026-kolhapur',
                'title' => 'Digital Yatra 2026, Kolhapur',
                'date_label' => 'AUG 2026',
                'event_dates_venue' => '26–28 August 2026 | Pavilion Ground, Kolhapur, Maharashtra',
                'excerpt' => 'TechNova Imaging Systems organised Digital Yatra 2026 in Kolhapur to highlight innovations.',
                'image' => 'images/news-6-digital-yatra-kolhapur.png',
                'card_image' => 'images/news-6-digital-yatra-kolhapur.png',
                'image_alt' => 'Digital Yatra 2026 Kolhapur Nikon and TechNova Pavilion',
                'tags' => [
                    'Regional Printing',
                    'Digital Printing',
                    'Printing Innovations',
                    'Synthetic Paper',
                ],
                'likes_count' => 51,
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 6,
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
            [
                'slug' => 'printpack-india-summit-2026',
                'title' => 'PrintPack India Summit 2026',
                'date_label' => 'AUG 2026',
                'event_dates_venue' => '12–14 August 2026 | Pragati Maidan, New Delhi',
                'excerpt' => 'Highlighting Next-Gen Substrates for High-Speed Commercial Presses',
                'image' => 'images/news-1-tamil-nadu.jpg',
                'card_image' => 'images/news-1-tamil-nadu.jpg',
                'image_alt' => 'PrintPack India Summit industry session',
                'tags' => [
                    'Printing Industry',
                    'Commercial Printing',
                    'Print Media',
                ],
                'likes_count' => 42,
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 7,
                'sections' => [
                    [
                        'heading' => 'Connecting with the Printing & Packaging Industry',
                        'paragraphs' => [
                            'Polyplex DigiPrint showcased next-generation synthetic substrates engineered for high-speed commercial presses at PrintPack India Summit 2026.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'PrintPack India Summit 2026',
                            'Dates' => '12–14 August 2026',
                            'Venue' => 'Pragati Maidan, New Delhi',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'packaging-innovations-forum-mumbai',
                'title' => 'Packaging Innovations Forum, Mumbai',
                'date_label' => 'JULY 2026',
                'event_dates_venue' => '18–20 July 2026 | Jio World Convention Centre, Mumbai',
                'excerpt' => 'Showcasing Sustainable Non-Tear Synthetic Media Alternatives',
                'image' => 'images/news-2-loupe-toray.jpg',
                'card_image' => 'images/news-2-loupe-toray.jpg',
                'image_alt' => 'Packaging Innovations Forum showcase',
                'tags' => [
                    'Packaging Materials',
                    'Non-Tear Paper',
                    'Sustainable Printing',
                ],
                'likes_count' => 38,
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 8,
                'sections' => [
                    [
                        'heading' => 'Showcasing Sustainable Non-Tear Synthetic Media Alternatives',
                        'paragraphs' => [
                            'Industry leaders gathered at the Jio World Convention Centre in Mumbai to explore recyclable, tear-resistant synthetic media alternatives for modern packaging.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'Packaging Innovations Forum, Mumbai',
                            'Dates' => '18–20 July 2026',
                            'Venue' => 'Jio World Convention Centre, Mumbai',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'digital-label-expo-asia',
                'title' => 'Digital Label Expo Asia',
                'date_label' => 'JUNE 2026',
                'event_dates_venue' => '24–26 June 2026 | India Expo Centre, Greater Noida',
                'excerpt' => 'Demonstrating Self-Adhesive Films for Modern Digital Label Presses',
                'image' => 'images/news-3-loupe-asahi.jpg',
                'card_image' => 'images/news-3-loupe-asahi.jpg',
                'image_alt' => 'Digital Label Expo presentation',
                'tags' => [
                    'Self-Adhesive Films',
                    'Digital Printing',
                    'Label Converting',
                ],
                'likes_count' => 45,
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 9,
                'sections' => [
                    [
                        'heading' => 'Demonstrating Self-Adhesive Films for Modern Digital Label Presses',
                        'paragraphs' => [
                            'Polyplex DigiPrint demonstrated high-performance self-adhesive films tailored for modern digital label presses at Digital Label Expo Asia.',
                        ],
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            'Event' => 'Digital Label Expo Asia',
                            'Dates' => '24–26 June 2026',
                            'Venue' => 'India Expo Centre, Greater Noida',
                        ],
                    ],
                ],
            ],
        ];

        foreach ($items as $item) {
            NewsEvent::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
