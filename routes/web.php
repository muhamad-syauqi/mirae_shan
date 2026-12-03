<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\PublicInvitationController;
use Illuminate\Support\Facades\Route;

// Pengunjung (tanpa login)
Route::get('/i/{slug}', [PublicInvitationController::class, 'show'])->name('invitation.public');
Route::post('/i/{slug}/rsvp', [PublicInvitationController::class, 'rsvp'])->middleware('throttle:10,1')->name('invitation.rsvp');

// Admin
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login']);
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::resource('invitations', InvitationController::class);
    Route::patch('invitations/{invitation}/template', [InvitationController::class, 'template'])->name('invitations.template');

    Route::post('invitations/{invitation}/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::post('invitations/{invitation}/guests/import', [GuestController::class, 'import'])->name('guests.import');
    Route::get('invitations/{invitation}/guests/export', [GuestController::class, 'export'])->name('guests.export');
    Route::post('invitations/{invitation}/guests/bulk-delete', [GuestController::class, 'bulkDestroy'])->name('guests.bulk');
    Route::get('invitations/{invitation}/guests/{guest}/edit', [GuestController::class, 'edit'])->name('guests.edit');
    Route::put('invitations/{invitation}/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::post('invitations/{invitation}/guests/{guest}/checkin', [GuestController::class, 'checkin'])->name('guests.checkin');
    Route::post('invitations/{invitation}/guests/{guest}/delete', [GuestController::class, 'destroy'])->name('guests.destroy');
});