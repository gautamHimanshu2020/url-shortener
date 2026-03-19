<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class ShortUrlController extends Controller
{
    public function create()
    {
        $this->authorize('create', ShortUrl::class);
        return view('urls.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', ShortUrl::class);

        $request->validate([
            'long_url' => ['required', 'url', 'max:2048'],
        ]);

        $user = $request->user();

        ShortUrl::create([
            'user_id'    => $user->id,
            'company_id' => $user->company_id,
            'long_url'   => $request->long_url,
            'short_code' => $this->generateUniqueCode(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Short URL created successfully!');
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = Str::random(6);
        } while (ShortUrl::where('short_code', $code)->exists());

        return $code;
    }
public function download(Request $request)
{
    $user   = $request->user();
    $filter = $request->get('filter', 'this_month');

    
    $baseQuery = match($user->role) {
        \App\Enums\Role::SuperAdmin => ShortUrl::with(['user', 'company']),
        \App\Enums\Role::Admin      => ShortUrl::where('company_id', $user->company_id)
                                               ->with(['user', 'company']),
        default                     => ShortUrl::where('user_id', $user->id)
                                               ->with(['user', 'company']),
    };


    $filteredQuery = match($filter) {
        'today'      => $baseQuery->whereDate('created_at', today()),
        'last_week'  => $baseQuery->whereBetween('created_at', [now()->subWeek(), now()]),
        'last_month' => $baseQuery->whereBetween('created_at', [now()->subMonth(), now()]),
        default      => $baseQuery->whereMonth('created_at', now()->month)
                                  ->whereYear('created_at', now()->year),
    };

    
    $urls = $filteredQuery->latest()->get();

    
    $csv = "Short URL,Long URL,Hits,Company,User,Created On\n";
    foreach ($urls as $url) {
        $csv .= implode(',', [
            url('/r/' . $url->short_code),
            '"' . str_replace('"', '""', $url->long_url) . '"',
            $url->hits,
            '"' . ($url->company->name ?? '') . '"',
            '"' . ($url->user->name ?? '') . '"',
            $url->created_at->format('d M Y'),
        ]) . "\n";
    }

    $filename = 'urls-' . $filter . '-' . now()->format('Ymd') . '.csv';

    return response($csv, 200, [
        'Content-Type'        => 'text/csv',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    ]);
}
    
}