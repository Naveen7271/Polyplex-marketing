<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the contact page is accessible and returns HTTP 200.
     */
    public function test_contact_page_is_accessible(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
    }

    /**
     * Test that the /contact-us alias redirects to /contact.
     */
    public function test_contact_us_alias_redirects_to_contact(): void
    {
        $response = $this->get('/contact-us');

        $response->assertRedirect('/contact');
    }

    /**
     * Test that the contact page renders the hero banner with headline and support narrative.
     */
    public function test_contact_page_renders_first_section_hero_and_support_content(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);

        $response->assertSee('id="contact-hero"', false);
        $response->assertSee('POLYPLEX DIGIPRINT SUPPORT');
        $response->assertSee('Let&#039;s Find the Right Media for Your Next Project.', false);
        $response->assertSee('Tell us what you want to print. We will help you take the next step.', false);
    }

    /**
     * Test that the contact page renders the "How Can We Help ?" section and all form fields.
     */
    public function test_contact_page_renders_all_form_fields_matching_design(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);

        $response->assertSee('How Can We Help ?');
        $response->assertSee('id="contact-support-form"', false);

        // Row 1 fields
        $response->assertSee('Full Name*');
        $response->assertSee('name="name"', false);
        $response->assertSee('Company');
        $response->assertSee('name="company"', false);
        $response->assertSee('Email Address*');
        $response->assertSee('name="email"', false);
        $response->assertSee('Phone Number*');
        $response->assertSee('name="phone"', false);

        // Row 2 fields
        $response->assertSee('City*');
        $response->assertSee('name="city"', false);
        $response->assertSee('State*');
        $response->assertSee('name="state"', false);
        $response->assertSee('Country*');
        $response->assertSee('name="country"', false);
        $response->assertSee('Nature of Enquiry*');
        $response->assertSee('name="nature_of_enquiry"', false);

        // Row 3 & Row 4 fields
        $response->assertSee('Product Category');
        $response->assertSee('name="product_category"', false);
        $response->assertSee('Printing Technology');
        $response->assertSee('name="printing_technology"', false);
        $response->assertSee('Application / Requirement*');
        $response->assertSee('name="application_requirement"', false);

        // Message & privacy checkbox & submit button
        $response->assertSee('Need help selecting a product? Include the printer model, print technology, required size or format, and intended application to help us guide you.');
        $response->assertSee('name="message"', false);
        $response->assertSee('name="privacy_agreed"', false);
        $response->assertSee('Privacy Policy', false);
        $response->assertSee('id="contact-submit-btn"', false);
        $response->assertSee('Submit');
    }

    /**
     * Test that valid form submission succeeds and flashes success session message.
     */
    public function test_contact_form_submission_success(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => 'John Doe',
            'company' => 'Acme Print Ltd',
            'email' => 'john@example.com',
            'phone' => '+91 98765 43210',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'country' => 'India',
            'nature_of_enquiry' => 'Sample Request',
            'product_category' => 'Non-Tear Media',
            'printing_technology' => 'Dry Toner Laser',
            'application_requirement' => 'Photobooks',
            'message' => 'Looking for NovaLife synthetic paper samples.',
            'privacy_agreed' => '1',
        ]);

        $response->assertSessionHas('success');
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contact_enquiries', [
            'name' => 'John Doe',
            'company' => 'Acme Print Ltd',
            'email' => 'john@example.com',
            'phone' => '+91 98765 43210',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'country' => 'India',
            'nature_of_enquiry' => 'Sample Request',
            'product_category' => 'Non-Tear Media',
            'printing_technology' => 'Dry Toner Laser',
            'application_requirement' => 'Photobooks',
            'message' => 'Looking for NovaLife synthetic paper samples.',
            'privacy_agreed' => 1,
            'is_read' => 0,
        ]);
    }

    /**
     * Test that invalid form submission returns validation errors.
     */
    public function test_contact_form_submission_validation_errors(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'city' => '',
            'state' => '',
            'country' => '',
            'nature_of_enquiry' => '',
            'application_requirement' => '',
        ]);

        $response->assertSessionHasErrors([
            'name',
            'email',
            'phone',
            'city',
            'state',
            'country',
            'nature_of_enquiry',
            'application_requirement',
            'privacy_agreed',
        ]);
    }

    /**
     * Test that junk, bot honeypot, disposable email, dummy phone, and link-spam submissions are rejected.
     */
    public function test_contact_form_rejects_junk_and_bot_submissions(): void
    {
        // Honeypot filled by bot
        $honeypotResponse = $this->post(route('contact.submit'), [
            'website' => 'https://spam-bot.example',
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+91 98765 43210',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'country' => 'India',
            'nature_of_enquiry' => 'Sample Request',
            'application_requirement' => 'Photobooks',
            'privacy_agreed' => '1',
        ]);
        $honeypotResponse->assertSessionHasErrors(['website']);

        // Junk field values (numbers as name/city, disposable email, dummy phone, unlisted country/nature, URLs in text)
        $junkResponse = $this->post(route('contact.submit'), [
            'name' => '123456',
            'company' => 'https://spam.example',
            'email' => 'junk@mailinator.com',
            'phone' => '1234567890',
            'city' => '99999',
            'state' => 'x',
            'country' => 'Atlantis',
            'nature_of_enquiry' => 'Spam Offer',
            'application_requirement' => 'Visit https://buy-backlinks.example now',
            'message' => 'aaaaaaaaaa https://casino.example',
            'privacy_agreed' => '1',
        ]);

        $junkResponse->assertSessionHasErrors([
            'name',
            'company',
            'email',
            'phone',
            'city',
            'state',
            'country',
            'nature_of_enquiry',
            'application_requirement',
            'message',
        ]);

        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    /**
     * Test that the navbar marks the Contact item as active when on /contact.
     */
    public function test_navbar_highlights_contact_when_active(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('text-[#0E4174] border-[#0E4174] font-medium', false);
    }

    /**
     * Test that the contact page renders the "Our Offices" section cards and corporate office map.
     */
    public function test_contact_page_renders_second_section_details_cards_and_office_map(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);

        $response->assertSee('id="contact-details-section"', false);
        $response->assertSee('Our Offices');

        // Card 1: Corporate Office Address
        $response->assertSee('Corporate Office Address');
        $response->assertSee('Plot No. C2, M.I.D.C. Taloja');
        $response->assertSee('District Raigad, Maharashtra');
        $response->assertSee('410208, India');

        // Card 2: Registered Address
        $response->assertSee('Registered Address');
        $response->assertSee('F-5, 1st Floor, Laxmi Woollen Mills Estate');
        $response->assertSee('Dr. E. Moses Road, Shakti Mill Lane, Mahalaxmi');
        $response->assertSee('Mumbai, Maharashtra 400011, India');

        // Card 3: Phone
        $response->assertSee('Phone');
        $response->assertSee('+91-8879792658');
        $response->assertSee('+91-8879792659');

        // Card 4: Email
        $response->assertSee('Email');
        $response->assertSee('corp@technovaprintrite.com');

        // Corporate Office Location Map Section
        $response->assertSee('Corporate Office Location');
        $response->assertDontSee('contact-corporate-location.png');
        $response->assertSee('<iframe', false);
        $response->assertSee('https://www.google.com/maps/embed?origin=mfe&pb=!1m3!2m1!1sTechNova+Printrite+Products+(P)+Limited,+PLOT+NO.-+88,+C2,+MIDC+Rd,+Taloja,+Panvel,+Maharashtra+410208!6i15');
        $response->assertSee('https://maps.app.goo.gl/WgwMPJy9MLgZNgET7?g_st=aw');
        $response->assertSee('Open in Google Maps');
    }

    /**
     * Test that the contact page renders the last section: Call To Action.
     */
    public function test_contact_page_renders_last_section_cta(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);

        $response->assertSee('Have an Application in Mind? Let’s Find the Right Media.', false);
        $response->assertSee('Share your printing technology, end use and preferred format.', false);
        $response->assertSee('Explore Our Products');
        $response->assertSee('Request Product Guidance');
        $response->assertSee('href="#contact-hero"', false);
    }
}
