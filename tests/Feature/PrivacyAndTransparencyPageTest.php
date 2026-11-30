<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrivacyAndTransparencyPageTest extends TestCase
{
    public function test_old_privacy_policy_and_terms_of_use_routes_are_removed(): void
    {
        $this->get('/privacy-policy')->assertStatus(404);
        $this->get('/privacy')->assertStatus(404);
        $this->get('/terms-of-use')->assertStatus(404);
        $this->get('/terms')->assertStatus(404);
    }

    public function test_privacy_and_transparency_page_renders_hero_and_all_13_sections(): void
    {
        $response = $this->get('/privacy-and-transparency');

        $response->assertStatus(200);
        $response->assertSee('id="privacy-transparency-hero"', false);
        $response->assertSee('id="privacy-transparency-content"', false);
        $response->assertSee('Privacy &amp; Transparency', false);
        $response->assertSee('Understand how we handle information and website use. Your trust matters.');
        $response->assertSee('1. Information we collect');
        $response->assertSee('2. How we use your information');
        $response->assertSee('3. Legal basis for processing');
        $response->assertSee('4. Sharing of information');
        $response->assertSee('5. Cookies and website tracking');
        $response->assertSee('6. Data security');
        $response->assertSee('7. Data retention');
        $response->assertSee('8. External links');
        $response->assertSee('9. Your privacy rights');
        $response->assertSee('10. Personal data breaches');
        $response->assertSee('11. Changes to this privacy policy');
        $response->assertSee('12. Contact us');
        $response->assertSee('13. Product-page Qualification note');
        $response->assertSee('Product selection, availability and suitability may vary by grade and application.');
    }

    public function test_privacy_transparency_alias_redirects_and_footer_and_contact_link_to_new_page(): void
    {
        $this->get('/privacy-transparency')
            ->assertRedirect(route('privacy-transparency'));

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee(route('privacy-transparency'), false);
        $home->assertSee('Privacy Policy');
        $home->assertSee('Terms of Use');
        $home->assertDontSee('/privacy-policy', false);
        $home->assertDontSee('/terms-of-use', false);

        $contact = $this->get('/contact');
        $contact->assertStatus(200);
        $contact->assertSee(route('privacy-transparency'), false);
    }
}
