<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\SessionController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\LocationController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', function(){
    return view('auth.login');
});

Route::post('/login', [SessionController::class, 'store']);
Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:responder'])->group(function (){

    Route::get('/responder/dashboard', function(){
        return view('responder.dashboard', [
            'incident' => (new IncidentController())->getIncidentCount()
        ]);
    })->name('responder.dashboard');

    Route::get('/responder/active-incidents', function(){
        return view('responder.active-incidents');
    })->name('responder.active-incidents');

    Route::get('/responder/my-incidents', function(){
        return view('responder.my-incidents');
    })->name('responder.my-incidents');

    Route::get('/responder/incident-history', function(){
        return view('responder.incident-history');
    })->name('responder.incident-history');

    Route::get('/responder/notifications', function(){
        return view('responder.notifications');
    })->name('responder.notifications');

    Route::get('/responder/profile', function(){
        return view('responder.profile');
    })->name('responder.profile');

});

Route::middleware(['auth', 'role:admin'])->group(function (){

    Route::get('/admin/dashboard', function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');

});


Route::post('/incident', [IncidentController::class, 'store']);


Route::get('/locations', [LocationController::class, 'index']);

Route::get('/track', [IncidentController::class, 'track']);

Route::get('/tracking/{reference_code}', [IncidentController::class, 'tracking'])->name('tracking');
