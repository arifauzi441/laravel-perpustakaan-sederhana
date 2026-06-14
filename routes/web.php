<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member\MemberDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\Admin\AdminBorrowingController;
use App\Http\Controllers\Member\MemberBookController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);

    // Category CRUD
    Route::get('/admin/categories', [CategoryController::class, 'index']);
    Route::get('/admin/categories/create', [CategoryController::class, 'create']);
    Route::post('/admin/categories', [CategoryController::class, 'store']);
    Route::get('/admin/categories/{id}/edit', [CategoryController::class, 'edit']);
    Route::put('/admin/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy']);

    // Book CRUDRoute::get('/admin/books', [AdminBookController::class, 'index']);
    Route::get('/admin/books/create', [AdminBookController::class, 'create']);
    Route::get('/admin/books', [AdminBookController::class, 'index']);
    Route::post('/admin/books', [AdminBookController::class, 'store']);
    Route::get('/admin/books/{id}/edit', [AdminBookController::class, 'edit']);
    Route::put('/admin/books/{id}', [AdminBookController::class, 'update']);
    Route::delete('/admin/books/{id}', [AdminBookController::class, 'destroy']);

    // Borrowing Management (ADMIN)
    Route::get('/admin/borrowings', [AdminBorrowingController::class, 'index']);
    Route::post('/admin/borrowings/{id}/approve', [AdminBorrowingController::class, 'approve']);
    Route::post('/admin/borrowings/{id}/reject', [AdminBorrowingController::class, 'reject']);
    Route::post('/admin/borrowings/{id}/return', [AdminBorrowingController::class, 'returnBook']);

    Route::get('/admin/members', [UserController::class, 'index']);
    Route::get('/admin/members/{id}', [UserController::class, 'show']);
    Route::post('/admin/users/{id}/suspend', [UserController::class, 'suspend']);
    Route::post('/admin/users/{id}/activate', [UserController::class, 'activate']);

    // Suspend Member
    Route::post('/admin/users/{id}/suspend', [UserController::class, 'suspend']);
});

/*
|--------------------------------------------------------------------------
| MEMBER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['role:member'])->group(function () {

    // Dashboard Member
    Route::get('/member/dashboard', [MemberDashboardController::class, 'index']);
    
    // Books Catalog
    Route::get('/member/books', [MemberBookController::class, 'index']);
    // Search (AJAX)
    Route::get('/member/books/search', [MemberBookController::class, 'search']);
    Route::get('/member/books/{id}', [MemberBookController::class, 'show']);

    // Borrow System
    Route::post('/member/borrow/{book_id}', [BorrowingController::class, 'borrow']);
    Route::get('/member/borrowings', [BorrowingController::class, 'myBorrowings']);
});

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});