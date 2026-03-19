<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Company;
use App\Models\ShortUrl;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return match($user->role) {
            Role::SuperAdmin => $this->superAdminDashboard(),
            Role::Admin      => $this->adminDashboard($user),
            default          => $this->memberDashboard($user),
        };
    }

    private function superAdminDashboard()
    {
        $companies = Company::withCount(['users', 'shortUrls'])
            ->with(['shortUrls'])
            ->paginate(10);

        $totalUrls = ShortUrl::count();
        $totalHits = ShortUrl::sum('hits');

        $filter   = request('filter', 'this_month');
        $allUrls  = $this->filterByDate(
            ShortUrl::with(['user', 'company']),
            $filter
        )->latest()->paginate(10, ['*'], 'urls_page');

        return view('dashboard.super-admin', compact('companies', 'totalUrls', 'totalHits', 'allUrls', 'filter'));
    }

    private function adminDashboard($user)
    {
        $filter    = request('filter', 'this_month');
        $shortUrls = $this->filterByDate(
            ShortUrl::where('company_id', $user->company_id)->with('user'),
            $filter
        )->latest()->paginate(10);

        $members = $user->company->users()
            ->where('role', '!=', 'superadmin')
            ->withCount('shortUrls')
            ->with('shortUrls')
            ->paginate(10);

        $totalUrls = ShortUrl::where('company_id', $user->company_id)->count();
        $totalHits = ShortUrl::where('company_id', $user->company_id)->sum('hits');

        return view('dashboard.admin', compact('shortUrls', 'members', 'filter', 'totalUrls', 'totalHits'));
    }

    private function memberDashboard($user)
    {
        $filter    = request('filter', 'this_month');
        $shortUrls = $this->filterByDate(
            ShortUrl::where('user_id', $user->id),
            $filter
        )->latest()->paginate(10);

        $totalUrls = ShortUrl::where('user_id', $user->id)->count();
        $totalHits = ShortUrl::where('user_id', $user->id)->sum('hits');

        return view('dashboard.member', compact('shortUrls', 'filter', 'totalUrls', 'totalHits'));
    }

    private function filterByDate($query, string $filter)
    {
        return match($filter) {
            'today'      => $query->whereDate('created_at', today()),
            'last_week'  => $query->whereBetween('created_at', [now()->subWeek(), now()]),
            'last_month' => $query->whereBetween('created_at', [now()->subMonth(), now()]),
            default      => $query->whereMonth('created_at', now()->month)
                                  ->whereYear('created_at', now()->year),
        };
    }
}