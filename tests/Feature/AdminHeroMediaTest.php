<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminHeroMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_hero_media_cms_routes(): void
    {
        $this->get('/admin/hero-media')->assertRedirect('/admin/login');
        $this->put('/admin/hero-media/home', ['mode' => 'single'])->assertRedirect('/admin/login');
        $this->put('/admin/hero-media/products', ['mode' => 'single'])->assertRedirect('/admin/login');
    }

    public function test_admin_dashboard_and_sidebar_include_hero_banners_cms_link(): void
    {
        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Hero Banners', false);
        $response->assertSee('Home &amp; Product Hero Media', false);
        $response->assertSee(route('admin.hero-media.edit'), false);
    }

    public function test_admin_can_configure_single_image_and_single_video_for_home_hero(): void
    {
        Storage::fake('public');

        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $editPage = $this->withSession($adminSession)->get(route('admin.hero-media.edit'));
        $editPage->assertStatus(200);
        $editPage->assertSee('Home &amp; Product Page Hero Media', false);
        $editPage->assertSee('Single Image / Video', false);
        $editPage->assertSee('Carousel (Images &amp; Videos)', false);

        // Upload single image for Home hero
        $image = UploadedFile::fake()->image('home-banner.jpg');
        $this->withSession($adminSession)
            ->put(route('admin.hero-media.update', 'home'), [
                'mode' => 'single',
                'single_media_type' => 'image',
                'single_file' => $image,
                'single_alt' => 'Custom Home Banner',
            ])
            ->assertRedirect(route('admin.hero-media.edit'));

        $homeConfig = SiteSetting::heroMedia('home');
        $this->assertSame('single', $homeConfig['mode']);
        $this->assertSame('image', $homeConfig['single']['media_type']);
        $this->assertStringStartsWith('storage/hero/home/', $homeConfig['single']['path']);

        $homePage = $this->get('/');
        $homePage->assertStatus(200);
        $homePage->assertSee($homeConfig['single']['path'], false);
        $homePage->assertSee('Custom Home Banner', false);

        // Switch Home hero to single video
        $video = UploadedFile::fake()->create('hero-loop.mp4', 1024, 'video/mp4');
        $this->withSession($adminSession)
            ->put(route('admin.hero-media.update', 'home'), [
                'mode' => 'single',
                'single_media_type' => 'video',
                'single_file' => $video,
                'single_alt' => 'Home Hero Loop Video',
            ])
            ->assertRedirect(route('admin.hero-media.edit'));

        $homeVideoConfig = SiteSetting::heroMedia('home');
        $this->assertSame('video', $homeVideoConfig['single']['media_type']);
        $this->assertStringStartsWith('storage/hero/home/', $homeVideoConfig['single']['path']);

        $homeVideoPage = $this->get('/');
        $homeVideoPage->assertStatus(200);
        $homeVideoPage->assertSee('<video', false);
        $homeVideoPage->assertSee($homeVideoConfig['single']['path'], false);
        $homeVideoPage->assertSee('Home Hero Loop Video', false);
    }

    public function test_admin_can_configure_carousel_with_images_and_videos_for_products_hero(): void
    {
        Storage::fake('public');

        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $slideImage = UploadedFile::fake()->image('slide-one.png');
        $slideVideo = UploadedFile::fake()->create('slide-two.mp4', 1024, 'video/mp4');

        // Reject carousel mode with zero valid slides
        $this->withSession($adminSession)
            ->put(route('admin.hero-media.update', 'products'), [
                'mode' => 'carousel',
                'single_media_type' => 'image',
                'slides' => [],
            ])
            ->assertSessionHasErrors('slides');

        // Save carousel with mixed image + video slides
        $this->withSession($adminSession)
            ->put(route('admin.hero-media.update', 'products'), [
                'mode' => 'carousel',
                'single_media_type' => 'image',
                'slides' => [
                    [
                        'media_type' => 'image',
                        'file' => $slideImage,
                        'alt' => 'First Slide Image',
                        'headline' => 'Custom Slide One Headline',
                    ],
                    [
                        'media_type' => 'video',
                        'file' => $slideVideo,
                        'alt' => 'Second Slide Video',
                        'headline' => '',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.hero-media.edit'));

        $productsConfig = SiteSetting::heroMedia('products');
        $this->assertSame('carousel', $productsConfig['mode']);
        $this->assertCount(2, $productsConfig['slides']);

        $productsPage = $this->get(route('products'));
        $productsPage->assertStatus(200);
        $productsPage->assertSee('data-hero-carousel="true"', false);
        $productsPage->assertSee('data-hero-dot="0"', false);
        $productsPage->assertSee('data-hero-dot="1"', false);
        $productsPage->assertSee('data-hero-prev', false);
        $productsPage->assertSee('data-hero-next', false);
        $productsPage->assertSee($productsConfig['slides'][0]['path'], false);
        $productsPage->assertSee($productsConfig['slides'][1]['path'], false);
        $productsPage->assertSee('Custom Slide One Headline', false);
        $productsPage->assertSee('<video', false);
    }
}
