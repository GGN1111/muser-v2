<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AlbumListController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\SongRatingController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;

// ==========================================
// PUBLIC ROUTES (No login required)
// ==========================================
Route::get('/', [AlbumController::class, 'home']);

Route::get('/albums', [AlbumController::class, 'index']);
Route::get('/albums/{album}', [AlbumController::class, 'show']); // Fixed!

Route::get('/songs', [SongController::class, 'index']); // Removed the duplicate
Route::get('/songs/{song}', [SongController::class, 'show']);

Route::get('/artists', [ArtistController::class, 'index']);
Route::get('/artists/{artist}', [ArtistController::class, 'show']);
Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{genre}', [GenreController::class, 'show']);

Route::get('/lists', [AlbumListController::class, 'index']);
Route::get('/lists/{list}', [AlbumListController::class, 'show'])->whereNumber('list');
Route::get('/users/{username}', PublicProfileController::class);
Route::get('/search', SearchController::class);
Route::get('/about', function () { return view('about'); });
Route::redirect('/services', '/#services'); // Now a part of the home page
Route::get('/team', function () { return view('team'); });
Route::get('/contact', function () { return view('contact'); });
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1');


// ==========================================
// ADMIN ROUTES (Admins only)
// ==========================================
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'admin']);

    // Real songs from an online music database
    Route::get('/music', [MusicController::class, 'index']);
    Route::post('/music', [MusicController::class, 'store']);
    Route::post('/music/albums', [MusicController::class, 'storeAlbum']);

    // Albums CRUD
    Route::get('/albums', [AlbumController::class, 'adminIndex']);
    Route::get('/albums/create', [AlbumController::class, 'create']);
    Route::post('/albums', [AlbumController::class, 'store']);
    Route::get('/albums/{album}/edit', [AlbumController::class, 'edit']);
    Route::put('/albums/{album}', [AlbumController::class, 'update']);
    Route::delete('/albums/{album}', [AlbumController::class, 'destroy']);

    // Songs CRUD
    Route::get('/songs', [SongController::class, 'adminIndex']);
    Route::get('/songs/create', [SongController::class, 'create']);
    Route::post('/songs', [SongController::class, 'store']);
    Route::get('/songs/{song}/edit', [SongController::class, 'edit']);
    Route::put('/songs/{song}', [SongController::class, 'update']);
    Route::delete('/songs/{song}', [SongController::class, 'destroy']);

    // Artists and genres CRUD
    Route::post('/artists/pictures', [ArtistController::class, 'findPictures']);
    foreach (['artists' => ArtistController::class, 'genres' => GenreController::class] as $path => $controller) {
        Route::get("/{$path}", [$controller, 'adminIndex']);
        Route::get("/{$path}/create", [$controller, 'create']);
        Route::post("/{$path}", [$controller, 'store']);
        Route::get("/{$path}/{id}/edit", [$controller, 'edit'])->whereNumber('id');
        Route::put("/{$path}/{id}", [$controller, 'update'])->whereNumber('id');
        Route::delete("/{$path}/{id}", [$controller, 'destroy'])->whereNumber('id');
    }

    // Users
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/create', [UserController::class, 'create']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/{user}/edit', [UserController::class, 'edit']);
    Route::put('/users/{user}', [UserController::class, 'update']);

    // Contact messages
    Route::get('/messages', [ContactController::class, 'adminIndex']);
    Route::delete('/messages/{message}', [ContactController::class, 'destroy']);
});

// ==========================================
// BREEZE AUTH ROUTES
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stats', StatsController::class);

    Route::post('/albums/{album}/reviews', [ReviewController::class, 'store']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

    Route::post('/songs/{song}/ratings', [SongRatingController::class, 'store']);
    Route::delete('/song-ratings/{rating}', [SongRatingController::class, 'destroy']);

    // Album lists
    Route::get('/lists/create', [AlbumListController::class, 'create']);
    Route::post('/lists', [AlbumListController::class, 'store']);
    Route::get('/lists/{list}/edit', [AlbumListController::class, 'edit']);
    Route::put('/lists/{list}', [AlbumListController::class, 'update']);
    Route::delete('/lists/{list}', [AlbumListController::class, 'destroy']);
    Route::post('/lists/{list}/albums/{album}/up', [AlbumListController::class, 'moveUp']);
    Route::post('/albums/{album}/lists', [AlbumListController::class, 'addAlbum']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/favorites', [ProfileController::class, 'updateFavorites']);
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';