<?php

use App\Http\Controllers\Api\V1\TechStoreApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RESTful API v1 (tiền tố /api) - mỗi thành viên thêm vào vùng của mình
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    /* ---------- 5. TỰ - API sản phẩm / AI công khai ---------- */
    Route::get('/products', [TechStoreApiController::class, 'products']);
    Route::get('/products/{slug}', [TechStoreApiController::class, 'showProduct']);
    Route::post('/ai-advisor/recommend', [TechStoreApiController::class, 'recommend'])
        ->middleware('throttle:20,1');

    /* ---------- Endpoint nhạy cảm yêu cầu xác thực Sanctum / RBAC ---------- */
    Route::get('/stats', [TechStoreApiController::class, 'stats'])
        ->middleware(['auth:sanctum', 'role:staff,admin']);
    Route::get('/orders/{orderCode}', [TechStoreApiController::class, 'trackOrder'])
        ->middleware('auth:sanctum');
});
