
<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\StructureController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ContactController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ClassProfileController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\StructureController as AdminStructureController;
use App\Http\Controllers\Admin\AlbumController as AdminAlbumController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\SiteSettingController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tentang', [AboutController::class, 'index'])->name('about');

Route::get('/struktur', [StructureController::class, 'index'])->name('structure');

Route::get('/album', [AlbumController::class, 'index'])->name('album');

Route::get('/album/{id}', [AlbumController::class, 'show'])->name('album.show');

Route::get('/anggota', [MemberController::class, 'index'])->name('member');

Route::get('/anggota/{id}', [MemberController::class, 'show'])->name('member.show');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Profil Kelas
    Route::resource('class-profile', ClassProfileController::class)
        ->except(['show']);


    // Anggota Kelas
    Route::resource('members', AdminMemberController::class)
        ->except(['show']);


    // Struktur Kelas
    Route::resource('structures', AdminStructureController::class)
        ->except(['show']);


    // Album Kegiatan
    Route::resource('albums', AdminAlbumController::class)
        ->except(['show']);


    // Foto Album
    Route::prefix('albums/{album}/photos')->name('photos.')->group(function () {

        Route::get('/', [PhotoController::class, 'index'])
            ->name('index');

        Route::get('/create', [PhotoController::class, 'create'])
            ->name('create');

        Route::post('/', [PhotoController::class, 'store'])
            ->name('store');

    });

    Route::get('/photos/{id}/edit', [PhotoController::class, 'edit'])
        ->name('photos.edit');

    Route::put('/photos/{id}', [PhotoController::class, 'update'])
        ->name('photos.update');

    Route::delete('/photos/{id}', [PhotoController::class, 'destroy'])
        ->name('photos.destroy');


    // Pengaturan Website
    Route::get('/site-settings', [SiteSettingController::class, 'index'])
        ->name('site-settings.index');

    Route::put('/site-settings', [SiteSettingController::class, 'update'])
        ->name('site-settings.update');

});

require __DIR__.'/auth.php';
