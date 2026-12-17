<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactInfoTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_contact_info_admin_routes(): void
    {
        $this->get('/admin/contact-info')->assertRedirect('/admin/login');
        $this->put('/admin/contact-info', [
            'section_title' => 'Our Offices',
        ])->assertRedirect('/admin/login');
    }

    public function test_admin_dashboard_and_sidebar_include_contact_info_link(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $response = $this->withSession($adminSession)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Contact Info', false);
        $response->assertSee('Edit Contact Info', false);
        $response->assertSee(route('admin.contact-info.edit'), false);
    }

    public function test_admin_can_view_and_update_contact_information_reflected_on_contact_page(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $editPage = $this->withSession($adminSession)->get(route('admin.contact-info.edit'));
        $editPage->assertStatus(200);
        $editPage->assertSee('POLYPLEX DIGIPRINT SUPPORT');
        $editPage->assertSee('How Can We Help ?');
        $editPage->assertSee('Our Offices');
        $editPage->assertSee('Plot No. C2, M.I.D.C. Taloja');
        $editPage->assertSee('corp@technovaprintrite.com');

        $updateResponse = $this->withSession($adminSession)->put(route('admin.contact-info.update'), [
            'hero_eyebrow' => 'DIGIPRINT TECHNICAL DESK',
            'hero_headline' => 'Custom Print Substrates for Every Press.',
            'hero_description' => 'Reach out to our application engineers for custom media guidance and sample kits.',
            'form_title' => 'Send Us Your Requirement',
            'section_title' => 'Global & Regional Offices',
            'corporate_address' => "Tower B, Tech Park,\nNoida, Uttar Pradesh\n201301, India",
            'registered_address' => "Unit 12, Business Bay,\nLower Parel, Mumbai\n400013, India",
            'phones' => "+91-9811122233\n+91-9844455566",
            'email' => 'support@polyplexdigiprint.com',
            'google_maps_embed_url' => 'https://www.google.com/maps/embed?pb=custom-office',
            'google_maps_url' => 'https://maps.google.com/?q=Noida',
        ]);

        $updateResponse->assertRedirect(route('admin.contact-info.edit'));
        $updateResponse->assertSessionHas('success');

        $contactResponse = $this->get(route('contact'));
        $contactResponse->assertStatus(200);
        $contactResponse->assertSee('DIGIPRINT TECHNICAL DESK');
        $contactResponse->assertSee('Custom Print Substrates for Every Press.');
        $contactResponse->assertSee('Reach out to our application engineers for custom media guidance and sample kits.');
        $contactResponse->assertSee('Send Us Your Requirement');
        $contactResponse->assertSee('Global &amp; Regional Offices', false);
        $contactResponse->assertSee('Tower B, Tech Park,');
        $contactResponse->assertSee('201301, India');
        $contactResponse->assertSee('Unit 12, Business Bay,');
        $contactResponse->assertSee('400013, India');
        $contactResponse->assertSee('href="tel:+919811122233"', false);
        $contactResponse->assertSee('+91-9811122233');
        $contactResponse->assertSee('href="tel:+919844455566"', false);
        $contactResponse->assertSee('+91-9844455566');
        $contactResponse->assertSee('href="mailto:support@polyplexdigiprint.com"', false);
        $contactResponse->assertSee('support@polyplexdigiprint.com');
        $contactResponse->assertSee('src="https://www.google.com/maps/embed?pb=custom-office"', false);
        $contactResponse->assertSee('href="https://maps.google.com/?q=Noida"', false);

        // Old default values should no longer appear
        $contactResponse->assertDontSee('Plot No. C2, M.I.D.C. Taloja');
        $contactResponse->assertDontSee('corp@technovaprintrite.com');
    }

    public function test_contact_info_update_validates_fields(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $response = $this->withSession($adminSession)
            ->from(route('admin.contact-info.edit'))
            ->put(route('admin.contact-info.update'), [
                'hero_eyebrow' => '',
                'hero_headline' => '',
                'hero_description' => '',
                'form_title' => '',
                'section_title' => '',
                'corporate_address' => '',
                'registered_address' => '',
                'phones' => "   \n  ",
                'email' => 'invalid-email',
                'google_maps_embed_url' => 'javascript:alert(1)',
                'google_maps_url' => 'not-a-url',
            ]);

        $response->assertRedirect(route('admin.contact-info.edit'));
        $response->assertSessionHasErrors([
            'hero_eyebrow',
            'hero_headline',
            'form_title',
            'section_title',
            'corporate_address',
            'registered_address',
            'phones',
            'email',
            'google_maps_embed_url',
            'google_maps_url',
        ]);
    }

    public function test_contact_information_is_html_escaped_on_contact_page(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $this->withSession($adminSession)->put(route('admin.contact-info.update'), [
            'hero_eyebrow' => 'POLYPLEX DIGIPRINT SUPPORT',
            'hero_headline' => "Let's Find the Right Media for Your Next Project.",
            'hero_description' => 'Sample description',
            'form_title' => 'How Can We Help ?',
            'section_title' => 'Our Offices',
            'corporate_address' => "<script>alert('xss')</script>\nMumbai",
            'registered_address' => 'Registered Line 1',
            'phones' => '+91-1234567890',
            'email' => 'info@example.com',
            'google_maps_embed_url' => 'https://www.google.com/maps/embed?pb=safe',
            'google_maps_url' => '',
        ])->assertRedirect(route('admin.contact-info.edit'));

        $response = $this->get(route('contact'));
        $response->assertStatus(200);
        $response->assertDontSee("<script>alert('xss')</script>", false);
        $response->assertSee('&lt;script&gt;alert(&#039;xss&#039;)&lt;/script&gt;', false);
    }
}
