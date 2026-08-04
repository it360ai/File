<?php

namespace App\Http\Controllers;

use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('dashboard.index', ['user' => $request->user()]);
    }

    public function profile(Request $request): View
    {
        return view('dashboard.profile', ['user' => $request->user()]);
    }

    public function security(Request $request): View
    {
        return view('dashboard.security', [
            'user' => $request->user()->loadMissing('passkeys'),
            'sessions' => $this->sessionsFor($request),
        ]);
    }

    /** @return Collection<int, object> */
    private function sessionsFor(Request $request): Collection
    {
        if (config('session.driver') !== 'database' || ! Schema::hasTable('sessions')) {
            return collect();
        }

        return DB::table('sessions')
            ->select(['id', 'ip_address', 'user_agent', 'last_activity'])
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->orderByDesc('last_activity')
            ->get()
            ->map(function (object $session) use ($request): object {
                $session->is_current = hash_equals((string) $request->session()->getId(), (string) $session->id);
                $session->last_activity_at = now()->setTimestamp((int) $session->last_activity);

                return $session;
            });
    }

    public function preferences(Request $request): View
    {
        return view('dashboard.preferences', [
            'user' => $request->user(),
            'timezones' => DateTimeZone::listIdentifiers(),
        ]);
    }
}
