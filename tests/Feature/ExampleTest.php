<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Service;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_contact_form_ajax_submission_returns_success_json(): void
    {
        $response = $this->withHeaders([
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ])->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '123456789',
            'message' => 'Hello from test',
        ]);

        $response->assertOk();
        $response->assertJsonPath('message', 'Your message has been sent successfully.');
    }

    public function test_blog_page_filters_results_by_search_query(): void
    {
        Blog::create([
            'title' => 'Laravel Search Optimization Guide',
            'slug' => 'laravel-search-optimization-guide',
            'description' => 'A detailed guide on search optimization.',
            'status' => 'published',
        ]);

        Blog::create([
            'title' => 'UI Design Tips',
            'slug' => 'ui-design-tips',
            'description' => 'Simple design patterns for better UX.',
            'status' => 'published',
        ]);

        $response = $this->get('/blog?search=laravel');

        $response->assertOk();
        $response->assertSee('Laravel Search Optimization Guide');
        $response->assertDontSee('UI Design Tips');
    }

    public function test_service_page_displays_dynamic_service_data(): void
    {
        Service::create([
            'icon' => 'fas fa-laptop-code',
            'name' => 'Website Design',
            'slug' => 'website-design',
            'short_description' => 'Custom websites built for performance and growth.',
            'heading' => 'Grow Your Digital Presence',
            'status' => true,
        ]);

        $response = $this->get('/services');

        $response->assertOk();
        $response->assertSee('Website Design');
        $response->assertSee('Custom websites built for performance and growth.');
    }
}
