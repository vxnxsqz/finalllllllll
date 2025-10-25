<?php
use App\Http\Controllers\bookController;
use App\Http\Controllers\exhibitionController;
use App\Http\Controllers\ArtworkController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/book', [bookController::class, 'index'])->name('book');


Route::middleware([ 
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/exhibition', [exhibitionController::class, 'index'])->name('exhibition');
    Route::get('/artworks', [ArtworkController::class, 'index'])->name('artworks');
    Route::post('/artworks/insert', [ArtworkController::class, 'insert'])->name('artworks.insert');
    Route::get('/artworks/{id}/edit', [ArtworkController::class, 'edit'])->name('artworks.edit');
    Route::post('/artworks/{id}', [ArtworkController::class, 'update'])->name('artworks.update');
    Route::get('/artworks/{id}/delete', [ArtworkController::class, 'delete'])->name('artworks.delete');
});
