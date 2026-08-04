<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Tests\TestCase;

class LocalizationAndPublicInterfaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The localization tests render Blade views but do not test the Vite build.
        // This keeps the suite independent from a generated public/build manifest.
        $this->withoutVite();
    }

    public function test_arabic_is_default_language(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertSame('ar', app()->getLocale());
    }

    public function test_arabic_renders_with_lang_ar_and_dir_rtl(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('lang="ar"', false);
        $response->assertSee('dir="rtl"', false);
    }

    public function test_english_renders_with_lang_en_and_dir_ltr(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/');

        $response->assertOk();
        $response->assertSee('lang="en"', false);
        $response->assertSee('dir="ltr"', false);
    }

    public function test_switching_language_stores_it_in_session(): void
    {
        $response = $this->post(route('locale.switch'), [
            'locale' => 'en',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');
    }

    public function test_unsupported_locale_codes_are_rejected(): void
    {
        $response = $this->post(route('locale.switch'), [
            'locale' => 'fr',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');
        $response->assertSessionMissing('locale');
    }

    public function test_authenticated_user_valid_locale_is_respected(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['locale' => 'en'])->save();

        $response = $this->actingAs($user->fresh())->get('/');

        $response->assertOk();
        $this->assertSame('en', app()->getLocale());
    }

    public function test_changing_language_updates_authenticated_user_locale(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['locale' => 'ar'])->save();

        $response = $this->actingAs($user->fresh())->post(route('locale.switch'), [
            'locale' => 'en',
        ]);

        $response->assertRedirect();
        $this->assertSame('en', $user->fresh()->locale);
    }

    public function test_session_locale_is_used_for_guests(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/');

        $response->assertOk();
        $this->assertSame('en', app()->getLocale());
    }

    public function test_missing_arabic_phrase_falls_back_to_english(): void
    {
        Lang::setFallback('en');
        Lang::addLines([
            'common.fallback_probe' => 'Fallback English Text',
        ], 'en');

        app()->setLocale('ar');

        $this->assertSame(
            'Fallback English Text',
            Lang::get('common.fallback_probe')
        );
    }

    public function test_arabic_and_english_translation_files_contain_matching_keys(): void
    {
        $arFiles = collect(File::files(lang_path('ar')))->keyBy(
            fn ($file) => $file->getFilename()
        );
        $enFiles = collect(File::files(lang_path('en')))->keyBy(
            fn ($file) => $file->getFilename()
        );

        $this->assertSame(
            $arFiles->keys()->sort()->values()->all(),
            $enFiles->keys()->sort()->values()->all(),
            'Language file lists in ar and en must match exactly.'
        );

        foreach ($arFiles as $filename => $file) {
            $arKeys = array_keys(Arr::dot(require $file->getRealPath()));
            $enKeys = array_keys(Arr::dot(require $enFiles[$filename]->getRealPath()));

            sort($arKeys);
            sort($enKeys);

            $this->assertSame(
                $arKeys,
                $enKeys,
                "Nested keys in lang/ar/{$filename} and lang/en/{$filename} must match exactly."
            );
        }
    }

    public function test_all_application_blade_templates_contain_no_hardcoded_visible_phrases(): void
    {
        $templates = collect(File::allFiles(resource_path('views')))
            ->filter(fn ($file): bool => str_ends_with($file->getFilename(), '.blade.php'));

        $this->assertNotEmpty($templates);

        foreach ($templates as $file) {
            $relativePath = $file->getRelativePathname();

            foreach ($this->extractLiteralTextNodes(File::get($file->getRealPath())) as $visibleText) {
                $this->assertDoesNotMatchRegularExpression(
                    '/\p{L}/u',
                    $visibleText,
                    "Hardcoded visible text found in {$relativePath}: {$visibleText}",
                );
            }
        }
    }

    /**
     * Extract literal HTML text nodes while ignoring Blade/PHP expressions,
     * directives, comments, scripts, and styles.
     *
     * @return array<int, string>
     */
    private function extractLiteralTextNodes(string $content): array
    {
        $content = preg_replace('/{{--.*?--}}/s', '', $content) ?? $content;
        $content = preg_replace('/<!--.*?-->/s', '', $content) ?? $content;
        $content = preg_replace('/@php\b.*?@endphp/s', '', $content) ?? $content;
        $content = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $content) ?? $content;
        $content = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $content) ?? $content;
        $content = preg_replace('/\{!!.*?!!\}|\{\{.*?\}\}/s', '', $content) ?? $content;

        // Remove Blade directives, including inline CSRF, includes, conditions, and loops.
        $content = preg_replace('/@[A-Za-z_][A-Za-z0-9_]*(?:\s*\([^\r\n]*?\))?/', '', $content) ?? $content;

        preg_match_all('/>([^<>]*)</u', $content, $matches);

        $textNodes = [];

        foreach ($matches[1] as $textNode) {
            $textNode = html_entity_decode(
                $textNode,
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );
            $textNode = preg_replace('/\s+/u', ' ', $textNode) ?? $textNode;
            $textNode = trim($textNode);

            if ($textNode === '') {
                continue;
            }

            if (str_contains($textNode, '$')
                || str_contains($textNode, '->')
                || str_contains($textNode, '::')
                || str_contains($textNode, '===')
                || str_contains($textNode, '||')
                || str_contains($textNode, ')')
                || preg_match('/^(as|fn)\s/u', $textNode) === 1) {
                continue;
            }

            $textNodes[] = $textNode;
        }

        return $textNodes;
    }
}
