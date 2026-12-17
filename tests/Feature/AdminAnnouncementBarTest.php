<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAnnouncementBarTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_announcement_admin_routes(): void
    {
        $this->get('/admin/announcement')->assertRedirect('/admin/login');
        $this->put('/admin/announcement', [
            'is_enabled' => '1',
            'text' => 'Test announcement',
        ])->assertRedirect('/admin/login');
    }

    public function test_announcement_bar_is_hidden_by_default_on_public_pages(): void
    {
        $this->get('/')->assertStatus(200)->assertDontSee('id="site-announcement-bar"', false);
        $this->get(route('about'))->assertStatus(200)->assertDontSee('id="site-announcement-bar"', false);
    }

    public function test_admin_dashboard_and_sidebar_include_announcement_bar_link(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $response = $this->withSession($adminSession)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Announcement Bar', false);
        $response->assertSee(route('admin.announcement.edit'), false);

        SiteSetting::setValue(SiteSetting::ANNOUNCEMENT_ENABLED_KEY, '1');
        SiteSetting::setValue(SiteSetting::ANNOUNCEMENT_TEXT_KEY, 'New synthetic paper grades launched.');

        $activeResponse = $this->withSession($adminSession)->get('/admin');
        $activeResponse->assertStatus(200);
        $activeResponse->assertSee('On', false);

        $editResponse = $this->withSession($adminSession)->get(route('admin.announcement.edit'));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Active on Website', false);
    }

    public function test_admin_can_enable_and_edit_announcement_bar_and_it_renders_above_navbar(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $response = $this->withSession($adminSession)->put(route('admin.announcement.update'), [
            'is_enabled' => '1',
            'text' => 'Visit Polyplex DigiPrint at PrintPack India 2027 — Hall 4, Stall B12!',
        ]);

        $response->assertRedirect(route('admin.announcement.edit'));
        $response->assertSessionHas('success');

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('id="site-announcement-bar"', false);
        $homeResponse->assertSee('announcement-marquee__track', false);
        $homeResponse->assertSee('Visit Polyplex DigiPrint at PrintPack India 2027 — Hall 4, Stall B12!');

        $html = $homeResponse->getContent();
        $barPosition = strpos($html, 'id="site-announcement-bar"');
        $headerPosition = strpos($html, '<header');

        $this->assertNotFalse($barPosition);
        $this->assertNotFalse($headerPosition);
        $this->assertLessThan($headerPosition, $barPosition);

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('Visit Polyplex DigiPrint at PrintPack India 2027 — Hall 4, Stall B12!');

        $this->get(route('products'))
            ->assertStatus(200)
            ->assertSee('Visit Polyplex DigiPrint at PrintPack India 2027 — Hall 4, Stall B12!');
    }

    public function test_admin_can_turn_off_announcement_bar_while_preserving_text(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        SiteSetting::setValue(SiteSetting::ANNOUNCEMENT_ENABLED_KEY, '1');
        SiteSetting::setValue(SiteSetting::ANNOUNCEMENT_TEXT_KEY, 'Scheduled maintenance this Sunday.');

        $response = $this->withSession($adminSession)->put(route('admin.announcement.update'), [
            'is_enabled' => '0',
            'text' => 'Scheduled maintenance this Sunday.',
        ]);

        $response->assertRedirect(route('admin.announcement.edit'));
        $response->assertSessionHas('success');

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('id="site-announcement-bar"', false)
            ->assertDontSee('Scheduled maintenance this Sunday.');

        $this->withSession($adminSession)
            ->get(route('admin.announcement.edit'))
            ->assertStatus(200)
            ->assertSee('Scheduled maintenance this Sunday.')
            ->assertSee('Currently Hidden');
    }

    public function test_enabling_announcement_bar_requires_non_empty_text(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $response = $this->withSession($adminSession)
            ->from(route('admin.announcement.edit'))
            ->put(route('admin.announcement.update'), [
                'is_enabled' => '1',
                'text' => '   ',
            ]);

        $response->assertRedirect(route('admin.announcement.edit'));
        $response->assertSessionHasErrors(['text']);
    }

    public function test_announcement_text_is_html_escaped_on_public_website(): void
    {
        SiteSetting::setValue(SiteSetting::ANNOUNCEMENT_ENABLED_KEY, '1');
        SiteSetting::setValue(SiteSetting::ANNOUNCEMENT_TEXT_KEY, '<script>alert(1)</script> Special Offer');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt; Special Offer', false);
    }
}
