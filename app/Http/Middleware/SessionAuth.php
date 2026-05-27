<?php

namespace App\Http\Middleware;

use App\Models\UserAccount;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SessionAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $userId = (int) ($request->session()->get('user_id') ?? 0);

        if ($userId <= 0) {
            return $this->unauthenticated($request);
        }

        $user = UserAccount::query()->find($userId);

        if (! $user || ! $user->is_active) {
            $request->session()->forget('user_id');

            return $this->unauthenticated($request);
        }

        $request->attributes->set('sessionUser', $user);
        view()->share('sessionUser', $user);

        return $next($request);
    }

    private function unauthenticated(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return redirect()->route('login')->withErrors([
            'general' => 'Please log in to continue.',
        ]);
    }
}
