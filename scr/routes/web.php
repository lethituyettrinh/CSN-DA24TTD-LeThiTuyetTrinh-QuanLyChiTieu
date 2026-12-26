<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index']);

// Đường dẫn xem thử trang đăng nhập
Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});
// Xử lý Đăng ký (Khi bấm nút Submit) -> THÊM DÒNG NÀY
Route::post('/register', [AuthController::class, 'register']);

// Nhóm các route cần đăng nhập mới xem được (Bảo mật)
Route::middleware(['auth'])->group(function () {
    Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::view('/tips/saving', 'tips.saving')->name('tips.saving');
    Route::view('/tips/six-jars', 'tips.six-jars')->name('tips.six-jars');
    
  // --- QUẢN LÝ THU NHẬP ---
    Route::get('/incomes', [IncomeController::class, 'index'])->name('incomes.index');
    Route::get('/incomes/export', [IncomeController::class, 'export'])->name('incomes.export');
    Route::get('/incomes/create', [IncomeController::class, 'create'])->name('incomes.create');
    Route::post('/incomes', [IncomeController::class, 'store'])->name('incomes.store');
    // THÊM 3 DÒNG NÀY:
    // 1. Hiển thị form sửa
    Route::get('/incomes/{id}/edit', [IncomeController::class, 'edit'])->name('incomes.edit');
    // 2. Xử lý cập nhật dữ liệu (PUT)
    Route::put('/incomes/{id}', [IncomeController::class, 'update'])->name('incomes.update');
    // 3. Xử lý xóa dữ liệu (DELETE)
    Route::delete('/incomes/{id}', [IncomeController::class, 'destroy'])->name('incomes.destroy');

// ... Các route cũ của expenses ...
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/export', [ExpenseController::class, 'export'])->name('expenses.export');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    // --- THÊM 3 DÒNG MỚI NÀY ---
    Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/expenses/{id}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // --- QUẢN LÝ DANH MỤC ---
    Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::put('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update');

    // --- BÁO CÁO THỐNG KÊ ---
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');

    // --- CÀI ĐẶT TÀI KHOẢN ---
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Routes cho Chi tiêu
// Route::get('/expenses', function () { return view('expenses.index'); });
// Route::get('/expenses/create', function () { return view('expenses.create'); });

// Route Xử lý đăng nhập (Khi bấm nút Submit)
Route::post('/login', [AuthController::class, 'login']);

// Sửa thành (mới): Thêm cái đuôi ->name('login') vào cuối
Route::get('/login', function () {
    return view('login');
})->name('login');

// Route Đăng xuất
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
