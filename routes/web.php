<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Situs publik
|--------------------------------------------------------------------------
*/
Route::get('/', [Site\HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', Site\SitemapController::class)->name('sitemap');
Route::get('/profil', [Site\PageController::class, 'profile'])->name('profile');
Route::get('/prasyarat', [Site\PageController::class, 'terms'])->name('terms');
Route::get('/privasi', [Site\PageController::class, 'privacy'])->name('privacy');
Route::get('/status', [Site\PageController::class, 'status'])->name('status');

Route::get('/produk-hukum', [Site\DocumentController::class, 'index'])->name('documents.index');
Route::get('/produk-hukum/hitung', [Site\DocumentController::class, 'count'])->name('documents.count');
Route::get('/produk-hukum/{document}', [Site\DocumentController::class, 'show'])->name('documents.show');
Route::get('/produk-hukum/{document}/unduh', [Site\DocumentController::class, 'download'])->name('documents.download');
Route::get('/produk-hukum/{document}/berkas', [Site\DocumentController::class, 'file'])->name('documents.file');

Route::get('/media', [Site\MediaController::class, 'index'])->name('media.index');
Route::get('/media/{post}', [Site\MediaController::class, 'show'])->name('media.show');

Route::get('/statistik', [Site\StatisticController::class, 'index'])->name('statistics');

Route::get('/usulan', [Site\ProposalController::class, 'index'])->name('proposals.index');

Route::get('/kontak', [Site\ContactController::class, 'show'])->name('contact');
Route::post('/kontak', [Site\ContactController::class, 'store'])->middleware('throttle:5,10')->name('contact.store');

// Tautan lama prototype (*.html) diarahkan ke URL baru
Route::get('/{page}.html', [Site\PageController::class, 'legacy'])->where('page', '[a-z]+');

/*
|--------------------------------------------------------------------------
| Masuk / keluar
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'show'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Panel pengelola — admin & operator (Bagian Hukum)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'active'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Dokumen produk hukum
    Route::resource('dokumen', Admin\DocumentController::class)
        ->except('show')->parameters(['dokumen' => 'document'])->names('documents');
    Route::delete('dokumen/{document}/berkas', [Admin\DocumentController::class, 'destroyFile'])->name('documents.file.destroy');

    // Usulan produk hukum OPD
    Route::resource('usulan', Admin\ProposalController::class)
        ->parameters(['usulan' => 'proposal'])->names('proposals');
    Route::post('usulan/{proposal}/tindak-lanjut', [Admin\ProposalController::class, 'followUp'])->name('proposals.follow-up');
    Route::get('usulan/{proposal}/berkas', [Admin\ProposalController::class, 'file'])->name('proposals.file');
    Route::get('usulan/{proposal}/terbitkan', [Admin\ProposalController::class, 'publish'])->name('proposals.publish');

    // Media (berita, pengumuman, artikel, panduan)
    Route::resource('media', Admin\PostController::class)
        ->except('show')->parameters(['media' => 'post'])->names('posts');
    Route::delete('media/{post}/gambar/{name}', [Admin\PostController::class, 'destroyImage'])
        ->where('name', '[A-Za-z0-9._-]+')->name('posts.image.destroy');

    // Pesan masuk
    Route::get('pesan', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::patch('pesan/{message}/baca', [Admin\MessageController::class, 'toggleRead'])->name('messages.read');
    Route::post('pesan/baca-semua', [Admin\MessageController::class, 'readAll'])->name('messages.read-all');
    Route::delete('pesan/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

    // Profil sendiri & dokumentasi
    Route::get('profil', [Admin\ProfileController::class, 'edit'])->name('profile');
    Route::put('profil', [Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::put('profil/kata-sandi', [Admin\ProfileController::class, 'password'])->name('profile.password');
    Route::get('dokumentasi', [Admin\GuideController::class, 'index'])->name('guide');

    // Khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('pengguna', Admin\UserController::class)
            ->except('show')->parameters(['pengguna' => 'user'])->names('users');

        Route::get('kategori', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('kategori', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('kategori/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::post('kategori/{category}/pindah/{direction}', [Admin\CategoryController::class, 'move'])
            ->whereIn('direction', ['naik', 'turun'])->name('categories.move');
        Route::delete('kategori/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('kategori-media', [Admin\PostCategoryController::class, 'index'])->name('post-categories.index');
        Route::post('kategori-media', [Admin\PostCategoryController::class, 'store'])->name('post-categories.store');
        Route::put('kategori-media/{postCategory}', [Admin\PostCategoryController::class, 'update'])->name('post-categories.update');
        Route::post('kategori-media/{postCategory}/pindah/{direction}', [Admin\PostCategoryController::class, 'move'])
            ->whereIn('direction', ['naik', 'turun'])->name('post-categories.move');
        Route::delete('kategori-media/{postCategory}', [Admin\PostCategoryController::class, 'destroy'])->name('post-categories.destroy');

        Route::get('opd', [Admin\OpdController::class, 'index'])->name('opds.index');
        Route::post('opd', [Admin\OpdController::class, 'store'])->name('opds.store');
        Route::put('opd/{opd}', [Admin\OpdController::class, 'update'])->name('opds.update');
        Route::delete('opd/{opd}', [Admin\OpdController::class, 'destroy'])->name('opds.destroy');

        Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
