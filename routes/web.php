<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\SessionController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ReporterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\IncidentTypeController;
use App\Http\Controllers\NotificationController;

// Public information pages are available before sign-in and report submission.
Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');
Route::view('/terms-of-use', 'terms-of-use')->name('terms-of-use');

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

    Route::get('/responder/incident-history', [IncidentController::class, 'incidentHistory'])->name('responder.incident-history');

    Route::get('/responder/incident-history/{id}', [IncidentController::class, 'historyDetails'])->name('responder.incident-history-details');

    Route::get('/responder/notifications', function(){
        return view('responder.notifications');
    })->name('responder.notifications');

    Route::get('/responder/notifications/data', [NotificationController::class, 'index'])->name('responder.notifications.data');
    Route::get('/responder/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::patch('/responder/notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::patch('/responder/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/responder/notifications/{id}', [NotificationController::class, 'delete']);

    Route::post('/responder/notification-devices', [NotificationController::class, 'registerDevice']);

    Route::delete('/responder/notification-devices', [NotificationController::class, 'removeDevice']);

    Route::get('/responder/profile/{id}', [UserController::class, 'show'])->name('responder.profile');
    Route::patch('/responder/profile/{id}', [UserController::class, 'editProfile'])->name('responder.profile.update');
    Route::patch('/responder/profile/{id}/password', [UserController::class, 'changePassword'])->middleware('throttle:6,1')->name('responder.profile.password');


    Route::get('/responder/active-incidents/data', [IncidentController::class, 'index'])->name('responder.active-incidents.data');

    Route::get('/responder/active-incidents/{id}', [IncidentController::class, 'show'])->name('responder.incident-details');
    Route::patch('/responder/active-incidents/{id}/status', [IncidentController::class, 'updateStatus'])->name('responder.incident-status');


});

Route::middleware(['auth', 'role:admin'])->group(function (){

    Route::get('/admin/dashboard', function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/all-incidents', function(){
        return view('admin.all-incidents');
    })->name('admin.all-incidents');

    Route::get('/admin/manage-responders', function(){
        return view('admin.responder-management');
    })->name('admin.manage-responders');

    Route::get('/admin/incident-types', function(){
        return view('admin.incident-types');
    })->name('admin.incident-types');

    Route::get('/admin/locations', function(){
        return view('admin.locations');
    })->name('admin.locations');

    Route::get('/admin/activity-logs', function(){
        return view('admin.activity-logs');
    })->name('admin.activity-logs');

    Route::get('/admin/profile', function(){
        return view('admin.profile');
    })->name('admin.profile');

});


Route::post('/incident', [IncidentController::class, 'store']);


Route::get('/locations', [LocationController::class, 'index']);

Route::get('/incidentTypes', [IncidentTypeController::class, 'index']);

Route::get('/track', [IncidentController::class, 'track']);

Route::get('/tracking/{reference_code}', [IncidentController::class, 'tracking'])->name('tracking');
