<?php

namespace App\Http\Controllers;

use App\Services\AppearanceService;
use Illuminate\Http\Response;

class AppearanceCssController extends Controller
{
    public function __invoke(AppearanceService $appearance): Response
    {
        $primary = $this->safeColor((string) $appearance->get('primary_color'), '#4f46e5');
        $accent = $this->safeColor((string) $appearance->get('accent_color'), '#06b6d4');
        $container = min(max((int) $appearance->get('container_width', 1280), 960), 1920);
        $radius = min(max((int) $appearance->get('border_radius', 18), 0), 32);

        $css = <<<CSS
:root {
    --it-primary: {$primary};
    --it-accent: {$accent};
    --it-container: {$container}px;
    --it-radius: {$radius}px;
}
CSS;

        return response($css, 200, [
            'Content-Type' => 'text/css; charset=UTF-8',
            'Cache-Control' => 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function safeColor(string $value, string $fallback): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1 ? strtolower($value) : $fallback;
    }
}
