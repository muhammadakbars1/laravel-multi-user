<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return redirect()->route(Auth::user()->dashboardRoute());
    }

    public function superAdmin(): View
    {
        return view('dashboards.admin', [
            'stats' => [
                'total_users' => User::count(),
                'total_admins' => User::role('admin')->count(),
                'total_regular_users' => User::role('user')->count(),
                'total_contents' => Content::count(),
            ],
        ]);
    }

    public function admin(): View
    {
        $adminId = Auth::id();

        return view('dashboards.content-admin', [
            'stats' => [
                'my_contents' => Content::where('user_id', $adminId)->count(),
                'published_contents' => Content::where('user_id', $adminId)
                    ->whereNotNull('published_at')
                    ->count(),
            ],
        ]);
    }

    public function user(): View
    {
        return view('dashboards.user', [
            'stats' => [
                'published_contents' => Content::published()->count(),
            ],
        ]);
    }
}
