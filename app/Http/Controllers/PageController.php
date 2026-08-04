<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Services\PermissionResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly PermissionResolver $permissionResolver) {}

    public function show(Request $request, string $slug): View|RedirectResponse
    {
        if (! $this->permissionResolver->hasPermission($request->user(), 'pages.view')) {
            abort($request->user() ? 403 : 404);
        }

        $locale = app()->getLocale();
        $currentField = $locale === 'en' ? 'slug_en' : 'slug_ar';
        $otherField = $locale === 'en' ? 'slug_ar' : 'slug_en';

        $page = Page::query()->published()->where($currentField, $slug)->first();

        if (! $page) {
            $page = Page::query()->published()->where($otherField, $slug)->first();

            if ($page) {
                return redirect()->route('pages.show', [
                    'slug' => $page->getLocalizedSlug($locale),
                ]);
            }
        }

        abort_unless($page, 404);

        return view('pages.show', compact('page'));
    }
}
