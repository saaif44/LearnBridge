<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Very small spam filter for public forms.
 * Bots tend to fill every input, so a hidden "website" field that is not empty
 * means the request did not come from a real person. We also reject forms that
 * are submitted faster than a human could type (under 3 seconds).
 */
class BlockSpam
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('post')) {
            $tooFast = $request->filled('_ts') && (time() - (int) $request->input('_ts')) < 3;

            if ($request->filled('website') || $tooFast) {
                return back()->withInput()->with('error', 'Something went wrong. Please try again.');
            }
        }

        return $next($request);
    }
}
