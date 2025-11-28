<?php

use App\Livewire\Home;
use App\Livewire\Homepage;
use App\Livewire\Product\Productitems;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use Symfony\Component\Routing\Attribute\Route as AttributeRoute;
use Symfony\Component\Routing\Route as RoutingRoute;
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/about', 'about/about')->name('about');
Route::view('/mission_and_vision', 'about/mission_and_vision')->name('mission_and_vision');
Route::view('/history', 'about/history')->name('history');
Route::view('/leaders', 'about/leaders')->name('leaders');

Route::view('/contact', 'contact')->name('contacts');

Route::view('/midstream', 'whatwedo/midstream')->name('midstream');
Route::view('/upstream', 'whatwedo/upstream')->name('upstream');

Route::view('/product', 'product_and_services/product')->name('product');
Route::view('/services', 'product_and_services/services')->name('services');

Route::view('/projects', 'projects/projects')->name('projects');

Route::get('homepage', Homepage::class)->name('homepage');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
