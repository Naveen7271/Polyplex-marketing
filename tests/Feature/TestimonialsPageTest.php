<?php

namespace Tests\Feature;

use Tests\TestCase;

class TestimonialsPageTest extends TestCase
{
    /**
     * Test that clicking 'View More' on the home page points to the testimonials route.
     */
    public function test_home_page_view_more_links_to_testimonials_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('testimonials'));
        $response->assertSee('View More');
    }

    /**
     * Test that the testimonials page renders the revised dark gradient header and customer testimonials.
     */
    public function test_testimonials_page_renders_successfully(): void
    {
        $response = $this->get(route('testimonials'));

        $response->assertStatus(200);

        // Verify Hero Header
        $response->assertSee('id="testimonials-hero"', false);
        $response->assertSee('TESTIMONIALS');
        $response->assertSee('Trusted by Customers. Proven in Applications.');

        // Verify Testimonial 1
        $response->assertSee('DBM-350M Booklet making system from Duplo has helped me eliminate human labour for the collation process.');
        $response->assertSee('Chetan Purshottam Gautam&#039;s', false);
        $response->assertSee('Bangalore');
        $response->assertSee('avatar-chetan.png');

        // Verify Testimonial 2
        $response->assertSee('We acquired Duplo DDC 810 embellishment set-up, Konica Minolta digital press');
        $response->assertSee('Partha Sarathi Mondal');
        $response->assertSee('Sri Jagannath Digital World, Bhubaneshwar');
        $response->assertSee('avatar-partha.png');

        // Verify Testimonial 3
        $response->assertSee('We have been able to keep maximum uptime for our CB, LST03 JWEI digital cutting tables');
        $response->assertSee('Ramesh Babu');
        $response->assertSee('Xpress Digital, Hyderabad');

        // Verify Testimonial 4
        $response->assertSee('Five years of quality service from TechNova with KM devices gave me the confidence');
        $response->assertSee('CP Devnath');
        $response->assertSee('Digital Colour Press');

        // Verify CTA Section
        $response->assertSee('Have an Application in Mind? Let’s Find the Right Media.', false);
        $response->assertSee('Explore Our Products');
    }
}
