<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalPraktikumController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SiLab
|--------------------------------------------------------------------------
*/

// Welcome / Landing Page SiLab Guest
Route::get('/', function () {
    $laboratoriums = \App\Models\Laboratorium::withCount('jadwals')
        ->where('status', '!=', 'nonaktif')
        ->take(4)
        ->get();
    $alats = \App\Models\Alat::with(['kategori', 'images'])->latest()->get();
    $kategoris = \App\Models\Kategori::all();

    return view('welcome', compact('laboratoriums', 'alats', 'kategoris'));
})->name('home');

// Guest Pages (Sesuai folder silab-guest)
Route::get('/about', fn () => view('guest.about'))->name('guest.about');
Route::get('/about.html', fn () => view('guest.about'));

Route::get('/service', function () {
    $alats = \App\Models\Alat::with(['kategori', 'images'])->latest()->get();
    $kategoris = \App\Models\Kategori::all();

    return view('guest.service', compact('alats', 'kategoris'));
})->name('guest.service');
Route::get('/service.html', fn () => redirect()->route('guest.service'));

Route::get('/project', fn () => view('guest.project'))->name('guest.project');
Route::get('/project.html', fn () => view('guest.project'));

Route::get('/contact', fn () => view('guest.contact'))->name('guest.contact');
Route::get('/contact.html', fn () => view('guest.contact'));

Route::get('/feature', fn () => view('guest.feature'))->name('guest.feature');
Route::get('/feature.html', fn () => view('guest.feature'));

Route::get('/quote', fn () => view('guest.quote'))->name('guest.quote');
Route::get('/quote.html', fn () => view('guest.quote'));

Route::get('/team', fn () => view('guest.team'))->name('guest.team');
Route::get('/team.html', fn () => view('guest.team'));

Route::get('/testimonial', fn () => view('guest.testimonial'))->name('guest.testimonial');
Route::get('/testimonial.html', fn () => view('guest.testimonial'));

// Guest — Laboratorium & Jadwal (Publik, tanpa login)
Route::get('/daftar-laboratorium', [LaboratoriumController::class, 'indexGuest'])->name('guest.laboratorium');
Route::get('/daftar-laboratorium/detail/{id}', [LaboratoriumController::class, 'showGuest'])->name('guest.laboratorium.show');
Route::get('/laboratorium.html', fn () => redirect()->route('guest.laboratorium'));

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Profile (Bisa diakses semua role)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Data Barang / Alat (Dapat dilihat oleh semua role terotentikasi)
    Route::get('/data-barang', function () {
        $alat = \App\Models\Alat::with('kategori')->paginate(10);
        return view('data-barang', compact('alat'));
    })->name('data-barang');
    Route::get('/data-barang.html', fn () => redirect()->route('data-barang'));

    // Peminjaman (Admin & Peminjam bisa akses form & daftar peminjaman)
    Route::resource('peminjaman', PeminjamanController::class);

    // ==========================================
    // KHUSUS ROLE ADMIN (Authorization Middleware)
    // ==========================================
    Route::middleware(['role:admin'])->group(function () {
        // Modul CRUD User (Hanya Admin)
        Route::resource('users', UserController::class);
        Route::get('/user.html', fn () => redirect()->route('users.index'));
        Route::get('/user-form.html', fn () => redirect()->route('users.create'));

        // Kelola Kategori (Hanya Admin)
        Route::resource('kategori', KategoriController::class);

        // CRUD Alat & Update Stok (Hanya Admin)
        Route::resource('alat', AlatController::class)->except(['index', 'show']);
        Route::patch('alat/{alat}/stock', [AlatController::class, 'updateStock'])->name('alat.stock');
        Route::delete('alat/{alat}/images/{alatImage}', [AlatController::class, 'destroyImage'])->name('alat.images.destroy');

        // Approval Peminjaman (Hanya Admin)
        Route::prefix('peminjaman/{peminjaman}')->group(function () {
            Route::post('approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
            Route::post('reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
            Route::post('mark-as-borrowed', [PeminjamanController::class, 'markAsBorrowed'])->name('peminjaman.mark-as-borrowed');
            Route::post('return', [PeminjamanController::class, 'returnItem'])->name('peminjaman.return');
        });

        // CRUD Laboratorium & Jadwal Praktikum (Hanya Admin)
        Route::resource('laboratorium', LaboratoriumController::class)->except(['index', 'show']);
        Route::resource('jadwal-praktikum', JadwalPraktikumController::class)->except(['index', 'show']);
    });

    // Read-only untuk Alat, Laboratorium, dan Jadwal Praktikum
    Route::get('alat', [AlatController::class, 'index'])->name('alat.index');
    Route::get('alat/{alat}', [AlatController::class, 'show'])->name('alat.show');
    Route::get('laboratorium', [LaboratoriumController::class, 'index'])->name('laboratorium.index');
    Route::get('laboratorium/{laboratorium}', [LaboratoriumController::class, 'show'])->name('laboratorium.show');
    Route::get('jadwal-praktikum', [JadwalPraktikumController::class, 'index'])->name('jadwal-praktikum.index');
    Route::get('jadwal-praktikum/{jadwal_praktikum}', [JadwalPraktikumController::class, 'show'])->name('jadwal-praktikum.show');
});

require __DIR__.'/auth.php';
