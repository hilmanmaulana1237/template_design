<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', \App\Livewire\UserDashboard::class)->middleware(['auth'])->name('dashboard');

Route::get('/test', function () {
    return view('test');
})->name('test');

// User Task Routes (Non-Filament)
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', \App\Livewire\TaskDashboard::class)->name('dashboard');
    Route::get('/my-tasks', \App\Livewire\MyTasks::class)->name('my-tasks');
    Route::get('/task/{task}/work', \App\Livewire\TaskWorkWizard::class)->name('task.work');
    Route::get('/history', \App\Livewire\TaskHistory::class)->name('history');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // Information Page
    Volt::route('pages/information', 'pages.information')->name('pages.information');
});

require __DIR__ . '/auth.php';
