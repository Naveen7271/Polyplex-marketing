<?php

namespace Tests\Feature;

use App\Models\Blog;
use Database\Seeders\BlogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBlogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest cannot access admin blogs management routes.
     */
    public function test_guest_is_redirected_from_admin_blogs(): void
    {
        $this->get('/admin/blogs')->assertRedirect('/admin/login');
        $this->get('/admin/blogs/create')->assertRedirect('/admin/login');
    }

    /**
     * Test public blog pages show no static blog data when database is empty.
     */
    public function test_public_blog_pages_contain_no_static_blog_data_when_empty(): void
    {
        $response = $this->get(route('blog'));

        $response->assertStatus(200);
        $response->assertSee('Insights Coming Soon');
        $response->assertSee('No blog posts published yet.');
        $response->assertDontSee('Choosing the Right Non-Tear Media for Photobooks.');
        $response->assertDontSee('Beyond Traditional Photo Paper');
        $response->assertDontSee('Customised Print Solutions for Businesses');

        $this->get(route('blog.show', 'coloured-paper-recyclability'))->assertStatus(404);
        $this->getJson(route('search', ['q' => 'Coloured Paper']))
            ->assertOk()
            ->assertJson(['count' => 0]);
    }

    /**
     * Test admin dashboard displays Blogs stat card, sidebar link, and quick action.
     */
    public function test_admin_dashboard_and_sidebar_include_blogs(): void
    {
        Blog::create([
            'title' => 'Sample Insight',
            'slug' => 'sample-insight',
            'is_published' => true,
        ]);

        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Total Blogs', false);
        $response->assertSee('Post New Blog', false);
        $response->assertSee(route('admin.blogs.index'), false);
        $response->assertSee(route('admin.blogs.create'), false);
    }

    /**
     * Test admin blogs index lists blogs from the database.
     */
    public function test_admin_blogs_index_lists_blogs(): void
    {
        Blog::create([
            'title' => 'First Dynamic Blog',
            'slug' => 'first-dynamic-blog',
            'author' => 'Ananya Verma',
            'published_date' => '01 Dec, 2026',
            'is_published' => true,
        ]);

        $response = $this->withSession(['admin_logged_in' => true])
            ->get(route('admin.blogs.index'));

        $response->assertStatus(200);
        $response->assertSee('All Blogs &amp; Insights', false);
        $response->assertSee('First Dynamic Blog', false);
        $response->assertSee('/blog/first-dynamic-blog', false);
    }

    /**
     * Test admin can post a new structured blog and it renders dynamically on public pages and search.
     */
    public function test_admin_can_post_a_new_blog_and_it_renders_dynamically(): void
    {
        Storage::fake('public');

        $imageFile = UploadedFile::fake()->image('synthetic-guide.jpg');

        $response = $this->withSession(['admin_logged_in' => true])
            ->post(route('admin.blogs.store'), [
                'title' => 'Synthetic Paper Durability Guide',
                'author' => 'Ananya Verma',
                'published_date' => '01 Dec, 2026',
                'read_time' => '5 min read',
                'tags_text' => 'Non-Tear Media, Synthetic Paper, Durability',
                'excerpt' => 'A practical guide to selecting tear-resistant substrates for demanding print runs.',
                'image_file' => $imageFile,
                'image_alt' => 'Synthetic paper durability showcase',
                'likes_count' => 14,
                'sort_order' => 0,
                'is_published' => '1',
                'is_featured' => '0',
                'intro_text' => "First intro paragraph explaining synthetic substrates.\n\nSecond intro paragraph on real-world print workflows.",
                'sections' => [
                    [
                        'heading' => 'Core Mechanical Properties',
                        'lead' => 'Polyester-based sheets outperform cellulose paper under stress.',
                        'list_title' => 'Key advantages include:',
                        'items' => [
                            ['term' => 'Tear Strength', 'description' => 'Withstands repeated handling without splitting.'],
                            ['term' => 'Waterproof Surface', 'description' => 'Resists spills, oils, and outdoor humidity.'],
                        ],
                        'note' => 'Always verify press fusing profiles before high-volume production.',
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Can synthetic media run on dry toner presses?',
                        'answer' => 'Yes, coated synthetic sheets support standard digital toner presses.',
                    ],
                ],
                'conclusion_heading' => 'Conclusion: Built to Last',
                'conclusion_paragraphs_text' => 'Choosing synthetic media reduces reprints and elevates brand quality.',
            ]);

        $blog = Blog::where('slug', 'synthetic-paper-durability-guide')->first();
        $this->assertNotNull($blog);
        $this->assertStringStartsWith('storage/blogs/', (string) $blog->image);
        $response->assertRedirect(route('admin.blogs.edit', $blog));

        // Appears on /blog listing page
        $listingResponse = $this->get(route('blog'));
        $listingResponse->assertStatus(200);
        $listingResponse->assertSee('Synthetic Paper Durability Guide');
        $listingResponse->assertSee('Ananya Verma');
        $listingResponse->assertSee('01 Dec, 2026');
        $listingResponse->assertSee('A practical guide to selecting tear-resistant substrates for demanding print runs.');

        // Renders full structure on individual blog page /blog/{slug}
        $showResponse = $this->get(route('blog.show', $blog->slug));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('01 Dec, 2026');
        $showResponse->assertSee('Synthetic Paper Durability Guide');
        $showResponse->assertSee('Non-Tear Media');
        $showResponse->assertSee('First intro paragraph explaining synthetic substrates.');
        $showResponse->assertSee('Second intro paragraph on real-world print workflows.');
        $showResponse->assertSee('Core Mechanical Properties');
        $showResponse->assertSee('Key advantages include:');
        $showResponse->assertSee('Tear Strength:');
        $showResponse->assertSee('Withstands repeated handling without splitting.');
        $showResponse->assertSee('Always verify press fusing profiles before high-volume production.');
        $showResponse->assertSee('Frequently Asked Questions (FAQs)');
        $showResponse->assertSee('Can synthetic media run on dry toner presses?');
        $showResponse->assertSee('Conclusion: Built to Last');
        $showResponse->assertSee('Choosing synthetic media reduces reprints and elevates brand quality.');

        // Appears in live search
        $searchResponse = $this->getJson(route('search', ['q' => 'Synthetic Paper Durability Guide']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertJsonFragment([
            'title' => 'Synthetic Paper Durability Guide',
            'type' => 'Insight',
            'url' => route('blog.show', $blog->slug),
        ]);
    }

    /**
     * Test marking a blog as featured updates the hero banner dynamically.
     */
    public function test_featured_blog_updates_blog_hero_banner(): void
    {
        Blog::create([
            'title' => 'Older Published Post',
            'slug' => 'older-published-post',
            'is_featured' => false,
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $blog = Blog::create([
            'title' => 'Featured Photobook Media Guide',
            'slug' => 'featured-photobook-media-guide',
            'author' => 'Rahul Sharma',
            'published_date' => '01 Dec, 2026',
            'excerpt' => 'Highlighting how non-tear photobook substrates preserve album pages.',
            'image' => 'images/blog/beyond-traditional-photo-paper.png',
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('blog'));

        $response->assertStatus(200);
        $response->assertSee('FEATURED BLOG');
        $response->assertSee('Featured Photobook Media Guide');
        $response->assertSee('Highlighting how non-tear photobook substrates preserve album pages.');
        $response->assertSee(route('blog.show', $blog->slug), false);
    }

    /**
     * Test admin can update a blog post and remove its uploaded image.
     */
    public function test_admin_can_update_blog_and_remove_image(): void
    {
        Storage::fake('public');

        $blog = Blog::create([
            'title' => 'Original Blog Title',
            'slug' => 'original-blog-title',
            'image' => 'storage/blogs/old-image.jpg',
            'is_published' => true,
        ]);

        $response = $this->withSession(['admin_logged_in' => true])
            ->put(route('admin.blogs.update', $blog), [
                'title' => 'Updated Blog Title',
                'slug' => 'original-blog-title',
                'author' => 'Priya Nair',
                'published_date' => '02 Dec, 2026',
                'excerpt' => 'Updated excerpt copy.',
                'remove_image' => '1',
                'is_published' => '1',
                'intro_text' => 'Updated intro content.',
            ]);

        $response->assertRedirect(route('admin.blogs.edit', $blog));

        $blog->refresh();
        $this->assertSame('Updated Blog Title', $blog->title);
        $this->assertSame('Priya Nair', $blog->author);
        $this->assertNull($blog->image);
        $this->assertSame(['Updated intro content.'], $blog->intro);
    }

    /**
     * Test draft blogs are hidden from public listing, individual blog route, and search.
     */
    public function test_unpublished_blog_is_hidden_from_public_routes(): void
    {
        $draft = Blog::create([
            'title' => 'Secret Draft Article',
            'slug' => 'secret-draft-article',
            'excerpt' => 'Should not be public yet.',
            'is_published' => false,
        ]);

        $this->get(route('blog'))->assertDontSee('Secret Draft Article');
        $this->get(route('blog.show', $draft->slug))->assertStatus(404);
        $this->getJson(route('search', ['q' => 'Secret Draft Article']))
            ->assertJsonMissing(['title' => 'Secret Draft Article']);
    }

    /**
     * Test admin can delete a blog post and auto-generated slugs stay unique.
     */
    public function test_admin_can_delete_blog_and_auto_slugs_are_unique(): void
    {
        $this->withSession(['admin_logged_in' => true])
            ->post(route('admin.blogs.store'), ['title' => 'Duplicate Title', 'is_published' => '1'])
            ->assertRedirect();

        $this->withSession(['admin_logged_in' => true])
            ->post(route('admin.blogs.store'), ['title' => 'Duplicate Title', 'is_published' => '1'])
            ->assertRedirect();

        $first = Blog::where('slug', 'duplicate-title')->first();
        $second = Blog::where('slug', 'duplicate-title-2')->first();

        $this->assertNotNull($first);
        $this->assertNotNull($second);

        $this->withSession(['admin_logged_in' => true])
            ->delete(route('admin.blogs.destroy', $second))
            ->assertRedirect(route('admin.blogs.index'));

        $this->assertDatabaseMissing('blogs', ['id' => $second->id]);
    }

    /**
     * Test BlogSeeder populates the database idempotently.
     */
    public function test_blog_seeder_populates_database_idempotently(): void
    {
        $this->seed(BlogSeeder::class);
        $this->seed(BlogSeeder::class);

        $this->assertSame(13, Blog::count());
        $this->assertDatabaseHas('blogs', [
            'slug' => 'coloured-paper-recyclability',
            'is_featured' => true,
            'is_published' => true,
        ]);
    }
}
