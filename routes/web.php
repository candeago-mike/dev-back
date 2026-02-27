<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\IndexController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;
/*
admin@gmail.com admin
*/
// Route::get('/', function () {
//     return Event::class->organizer();

// });

Route::get('/',[IndexController::class,'index'])->name('index');
Route::get('/events/{id}',[IndexController::class,'show'])->name('events.show');
Route::post('/inscription', [IndexController::class,'inscription'])->name('inscription');
Route::get('events/{id_event}/desincription/{id_user}', [IndexController::class,'desincription'])->name('desincription');
Route::get('/unsubscribe/{token}', [IndexController::class, 'unsubscribe'])
    ->name('unsubscribe');
Route::get('/form-login', function () {
    return view('form-login');
})->name('form-login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login');
Route::post('/logout', [IndexController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/createEvent', [IndexController::class,'createEvent'])->name('createEvent');

Route::get('/dashboardEvent', [IndexController::class,'dashboardEvent'])->name('dashboardEvent');
Route::post('/events/{event}/publish', [IndexController::class, 'publish'])
    ->middleware('auth')
    ->name('events.publish');

    Route::post('/events/{event}/cancel', [IndexController::class, 'cancel'])
    ->middleware('auth')
    ->name('events.cancel');
Route::post('/events', [IndexController::class, 'store'])
    ->middleware('auth')
    ->name('events.store');

Route::middleware('auth')->group(function () {

    Route::get('/events/{event}/invite', [IndexController::class, 'showInviteForm'])
        ->name('events.invite.form');

    Route::post('/events/{event}/invite', [IndexController::class, 'sendInvites'])
        ->name('events.invite.send');

});
    Route::middleware('auth')->group(function () {

    Route::get('/events/{event}/edit', [IndexController::class, 'edit'])
        ->name('events.edit');

    Route::put('/events/{event}', [IndexController::class, 'update'])
        ->name('events.update');
Route::get('/events/{event}/participants', [IndexController::class, 'participants'])
    ->middleware('auth')
    ->name('events.participants');
});