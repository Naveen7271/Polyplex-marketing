<?php

namespace Tests\Feature;

use App\Models\GalleryVideo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_gallery_routes(): void
    {
        $video = GalleryVideo::create([
            'title' => 'Polyplex DigiPrint Testimonials',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);

        $this->get('/admin/gallery')->assertRedirect('/admin/login');
        $this->get('/admin/gallery/create')->assertRedirect('/admin/login');
        $this->post('/admin/gallery', ['title' => 'Test', 'youtube_url' => 'https://youtu.be/abc123'])->assertRedirect('/admin/login');
        $this->get('/admin/gallery/'.$video->id.'/edit')->assertRedirect('/admin/login');
        $this->put('/admin/gallery/'.$video->id, ['title' => 'Test', 'youtube_url' => 'https://youtu.be/abc123'])->assertRedirect('/admin/login');
        $this->delete('/admin/gallery/'.$video->id)->assertRedirect('/admin/login');
    }

    public function test_admin_dashboard_and_sidebar_include_gallery_links(): void
    {
        GalleryVideo::create([
            'title' => 'Sample Video',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);

        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Video Gallery', false);
        $response->assertSee('Gallery Videos', false);
        $response->assertSee('Add Gallery Video', false);
        $response->assertSee(route('admin.gallery.index'), false);
        $response->assertSee(route('admin.gallery.create'), false);
    }

    public function test_admin_can_add_edit_and_delete_youtube_gallery_videos_and_they_render_on_blog_page(): void
    {
        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        // Rejects non-YouTube URLs
        $this->withSession($adminSession)
            ->post(route('admin.gallery.store'), [
                'title' => 'Invalid Video',
                'youtube_url' => 'https://example.com/video.mp4',
            ])
            ->assertSessionHasErrors('youtube_url');

        // Adds valid YouTube video
        $storeResponse = $this->withSession($adminSession)
            ->post(route('admin.gallery.store'), [
                'title' => 'Polyplex DigiPrint Testimonials',
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'sort_order' => 1,
                'is_active' => '1',
            ]);

        $storeResponse->assertRedirect(route('admin.gallery.index'));
        $video = GalleryVideo::where('title', 'Polyplex DigiPrint Testimonials')->first();
        $this->assertNotNull($video);

        // Renders on /blog under Gallery tab with 390x387 cards and YouTube play link
        $blogResponse = $this->get(route('blog', ['tab' => 'gallery']));
        $blogResponse->assertStatus(200);
        $blogResponse->assertSee('id="blog-tab-gallery"', false);
        $blogResponse->assertSee('GALLERY');
        $blogResponse->assertSee('Our Gallery');
        $blogResponse->assertSee('lg:w-[390px] h-[387px]', false);
        $blogResponse->assertSee('Polyplex DigiPrint Testimonials');
        $blogResponse->assertSee('href="https://www.youtube.com/watch?v=dQw4w9WgXcQ"', false);
        $blogResponse->assertSee('gallery-play-link', false);

        // Admin can update video link & name, or hide it
        $this->withSession($adminSession)
            ->put(route('admin.gallery.update', $video), [
                'title' => 'Updated Showcase Video',
                'youtube_url' => 'https://youtu.be/oHg5SJYRHA0',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $this->get(route('blog', ['tab' => 'gallery']))
            ->assertStatus(200)
            ->assertSee('Updated Showcase Video')
            ->assertSee('href="https://youtu.be/oHg5SJYRHA0"', false);

        // Hidden video does not render on /blog
        $this->withSession($adminSession)
            ->put(route('admin.gallery.update', $video), [
                'title' => 'Hidden Showcase Video',
                'youtube_url' => 'https://youtu.be/oHg5SJYRHA0',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.gallery.index'));

        $this->get(route('blog', ['tab' => 'gallery']))
            ->assertDontSee('Hidden Showcase Video');

        // Delete video
        $this->withSession($adminSession)
            ->delete(route('admin.gallery.destroy', $video))
            ->assertRedirect(route('admin.gallery.index'));

        $this->assertDatabaseMissing('gallery_videos', ['id' => $video->id]);
    }

    public function test_footer_links_to_gallery_instead_of_testimonials(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('blog', ['tab' => 'gallery']), false);
        $response->assertSee('>Gallery</a>', false);
        $response->assertDontSee('>Testimonials</a>', false);
    }
}
