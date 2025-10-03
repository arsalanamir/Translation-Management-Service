<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        $header = $request->bearerToken();

        if (! $header) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = ApiToken::where('token', hash('sha256', $header))
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();

        if (! $token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Optionally set authenticated user
        $request->setUserResolver(fn() => $token->user);

        return $next($request);
    }
}
