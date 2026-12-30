<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\ProfileSetting;
use App\Models\Project;
use Database\Seeders\PortfolioSeeder;
use Database\Seeders\TrainingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortfolioSeeder::class);
        $this->seed(TrainingSeeder::class);
    }

    public function test_homepage_is_accessible_and_renders_hero_section(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Anang Muhamad Lutfi');
        $response->assertSee('Available for new projects');
        $response->assertSee('View My Work');
        $response->assertSee('Let\'s Talk');
        $response->assertSee(route('cv.view'));
        $response->assertSee('View CV');
    }

    public function test_homepage_hero_renders_dynamic_headline_from_profile_settings(): void
    {
        $profile = ProfileSetting::firstOrFail();
        $profile->update([
            'headline_id' => 'Membangun Ekosistem Tangguh yang Menghasilkan *Karya Nyata*',
            'headline_en' => 'Building Cloud Platforms That Deliver *Exceptional Value*',
        ]);

        // English test
        $responseEn = $this->withSession(['locale' => 'en'])->get('/');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Building Cloud Platforms That Deliver');
        $responseEn->assertSee('Exceptional Value');

        // Indonesian test
        $responseId = $this->withSession(['locale' => 'id'])->get('/');
        $responseId->assertStatus(200);
        $responseId->assertSee('Membangun Ekosistem Tangguh yang Menghasilkan');
        $responseId->assertSee('Karya Nyata');
    }

    public function test_navbar_contains_scrollspy_sections_and_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-target="home"', false);
        $response->assertSee('data-target="about"', false);
        $response->assertSee('data-target="work"', false);
        $response->assertSee('data-target="credentials"', false);
        $response->assertSee('data-target="blog"', false);
        $response->assertSee('data-target="contact"', false);
        $response->assertSee('id="home"', false);
        $response->assertSee('id="about"', false);
        $response->assertSee('id="work"', false);
        $response->assertSee('id="credentials"', false);
        $response->assertSee('id="blog"', false);
        $response->assertSee('id="contact"', false);
    }

    public function test_can_switch_locale_to_indonesian(): void
    {
        $switchResponse = $this->get('/locale/id');
        $switchResponse->assertRedirect();
        $switchResponse->assertSessionHas('locale', 'id');

        $homeResponse = $this->withSession(['locale' => 'id'])->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Tersedia untuk proyek baru');
        $homeResponse->assertSee('Lihat Proyek Saya');
        $homeResponse->assertSee('Unduh CV');
    }

    public function test_invalid_locale_is_ignored(): void
    {
        $response = $this->get('/locale/invalid');
        $response->assertRedirect();
        $response->assertSessionMissing('locale');
    }

    public function test_projects_and_skills_are_rendered_from_database(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Centralized Certificate Management System');
        $response->assertSee('Posyandu Soka Community Healthcare System');
        $response->assertSee('PHP 8.3+');
        $response->assertSee('Universitas Pamulang');
    }

    public function test_both_featured_and_non_featured_published_projects_are_rendered_on_homepage(): void
    {
        // Create a non-featured published project
        $nonFeaturedProject = Project::create([
            'slug' => 'non-featured-api-service',
            'title_id' => 'Layanan API Non Unggulan',
            'title_en' => 'Non Featured API Service',
            'summary_id' => 'Ringkasan layanan API publik.',
            'summary_en' => 'Summary of public API service.',
            'description_id' => 'Deskripsi layanan API publik.',
            'description_en' => 'Description of public API service.',
            'status' => 'published',
            'is_featured' => false,
            'published_at' => now(),
            'sort_order' => 10,
        ]);

        // Create a draft project (should NOT be rendered)
        $draftProject = Project::create([
            'slug' => 'draft-internal-project',
            'title_id' => 'Proyek Rahasia Draft',
            'title_en' => 'Draft Secret Project',
            'summary_id' => 'Ringkasan proyek konsep.',
            'summary_en' => 'Summary of draft project.',
            'description_id' => 'Deskripsi konsep.',
            'description_en' => 'Description of draft.',
            'status' => 'draft',
            'is_featured' => false,
            'sort_order' => 11,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Non Featured API Service');
        $response->assertDontSee('Draft Secret Project');
    }

    public function test_credentials_section_renders_verified_trainings_and_sub_vocations(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="credentials"', false);
        $response->assertSee('Badan Nasional Sertifikasi Profesi (BNSP)');
        $response->assertSee('Software Developer Professional Competency Certification');
    }

    public function test_can_view_project_case_study_detail(): void
    {
        $project = Project::where('slug', 'certificate-list-management')->firstOrFail();

        $response = $this->get(route('projects.show', $project->slug));

        $response->assertStatus(200);
        $response->assertSee($project->title);
        $response->assertSee('PostgreSQL');
        $response->assertSee('Backend &amp; Database Developer', false);
        // Verify navbar item 'Karya' is actively highlighted on project detail page
        $response->assertSee('data-target="work" class="nav-spy-link nav-anchor px-3 py-1.5 rounded-lg text-xs sm:text-[13px] font-semibold transition-all duration-200 bg-zinc-950 text-white', false);
    }

    public function test_non_existent_project_returns_404(): void
    {
        $response = $this->get('/projects/unreal-project-slug');

        $response->assertStatus(404);
    }

    public function test_valid_contact_form_submission_is_saved(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Tawaran Proyek Backend',
            'message' => 'Halo Anang, kami tertarik mendiskusikan sistem backend untuk platform kami.',
            'website_hp' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'status' => 'new',
        ]);
    }

    public function test_honeypot_spam_submission_is_silently_dropped(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Spam Bot',
            'email' => 'spambot@example.com',
            'subject' => 'Buy Crypto Now',
            'message' => 'Check out this automated spam link right now!',
            'website_hp' => 'I am a bot filled text',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('contact_messages', [
            'name' => 'Spam Bot',
        ]);
    }

    public function test_invalid_contact_form_submission_fails_validation(): void
    {
        $response = $this->withHeaders([
            'Referer' => url('/'),
        ])->post(route('contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ]);

        $response->assertRedirect(url('/').'#contact');
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertEquals(0, ContactMessage::count());
    }

    public function test_contact_validation_redirect_prevents_open_redirect_to_external_referer(): void
    {
        $response = $this->withHeaders([
            'Referer' => 'https://evil.com/phishing',
        ])->post(route('contact.store'), [
            'name' => 'Test',
            'email' => 'test@example.com',
            'message' => 'short',
        ]);

        $response->assertRedirect(route('home').'#contact');
        $this->assertStringNotContainsString('evil.com', (string) $response->headers->get('Location'));
    }

    public function test_cv_download_route_redirects_when_file_not_uploaded(): void
    {
        $response = $this->get(route('cv.download'));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('info');
    }

    public function test_interactive_cv_view_page_renders_synchronized_cms_data(): void
    {
        $profile = ProfileSetting::firstOrFail();

        $response = $this->get(route('cv.view'));

        $response->assertStatus(200);
        $response->assertSee($profile->display_name);
        $response->assertSee('Curriculum Vitae');
        $response->assertSee('Centralized Certificate Management System');
        $response->assertSee('Laravel Framework');
        $response->assertSee("viewMode: 'web'", false);
        $response->assertDontSee('id="cv-pdf-preview"', false);
    }

    public function test_cv_preview_route_redirects_when_file_not_uploaded(): void
    {
        $response = $this->get(route('cv.preview'));

        $response->assertRedirect(route('cv.view'));
        $response->assertSessionHas('info');
    }

    public function test_interactive_cv_view_embeds_uploaded_pdf_preview(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cv/resume.pdf', '%PDF-1.4 test');
        ProfileSetting::firstOrFail()->update(['cv_file_path' => 'cv/resume.pdf']);

        $viewResponse = $this->get(route('cv.view'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee(route('cv.preview'), false);
        $viewResponse->assertSee('id="cv-pdf-preview"', false);
        $viewResponse->assertSee('data-pdf-url', false);
        $viewResponse->assertSee("viewMode: 'pdf'", false);

        $previewResponse = $this->get(route('cv.preview'));
        $previewResponse->assertOk();
        $previewResponse->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline', (string) $previewResponse->headers->get('Content-Disposition'));
    }

    public function test_homepage_contains_link_to_interactive_cv_view(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('cv.view'), false);
    }

    public function test_homepage_renders_metrics_strip_command_palette_copy_email_and_clock(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Portfolio Metrics', false);
        $response->assertSee('3.71', false);
        $response->assertSee('open-command-palette', false);
        $response->assertSee('jakarta-swiss-clock', false);
        $response->assertSee('copyEmail()', false);
        $response->assertSee('Show All (', false);
    }

    public function test_project_detail_renders_safe_markdown_and_strips_raw_html(): void
    {
        $project = Project::create([
            'slug' => 'markdown-test-project',
            'title_id' => 'Proyek Uji Markdown',
            'title_en' => 'Markdown Test Project',
            'summary_id' => 'Ringkasan proyek markdown.',
            'summary_en' => 'Markdown project summary.',
            'description_id' => "### Arsitektur\n\nIni **tebal** dan `kode`.\n\n<script>alert('xss')</script>",
            'description_en' => "### Architecture\n\nThis is **bold** and `code`.\n\n<script>alert('xss')</script>",
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get(route('projects.show', $project->slug));

        $response->assertStatus(200);
        $response->assertSee('editorial-markdown', false);
        $response->assertSee('<h3>Architecture</h3>', false);
        $response->assertSee('<strong>bold</strong>', false);
        $response->assertSee('<code>code</code>', false);
        $response->assertDontSee('<script>alert', false);
    }

    public function test_blog_post_renders_safe_markdown_and_strips_raw_html(): void
    {
        $post = Post::create([
            'title_id' => 'Artikel Uji Markdown',
            'title_en' => 'Markdown Test Article',
            'slug' => 'markdown-test-article',
            'excerpt_id' => 'Ringkasan artikel.',
            'excerpt_en' => 'Article summary.',
            'content_id' => "### Catatan\n\nContoh **penting**.\n\n<script>alert('xss')</script>",
            'content_en' => "### Notes\n\nAn **important** example.\n\n<script>alert('xss')</script>",
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get(route('posts.show', $post->slug));

        $response->assertStatus(200);
        $response->assertSee('editorial-markdown', false);
        $response->assertSee('<h3>Notes</h3>', false);
        $response->assertSee('<strong>important</strong>', false);
        $response->assertDontSee('<script>alert', false);
    }

    public function test_homepage_renders_valid_json_ld_favicon_marquee_and_micro_interactions(): void
    {
        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.svg')));

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('"@context": "https://schema.org"', false);
        $response->assertDontSee('__contextArgs', false);
        $response->assertDontSee('<?php', false);
        $response->assertSee('favicon.svg', false);
        $response->assertSee('back-to-top-btn', false);
        $response->assertSee('swiss-marquee', false);
        $response->assertSee('swiss-spotlight', false);
        $response->assertSee('data-count-target', false);
        $response->assertSee('submitting = true', false);
    }

    public function test_homepage_renders_published_articles(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Engineering Notes');
        $response->assertSee('Indexing Strategies for High-Volume Relational Queries in Laravel 12');
    }

    public function test_can_view_published_post_detail_page(): void
    {
        $post = Post::published()->firstOrFail();

        $response = $this->get(route('posts.show', $post->slug));

        $response->assertStatus(200);
        $response->assertSee($post->title);
        $response->assertSee('Kembali ke Engineering Notes');
    }

    public function test_draft_post_returns_404_on_public_route(): void
    {
        $draftPost = Post::create([
            'title_id' => 'Catatan Draft Internal',
            'title_en' => 'Internal Draft Note',
            'slug' => 'catatan-draft-internal',
            'excerpt_id' => 'Draft excerpt',
            'excerpt_en' => 'Draft excerpt en',
            'content_id' => 'Konten rahasia belum terbit',
            'content_en' => 'Secret content not yet published',
            'status' => 'draft',
        ]);

        $response = $this->get(route('posts.show', $draftPost->slug));

        $response->assertStatus(404);
    }

    public function test_sitemap_xml_includes_published_posts(): void
    {
        $post = Post::published()->firstOrFail();

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee(route('posts.show', $post->slug));
    }
}
