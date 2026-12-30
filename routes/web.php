<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PublicInvitationController;
use App\Http\Controllers\ScannerController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/template', [PageController::class, 'templates'])->name('templates.index');
Route::get('/template/{template:slug}', [PageController::class, 'templateShow'])->name('templates.show');
Route::get('/fitur', [PageController::class, 'features'])->name('features');
Route::get('/template/{template:slug}/demo', [PageController::class, 'templateDemo'])->name('templates.demo');
Route::get('/harga', [PageController::class, 'pricing'])->name('pricing');
Route::get('/tentang', [PageController::class, 'about'])->name('about');

Route::get('/undangan/{slug}', [PublicInvitationController::class, 'show'])->name('invitation.show');
Route::post('/undangan/{slug}/rsvp', [PublicInvitationController::class, 'rsvp'])->middleware('throttle:20,1')->name('invitation.rsvp');
Route::post('/undangan/{slug}/ucapan', [PublicInvitationController::class, 'wish'])->middleware('throttle:20,1')->name('invitation.wish');
Route::get('/qr/{token}', [PublicInvitationController::class, 'qr'])->name('qr.guest');
Route::get('/qr/{token}/download', [PublicInvitationController::class, 'qrSvg'])->name('qr.guest.download');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Customer ----------
Route::middleware(['auth', 'role:customer'])->prefix('app')->group(function () {
    Route::get('/dashboard', [Customer\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/template', [Customer\TemplateController::class, 'index'])->name('my-templates.index');
    Route::get('/template/{template:slug}', [Customer\TemplateController::class, 'show'])->name('my-templates.show');
    Route::get('/undangan', [Customer\InvitationController::class, 'index'])->name('invitations.index');
    Route::get('/undangan/baru', [Customer\InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/undangan', [Customer\InvitationController::class, 'store'])->name('invitations.store');

    Route::prefix('/undangan/{invitation}')->group(function () {
        Route::get('/editor', [Customer\InvitationController::class, 'editor'])->name('invitations.editor');
        Route::put('/editor', [Customer\InvitationController::class, 'update'])->name('invitations.update');
        Route::get('/preview', [PublicInvitationController::class, 'preview'])->name('invitations.preview');
        Route::post('/media', [Customer\InvitationController::class, 'media'])->name('invitations.media');
        Route::delete('/media/{gallery}', [Customer\InvitationController::class, 'destroyMedia'])->name('invitations.media.destroy');
        Route::post('/publikasi', [Customer\InvitationController::class, 'publish'])->name('invitations.publish');
        Route::delete('/publikasi', [Customer\InvitationController::class, 'unpublish'])->name('invitations.unpublish');
        Route::delete('/', [Customer\InvitationController::class, 'destroy'])->name('invitations.destroy');

        Route::get('/tamu', [Customer\GuestController::class, 'index'])->name('guests.index');
        Route::post('/tamu', [Customer\GuestController::class, 'store'])->name('guests.store');
        Route::post('/tamu/import', [Customer\GuestController::class, 'import'])->name('guests.import');
        Route::get('/tamu/export', [Customer\GuestController::class, 'export'])->name('guests.export');
        Route::delete('/tamu', [Customer\GuestController::class, 'bulkDestroy'])->name('guests.bulk-destroy');
        Route::put('/tamu/{guest}', [Customer\GuestController::class, 'update'])->name('guests.update');
        Route::delete('/tamu/{guest}', [Customer\GuestController::class, 'destroy'])->name('guests.destroy');

        Route::get('/qr', [Customer\QrController::class, 'index'])->name('qr.index');
        Route::get('/qr/{guest}/svg', [Customer\QrController::class, 'svg'])->name('qr.svg');
        Route::post('/qr/{guest}/baru', [Customer\QrController::class, 'regenerate'])->name('qr.regenerate');

        Route::get('/statistik', [Customer\StatsController::class, 'show'])->name('stats.show');

        Route::get('/ucapan', [Customer\WishController::class, 'index'])->name('wishes.index');
        Route::post('/ucapan/{wish}/toggle', [Customer\WishController::class, 'toggle'])->name('wishes.toggle');
        Route::delete('/ucapan/{wish}', [Customer\WishController::class, 'destroy'])->name('wishes.destroy');

        Route::get('/petugas', [Customer\StaffController::class, 'index'])->name('staff.index');
        Route::post('/petugas', [Customer\StaffController::class, 'store'])->name('staff.store');
        Route::delete('/petugas/{user}', [Customer\StaffController::class, 'destroy'])->name('staff.destroy');

        Route::get('/paket', [Customer\PaymentController::class, 'package'])->name('invitations.package');
        Route::post('/paket', [Customer\PaymentController::class, 'store'])->name('invitations.package.store');
    });

    // Menu sidebar yang mengarah ke undangan aktif
    Route::get('/tamu', fn () => redirect_to_current('guests.index'))->name('menu.guests');
    Route::get('/qr', fn () => redirect_to_current('qr.index'))->name('menu.qr');
    Route::get('/statistik', fn () => redirect_to_current('stats.show'))->name('menu.stats');

    Route::get('/tamu/template-impor', [Customer\GuestController::class, 'template'])->name('guests.template');
    Route::get('/pembayaran', [Customer\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/pengaturan', [Customer\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/pengaturan', [Customer\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/bantuan', [Customer\ProfileController::class, 'help'])->name('help');
});

// ---------- Scanner (petugas & pemilik) ----------
Route::middleware(['auth', 'role:scanner,customer'])->prefix('scanner')->group(function () {
    Route::get('/', [ScannerController::class, 'index'])->name('scanner.index');
    Route::get('/aplikasi', [ScannerController::class, 'download'])->name('scanner.download');
    Route::get('/{invitation}', [ScannerController::class, 'show'])->name('scanner.show');
    Route::post('/{invitation}/scan', [ScannerController::class, 'scan'])->name('scanner.scan');
});

// ---------- Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/templates/contoh', [Admin\TemplateController::class, 'sample'])->name('templates.sample');
    Route::post('/templates/import', [Admin\TemplateController::class, 'import'])->name('templates.import');
    Route::resource('templates', Admin\TemplateController::class)->except('show');
    Route::resource('packages', Admin\PackageController::class)->except('show');
    Route::resource('faqs', Admin\FaqController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/customer', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customer/{user}/toggle', [Admin\CustomerController::class, 'toggle'])->name('customers.toggle');
    Route::get('/undangan', [Admin\InvitationController::class, 'index'])->name('invitations.index');
    Route::post('/undangan/{invitation}/arsip', [Admin\InvitationController::class, 'archive'])->name('invitations.archive');
    Route::get('/pembayaran', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::put('/pembayaran/{payment}', [Admin\PaymentController::class, 'update'])->name('payments.update');
    Route::get('/pengaturan', [Customer\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/pengaturan', [Customer\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('report');
    Route::get('/laporan/export', [Admin\ReportController::class, 'export'])->name('report.export');
});
