<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminTestimonialTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_testimonial_admin_routes(): void
    {
        $testimonial = Testimonial::create([
            'author' => 'Test Author',
            'company' => 'Test Co',
            'quote' => 'Great print quality.',
            'is_featured' => true,
            'is_active' => true,
        ]);

        $this->get('/admin/testimonials')->assertRedirect('/admin/login');
        $this->get('/admin/testimonials/create')->assertRedirect('/admin/login');
        $this->post('/admin/testimonials', ['author' => 'A', 'quote' => 'B'])->assertRedirect('/admin/login');
        $this->get('/admin/testimonials/'.$testimonial->id.'/edit')->assertRedirect('/admin/login');
        $this->put('/admin/testimonials/'.$testimonial->id, ['author' => 'A', 'quote' => 'B'])->assertRedirect('/admin/login');
        $this->delete('/admin/testimonials/'.$testimonial->id)->assertRedirect('/admin/login');
        $this->put('/admin/testimonials/headers', ['home_heading' => 'X'])->assertRedirect('/admin/login');
    }

    public function test_admin_index_seeds_default_testimonials_and_dashboard_links_exist(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $dashboard = $this->withSession($adminSession)->get('/admin');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Testimonials', false);
        $dashboard->assertSee('Manage Testimonials', false);
        $dashboard->assertSee(route('admin.testimonials.index'), false);

        $index = $this->withSession($adminSession)->get(route('admin.testimonials.index'));
        $index->assertStatus(200);
        $index->assertSee('Partha Sarathi Mondal');
        $index->assertSee('Ramesh Babu');
        $index->assertSee('CP Devnath');
        $this->assertEquals(4, Testimonial::count());
    }

    public function test_admin_can_update_testimonial_section_headings(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $response = $this->withSession($adminSession)->put(route('admin.testimonials.headers.update'), [
            'home_eyebrow' => 'CLIENT STORIES',
            'home_heading' => 'Trusted Across Digital Print Labs.',
            'page_eyebrow' => 'CUSTOMER VOICES',
            'page_heading' => 'Proven Results on Every Press.',
        ]);

        $response->assertRedirect(route('admin.testimonials.index'));
        $response->assertSessionHas('success');

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('CLIENT STORIES');
        $home->assertSee('Trusted Across Digital Print Labs.');

        $page = $this->get(route('testimonials'));
        $page->assertStatus(200);
        $page->assertSee('CUSTOMER VOICES');
        $page->assertSee('Proven Results on Every Press.');
    }

    public function test_admin_can_create_edit_and_delete_testimonial_with_avatar_upload(): void
    {
        Storage::fake('public');
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $avatarFile = UploadedFile::fake()->image('customer.png');

        $createResponse = $this->withSession($adminSession)->post(route('admin.testimonials.store'), [
            'author' => 'Vikram Nair',
            'company' => 'Kochi Print Studio',
            'quote' => 'NovaLife synthetic sheets deliver sharp colour reproduction.',
            'avatar_file' => $avatarFile,
            'is_featured' => '1',
            'is_active' => '1',
            'sort_order' => 1,
        ]);

        $createResponse->assertRedirect(route('admin.testimonials.index'));
        $createResponse->assertSessionHas('success');

        $testimonial = Testimonial::where('author', 'Vikram Nair')->first();
        $this->assertNotNull($testimonial);
        $this->assertSame('VN', $testimonial->initials);
        $this->assertTrue($testimonial->is_featured);
        $this->assertTrue($testimonial->is_active);
        $this->assertStringStartsWith('storage/testimonials/', (string) $testimonial->avatar);
        Storage::disk('public')->assertExists(Str::after((string) $testimonial->avatar, 'storage/'));

        // Featured & active: visible on both home page and testimonials page
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Vikram Nair')
            ->assertSee('NovaLife synthetic sheets deliver sharp colour reproduction.')
            ->assertSee($testimonial->avatar);

        $this->get(route('testimonials'))
            ->assertStatus(200)
            ->assertSee('Vikram Nair')
            ->assertSee('Kochi Print Studio');

        // Edit: unfeature from home page (with a featured fallback or second testimonial present)
        Testimonial::create([
            'author' => 'Featured Peer',
            'company' => 'Delhi Press',
            'quote' => 'Consistent substrate thickness.',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $updateResponse = $this->withSession($adminSession)->put(route('admin.testimonials.update', $testimonial), [
            'author' => 'Vikram Nair Updated',
            'company' => 'Kochi Print Studio',
            'quote' => 'Updated quote text for Vikram.',
            'is_featured' => '0',
            'is_active' => '1',
            'sort_order' => 5,
        ]);

        $updateResponse->assertRedirect(route('admin.testimonials.index'));

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Featured Peer')
            ->assertDontSee('Vikram Nair Updated');

        $this->get(route('testimonials'))
            ->assertStatus(200)
            ->assertSee('Vikram Nair Updated')
            ->assertSee('Updated quote text for Vikram.');

        // Hide testimonial completely
        $this->withSession($adminSession)->put(route('admin.testimonials.update', $testimonial), [
            'author' => 'Vikram Nair Updated',
            'company' => 'Kochi Print Studio',
            'quote' => 'Updated quote text for Vikram.',
            'is_featured' => '0',
            'is_active' => '0',
            'sort_order' => 5,
        ])->assertRedirect(route('admin.testimonials.index'));

        $this->get(route('testimonials'))
            ->assertStatus(200)
            ->assertDontSee('Vikram Nair Updated');

        // Delete testimonial and clean up uploaded file
        $storedPath = Str::after((string) $testimonial->avatar, 'storage/');
        $this->withSession($adminSession)->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_deleting_all_testimonials_does_not_reseed_defaults(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $this->withSession($adminSession)->get(route('admin.testimonials.index'))->assertStatus(200);
        $this->assertEquals(4, Testimonial::count());

        foreach (Testimonial::all() as $item) {
            $this->withSession($adminSession)->delete(route('admin.testimonials.destroy', $item));
        }

        $this->assertEquals(0, Testimonial::count());

        $this->get(route('testimonials'))
            ->assertStatus(200)
            ->assertSee('No customer testimonials are currently published.')
            ->assertDontSee('Partha Sarathi Mondal');

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('id="testimonials"', false);
    }
}
