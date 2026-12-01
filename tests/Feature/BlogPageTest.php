<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the blog and news page renders successfully.
     */
    public function test_blog_page_renders_successfully(): void
    {
        $response = $this->get('/blog');

        $response->assertStatus(200);
        $response->assertSee('Blog &amp; News | Polyplex DigiPrint', false);
    }

    /**
     * Test redirect aliases to the main blog route.
     */
    public function test_blog_aliases_redirect_to_blog(): void
    {
        $responseBlogs = $this->get('/blogs');
        $responseBlogs->assertRedirect('/blog');

        $responseNews = $this->get('/news');
        $responseNews->assertRedirect('/blog?tab=news');

        $responseBlogAndNews = $this->get('/blog-and-news');
        $responseBlogAndNews->assertRedirect('/blog');
    }

    /**
     * Test first section renders the category tabs for Insights and News & Events.
     */
    public function test_first_section_renders_category_filter_tabs(): void
    {
        $response = $this->get('/blog');

        $response->assertStatus(200);
        $response->assertSee('id="blog-tab-blogs"', false);
        $response->assertSee('INSIGHTS');
        $response->assertSee('id="blog-tab-news"', false);
        $response->assertSee('NEWS &amp; EVENTS', false);
    }

    /**
     * Test first section renders the split intro and dynamic featured blog card when blogs exist.
     */
    public function test_first_section_renders_featured_blog_hero_banner(): void
    {
        $featured = Blog::create([
            'title' => 'Dynamic Featured Print Guide',
            'slug' => 'dynamic-featured-print-guide',
            'author' => 'Rahul Sharma',
            'published_date' => '01 Dec, 2026',
            'excerpt' => 'Explore dynamic featured print substrate guidance.',
            'image' => 'images/blog/blog-hero-bg.jpg',
            'is_featured' => true,
            'is_published' => true,
        ]);

        $response = $this->get('/blog');

        $response->assertStatus(200);

        // Left Intro Copy
        $response->assertSee('Ideas, Insights &amp;', false);
        $response->assertSee('Innovations in Print.', false);
        $response->assertSee('Product knowledge, applications and industry perspectives.', false);
        $response->assertSee('Explore practical insights on print media, materials, applications and printing workflows.', false);

        // Eyebrow badge, dynamic headline, excerpt, and Read More link
        $response->assertSee('FEATURED BLOG');
        $response->assertSee('Dynamic Featured Print Guide', false);
        $response->assertSee('Explore dynamic featured print substrate guidance.', false);
        $response->assertSee('id="btn-read-more-blog"', false);
        $response->assertSee(route('blog.show', $featured->slug), false);
    }

    /**
     * Test navigation bar marks Blog & News active when on the blog page.
     */
    public function test_navbar_marks_blog_active_on_blog_page(): void
    {
        $response = $this->get('/blog');

        $response->assertStatus(200);
        $response->assertSee('href="http://localhost:8000/blog"', false);
        $response->assertSee('Blog &amp; News', false);
    }

    /**
     * Test second section renders "MORE TO EXPLORE" with dynamic blog cards and pagination when > 3 blogs exist.
     */
    public function test_second_section_renders_more_to_explore_grid_and_pagination(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            Blog::create([
                'title' => "Dynamic Article {$i}",
                'slug' => "dynamic-article-{$i}",
                'author' => 'Rahul Sharma',
                'published_date' => '01 Dec, 2026',
                'excerpt' => "Summary for dynamic article {$i}.",
                'image' => 'images/blog/beyond-traditional-photo-paper.png',
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }

        $response = $this->get('/blog');

        $response->assertStatus(200);
        $response->assertSee('MORE TO EXPLORE');
        $response->assertSee('Dynamic Article 1');
        $response->assertSee('Summary for dynamic article 1.');
        $response->assertSee('Rahul Sharma');
        $response->assertSee('01 Dec, 2026');
        $response->assertSee('Read more');
        $response->assertSee('id="explore-prev-btn"', false);
        $response->assertSee('id="explore-dot-1"', false);
        $response->assertSee('id="explore-dot-2"', false);
        $response->assertSee('id="explore-next-btn"', false);
        $response->assertSee('Have an Application in Mind? Let’s Find the Right Media.', false);
    }

    /**
     * Test News and Events featured hero banner is rendered with badge, title, dates, and CTA button.
     */
    public function test_news_and_events_featured_hero_banner_is_rendered(): void
    {
        $response = $this->get('/blog');

        $response->assertStatus(200);
        $response->assertSee('FEATURED NEWS');
        $response->assertSee('Tamil Nadu Print &amp; Pack 2026', false);
        $response->assertSee('02–04 October 2026 | Codissia Trade Fair Centre, Coimbatore, Tamil Nadu');
        $response->assertSee('Polyplex DigiPrint participated in Tamil Nadu Print &amp; Pack 2026, held from 02–04 October 2026 at Codissia Trade Fair Centre, Coimbatore, Tamil Nadu.', false);
        $response->assertSee('id="btn-read-more-news"', false);
        $response->assertSee('images/blog/news-hero-bg.jpg');
        $response->assertSee(route('news.show', 'tamil-nadu-print-and-pack-2026'), false);
    }

    /**
     * Test News and Events secondary explore grid is rendered.
     */
    public function test_news_and_events_explore_grid_is_rendered(): void
    {
        $response = $this->get('/blog');

        $response->assertStatus(200);
        $response->assertSee('Explore News About People and Technology');
        $response->assertSee('Loupe India 2026 – Toray');
        $response->assertSee('Loupe India 2026 – Asahi');
        $response->assertSee('Digital Yatra 2026, Delhi');
        $response->assertSee('Media Expo 2026');
        $response->assertSee('Digital Yatra 2026, Kolhapur');
        $response->assertSee(route('news.show', 'tamil-nadu-print-and-pack-2026'), false);
        $response->assertSee(route('news.show', 'loupe-india-2026-toray'), false);
    }

    /**
     * Test the individual news page renders the common layout with full content.
     */
    public function test_individual_news_page_renders_successfully(): void
    {
        $response = $this->get('/news/tamil-nadu-print-and-pack-2026');

        $response->assertStatus(200);
        $response->assertSee('NOV 2026');
        $response->assertSee('Tamil Nadu Print &amp; Pack 2026', false);
        $response->assertSee('Print Media');
        $response->assertSee('id="news-like-btn"', false);
        $response->assertSee('id="news-like-count"', false);
        $response->assertSee('id="news-share-btn"', false);
        $response->assertSee('images/blog/news-tamil-nadu-featured.jpg');
        $response->assertSee('Connecting with the Printing &amp; Packaging Industry', false);
        $response->assertSee('Event Details');
        $response->assertSee('Explore News About People and Technology');
        $response->assertSee('Have an Application in Mind? Let’s Find the Right Media.', false);
    }

    /**
     * Test individual news page handles dynamic slugs.
     */
    public function test_individual_news_page_with_dynamic_slug(): void
    {
        $response = $this->get('/news/loupe-india-2026-toray');

        $response->assertStatus(200);
        $response->assertSee('Loupe India 2026 – Toray');
        $response->assertSee('Bombay Exhibition Centre, NESCO, Mumbai');
        $response->assertSee('Explore News About People and Technology');
    }

    /**
     * Test the individual blog page renders dynamic content from database and latest blogs below.
     */
    public function test_individual_blog_page_renders_successfully(): void
    {
        Blog::create([
            'title' => 'Recyclability of Synthetic Media',
            'slug' => 'recyclability-of-synthetic-media',
            'author' => 'Rahul Sharma',
            'published_date' => '01 Dec, 2026',
            'excerpt' => 'Understanding mono-material recyclability in modern print.',
            'image' => 'images/blog/coloured-paper-featured-hires.jpg',
            'image_alt' => 'Recyclability showcase',
            'tags' => ['Sustainable Printing', 'Synthetic Media'],
            'likes_count' => 42,
            'intro' => ['Introductory paragraph on synthetic recyclability.'],
            'sections' => [
                [
                    'heading' => 'Material Structure Overview',
                    'lead' => 'Mono-material design simplifies sorting.',
                    'list_title' => 'Key aspects:',
                    'items' => [
                        ['term' => 'Single Polymer', 'description' => 'Avoids multi-layer adhesives.'],
                    ],
                    'note' => 'Consult local recyclers for accepted grades.',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Is mono-material film recyclable?',
                    'answer' => 'Yes, where compatible recovery streams exist.',
                ],
            ],
            'conclusion' => [
                'heading' => 'Conclusion: Designing for Recovery',
                'paragraphs' => ['Sustainable print begins with smart substrate selection.'],
            ],
            'is_published' => true,
            'sort_order' => 1,
        ]);

        Blog::create([
            'title' => 'Another Latest Insight',
            'slug' => 'another-latest-insight',
            'excerpt' => 'Secondary insight shown in Latest Blogs.',
            'is_published' => true,
            'sort_order' => 2,
        ]);

        $response = $this->get('/blog/recyclability-of-synthetic-media');

        $response->assertStatus(200);
        $response->assertSee('01 Dec, 2026');
        $response->assertSee('Recyclability of Synthetic Media');
        $response->assertSee('Sustainable Printing');
        $response->assertSee('id="blog-like-btn"', false);
        $response->assertSee('id="blog-like-count"', false);
        $response->assertSee('id="blog-share-btn"', false);
        $response->assertSee('images/blog/coloured-paper-featured-hires.jpg');
        $response->assertSee('Material Structure Overview');
        $response->assertSee('Frequently Asked Questions (FAQs)');
        $response->assertSee('Is mono-material film recyclable?');
        $response->assertSee('Conclusion: Designing for Recovery');
        $response->assertSee('LATEST BLOGS');
        $response->assertSee('Another Latest Insight');
    }

    /**
     * Test alias redirects to the individual blog page.
     */
    public function test_individual_blog_aliases(): void
    {
        $response = $this->get('/blogs/any-dynamic-slug');
        $response->assertRedirect('/blog/any-dynamic-slug');
    }
}
