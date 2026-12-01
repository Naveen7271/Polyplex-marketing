<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandProduct;
use App\Models\Product;
use App\Models\ProductApplication;
use App\Models\ProductApplicationCategoryItem;
use App\Support\BlogData;
use App\Support\NewsData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SearchController extends Controller
{
    /**
     * Search across products, brands, SKUs, applications, industries, insights, news, and pages.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if ($query === '') {
            return response()->json([
                'query' => '',
                'count' => 0,
                'results' => [],
            ]);
        }

        $needle = mb_strtolower($query);
        $tokens = array_values(array_filter(
            preg_split('/\s+/', $needle) ?: [],
            static fn (string $token): bool => $token !== ''
        ));

        $candidates = $this->gatherCandidates();
        $scored = [];
        $seenUrls = [];

        foreach ($candidates as $item) {
            $score = $this->scoreItem($item, $needle, $tokens);

            if ($score <= 0) {
                continue;
            }

            $dedupeKey = $item['url'].'|'.$item['title'];
            if (isset($seenUrls[$dedupeKey])) {
                continue;
            }
            $seenUrls[$dedupeKey] = true;

            $scored[] = [
                'score' => $score,
                'title' => $item['title'],
                'subtitle' => $item['subtitle'],
                'type' => $item['type'],
                'url' => $item['url'],
            ];
        }

        usort($scored, static function (array $a, array $b): int {
            return $b['score'] <=> $a['score'];
        });

        $results = array_map(
            static fn (array $item): array => [
                'title' => $item['title'],
                'subtitle' => $item['subtitle'],
                'type' => $item['type'],
                'url' => $item['url'],
            ],
            array_slice($scored, 0, 12)
        );

        return response()->json([
            'query' => $query,
            'count' => count($results),
            'results' => $results,
        ]);
    }

    /**
     * Gather searchable items across database records and static site content.
     *
     * @return list<array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}>
     */
    private function gatherCandidates(): array
    {
        $items = [];

        $this->appendProductCandidates($items);
        $this->appendBrandCandidates($items);
        $this->appendBrandSkuCandidates($items);
        $this->appendApplicationCandidates($items);
        $this->appendIndustryCandidates($items);
        $this->appendEditorialCandidates($items);
        $this->appendPageCandidates($items);

        return $items;
    }

    /**
     * Append product category candidates from the database or default catalog.
     *
     * @param  list<array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}>  $items
     */
    private function appendProductCandidates(array &$items): void
    {
        $dbProducts = collect();

        try {
            if (Schema::hasTable('products')) {
                $dbProducts = Product::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();
            }
        } catch (Throwable) {
            $dbProducts = collect();
        }

        if ($dbProducts->isNotEmpty()) {
            foreach ($dbProducts as $product) {
                $subtitle = $product->short_description ?: ($product->category ?: 'Product Category');
                $items[] = [
                    'title' => (string) $product->name,
                    'subtitle' => Str::limit((string) $subtitle, 110),
                    'type' => 'Product',
                    'url' => route('products.show', $product->slug),
                    'keywords' => implode(' ', array_filter([
                        $product->name,
                        $product->slug,
                        $product->category,
                        $product->short_description,
                        $product->description,
                    ])),
                    'priority' => 50,
                ];
            }

            return;
        }

        foreach ($this->defaultProducts() as $product) {
            $items[] = [
                'title' => $product['name'],
                'subtitle' => $product['subtitle'],
                'type' => 'Product',
                'url' => route('products.show', $product['slug']),
                'keywords' => $product['name'].' '.$product['slug'].' '.$product['subtitle'],
                'priority' => 50,
            ];
        }
    }

    /**
     * Append brand candidates from the database or default catalog.
     *
     * @param  list<array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}>  $items
     */
    private function appendBrandCandidates(array &$items): void
    {
        $dbBrands = collect();

        try {
            if (Schema::hasTable('brands')) {
                $dbBrands = Brand::query()->orderBy('name')->get();
            }
        } catch (Throwable) {
            $dbBrands = collect();
        }

        if ($dbBrands->isNotEmpty()) {
            foreach ($dbBrands as $brand) {
                $subtitle = $brand->subtitle ?: ($brand->badge_description ?: 'Polyplex DigiPrint Brand');
                $items[] = [
                    'title' => (string) $brand->name,
                    'subtitle' => Str::limit((string) $subtitle, 110),
                    'type' => 'Brand',
                    'url' => route('products.show', $brand->slug),
                    'keywords' => implode(' ', array_filter([
                        $brand->name,
                        $brand->slug,
                        $brand->subtitle,
                        $brand->badge_description,
                    ])),
                    'priority' => 45,
                ];
            }

            return;
        }

        foreach ($this->defaultBrands() as $brand) {
            $items[] = [
                'title' => $brand['name'],
                'subtitle' => $brand['subtitle'],
                'type' => 'Brand',
                'url' => route('products.show', $brand['slug']),
                'keywords' => $brand['name'].' '.$brand['slug'].' '.$brand['subtitle'],
                'priority' => 45,
            ];
        }
    }

    /**
     * Append individual brand product SKUs from the database when available.
     *
     * @param  list<array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}>  $items
     */
    private function appendBrandSkuCandidates(array &$items): void
    {
        try {
            if (! Schema::hasTable('brand_products') || ! Schema::hasTable('brands')) {
                return;
            }

            $skus = BrandProduct::with('brand')->orderBy('sort_order')->get();

            foreach ($skus as $sku) {
                if (! $sku->brand) {
                    continue;
                }

                $tags = is_array($sku->tags) ? implode(' ', $sku->tags) : '';
                $subtitleParts = array_filter([
                    $sku->brand->name,
                    $sku->order_code ? 'Code: '.$sku->order_code : null,
                    $sku->headline ?: $sku->description,
                ]);

                $items[] = [
                    'title' => (string) $sku->name,
                    'subtitle' => Str::limit(implode(' · ', $subtitleParts), 110),
                    'type' => 'Product Grade',
                    'url' => route('products.show', $sku->brand->slug),
                    'keywords' => implode(' ', array_filter([
                        $sku->name,
                        $sku->order_code,
                        $sku->headline,
                        $sku->description,
                        $tags,
                        $sku->brand->name,
                    ])),
                    'priority' => 35,
                ];
            }
        } catch (Throwable) {
            // Skip database SKUs when database is unavailable
        }
    }

    /**
     * Append application candidates from the database and preset catalog.
     *
     * @param  list<array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}>  $items
     */
    private function appendApplicationCandidates(array &$items): void
    {
        $hasDbApplications = false;

        try {
            if (Schema::hasTable('product_applications') && Schema::hasTable('products')) {
                $apps = ProductApplication::with('product')->get();
                foreach ($apps as $app) {
                    if (! $app->product || ! $app->product->is_active) {
                        continue;
                    }
                    $hasDbApplications = true;
                    $items[] = [
                        'title' => (string) $app->title,
                        'subtitle' => $app->product->name.' — '.Str::limit((string) $app->description, 85),
                        'type' => 'Application',
                        'url' => route('products.show', $app->product->slug),
                        'keywords' => $app->title.' '.$app->description.' '.$app->product->name,
                        'priority' => 30,
                    ];
                }
            }

            if (Schema::hasTable('product_application_category_items') && Schema::hasTable('product_application_categories')) {
                $catItems = ProductApplicationCategoryItem::with('category.product')->get();
                foreach ($catItems as $catItem) {
                    $product = $catItem->category?->product;
                    if (! $product || ! $product->is_active) {
                        continue;
                    }
                    $hasDbApplications = true;
                    $items[] = [
                        'title' => (string) $catItem->title,
                        'subtitle' => $product->name.' · '.$catItem->category->title,
                        'type' => 'Application',
                        'url' => route('products.show', $product->slug),
                        'keywords' => $catItem->title.' '.$catItem->category->title.' '.$product->name,
                        'priority' => 28,
                    ];
                }
            }
        } catch (Throwable) {
            $hasDbApplications = false;
        }

        if ($hasDbApplications) {
            return;
        }

        foreach ($this->defaultApplications() as $app) {
            $items[] = [
                'title' => $app['title'],
                'subtitle' => $app['subtitle'],
                'type' => 'Application',
                'url' => route('products.show', $app['product_slug']),
                'keywords' => $app['title'].' '.$app['subtitle'].' '.$app['product_slug'],
                'priority' => 28,
            ];
        }
    }

    /**
     * Append industry sector candidates.
     *
     * @param  list<array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}>  $items
     */
    private function appendIndustryCandidates(array &$items): void
    {
        $industries = [
            ['title' => 'Commercial Printing', 'subtitle' => 'Brochures, catalogues, menus, and presentation print media'],
            ['title' => 'Photography and Imaging', 'subtitle' => 'Portraits, photobooks, wedding albums, and archival photo prints'],
            ['title' => 'Publishing and Printing', 'subtitle' => 'Short-run books, journals, and editorial publications'],
            ['title' => 'Advertising and Marketing', 'subtitle' => 'Posters, promotional displays, and branded campaign print'],
            ['title' => 'Packaging and Labelling', 'subtitle' => 'Self-adhesive digital labels and packaging media'],
            ['title' => 'Retail and Point-of-Sale', 'subtitle' => 'Shelf talkers, window graphics, and in-store displays'],
            ['title' => 'Healthcare', 'subtitle' => 'Medical workflows, records, and durable diagnostic labels'],
            ['title' => 'Education', 'subtitle' => 'Classroom charts, teaching kits, certificates, and labels'],
            ['title' => 'Office and Corporate', 'subtitle' => 'Business stationery, ID cards, binders, and documentation'],
            ['title' => 'Logistics and Supply Chain', 'subtitle' => 'Barcode labels, shipping tags, and inventory tracking'],
            ['title' => 'Architecture, Engineering and Construction', 'subtitle' => 'CAD drawings, blueprints, and GIS reprographic media'],
            ['title' => 'Textile and Garments', 'subtitle' => 'Pattern plotting, apparel tags, and durable garment labels'],
            ['title' => 'Signage and Visual Communication', 'subtitle' => 'Indoor and outdoor wide-format signage and displays'],
            ['title' => 'Manufacturing and Industrial', 'subtitle' => 'Equipment warning labels, asset tags, and shop-floor manuals'],
        ];

        foreach ($industries as $industry) {
            $items[] = [
                'title' => $industry['title'],
                'subtitle' => $industry['subtitle'],
                'type' => 'Industry',
                'url' => route('industries'),
                'keywords' => $industry['title'].' '.$industry['subtitle'],
                'priority' => 25,
            ];
        }
    }

    /**
     * Append blog posts and news & events candidates.
     *
     * @param  list<array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}>  $items
     */
    private function appendEditorialCandidates(array &$items): void
    {
        foreach (BlogData::all() as $post) {
            $tags = is_array($post['tags'] ?? null) ? implode(' ', $post['tags']) : '';
            $intro = is_array($post['intro'] ?? null) ? implode(' ', $post['intro']) : '';
            $items[] = [
                'title' => (string) ($post['title'] ?? ''),
                'subtitle' => Str::limit((string) ($post['excerpt'] ?? ''), 110),
                'type' => 'Insight',
                'url' => route('blog.show', (string) ($post['slug'] ?? '')),
                'keywords' => ($post['title'] ?? '').' '.($post['excerpt'] ?? '').' '.$tags.' '.$intro,
                'priority' => 20,
            ];
        }

        foreach (NewsData::all() as $article) {
            $tags = is_array($article['tags'] ?? null) ? implode(' ', $article['tags']) : '';
            $items[] = [
                'title' => (string) ($article['title'] ?? ''),
                'subtitle' => (string) ($article['date'] ?? 'News & Events'),
                'type' => 'News',
                'url' => route('news.show', (string) ($article['slug'] ?? '')),
                'keywords' => ($article['title'] ?? '').' '.($article['date'] ?? '').' '.$tags,
                'priority' => 20,
            ];
        }
    }

    /**
     * Append core site page candidates.
     *
     * @param  list<array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}>  $items
     */
    private function appendPageCandidates(array &$items): void
    {
        $pages = [
            ['title' => 'All Products & Print Media', 'subtitle' => 'Explore our complete synthetic paper and print media portfolio', 'url' => route('products'), 'keywords' => 'products catalog substrates media'],
            ['title' => 'About Polyplex DigiPrint', 'subtitle' => 'Joint venture between Polyplex and TechNova — legacy and capabilities', 'url' => route('about'), 'keywords' => 'about us company legacy technova polyplex'],
            ['title' => 'Industries We Serve', 'subtitle' => 'Discover print solutions tailored by industry sector', 'url' => route('industries'), 'keywords' => 'industries sectors applications'],
            ['title' => 'Insights & News', 'subtitle' => 'Technical articles, print guides, exhibitions, and events', 'url' => route('blog'), 'keywords' => 'blog insights news events newsletter'],
            ['title' => 'Careers at Polyplex DigiPrint', 'subtitle' => 'Make your mark — explore teams and opportunities', 'url' => route('careers'), 'keywords' => 'careers jobs openings hiring team'],
            ['title' => 'Contact Us & Sample Enquiries', 'subtitle' => 'Get in touch for product samples, technical support, or business enquiries', 'url' => route('contact'), 'keywords' => 'contact support enquiry sample quote'],
            ['title' => 'Customer Testimonials', 'subtitle' => 'Stories and feedback from print professionals and customers', 'url' => route('testimonials'), 'keywords' => 'testimonials reviews customers'],
            ['title' => 'Privacy & Transparency', 'subtitle' => 'Privacy policy, terms of use, and compliance documents', 'url' => route('privacy-transparency'), 'keywords' => 'privacy policy terms transparency legal'],
        ];

        foreach ($pages as $page) {
            $items[] = [
                'title' => $page['title'],
                'subtitle' => $page['subtitle'],
                'type' => 'Page',
                'url' => $page['url'],
                'keywords' => $page['title'].' '.$page['subtitle'].' '.$page['keywords'],
                'priority' => 15,
            ];
        }
    }

    /**
     * Score how well an item matches the query; returns 0 when it does not match.
     *
     * @param  array{title: string, subtitle: string, type: string, url: string, keywords: string, priority: int}  $item
     * @param  list<string>  $tokens
     */
    private function scoreItem(array $item, string $needle, array $tokens): int
    {
        $title = mb_strtolower($item['title']);
        $keywords = mb_strtolower($item['keywords']);
        $haystack = $title.' '.$keywords;

        foreach ($tokens as $token) {
            if (! str_contains($haystack, $token)) {
                return 0;
            }
        }

        $score = $item['priority'];

        if ($title === $needle) {
            $score += 200;
        } elseif (str_starts_with($title, $needle)) {
            $score += 120;
        } elseif (str_contains($title, $needle)) {
            $score += 80;
        } elseif (str_contains($keywords, $needle)) {
            $score += 40;
        } else {
            $score += 20;
        }

        return $score;
    }

    /**
     * Default product categories when the database is unavailable or unseeded.
     *
     * @return list<array{slug: string, name: string, subtitle: string}>
     */
    private function defaultProducts(): array
    {
        return [
            ['slug' => 'non-tear-media', 'name' => 'Non-Tear Media', 'subtitle' => 'Durable tear-resistant synthetic print media'],
            ['slug' => 'gloss-art-paper-media', 'name' => 'Gloss Art Paper Media', 'subtitle' => 'High-gloss coated media for commercial brochures and catalogues'],
            ['slug' => 'inkjet-photo-media', 'name' => 'Inkjet Photo Media', 'subtitle' => 'Gallery-grade archival substrates for high-fidelity photo prints'],
            ['slug' => 'digital-labels', 'name' => 'Digital Labels', 'subtitle' => 'Self-adhesive digital press label substrates'],
            ['slug' => 'multi-purpose-labels', 'name' => 'Multi-Purpose Labels', 'subtitle' => 'Versatile adhesive labels for office, retail, and logistics'],
            ['slug' => 'digital-wide-format-media', 'name' => 'Digital Wide-Format Media', 'subtitle' => 'Indoor and outdoor signage, banner, and display media'],
            ['slug' => 'reprographic-media', 'name' => 'Reprographic Media', 'subtitle' => 'Technical plotting, CAD, GIS, and engineering drafting films'],
            ['slug' => 'polyester-offset-plates', 'name' => 'Polyester Offset Plates', 'subtitle' => 'Fast-imaging polyester plates for commercial offset printing'],
            ['slug' => 'laser-and-inkjet-positive-films', 'name' => 'Laser and Inkjet Positive Films', 'subtitle' => 'High-density screen exposure and pre-press positive films'],
        ];
    }

    /**
     * Default brand list when the database is unavailable or unseeded.
     *
     * @return list<array{slug: string, name: string, subtitle: string}>
     */
    private function defaultBrands(): array
    {
        return [
            ['slug' => 'novalife', 'name' => 'NovaLife', 'subtitle' => 'Durable non-tear polyester and gloss art media'],
            ['slug' => 'novajet', 'name' => 'NovaJet', 'subtitle' => 'Inkjet photo, canvas, wide-format, and reprographic media'],
            ['slug' => 'saraprint', 'name' => 'Saraprint', 'subtitle' => 'Specialty print substrates and offset solutions'],
            ['slug' => 'novastick', 'name' => 'NovaStick', 'subtitle' => 'Self-adhesive digital label films'],
            ['slug' => 'novasign', 'name' => 'NovaSign', 'subtitle' => 'Digital wide-format signage and display media'],
            ['slug' => 'novacad', 'name' => 'NovaCad', 'subtitle' => 'CAD and technical reprographic plotting media'],
            ['slug' => 'novadom', 'name' => 'NovaDom', 'subtitle' => 'Polyester offset plate solutions'],
            ['slug' => 'novasharp', 'name' => 'NovaSharp', 'subtitle' => 'High-density laser positive films'],
            ['slug' => 'polijet', 'name' => 'PoliJet', 'subtitle' => 'Inkjet polyester offset plates'],
            ['slug' => 'posijet', 'name' => 'PosiJet', 'subtitle' => 'Inkjet positive screen-making films'],
            ['slug' => 'novatrace', 'name' => 'NovaTrace', 'subtitle' => 'Reprographic drafting and tracing films'],
        ];
    }

    /**
     * Default application items when database applications are not seeded.
     *
     * @return list<array{title: string, subtitle: string, product_slug: string}>
     */
    private function defaultApplications(): array
    {
        return [
            ['title' => 'Wedding & Photo Albums', 'subtitle' => 'Tear-resistant layflat album pages and high-definition prints', 'product_slug' => 'non-tear-media'],
            ['title' => 'Menus & Hospitality Collateral', 'subtitle' => 'Waterproof, wipe-clean restaurant menus and table tent cards', 'product_slug' => 'non-tear-media'],
            ['title' => 'Commercial Brochures & Catalogues', 'subtitle' => 'High-gloss presentation and marketing print media', 'product_slug' => 'gloss-art-paper-media'],
            ['title' => 'Product & Packaging Labels', 'subtitle' => 'Durable self-adhesive labels for bottles, jars, and retail packs', 'product_slug' => 'digital-labels'],
            ['title' => 'Logistics & Barcode Tags', 'subtitle' => 'Weatherproof luggage tags, shipping labels, and tracking media', 'product_slug' => 'multi-purpose-labels'],
            ['title' => 'Indoor & Outdoor Signage', 'subtitle' => 'Wide-format posters, retail banners, and display graphics', 'product_slug' => 'digital-wide-format-media'],
            ['title' => 'CAD Drawings & Blueprints', 'subtitle' => 'Dimensionally stable technical plotting and GIS films', 'product_slug' => 'reprographic-media'],
            ['title' => 'Commercial Offset Plate Imaging', 'subtitle' => 'Cost-effective polyester plates for short-to-medium offset runs', 'product_slug' => 'polyester-offset-plates'],
            ['title' => 'Screen Printing Positives', 'subtitle' => 'High optical density films for sharp screen exposures', 'product_slug' => 'laser-and-inkjet-positive-films'],
        ];
    }
}
