<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [\App\Http\Controllers\CatalogController::class, 'index'])->name('welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:director')->group(function () {
        Route::get('/director/dashboard', [DashboardController::class, 'director'])->name('director.dashboard');
        Route::get('/director/admins', [\App\Http\Controllers\DirectorAdminController::class, 'index'])->name('director.admins.index');
        Route::get('/director/admins/create', [\App\Http\Controllers\DirectorAdminController::class, 'create'])->name('director.admins.create');
        Route::post('/director/admins', [\App\Http\Controllers\DirectorAdminController::class, 'store'])->name('director.admins.store');
        Route::delete('/director/admins/{user}', [\App\Http\Controllers\DirectorAdminController::class, 'destroy'])->name('director.admins.destroy');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::resource('/admin/readers', \App\Http\Controllers\AdminReaderController::class)->parameters([
            'readers' => 'reader',
        ])->names([
            'index' => 'readers.index',
            'create' => 'readers.create',
            'store' => 'readers.store',
            'edit' => 'readers.edit',
            'update' => 'readers.update',
            'destroy' => 'readers.destroy',
        ])->except(['show']);
        Route::resource('/admin/authors', \App\Http\Controllers\AuthorController::class)->names([
            'index' => 'authors.index',
            'create' => 'authors.create',
            'store' => 'authors.store',
            'edit' => 'authors.edit',
            'update' => 'authors.update',
            'destroy' => 'authors.destroy',
        ])->except(['show']);
        Route::resource('/admin/categories', \App\Http\Controllers\CategoryController::class)->names([
            'index' => 'categories.index',
            'create' => 'categories.create',
            'store' => 'categories.store',
            'edit' => 'categories.edit',
            'update' => 'categories.update',
            'destroy' => 'categories.destroy',
        ])->except(['show']);
        Route::resource('/admin/books', \App\Http\Controllers\BookController::class)->names([
            'index' => 'books.index',
            'create' => 'books.create',
            'store' => 'books.store',
            'edit' => 'books.edit',
            'update' => 'books.update',
            'destroy' => 'books.destroy',
        ])->except(['show']);
        Route::resource('/admin/borrows', \App\Http\Controllers\BorrowController::class)->names([
            'index' => 'borrows.index',
            'create' => 'borrows.create',
            'store' => 'borrows.store',
            'edit' => 'borrows.edit',
            'update' => 'borrows.update',
            'destroy' => 'borrows.destroy',
        ])->except(['show']);
    });

    Route::middleware('role:reader')->group(function () {
        Route::get('/home', [DashboardController::class, 'reader'])->name('reader.home');
        Route::get('/reading-list', [\App\Http\Controllers\CatalogController::class, 'readingList'])->name('reader.readinglist');
        Route::get('/saved', [\App\Http\Controllers\CatalogController::class, 'savedList'])->name('reader.savedlist');
        Route::get('/my-borrows', [\App\Http\Controllers\CatalogController::class, 'myBorrows'])->name('reader.myborrows');
        Route::post('/books/{book}/like', [\App\Http\Controllers\ReaderInteractionController::class, 'like'])->name('reader.like');
        Route::post('/books/{book}/save', [\App\Http\Controllers\ReaderInteractionController::class, 'save'])->name('reader.save');
        Route::post('/books/{book}/rate', [\App\Http\Controllers\ReaderInteractionController::class, 'rate'])->name('reader.rate');
        Route::post('/books/{book}/reading-list', [\App\Http\Controllers\ReaderInteractionController::class, 'addToReadingList'])->name('reader.readinglist.add');
        Route::delete('/books/{book}/reading-list', [\App\Http\Controllers\ReaderInteractionController::class, 'removeFromReadingList'])->name('reader.readinglist.remove');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/catalog', [\App\Http\Controllers\CatalogController::class, 'index'])->name('catalog.index');
Route::get('/books/{book}', [\App\Http\Controllers\CatalogController::class, 'show'])->name('catalog.show');

require __DIR__.'/auth.php';
