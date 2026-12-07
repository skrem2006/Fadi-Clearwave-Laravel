<?php

namespace Tests\Feature;

use App\Models\PageContent;
use Database\Seeders\PageContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_english_page_uses_database_content(): void
    {
        $this->seed(PageContentSeeder::class);
        app('laravellocalization')->setLocale('en');

        $response = $this->withoutMiddleware()->get('/');

        $response->assertOk();
        $response->assertSee('Your workflow, finally clear.');
        $response->assertSee('/ar', false);
    }

    public function test_content_translations_are_saved_in_a_separate_table(): void
    {
        $this->seed(PageContentSeeder::class);

        $content = PageContent::where('content_key', 'hero_title')->firstOrFail();

        $this->assertSame('Your workflow, finally clear.', $content->translate('en')->value);
        $this->assertSame('عملك صار اوضح واسهل', $content->translate('ar')->value);
        $this->assertTrue(Schema::hasTable('page_content_translations'));
        $this->assertFalse(Schema::hasColumn('page_contents', 'value_ar'));
        $this->assertFalse(Schema::hasColumn('page_contents', 'value_en'));
    }

    public function test_language_can_be_changed_to_arabic(): void
    {
        $this->seed(PageContentSeeder::class);
        app('laravellocalization')->setLocale('ar');

        $response = $this->withoutMiddleware()->get('/');

        $response->assertOk();
        $response->assertSee('عملك صار اوضح واسهل');
        $response->assertSee('dir="rtl"', false);
        $response->assertSee('/en', false);
    }
}
