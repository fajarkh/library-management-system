<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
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

Route::get('/', [HomeController::class, 'index']);

Route::post('/locale', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:en,id'],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return redirect()->back();
})->name('locale.update');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/home', [AdminController::class, 'index'])->middleware(['auth']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::view('/profile', 'admin.profile')->name('profile.show');

    // CATEGORY MANAGEMENT
    Route::get('/category_page', [AdminController::class, 'category_page']);
    Route::post('/add_category', [AdminController::class, 'add_category']);
    Route::get('/cat_delete/{id}', [AdminController::class, 'cat_delete']);
    Route::get('/edit_category/{id}', [AdminController::class, 'edit_category']);
    Route::post('/update_category/{id}', [AdminController::class, 'update_category']);

    // BOOKS MANAGEMENT
    Route::get('/add_book', [AdminController::class, 'add_book']);
    Route::post('/store_book', [AdminController::class, 'store_book']);
    Route::get('/show_book', [AdminController::class, 'show_book']);
    Route::get('/book_delete/{id}', [AdminController::class, 'book_delete']);
    Route::get('/edit_book/{id}', [AdminController::class, 'edit_book']);
    Route::post('/update_book/{id}', [AdminController::class, 'update_book']);

    // BORROW MANAGEMENT
    Route::get('/borrow_request', [AdminController::class, 'borrow_request'])->name('borrow_request');
    Route::post('/approved_book/{id}', [AdminController::class, 'approved_book'])->name('approved_book');
    Route::post('/returned_book/{id}', [AdminController::class, 'returned_book'])->name('returned_book');
    Route::post('/rejected_book/{id}', [AdminController::class, 'rejected_book'])->name('rejected_book');

    // USERS MANAGEMENT
    Route::get('/add_user', [AdminController::class, 'add_user'])->name('add_user');
    Route::post('/store_user', [AdminController::class, 'store_user'])->name('store_user');
    Route::get('/show_user', [AdminController::class, 'show_user'])->name('show_user');
    Route::get('/delete_user/{id}', [AdminController::class, 'delete_user'])->name('delete_user');
    Route::get('/edit_user/{id}', [AdminController::class, 'edit_user'])->name('edit_user');
    Route::post('/update_user/{id}', [AdminController::class, 'update_user'])->name('update_user');

    // TEACHERS MANAGEMENT
    Route::get('/guru_page', [AdminController::class, 'guru_page'])->name('guru_page');
    Route::get('/add_guru', [AdminController::class, 'add_guru'])->name('add_guru');
    Route::post('/store_guru', [AdminController::class, 'store_guru'])->name('store_guru');
    Route::get('/edit_guru/{id}', [AdminController::class, 'edit_guru'])->name('edit_guru');
    Route::post('/update_guru/{id}', [AdminController::class, 'update_guru'])->name('update_guru');
    Route::delete('/guru_delete/{id}', [AdminController::class, 'guru_delete'])->name('guru_delete');

    // GENERATE QR CODE
    Route::get('/download-qr/{id}', [AdminController::class, 'downloadQr'])->name('downloadQr');

    // GENERATE ALL QR CODE
    Route::get('/generate-all-qr-pdf', [AdminController::class, 'generateAllQrPdf'])->name('generateAllQrPdf');

    // BOOK IMPORT
    Route::get('/download-book-template', [AdminController::class, 'downloadBookTemplate'])->name('downloadBookTemplate');
    Route::post('/import-books', [AdminController::class, 'importBooks'])->name('importBooks');
});

Route::middleware('auth')->group(function () {
    Route::post('/borrow_books/{id}', [HomeController::class, 'borrow_books'])->name('borrow_books');
    Route::get('/book_history', [HomeController::class, 'book_history']);
    Route::delete('/cancel_req/{id}', [HomeController::class, 'cancel_req'])->name('cancel_req');
});

Route::get('/book_details/{id}', [HomeController::class, 'book_details']);
Route::get('/explore', [HomeController::class, 'explore']);
Route::get('/search', [HomeController::class, 'search']);
Route::get('/cat_search/{id}', [HomeController::class, 'cat_search']);
