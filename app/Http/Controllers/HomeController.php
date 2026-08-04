<?php

namespace App\Http\Controllers;

use App\Services\AppearanceService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(AppearanceService $appearance): View
    {
        return view('home', [
            'sections' => $appearance->homepageSections(),
        ]);
    }
}
