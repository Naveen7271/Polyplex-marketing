<?php

namespace Tests\Feature;

use Tests\TestCase;

class CareersPageTest extends TestCase
{
    /**
     * Test that the careers page is accessible and renders the hero section.
     */
    public function test_careers_page_is_accessible_and_renders_hero_section(): void
    {
        $response = $this->get('/careers');

        $response->assertStatus(200);

        // Verify the tag and animated headline
        $response->assertSee('CAREERS', false);
        $response->assertSee('Make your mark.', false);
        $response->assertSee('data-words="mark.|move.|impact.|career."', false);
        $response->assertSee('class="tw__box"', false);
        $response->assertSee('class="tw__word">mark.<', false);

        // Verify subheadline, description, and CTA button
        $response->assertSee('Build Your Future with Polyplex DigiPrint.', false);
        $response->assertSee('At Polyplex DigiPrint, we value curiosity, collaboration, accountability and customer commitment.', false);
        $response->assertSee('View Open Positions', false);

        // Verify hero section container ID
        $response->assertSee('id="careers-hero"', false);

        // Verify presence of the 5 team images
        $response->assertSee('team-1.jpg', false);
        $response->assertSee('team-2.jpg', false);
        $response->assertSee('team-3.jpg', false);
        $response->assertSee('team-4.jpg', false);
        $response->assertSee('team-5.jpg', false);
    }

    /**
     * Test that the careers page renders the full-width stats bar and current opportunities notice.
     */
    public function test_careers_page_renders_stats_bar_and_empty_opportunities_notice(): void
    {
        $response = $this->get('/careers');

        $response->assertStatus(200);

        // Verify red stat bar numbers and labels
        $response->assertSee('09', false);
        $response->assertSee('Manufacturing Locations', false);
        $response->assertSee('02', false);
        $response->assertSee('R&amp;D Facilities', false);
        $response->assertSee('12', false);
        $response->assertSee('Distribution &amp; Convention Centres', false);

        // Verify opportunities intro and empty notice
        $response->assertSee('id="open-positions"', false);
        $response->assertSee('Our teams bring together different perspectives to solve real customer and application challenges.', false);
        $response->assertSee('There are no roles listed at present. Please revisit this page for future opportunities.', false);
    }

    /**
     * Test that the open positions listing section is hidden for now.
     */
    public function test_careers_page_hides_open_positions_section_for_now(): void
    {
        $response = $this->get('/careers');

        $response->assertStatus(200);
        $response->assertDontSee('Account Manager', false);
        $response->assertDontSee('id="career-resume-modal"', false);
    }

    /**
     * Test that /career alias redirects to /careers.
     */
    public function test_career_alias_redirects_to_careers(): void
    {
        $response = $this->get('/career');

        $response->assertRedirect('/careers');
    }
}
