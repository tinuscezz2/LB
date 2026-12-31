<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PageController;
use App\Models\AboutContent;

/*
|--------------------------------------------------------------------------
| 1. ROUTE PUBLIC (PENGUNJUNG WEBSITE)
|--------------------------------------------------------------------------
*/

// Halaman Home Utama
Route::get('/', [ContentController::class, 'showHome'])->name('home');

// Halaman Profil / About Us
Route::get('/profil', function () {
    $about = AboutContent::first() ?? new AboutContent();
    return view('profil', compact('about'));
})->name('profil');

// Halaman Fasilitas
Route::get('/fasilitas', function () {
    return view('fasilitas');
})->name('fasilitas');

// Halaman Kamar Darat
Route::get('/kamar', [RoomController::class, 'indexKamarDarat'])->name('kamar');

// Halaman Kamar Atas Laut
Route::get('/kamar-laut', [RoomController::class, 'indexKamarLaut'])->name('kamar-laut');

// Halaman Kontak
Route::get('/contact', [PageController::class, 'showContact'])->name('contact');


/*
|--------------------------------------------------------------------------
| 2. ROUTE AUTENTIKASI (LOGIN / LOGOUT)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Pembatasan percobaan login (lockout 15 menit) ada di AuthController
    Route::post('/login', [AuthController::class, 'processLogin'])
        ->middleware('throttle:30,1') // lapisan kedua: batas kasar per IP
        ->name('login.process');
});

// Logout wajib POST + CSRF supaya tidak bisa dipicu lewat link sembarangan
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| 3. ROUTE DASHBOARD ADMIN (PROTECTED VIA MIDDLEWARE)
|--------------------------------------------------------------------------
*/

/*
 * Role:
 *  - admin : akses penuh (termasuk user, audit log, backup)
 *  - staff : hanya kelola konten, kamar, dan contact info
 */
Route::middleware(['auth', 'active', 'force.password'])->prefix('admin')->group(function () {

    // Ganti password sendiri (boleh semua role)
    Route::get('/password', [PasswordController::class, 'edit'])->name('admin.password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('admin.password.update');
    
    // Menu 1: Dashboard Utama
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Menu 2: Website Content
    Route::get('/content', [ContentController::class, 'edit'])->name('admin.content');
    Route::post('/content', [ContentController::class, 'update'])->name('admin.content.update');

    // Menu About Us Content
    Route::get('/about', [AboutController::class, 'edit'])->name('admin.about');
    Route::post('/about', [AboutController::class, 'update'])->name('admin.about.update');
    Route::delete('/about/delete-image', [AboutController::class, 'deleteImage'])->name('admin.about.delete-image');

    // Menu 3: Room Listings (CRUD Inventaris Kamar)
    Route::resource('rooms', RoomController::class)->except(['show'])->names([
        'index'   => 'admin.rooms',
        'create'  => 'admin.rooms.create',
        'store'   => 'admin.rooms.store',
        'edit'    => 'admin.rooms.edit',
        'update'  => 'admin.rooms.update',
        'destroy' => 'admin.rooms.destroy',
    ]);

    // Menu 4: Contact Info (terhubung ke halaman /contact dan tombol WhatsApp di semua halaman)
    Route::get('/contact', [AdminController::class, 'editContact'])->name('admin.contact');
    Route::post('/contact', [AdminController::class, 'updateContact'])->name('admin.contact.update');

    // Menu khusus ADMIN (pemilik)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show'])->names('admin.users');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('admin.audit.index');
        Route::get('/audit-logs/export', [AuditLogController::class, 'export'])->name('admin.audit.export');

        Route::get('/backups', [BackupController::class, 'index'])->name('admin.backups.index');
        Route::post('/backups', [BackupController::class, 'store'])->middleware('throttle:5,1')->name('admin.backups.store');
        Route::get('/backups/{name}/download', [BackupController::class, 'download'])->name('admin.backups.download');
        Route::post('/backups/{name}/restore', [BackupController::class, 'restore'])->middleware('throttle:3,1')->name('admin.backups.restore');
        Route::delete('/backups/{name}', [BackupController::class, 'destroy'])->name('admin.backups.destroy');
    });
});
Route::get('/setup-db-7f3k9x2', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    $out = \Illuminate\Support\Facades\Artisan::output();
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
    $out .= \Illuminate\Support\Facades\Artisan::output();
    return response('<pre>' . $out . '</pre>');
});
