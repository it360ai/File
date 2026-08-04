<?php

namespace Tests\Feature;

use App\Models\AppearanceSetting;
use App\Models\Page;
use App\Models\PublicNavigation;
use App\Models\User;
use App\Models\UserGroup;
use App\Services\AppearanceService;
use App\Services\HtmlSanitizer;
use Database\Seeders\CorePlatformSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AppearanceAndPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CorePlatformSeeder::class);
    }

    public function test_appearance_service_returns_safe_defaults_and_database_overrides(): void
    {
        $service = app(AppearanceService::class);
        $this->assertSame('IT360AI', $service->get('site_name'));

        AppearanceSetting::query()->where('key', 'default')->firstOrFail()->update([
            'site_name' => 'IT360AI Test',
            'primary_color' => '#112233',
        ]);

        $this->assertSame('IT360AI Test', $service->get('site_name'));
        $this->assertSame('#112233', $service->get('primary_color'));
    }

    public function test_invalid_appearance_values_are_rejected(): void
    {
        $this->expectException(ValidationException::class);

        AppearanceSetting::query()->where('key', 'default')->firstOrFail()->update([
            'primary_color' => 'javascript:alert(1)',
        ]);
    }

    public function test_public_home_renders_database_branding_header_and_footer(): void
    {
        $setting = AppearanceSetting::query()->where('key', 'default')->firstOrFail();
        $setting->update([
            'site_name' => 'IT360AI Brand Test',
            'footer_description_ar' => 'وصف تذييل اختباري',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('IT360AI Brand Test')
            ->assertSee('وصف تذييل اختباري');
    }

    public function test_navigation_visibility_respects_guest_user_and_permission_rules(): void
    {
        PublicNavigation::query()->create([
            'title_ar' => 'للزوار',
            'title_en' => 'Guests',
            'location' => 'header',
            'url_type' => 'internal_path',
            'url_value' => '/guest-only',
            'is_enabled' => true,
            'show_for_guests' => true,
            'show_for_users' => false,
        ]);

        PublicNavigation::query()->create([
            'title_ar' => 'للأعضاء',
            'title_en' => 'Members',
            'location' => 'header',
            'url_type' => 'internal_path',
            'url_value' => '/member-only',
            'is_enabled' => true,
            'show_for_guests' => false,
            'show_for_users' => true,
            'required_permission' => 'account.access_dashboard',
        ]);

        $service = app(AppearanceService::class);
        $guestTitles = $service->navigationItems(null)->map(fn (PublicNavigation $item) => $item->getLocalizedTitle('en'));
        $this->assertContains('Guests', $guestTitles);
        $this->assertNotContains('Members', $guestTitles);

        $user = User::factory()->create([
            'primary_group_id' => UserGroup::query()->where('key', 'registered')->value('id'),
        ]);
        $userTitles = $service->navigationItems($user)->map(fn (PublicNavigation $item) => $item->getLocalizedTitle('en'));
        $this->assertContains('Members', $userTitles);
        $this->assertNotContains('Guests', $userTitles);
    }

    public function test_published_page_resolves_by_default_arabic_locale(): void
    {
        $page = $this->createLocalizedPage();

        $this->get(route('pages.show', ['slug' => $page->slug_ar]))
            ->assertOk()
            ->assertSee('صفحة عربية');
    }

    public function test_published_page_resolves_by_english_locale(): void
    {
        $page = $this->createLocalizedPage();

        $this->withSession(['locale' => 'en'])
            ->get(route('pages.show', ['slug' => $page->slug_en]))
            ->assertOk()
            ->assertSee('English page');
    }

    public function test_draft_page_is_hidden(): void
    {
        Page::query()->create([
            'key' => 'draft-test',
            'status' => 'draft',
            'title_ar' => 'مسودة',
            'title_en' => 'Draft',
            'slug_ar' => 'مسودة',
            'slug_en' => 'draft-page',
            'template' => 'default',
        ]);

        $this->get(route('pages.show', ['slug' => 'مسودة']))
            ->assertNotFound();
    }

    public function test_page_html_is_sanitized_before_rendering(): void
    {
        $sanitized = app(HtmlSanitizer::class)->sanitize(
            '<p>Hello</p><script>alert(1)</script><a href="javascript:alert(1)" onclick="alert(2)">Unsafe</a>',
        );

        $this->assertStringContainsString('<p>Hello</p>', $sanitized);
        $this->assertStringNotContainsString('<script', $sanitized);
        $this->assertStringNotContainsString('javascript:', $sanitized);
        $this->assertStringNotContainsString('onclick', $sanitized);
    }
    private function createLocalizedPage(): Page
    {
        return Page::query()->create([
            'key' => 'localized-test',
            'status' => 'published',
            'title_ar' => 'صفحة عربية',
            'title_en' => 'English page',
            'slug_ar' => 'صفحة-عربية',
            'slug_en' => 'english-page',
            'content_ar' => '<p>محتوى عربي</p>',
            'content_en' => '<p>English content</p>',
            'template' => 'default',
        ]);
    }

}
