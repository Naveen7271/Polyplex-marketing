<?php

namespace Tests\Feature;

use App\Models\NewsEvent;
use Database\Seeders\NewsEventSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest cannot access admin news management routes.
     */
    public function test_guest_is_redirected_from_admin_news(): void
    {
        $this->get('/admin/news')->assertRedirect('/admin/login');
        $this->get('/admin/news/create')->assertRedirect('/admin/login');
        $this->put('/admin/news/featured', ['featured_news_id' => 1])->assertRedirect('/admin/login');
    }

    /**
     * Test admin dashboard and sidebar include News & Events.
     */
    public function test_admin_dashboard_and_sidebar_include_news_and_events(): void
    {
        NewsEvent::create([
            'title' => 'Sample Exhibition 2026',
            'slug' => 'sample-exhibition-2026',
            'is_published' => true,
        ]);

        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('News &amp; Events', false);
        $response->assertSee('Post News / Event', false);
        $response->assertSee('Manage News &amp; Events (1)', false);
        $response->assertSee(route('admin.news.index'), false);
    }

    /**
     * Test admin can create a news & event item with sections and image upload.
     */
    public function test_admin_can_create_news_event_with_sections_and_image(): void
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('expo-banner.jpg', 1200, 700);

        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->post(route('admin.news.store'), [
                'title' => 'India Print Summit 2027',
                'date_label' => 'JAN 2027',
                'event_dates_venue' => '15–17 January 2027 | Pragati Maidan, New Delhi',
                'excerpt' => 'Polyplex DigiPrint showcased specialty synthetic papers at India Print Summit 2027.',
                'tags_text' => 'Print Media, Digital Printing, Exhibitions',
                'likes_count' => 25,
                'is_published' => '1',
                'is_featured' => '1',
                'sort_order' => 1,
                'image_file' => $image,
                'sections' => [
                    [
                        'heading' => 'Summit Highlights',
                        'paragraphs_text' => "First highlight paragraph.\n\nSecond highlight paragraph.",
                    ],
                    [
                        'heading' => 'Event Details',
                        'details' => [
                            ['label' => 'Event', 'value' => 'India Print Summit 2027'],
                            ['label' => 'Venue', 'value' => 'Pragati Maidan, New Delhi'],
                        ],
                    ],
                ],
            ]);

        $newsEvent = NewsEvent::where('slug', 'india-print-summit-2027')->firstOrFail();

        $response->assertRedirect(route('admin.news.edit', $newsEvent));
        $this->assertTrue($newsEvent->is_featured);
        $this->assertTrue($newsEvent->is_published);
        $this->assertSame(['Print Media', 'Digital Printing', 'Exhibitions'], $newsEvent->tags);
        $this->assertStringStartsWith('storage/news/', (string) $newsEvent->image);
        Storage::disk('public')->assertExists(str_replace('storage/', '', (string) $newsEvent->image));

        // Verify public news detail page
        $publicResponse = $this->get(route('news.show', $newsEvent->slug));
        $publicResponse->assertOk();
        $publicResponse->assertSee('JAN 2027');
        $publicResponse->assertSee('India Print Summit 2027');
        $publicResponse->assertSee('First highlight paragraph.');
        $publicResponse->assertSee('Pragati Maidan, New Delhi');

        // Verify Featured News hero banner on /blog?tab=news
        $heroResponse = $this->get(route('blog', ['tab' => 'news']));
        $heroResponse->assertOk();
        $heroResponse->assertSee('FEATURED NEWS');
        $heroResponse->assertSee('India Print Summit 2027');
        $heroResponse->assertSee('15–17 January 2027 | Pragati Maidan, New Delhi');
    }

    /**
     * Test custom Featured News selector on admin index switches Featured News.
     */
    public function test_admin_can_select_custom_featured_news_from_index(): void
    {
        $first = NewsEvent::create([
            'title' => 'First Expo 2026',
            'slug' => 'first-expo-2026',
            'date_label' => 'OCT 2026',
            'event_dates_venue' => '10–12 October 2026 | Mumbai',
            'excerpt' => 'First expo summary.',
            'image' => 'images/news-2-loupe-toray.png',
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $second = NewsEvent::create([
            'title' => 'Second Expo 2026',
            'slug' => 'second-expo-2026',
            'date_label' => 'NOV 2026',
            'event_dates_venue' => '20–22 November 2026 | Bengaluru',
            'excerpt' => 'Second expo summary.',
            'image' => 'images/news-5-media-expo.png',
            'is_featured' => false,
            'is_published' => true,
            'sort_order' => 2,
        ]);

        $indexResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get(route('admin.news.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Select Featured News for Hero Banner');
        $indexResponse->assertSee('id="featured_news_id"', false);

        $updateResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->put(route('admin.news.featured.update'), [
                'featured_news_id' => $second->id,
            ]);

        $updateResponse->assertRedirect(route('admin.news.index'));
        $this->assertFalse($first->fresh()->is_featured);
        $this->assertTrue($second->fresh()->is_featured);

        $blogResponse = $this->get(route('blog', ['tab' => 'news']));
        $blogResponse->assertOk();
        $blogResponse->assertSee('Second Expo 2026');
        $blogResponse->assertSee('20–22 November 2026 | Bengaluru');
        $blogResponse->assertSee('images/news-5-media-expo.png');
    }

    /**
     * Test admin can update and delete a news & event item, and drafts are hidden.
     */
    public function test_admin_can_update_and_delete_news_event(): void
    {
        $newsEvent = NewsEvent::create([
            'title' => 'Original Event Title',
            'slug' => 'original-event-title',
            'date_label' => 'DEC 2026',
            'is_published' => true,
        ]);

        $updateResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->put(route('admin.news.update', $newsEvent), [
                'title' => 'Updated Event Title',
                'slug' => 'updated-event-title',
                'date_label' => 'DEC 2026',
                'is_published' => '0',
            ]);

        $updateResponse->assertRedirect(route('admin.news.edit', $newsEvent));
        $newsEvent->refresh();
        $this->assertSame('Updated Event Title', $newsEvent->title);
        $this->assertSame('updated-event-title', $newsEvent->slug);
        $this->assertFalse($newsEvent->is_published);

        // Draft should return 404 publicly
        $this->get(route('news.show', 'updated-event-title'))->assertStatus(404);

        // Delete
        $deleteResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->delete(route('admin.news.destroy', $newsEvent));

        $deleteResponse->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseMissing('news_events', ['id' => $newsEvent->id]);
    }

    /**
     * Test NewsEventSeeder populates the 9 default news items and sets featured news.
     */
    public function test_news_event_seeder_populates_default_items(): void
    {
        $this->seed(NewsEventSeeder::class);

        $this->assertSame(9, NewsEvent::count());
        $featured = NewsEvent::where('is_featured', true)->first();
        $this->assertNotNull($featured);
        $this->assertSame('tamil-nadu-print-and-pack-2026', $featured->slug);
    }

    /**
     * Test uploading a new hero image syncs card_image when card_image is not separately changed.
     */
    public function test_updating_hero_image_also_updates_card_image_when_card_image_is_not_separately_changed(): void
    {
        Storage::fake('public');

        $newsEvent = NewsEvent::create([
            'title' => 'Exhibition News Item',
            'slug' => 'exhibition-news-item',
            'date_label' => 'DEC 2026',
            'image' => 'images/blog/news-tamil-nadu-featured.jpg',
            'card_image' => 'images/news-1-tamil-nadu.png',
            'is_published' => true,
        ]);

        $newFile = UploadedFile::fake()->image('new-banner.jpg', 1200, 630);

        $updateResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->put(route('admin.news.update', $newsEvent), [
                'title' => 'Exhibition News Item',
                'slug' => 'exhibition-news-item',
                'date_label' => 'DEC 2026',
                'image' => 'images/blog/news-tamil-nadu-featured.jpg',
                'card_image' => 'images/news-1-tamil-nadu.png',
                'image_file' => $newFile,
                'is_published' => '1',
            ]);

        $updateResponse->assertRedirect(route('admin.news.edit', $newsEvent));

        $newsEvent->refresh();
        $this->assertStringStartsWith('storage/news/', (string) $newsEvent->image);
        $this->assertSame($newsEvent->image, $newsEvent->card_image);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $newsEvent->image));

        $indexResponse = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get(route('admin.news.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee($newsEvent->card_image);
    }
}
