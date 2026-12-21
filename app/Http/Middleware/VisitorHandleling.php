<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class VisitorHandleling
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Retrieve the authenticated user and the visitor key from the request cookies.
        $user = $request->user();
        $visitorKey = $request->cookie('visitor_key') ?? null;

        // Injects the visitor key if the user is not authenticated and no visitor key exists.
        if (! $user) {
            $this->handleVisitorKey($visitorKey);
        }

        return $next($request);
    }

    protected function handleVisitorKey(?string $visitorKey): void
    {
        $create = false;

        if (! $visitorKey) {
            $create = true;
        }

        if ($visitorKey) {
            $visitor = Visitor::where('visitor_key', $visitorKey)->first();

            // Refreshes the visitor's expiration and update timestamps if the visitor exists.
            if ($visitor) {
                $visitor->update([
                    'updated_at' => now(),
                    'expires_at' => now()->addDays(30), // Refresh 30 days expiration.
                ]);
            } else {
                // Otherwise, mark for creation of a new visitor key.
                $create = true;
            }
        }

        // If marked for creation, generate a new visitor key, store it, and set it as a cookie.
        if ($create) {
            $visitorKey = Str::uuid();

            Visitor::create([
                'visitor_key' => $visitorKey,
            ]);

            cookie()->queue('visitor_key', $visitorKey, 60 * 24 * 30); // 30 days
        }
    }
}
