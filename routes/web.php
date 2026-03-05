<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

// --- SẢN PHẨM ---
Route::get('admin/danh-sach-san-pham', [ProductController::class, 'index'])->name('product.index');
Route::get('admin/them-san-pham', [ProductController::class, 'create'])->name('product.create');
Route::post('admin/xu-ly-them-san-pham', [ProductController::class, 'store'])->name('product.store');
Route::get('admin/sua-san-pham/{id}', [ProductController::class, 'edit'])->name('product.edit');
Route::post('admin/xu-ly-cap-nhat-san-pham/{id}', [ProductController::class, 'update'])->name('product.update');
Route::get('admin/xoa-san-pham/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

// --- DANH MỤC ---
Route::get('admin/danh-sach-danh-muc', [CategoryController::class, 'index']);
Route::get('admin/them-danh-muc', [CategoryController::class, 'create']);
Route::post('admin/xu-ly-them-danh-muc', [CategoryController::class, 'store']);
Route::get('admin/sua-danh-muc/{id}', [CategoryController::class, 'edit']);
Route::post('admin/xu-ly-cap-nhat-danh-muc/{id}', [CategoryController::class, 'update']);
Route::get('admin/xoa-danh-muc/{id}', [CategoryController::class, 'destroy']);

// --- NGƯỜI DÙNG ---
Route::get('admin/them-nguoi-dung', [UserController::class, 'insert_form']);
Route::post('admin/xu-ly-them-nguoi-dung', [UserController::class, 'action_insert']);
Route::get('admin/danh-sach-nguoi-dung', [UserController::class, 'get_all']);
Route::get('admin/xoa-nguoi-dung/{id}', [UserController::class, 'del']);
Route::get('admin/thong-tin-nguoi-dung/{id}', [UserController::class, 'edit_form']);
Route::post('admin/xu-ly-cap-nhat-nguoi-dung/{id}', [UserController::class, 'action_update']);

Route::get('/', function () {
    return view('welcome');
});
