<?php

namespace Tests\Feature;

use App\Models\SupportPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSupportPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_support_pages(): void
    {
        $page = SupportPage::create([
            'title' => 'Warranty Terms',
            'slug' => 'warranty-terms',
            'is_published' => true,
        ]);

        $this->get('/admin/support-pages')->assertRedirect('/admin/login');
        $this->get('/admin/support-pages/create')->assertRedirect('/admin/login');
        $this->post('/admin/support-pages', ['title' => 'Test'])->assertRedirect('/admin/login');
        $this->get('/admin/support-pages/'.$page->id.'/edit')->assertRedirect('/admin/login');
        $this->put('/admin/support-pages/'.$page->id, ['title' => 'Test'])->assertRedirect('/admin/login');
        $this->delete('/admin/support-pages/'.$page->id)->assertRedirect('/admin/login');
    }

    public function test_admin_dashboard_and_sidebar_include_support_pages(): void
    {
        SupportPage::create([
            'title' => 'Distributor Policy',
            'slug' => 'distributor-policy',
            'is_published' => true,
        ]);

        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Support Pages', false);
        $response->assertSee('Create Support Page', false);
        $response->assertSee('Manage Support Pages', false);
        $response->assertSee(route('admin.support-pages.index'), false);
        $response->assertSee(route('admin.support-pages.create'), false);
    }

    public function test_admin_can_create_support_page_using_terms_design_and_sees_copyable_link(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $createPage = $this->withSession($adminSession)->get(route('admin.support-pages.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('Create Business Support Page', false);
        $createPage->assertSee('Terms &amp; Conditions page design', false);

        $response = $this->withSession($adminSession)->post(route('admin.support-pages.store'), [
            'title' => 'Warranty & Replacement Terms',
            'hero_description' => 'Review our warranty coverage, claim requirements, and replacement conditions for Polyplex DigiPrint media.',
            'is_published' => '1',
            'show_cta' => '1',
            'sections' => [
                [
                    'heading' => '1. Coverage Scope',
                    'body' => "This warranty applies to genuine Polyplex DigiPrint substrates.\n\nCoverage starts from the original invoice date.",
                    'sub_heading' => 'Eligible Conditions',
                    'items' => [
                        ['term' => 'Manufacturing Defects', 'description' => 'Covers coating or dimensional defects verified by our QA team.'],
                        ['term' => '', 'description' => 'Properly stored in original sealed packaging.'],
                    ],
                    'note' => 'Claims must be submitted within 30 days of delivery.',
                ],
            ],
        ]);

        $page = SupportPage::where('slug', 'warranty-replacement-terms')->first();
        $this->assertNotNull($page);

        $expectedUrl = route('support-pages.show', $page->slug);

        $response->assertRedirect(route('admin.support-pages.edit', $page));
        $response->assertSessionHas('created_page_url', $expectedUrl);

        // Follow redirect to verify copyable link UI is shown immediately after creation
        $editResponse = $this->withSession($adminSession)
            ->withSession(['created_page_url' => $expectedUrl])
            ->get(route('admin.support-pages.edit', $page));

        $editResponse->assertStatus(200);
        $editResponse->assertSee('Page Created — Shareable Link Ready', false);
        $editResponse->assertSee('id="support-page-public-url"', false);
        $editResponse->assertSee('value="'.$expectedUrl.'"', false);
        $editResponse->assertSee('id="copy-support-link-btn"', false);
        $editResponse->assertSee('Copy Link', false);

        // Public page renders with the Terms & Conditions hero, content layout, and CTA
        $publicResponse = $this->get($expectedUrl);
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('id="privacy-transparency-hero"', false);
        $publicResponse->assertSee('id="support-page-content"', false);
        $publicResponse->assertSee('Warranty &amp; Replacement Terms', false);
        $publicResponse->assertSee('Review our warranty coverage, claim requirements, and replacement conditions for Polyplex DigiPrint media.');
        $publicResponse->assertSee('1. Coverage Scope');
        $publicResponse->assertSee('This warranty applies to genuine Polyplex DigiPrint substrates.');
        $publicResponse->assertSee('Coverage starts from the original invoice date.');
        $publicResponse->assertSee('Eligible Conditions');
        $publicResponse->assertSee('Manufacturing Defects:');
        $publicResponse->assertSee('Covers coating or dimensional defects verified by our QA team.');
        $publicResponse->assertSee('Properly stored in original sealed packaging.');
        $publicResponse->assertSee('Claims must be submitted within 30 days of delivery.');
        $publicResponse->assertSee('id="contact"', false);
    }

    public function test_admin_support_pages_index_lists_pages_with_copyable_links(): void
    {
        $page = SupportPage::create([
            'title' => 'Shipping & Logistics Policy',
            'slug' => 'shipping-logistics-policy',
            'hero_description' => 'Standard dispatch and transit timelines.',
            'sections' => [
                ['heading' => '1. Dispatch Schedule', 'body' => 'Orders ship within 2 business days.'],
            ],
            'is_published' => true,
        ]);

        $response = $this->withSession(['admin_logged_in' => true])
            ->get(route('admin.support-pages.index'));

        $response->assertStatus(200);
        $response->assertSee('Shipping &amp; Logistics Policy', false);
        $response->assertSee('/support/shipping-logistics-policy', false);
        $response->assertSee('Copy Link', false);
        $response->assertSee($page->publicUrl(), false);
    }

    public function test_admin_can_update_and_unpublish_support_page_and_auto_slugs_stay_unique(): void
    {
        $adminSession = ['admin_logged_in' => true];

        $this->withSession($adminSession)
            ->post(route('admin.support-pages.store'), ['title' => 'Partner Guidelines', 'is_published' => '1'])
            ->assertRedirect();

        $this->withSession($adminSession)
            ->post(route('admin.support-pages.store'), ['title' => 'Partner Guidelines', 'is_published' => '1'])
            ->assertRedirect();

        $first = SupportPage::where('slug', 'partner-guidelines')->first();
        $second = SupportPage::where('slug', 'partner-guidelines-2')->first();

        $this->assertNotNull($first);
        $this->assertNotNull($second);

        $updateResponse = $this->withSession($adminSession)
            ->put(route('admin.support-pages.update', $first), [
                'title' => 'Updated Partner Guidelines',
                'slug' => 'updated-partner-guidelines',
                'hero_description' => 'Updated guidelines text.',
                'is_published' => '0',
                'show_cta' => '0',
                'sections' => [
                    ['heading' => '1. Overview', 'body' => 'Draft only content.'],
                ],
            ]);

        $updateResponse->assertRedirect(route('admin.support-pages.edit', $first));

        $first->refresh();
        $this->assertSame('Updated Partner Guidelines', $first->title);
        $this->assertSame('updated-partner-guidelines', $first->slug);
        $this->assertFalse($first->is_published);
        $this->assertFalse($first->show_cta);

        // Draft pages return 404 publicly
        $this->get(route('support-pages.show', $first->slug))->assertStatus(404);

        // Admin can delete a support page
        $this->withSession($adminSession)
            ->delete(route('admin.support-pages.destroy', $second))
            ->assertRedirect(route('admin.support-pages.index'));

        $this->assertDatabaseMissing('support_pages', ['id' => $second->id]);
    }
}
