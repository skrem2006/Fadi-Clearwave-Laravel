<?php

namespace Tests\Feature;

use Database\Seeders\PageContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_page_uses_database_content(): void
    {
        $this->seed(PageContentSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Your workflow, finally clear.');
    }

    public function test_language_can_be_changed_to_arabic(): void
    {
        $this->seed(PageContentSeeder::class);

        $this->from('/previous-page')
            ->get('/language/ar')
            ->assertRedirect('/previous-page');

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('عملك صار اوضح واسهل');
        $response->assertSee('dir="rtl"', false);
    }
}
