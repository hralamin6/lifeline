<?php

use App\Support\Spotlight;
use Illuminate\Http\Request;

require __DIR__.'/auth.php';
Route::livewire('/', 'web::home')->name('web.home');
Route::livewire('/app', 'app::dashboard')->name('app.dashboard');
Route::livewire('/app/settings', 'app::settings')->name('app.settings');
Route::livewire('/app/roles', 'app::role-manager')->name('app.roles');
Route::livewire('/app/user-roles', 'app::user-role-manager')->name('app.user-roles');

// Mary UI Spotlight Search Route
Route::get('/api/spotlight', function (Request $request) {
    return app(Spotlight::class)->search($request);
})->name('mary.spotlight');
