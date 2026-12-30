<?php

namespace Tests\Feature;

use App\Models\CareerJob;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCareerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest cannot access admin careers management routes.
     */
    public function test_guest_is_redirected_from_admin_careers(): void
    {
        $this->get('/admin/careers')->assertRedirect('/admin/login');
        $this->get('/admin/careers/create')->assertRedirect('/admin/login');
        $this->put('/admin/careers/hr-email', ['hr_email' => 'hr@polyplex.com'])->assertRedirect('/admin/login');
    }

    /**
     * Test admin dashboard and sidebar include Careers.
     */
    public function test_admin_dashboard_and_sidebar_include_careers(): void
    {
        CareerJob::create([
            'title' => 'Account Manager',
            'slug' => 'account-manager',
            'is_published' => true,
        ]);

        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Careers', false);
        $response->assertSee('Manage Careers (1)', false);
        $response->assertSee(route('admin.careers.index'), false);
    }

    /**
     * Test admin can configure HR email and create a job posting rendered on /careers.
     */
    public function test_admin_can_configure_hr_email_and_create_job_posting(): void
    {
        $hrResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->put(route('admin.careers.hr-email.update'), [
                'hr_email' => 'talent@polyplexdigiprint.com',
            ]);

        $hrResponse->assertRedirect(route('admin.careers.index'));
        $this->assertSame('talent@polyplexdigiprint.com', SiteSetting::careersHrEmail());

        $storeResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->post(route('admin.careers.store'), [
                'title' => 'Account Manager',
                'summary' => 'Primary point of contact for assigned clients.',
                'responsibilities_text' => "• Build and maintain strong client relationships.\n- Manage project timelines and deliverables.",
                'qualifications_text' => "2–4 years of experience in client servicing.\nStrong project management skills.",
                'benefits_text' => "Dynamic and creative workplace.\nOpportunities for professional growth.",
                'is_published' => '1',
                'sort_order' => 1,
            ]);

        $job = CareerJob::where('slug', 'account-manager')->firstOrFail();
        $storeResponse->assertRedirect(route('admin.careers.edit', $job));

        $this->assertSame([
            'Build and maintain strong client relationships.',
            'Manage project timelines and deliverables.',
        ], $job->responsibilities);

        // Public /careers page renders open positions, closed initially, with HR mailto link
        $publicResponse = $this->get(route('careers'));
        $publicResponse->assertOk();
        $publicResponse->assertSee('Open Positions', false);
        $publicResponse->assertSee('Account Manager', false);
        $publicResponse->assertSee('Primary point of contact for assigned clients.', false);
        $publicResponse->assertSee('Build and maintain strong client relationships.', false);
        $publicResponse->assertSee('2–4 years of experience in client servicing.', false);
        $publicResponse->assertSee('Dynamic and creative workplace.', false);
        $publicResponse->assertSee('aria-expanded="false"', false);
        $publicResponse->assertSee('career-job-body hidden', false);
        $publicResponse->assertSee('mailto:talent@polyplexdigiprint.com?subject=Application%20for%20Account%20Manager', false);
        $publicResponse->assertDontSee('There are no roles listed at present.', false);
    }

    /**
     * Test admin can update and delete a job posting, and unpublishing restores empty notice.
     */
    public function test_admin_can_update_and_delete_job_posting(): void
    {
        $job = CareerJob::create([
            'title' => 'Production Manager',
            'slug' => 'production-manager',
            'summary' => 'Lead manufacturing workflows.',
            'is_published' => true,
        ]);

        $updateResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->put(route('admin.careers.update', $job), [
                'title' => 'Senior Production Manager',
                'slug' => 'senior-production-manager',
                'summary' => 'Lead plant operations.',
                'is_published' => '0',
                'sort_order' => 2,
            ]);

        $updateResponse->assertRedirect(route('admin.careers.edit', $job));
        $job->refresh();
        $this->assertSame('Senior Production Manager', $job->title);
        $this->assertFalse($job->is_published);

        // When no published jobs exist, /careers shows the empty opportunities notice
        $publicResponse = $this->get(route('careers'));
        $publicResponse->assertOk();
        $publicResponse->assertDontSee('Senior Production Manager', false);
        $publicResponse->assertSee('There are no roles listed at present. Please revisit this page for future opportunities.', false);

        // Delete
        $deleteResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->delete(route('admin.careers.destroy', $job));

        $deleteResponse->assertRedirect(route('admin.careers.index'));
        $this->assertDatabaseMissing('career_jobs', ['id' => $job->id]);
    }
}
