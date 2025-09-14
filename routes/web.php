<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;


// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');


// Chi tiết phim: /chi-tiet/{slug}
Route::get('/chi-tiet/{movie:slug}', [MovieController::class, 'detail'])
->where('movie', '[A-Za-z0-9\-]+')
->name('movie.detail');


// Xem phim: /xem/{movieSlug}/{episodeSlug}
Route::get('/xem/{movie:slug}/{episode:slug}', [MovieController::class, 'watch'])
->where(['movie' => '[A-Za-z0-9\-]+', 'episode' => '[A-Za-z0-9\-]+'])
->name('movie.watch');


// Thể loại: /the-loai/{slug}
Route::get('/the-loai/{category:slug}', [CategoryController::class, 'index'])
->where('category', '[A-Za-z0-9\-]+')
->name('category.show');


// Quốc gia: /quoc-gia/{slug}
Route::get('/quoc-gia/{country:slug}', [CountryController::class, 'index'])
->where('country', '[A-Za-z0-9\-]+')
->name('country.show');


// Tìm kiếm mới: /tim-kiem?q=...
// URL sạch: /tim-kiem hoặc /tim-kiem/{q?}
Route::prefix('tim-kiem')->group(function () {
    Route::get('live', [SearchController::class, 'live'])->name('search.live');
    Route::get('{q?}', [SearchController::class, 'index'])
        ->where('q', '^(?!live$).*')
        ->name('search');
});



// Auth cơ bản
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


// Khuyến nghị dùng POST cho logout để bảo mật, nhưng vẫn hỗ trợ GET nếu bạn muốn tương thích
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);