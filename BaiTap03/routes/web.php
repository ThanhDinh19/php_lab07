<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

// 1. Route có tham số động {page}, bắt buộc phải là số
Route::get('/articles/page/{page}', function ($page) {
    return "Trang bài viết số: " . (int)$page;
})->whereNumber('page')->name('articles.page');

// 2. Tham số tùy chọn {slug?} với regex chỉ cho phép chữ thường, số và dấu -
Route::get('/articles/slug/{slug?}', function ($slug = 'khong-co-slug') {
    return "Slug: " . $slug;
})->where('slug', '[a-z0-9-]+')->name('articles.slug');

// 3. Route group với prefix 'admin'
Route::prefix('admin')->group(function () {
    Route::get('/articles', fn() => 'Quản trị bài viết')->name('admin.articles.index');

    // Ví dụ thêm route khác trong group admin:
    Route::get('/articles/create', fn() => 'Tạo bài viết (Admin)')->name('admin.articles.create');
});

Route::resource('articles', ArticleController::class);