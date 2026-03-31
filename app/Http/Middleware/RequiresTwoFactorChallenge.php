<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequiresTwoFactorChallenge
{
    /**
     * Routes (by name) that are excluded from the 2FA challenge gate.
     *
     * @var array<int, string>
     */
    protected array $except = [
        'two-factor.challenge',
        'logout',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Livewire component AJAX requests carry this header. Intercepting them
        // returns HTML which Livewire tries to JSON.parse — causing the error.
        // The component action itself sets the session flag, so we let it through.
        if ($request->hasHeader('X-Livewire')) {
            return $next($request);
        }

        /** @var User|null $user */
        $user = $request->user();

        if (
            $user &&
            $user->hasTwoFactorEnabled() &&
            ! $request->session()->get('two_factor_passed', false) &&
            ! $this->isExcluded($request)
        ) {
            $request->session()->put('url.intended', $request->url());

            return redirect()->route('two-factor.challenge', navigate: true);
        }

        return $next($request);
    }

    /**
     * Determine whether the current request should bypass the 2FA gate.
     */
    protected function isExcluded(Request $request): bool
    {
        foreach ($this->except as $routeName) {
            if ($request->routeIs($routeName)) {
                return true;
            }
        }

        return false;
    }
}
