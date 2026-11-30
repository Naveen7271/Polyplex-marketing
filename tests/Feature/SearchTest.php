<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\BrandProduct;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the navbar search modal renders live search attributes and suggestions.
     */
    public function test_search_modal_renders_with_live_search_endpoint(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="open-search-btn"', false);
        $response->assertSee('id="search-modal"', false);
        $response->assertSee('id="search-input"', false);
        $response->assertSee('data-search-url="'.route('search').'"', false);
        $response->assertSee('id="search-results-panel"', false);
        $response->assertSee('data-search-tag="Non-Tear Media"', false);
    }

    /**
     * Test that an empty search query returns an empty results payload.
     */
    public function test_empty_search_query_returns_empty_results(): void
    {
        $response = $this->getJson(route('search', ['q' => '   ']));

        $response->assertOk()
            ->assertJson([
                'query' => '',
                'count' => 0,
                'results' => [],
            ]);
    }

    /**
     * Test that searching matches default products, brands, industries, and editorial content.
     */
    public function test_search_matches_default_catalog_industries_and_articles(): void
    {
        $productResponse = $this->getJson(route('search', ['q' => 'Non-Tear Media']));
        $productResponse->assertOk()
            ->assertJsonFragment([
                'title' => 'Non-Tear Media',
                'type' => 'Product',
                'url' => route('products.show', 'non-tear-media'),
            ]);

        $industryResponse = $this->getJson(route('search', ['q' => 'Healthcare']));
        $industryResponse->assertOk()
            ->assertJsonFragment([
                'title' => 'Healthcare',
                'type' => 'Industry',
                'url' => route('industries'),
            ]);

        $newsResponse = $this->getJson(route('search', ['q' => 'Tamil Nadu Print']));
        $newsResponse->assertOk()
            ->assertJsonFragment([
                'title' => 'Tamil Nadu Print & Pack 2026',
                'type' => 'News',
            ]);
    }

    /**
     * Test that searching returns matching database products, brands, and SKUs.
     */
    public function test_search_matches_database_products_brands_and_skus(): void
    {
        $product = Product::create([
            'name' => 'Custom Polymer Media',
            'slug' => 'custom-polymer-media',
            'category' => 'Specialty Substrates',
            'short_description' => 'Engineered matte polymer film',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $brand = Brand::create([
            'name' => 'NovaPro',
            'slug' => 'novapro',
            'subtitle' => 'Industrial Synthetic Film Brand',
        ]);

        BrandProduct::create([
            'brand_id' => $brand->id,
            'name' => 'NovaPro Matte 175',
            'order_code' => 'NP-175',
            'headline' => 'High-opacity synthetic sheet',
            'description' => 'Designed for durable outdoor menus and tags',
            'sort_order' => 1,
        ]);

        $this->getJson(route('search', ['q' => 'Polymer']))
            ->assertOk()
            ->assertJsonFragment([
                'title' => $product->name,
                'type' => 'Product',
                'url' => route('products.show', $product->slug),
            ]);

        $this->getJson(route('search', ['q' => 'NP-175']))
            ->assertOk()
            ->assertJsonFragment([
                'title' => 'NovaPro Matte 175',
                'type' => 'Product Grade',
                'url' => route('products.show', $brand->slug),
            ]);
    }

    /**
     * Test that a non-matching query returns zero results cleanly.
     */
    public function test_search_returns_empty_results_for_unmatched_query(): void
    {
        $response = $this->getJson(route('search', ['q' => 'zzzznonexistentterm999']));

        $response->assertOk()
            ->assertJson([
                'count' => 0,
                'results' => [],
            ]);
    }
}
