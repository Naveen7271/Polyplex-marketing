<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\BrandProduct;
use App\Models\BrandProductCategory;
use App\Models\Product;
use Database\Seeders\BrandSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function adminSession(): array
    {
        return [
            'admin_logged_in' => true,
            'admin_email' => 'admin@polyplex.in',
        ];
    }

    public function test_novalife_page_renders_catalog_section_directly_after_product_features(): void
    {
        $this->seed(BrandSeeder::class);

        $response = $this->get('/novalife');

        $response->assertStatus(200);
        $response->assertSee('id="product-features"', false);
        $response->assertSee('id="brand-products-catalog"', false);
        $response->assertSee('Matte Non-Tear Media');
        $response->assertSee('Gloss Non-Tear Media');
        $response->assertSee('NovaLife Matte 125');
        $response->assertSee('Order code: NLM 125');
        $response->assertSee('HP Indigo');
        $response->assertSee('Dry Toner');
        $response->assertSee('Download Product Information Literature');
        $response->assertSee('Biaxially Oriented Polyester Film');

        $content = $response->getContent();
        $featuresPos = strpos($content, 'id="product-features"');
        $catalogPos = strpos($content, 'id="brand-products-catalog"');
        $this->assertNotFalse($featuresPos);
        $this->assertNotFalse($catalogPos);
        $this->assertGreaterThan($featuresPos, $catalogPos);

        // Ensure /products/novalife alias renders identically
        $this->get('/products/novalife')
            ->assertStatus(200)
            ->assertSee('id="brand-products-catalog"', false)
            ->assertSee('NovaLife Matte 125');
    }

    public function test_novalife_fallback_catalog_renders_even_without_seeded_database(): void
    {
        $response = $this->get('/novalife');

        $response->assertStatus(200);
        $response->assertSee('id="brand-products-catalog"', false);
        $response->assertSee('Matte Non-Tear Media');
        $response->assertSee('NovaLife Matte 125');
    }

    public function test_admin_can_crud_brand_product_categories_and_products_with_literature(): void
    {
        Storage::fake('public');

        $brand = Brand::create([
            'name' => 'NovaSign',
            'slug' => 'novasign',
            'subtitle' => 'Digital Wide Format Media',
            'statement' => 'NovaSign statement banner.',
        ]);

        $brand->features()->create([
            'title' => 'Anti-Curl Construction',
            'description' => 'Stays flat in banner stands.',
            'sort_order' => 1,
        ]);

        // Admin edit page shows catalog management UI
        $this->withSession($this->adminSession())
            ->get(route('admin.brands.edit', $brand))
            ->assertStatus(200)
            ->assertSee('Brand Product Catalog (Categories &amp; Expandable Spec Sheets)', false);

        // Create category
        $this->withSession($this->adminSession())
            ->post(route('admin.brands.product-categories.store', $brand), [
                'name' => 'Canvas Media',
                'sort_order' => 1,
            ])
            ->assertRedirect();

        $category = BrandProductCategory::firstOrFail();
        $this->assertEquals('Canvas Media', $category->name);
        $this->assertEquals('canvas-media', $category->slug);

        // Create product SKU inside category with uploaded PDF literature
        $pdfFile = UploadedFile::fake()->create('amc-345-pc.pdf', 400, 'application/pdf');

        $this->withSession($this->adminSession())
            ->post(route('admin.brands.products.store', $brand), [
                'brand_product_category_id' => $category->id,
                'name' => 'NovaSign Artistic Matte Canvas 345 PC',
                'order_code' => 'AMC 345 PC',
                'tags_text' => 'Eco-solvent, Ultra Violet, Latex',
                'headline' => 'Eco-solvent, UV & Latex Inkjet Printable Canvas',
                'description' => 'Bright white matte canvas with prominent texture.',
                'features_text' => "Bright White Coating: Delivers sharp details.\nWater-Resistant Coating: Protects against moisture.",
                'specifications_text' => "Base | Poly-cotton Canvas (65:35)\nThickness | 18 ± 1 mil",
                'compatibility_notes_text' => 'Compatible with original inks of most eco-solvent, UV and latex printers.',
                'durability_notes_text' => 'Acclimatise media in the printing environment for 24 hours before use.',
                'literature_file' => $pdfFile,
                'sort_order' => 1,
            ])
            ->assertRedirect();

        $product = BrandProduct::firstOrFail();
        $this->assertEquals('NovaSign Artistic Matte Canvas 345 PC', $product->name);
        $this->assertEquals(['Eco-solvent', 'Ultra Violet', 'Latex'], $product->tags);
        $this->assertCount(2, $product->specifications);
        $this->assertStringStartsWith('storage/brand-literature/', (string) $product->literature_url);

        // Public brand page renders dynamic catalog after product-features
        $publicPage = $this->get('/novasign');
        $publicPage->assertStatus(200);
        $publicPage->assertSee('id="brand-products-catalog"', false);
        $publicPage->assertSee('Canvas Media');
        $publicPage->assertSee('NovaSign Artistic Matte Canvas 345 PC');
        $publicPage->assertSee('Order code: AMC 345 PC');
        $publicPage->assertSee('Eco-solvent');
        $publicPage->assertSee('Ultra Violet');
        $publicPage->assertSee('Latex');
        $publicPage->assertSee('Poly-cotton Canvas (65:35)');
        $publicPage->assertSee($product->literature_url, false);

        $html = $publicPage->getContent();
        $this->assertGreaterThan(
            strpos($html, 'id="product-features"'),
            strpos($html, 'id="brand-products-catalog"')
        );

        // Update category and product
        $this->withSession($this->adminSession())
            ->put(route('admin.brands.product-categories.update', [$brand, $category]), [
                'name' => 'Banner Media',
                'sort_order' => 2,
            ])
            ->assertRedirect();

        $this->withSession($this->adminSession())
            ->put(route('admin.brands.products.update', [$brand, $product]), [
                'brand_product_category_id' => $category->id,
                'name' => 'NovaSign Blockout Banner 440',
                'order_code' => 'BB 440',
                'tags_text' => 'Eco-solvent, Latex',
                'remove_literature' => '1',
            ])
            ->assertRedirect();

        $product->refresh();
        $this->assertEquals('NovaSign Blockout Banner 440', $product->name);
        $this->assertNull($product->literature_url);

        $this->get('/novasign')
            ->assertStatus(200)
            ->assertSee('Banner Media')
            ->assertSee('NovaSign Blockout Banner 440')
            ->assertDontSee('NovaSign Artistic Matte Canvas 345 PC');

        // Delete product & category
        $this->withSession($this->adminSession())
            ->delete(route('admin.brands.products.destroy', [$brand, $product]))
            ->assertRedirect();

        $this->assertDatabaseMissing('brand_products', ['id' => $product->id]);

        $this->withSession($this->adminSession())
            ->delete(route('admin.brands.product-categories.destroy', [$brand, $category]))
            ->assertRedirect();

        $this->assertDatabaseMissing('brand_product_categories', ['id' => $category->id]);

        // Once all catalog items are deleted, section is hidden on public page
        $this->get('/novasign')
            ->assertStatus(200)
            ->assertDontSee('id="brand-products-catalog"', false);
    }

    public function test_brand_create_page_shows_all_sections_and_stores_nested_items(): void
    {
        Storage::fake('public');

        $createPage = $this->withSession($this->adminSession())
            ->get(route('admin.brands.create'));

        $createPage->assertStatus(200);
        $createPage->assertSee('1. Brand Profile &amp; Identity', false);
        $createPage->assertSee('2. Brand Page Content (Hero &amp; Narrative)', false);
        $createPage->assertSee('3. Featured Under Products', false);
        $createPage->assertSee('4. Brand Features (FEATURES Section)', false);
        $createPage->assertDontSee('Brand Compatibility (COMPATIBILITY Section)', false);
        $createPage->assertSee('5. Brand Product Catalog (Categories &amp; Expandable Spec Sheets)', false);

        $litPdf = UploadedFile::fake()->create('spec.pdf', 300, 'application/pdf');

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.brands.store'), [
                'name' => 'NovaCreate',
                'slug' => 'novacreate',
                'subtitle' => 'Created Full Brand',
                'statement' => 'Full statement during create.',
                'compatibility_headline' => 'Full compatibility headline.',
                'features' => [
                    [
                        'title' => 'Create Feature One',
                        'description' => 'Created directly on brand create.',
                    ],
                ],
                'product_categories' => [
                    0 => [
                        'name' => 'Canvas Media',
                        'sort_order' => 1,
                    ],
                ],
                'brand_products' => [
                    0 => [
                        'category_index' => '0',
                        'name' => 'NovaCreate Matte Canvas',
                        'order_code' => 'NCMC 345',
                        'tags_text' => 'Eco-solvent, Ultra Violet',
                        'headline' => 'Printable Canvas',
                        'description' => 'Full description.',
                        'features_text' => 'Matte Surface: Crisp reproduction.',
                        'specifications_text' => 'Base | Poly-cotton',
                        'compatibility_notes_text' => 'Works on UV and Eco-solvent printers.',
                        'durability_notes_text' => 'Store at 20-25C.',
                        'literature_file' => $litPdf,
                    ],
                ],
            ]);

        $brand = Brand::where('slug', 'novacreate')->firstOrFail();
        $response->assertRedirect(route('admin.brands.edit', $brand));

        $this->assertCount(1, $brand->features);
        $this->assertCount(0, $brand->compatibilities);
        $this->assertCount(1, $brand->productCategories);
        $this->assertCount(1, $brand->brandProducts);
        $this->assertEquals($brand->productCategories->first()->id, $brand->brandProducts->first()->brand_product_category_id);
        $this->assertStringStartsWith('storage/brand-literature/', (string) $brand->brandProducts->first()->literature_url);

        $this->get('/novacreate')
            ->assertStatus(200)
            ->assertSee('Create Feature One')
            ->assertSee('Canvas Media')
            ->assertSee('NovaCreate Matte Canvas')
            ->assertSee('Order code: NCMC 345');
    }

    public function test_creating_product_redirects_to_edit_page_with_benefits_store_route_defined(): void
    {
        $response = $this->withSession($this->adminSession())
            ->followingRedirects()
            ->post(route('admin.products.store'), [
                'name' => 'Test Redirect Product',
                'slug' => 'test-redirect-product',
                'is_active' => '1',
            ]);

        $product = Product::where('slug', 'test-redirect-product')->firstOrFail();
        $response->assertStatus(200);
        $response->assertSee(route('admin.products.benefits.store', $product), false);
    }

    public function test_newly_created_product_and_brand_urls_work_under_products_root_navbar_footer_and_admin(): void
    {
        // Create a brand without custom slug or url
        $this->withSession($this->adminSession())
            ->post(route('admin.brands.store'), [
                'name' => 'NovaFlex Ultra',
                'subtitle' => 'Flexible Specialty Media',
            ])
            ->assertRedirect();

        $brand = Brand::where('slug', 'novaflex-ultra')->firstOrFail();
        $this->assertEquals('/novaflex-ultra', $brand->url);

        // Create a product without custom slug and link the new brand
        $this->withSession($this->adminSession())
            ->post(route('admin.products.store'), [
                'name' => 'Thermal Laminating Films',
                'is_active' => '1',
                'brand_ids' => [$brand->id],
            ])
            ->assertRedirect();

        $product = Product::where('slug', 'thermal-laminating-films')->firstOrFail();

        // /product redirects to /products
        $this->get('/product')->assertRedirect(route('products'));

        // /products shows both the new product card and the new brand card with generated URLs (and footer links)
        $productsPage = $this->get('/products');
        $productsPage->assertStatus(200);
        $productsPage->assertSee('Thermal Laminating Films');
        $productsPage->assertSee(route('products.show', 'thermal-laminating-films'), false);
        $productsPage->assertSee('Image Coming Soon');
        $productsPage->assertSee('NovaFlex Ultra');
        $productsPage->assertSee('/novaflex-ultra', false);

        // Product page accessible via /products/{slug}, /product/{slug} redirect, and /{slug}
        $this->get('/products/thermal-laminating-films')
            ->assertStatus(200)
            ->assertSee('Thermal Laminating Films')
            ->assertSee('/novaflex-ultra', false);

        $this->get('/product/thermal-laminating-films')
            ->assertRedirect(route('products.show', 'thermal-laminating-films'));

        $this->get('/thermal-laminating-films')
            ->assertStatus(200)
            ->assertSee('Thermal Laminating Films');

        // Brand page accessible via /{slug}, /products/{slug}, and /product/{slug} redirect
        $this->get('/novaflex-ultra')
            ->assertStatus(200)
            ->assertSee('NovaFlex Ultra');

        $this->get('/products/novaflex-ultra')
            ->assertStatus(200)
            ->assertSee('NovaFlex Ultra');

        $this->get('/product/novaflex-ultra')
            ->assertRedirect(route('products.show', 'novaflex-ultra'));

        // Admin index tables display clickable generated URLs
        $this->withSession($this->adminSession())
            ->get(route('admin.products.index'))
            ->assertStatus(200)
            ->assertSee('/products/thermal-laminating-films', false);

        $this->withSession($this->adminSession())
            ->get(route('admin.brands.index'))
            ->assertStatus(200)
            ->assertSee('/novaflex-ultra', false);

        // Footer uses /products/{slug} for both newly created product and newly created brand (matching navbar)
        $homeHtml = $this->get('/')->assertStatus(200)->getContent();
        $footerHtml = substr($homeHtml, (int) strpos($homeHtml, '<footer'));

        $this->assertStringContainsString(
            'href="'.route('products.show', 'thermal-laminating-films').'"',
            $footerHtml
        );
        $this->assertStringContainsString(
            'href="'.route('products.show', 'novaflex-ultra').'"',
            $footerHtml
        );
        $this->assertStringNotContainsString(
            'href="'.url('/novaflex-ultra').'"',
            $footerHtml
        );
        $this->assertStringNotContainsString(
            'href="/novaflex-ultra"',
            $footerHtml
        );
    }

    public function test_products_showcase_section_cards_link_to_product_pages(): void
    {
        $response = $this->get('/')->assertStatus(200);
        $html = $response->getContent();
        $sectionStart = strpos($html, 'id="products"');
        $sectionEnd = strpos($html, '</section>', (int) $sectionStart);
        $sectionHtml = substr($html, (int) $sectionStart, $sectionEnd - (int) $sectionStart);

        $this->assertStringContainsString('href="'.route('products.show', 'non-tear-media').'"', $sectionHtml);
        $this->assertStringContainsString('href="'.route('products.show', 'digital-labels').'"', $sectionHtml);
        $this->assertStringContainsString('href="'.route('products.show', 'inkjet-photo-media').'"', $sectionHtml);
        $this->assertStringNotContainsString('href="#non-tear-media"', $sectionHtml);
        $this->assertStringNotContainsString('href="#digital-labels"', $sectionHtml);
        $this->assertStringNotContainsString('href="#inkjet-photo-media"', $sectionHtml);
    }

    public function test_novalife_compatibility_notes_use_proper_three_level_indentation_only_for_novalife(): void
    {
        $notes = [
            'A. Electrophotography – (ElectroInk and Dry Toner)',
            'Ink: Dry Toner',
            'B. Other Printing Technologies',
            'Hybrid Printing (Offset + Digital)',
            '• Standard Offset Printing',
            '• Flexo Printing',
            'Brands: Konica Minolta | Xerox | Canon imagePRESS | Ricoh | Fujifilm Revoria',
            'Printing Recommendations',
            '• For the best results, use UV inks with an alcohol dampening system.',
        ];

        $categories = [
            [
                'id' => 'novalife-cat',
                'name' => 'Matte Non-Tear Media',
                'items' => [
                    [
                        'id' => 'falcon-200',
                        'name' => 'NovaLife Falcon 200 DS (Falcon 200)',
                        'compatibility_notes' => $notes,
                    ],
                ],
            ],
        ];

        $novalifeView = $this->blade(
            '<x-brand-products-catalog-section :categories="$categories" brand-name="NovaLife" />',
            ['categories' => $categories]
        );

        $novalifeView->assertSee('<li class="ml-0 list-disc">A. Electrophotography – (ElectroInk and Dry Toner)</li>', false);
        $novalifeView->assertSee('<li class="ml-6 list-[circle]">Ink: Dry Toner</li>', false);
        $novalifeView->assertSee('<li class="ml-0 list-disc">B. Other Printing Technologies</li>', false);
        $novalifeView->assertSee('<li class="ml-6 list-[circle]">Hybrid Printing (Offset + Digital)</li>', false);
        $novalifeView->assertSee('<li class="ml-12 list-[circle]">Standard Offset Printing</li>', false);
        $novalifeView->assertSee('<li class="ml-12 list-[circle]">Flexo Printing</li>', false);
        $novalifeView->assertSee('<li class="ml-6 list-[circle]">Brands: Konica Minolta | Xerox | Canon imagePRESS | Ricoh | Fujifilm Revoria</li>', false);
        $novalifeView->assertSee('<li class="ml-6 list-[circle]">Printing Recommendations</li>', false);
        $novalifeView->assertSee('<li class="ml-12 list-[circle]">For the best results, use UV inks with an alcohol dampening system.</li>', false);
        $novalifeView->assertDontSee('• Standard Offset Printing', false);

        // Other brands do not receive NovaLife-specific indentation
        $otherBrandView = $this->blade(
            '<x-brand-products-catalog-section :categories="$categories" brand-name="NovaJet" />',
            ['categories' => $categories]
        );

        $otherBrandView->assertDontSee('ml-6 list-[circle]', false);
        $otherBrandView->assertDontSee('ml-12 list-[circle]', false);
    }
}
