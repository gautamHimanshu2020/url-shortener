<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    /**
     * Short URLs are NOT publicly resolvable.
     * User must be authenticated to use them.
     */
    public function redirect(Request $request, string $code)
    {
        // Auth middleware is applied in routes — this handles the redirect
        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();

        // Increment hit count
        $shortUrl->increment('hits');

        return redirect($shortUrl->long_url);
    }
}