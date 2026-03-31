<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class Spotlight
{
    /**
     * Search and return the results.
     */
    public function search(Request $request): Collection
    {
        $search = $request->search;

        return collect([
            User::where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->take(5)
                ->get()
                ->map(function (User $user) {
                    return [
                        'avatar' => $user->avatar,
                        'name' => $user->name,
                        'description' => $user->email,
                        'link' => "/users/{$user->id}",
                    ];
                }),

            collect([
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" /></svg>',
                    'name' => 'Settings',
                    'description' => 'Change application settings',
                    'link' => '/admin/settings',
                ],
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>',
                    'name' => 'Security',
                    'description' => 'Two-factor authentication',
                    'link' => route('two-factor.setup'),
                ],
            ])->filter(fn ($item) => str_contains(strtolower($item['name']), strtolower($search))),
        ])->flatten(1);
    }
}
