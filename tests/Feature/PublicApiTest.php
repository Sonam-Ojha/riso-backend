<?php

namespace Tests\Feature;

use App\Models\Click;
use App\Models\Lead;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicApiTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(array $attrs = []): Post
    {
        return Post::forceCreate($attrs + [
            'slug' => 'hello', 'title' => 'Hello', 'description' => 'd', 'tags' => 'A, B',
            'body_md' => '# x', 'body_html' => '<p>x</p>', 'read_minutes' => 2,
            'status' => 'published', 'published_at' => now()->subDay(),
        ]);
    }

    public function test_settings_fall_back_to_defaults_and_use_saved_values(): void
    {
        Setting::create(['key' => 'phone', 'value' => '123']);
        Setting::create(['key' => 'wa_popup_enabled', 'value' => '0']);

        $this->getJson('/api/settings')->assertOk()
            ->assertJsonPath('phone', '123')
            ->assertJsonPath('whatsapp', '918840981098')
            ->assertJsonPath('waPopup.enabled', false)
            ->assertJsonPath('waPopup.delay', 8);
    }

    public function test_testimonials_list_only_visible_ones_in_order(): void
    {
        Testimonial::forceCreate(['name' => 'B', 'text' => 't', 'sort_order' => 2]);
        Testimonial::forceCreate(['name' => 'A', 'text' => 't', 'sort_order' => 1]);
        Testimonial::forceCreate(['name' => 'Hidden', 'text' => 't', 'is_visible' => false]);

        $this->getJson('/api/testimonials')->assertOk()
            ->assertJsonCount(2)->assertJsonPath('0.name', 'A')->assertJsonPath('1.name', 'B');
    }

    public function test_posts_hide_drafts_and_future_posts_and_return_one_by_slug(): void
    {
        $this->makePost();
        $this->makePost(['slug' => 'draft', 'status' => 'draft']);
        $this->makePost(['slug' => 'later', 'published_at' => now()->addDay()]);

        $this->getJson('/api/posts')->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.slug', 'hello')->assertJsonPath('0.tags', ['A', 'B'])
            ->assertJsonMissingPath('0.html');
        $this->getJson('/api/posts?slug=hello')->assertOk()->assertJsonPath('html', '<p>x</p>');
        $this->getJson('/api/posts?slug=draft')->assertNotFound();
        $this->getJson('/api/posts?slug=Bad Slug!')->assertNotFound();
    }

    public function test_lead_is_saved_and_validated(): void
    {
        $this->postJson('/api/lead', ['name' => 'Asha', 'email' => 'asha@example.com', 'message' => 'Hi', 'projectType' => 'LMS'])
            ->assertOk()->assertJson(['ok' => true]);
        $this->assertSame('LMS', Lead::first()->project_type);

        $this->postJson('/api/lead', ['name' => 'Asha', 'email' => 'nope', 'message' => 'Hi'])->assertStatus(422);
        $this->postJson('/api/lead', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => 'x', 'website' => 'spam.com'])
            ->assertOk();
        $this->assertSame(1, Lead::count());
    }

    public function test_lead_is_rate_limited_per_ip(): void
    {
        $body = ['name' => 'A', 'email' => 'a@example.com', 'message' => 'Hi'];
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/lead', $body)->assertOk();
        }
        $this->postJson('/api/lead', $body)->assertStatus(429);
    }

    public function test_click_beacon_counts_real_visitors_only(): void
    {
        $beacon = fn (string $kind, string $agent = 'Mozilla/5.0') => $this->call(
            'POST', '/api/click', [], [], [], ['HTTP_USER_AGENT' => $agent, 'CONTENT_TYPE' => 'text/plain'],
            json_encode(['kind' => $kind, 'page' => '/contact'])
        );

        $beacon('whatsapp')->assertNoContent();
        $beacon('unknown')->assertNoContent();
        $beacon('call', 'Googlebot/2.1')->assertNoContent();

        $this->assertSame(1, Click::count());
        $this->assertSame('/contact', Click::first()->page);
    }

    public function test_cors_allows_the_site_origin(): void
    {
        $this->getJson('/api/settings', ['Origin' => 'https://risodev.com'])
            ->assertHeader('Access-Control-Allow-Origin', 'https://risodev.com');
    }
}
