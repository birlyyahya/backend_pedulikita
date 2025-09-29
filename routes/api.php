<?php

use App\Models\Categories;
use Illuminate\Http\Request;
use App\Policies\CategoriesPolicy;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ArticleCampaignController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('users')->group(function () {
        Route::get('/', [AuthController::class, 'index']);
        Route::get('/{user}', [AuthController::class, 'show']);
        Route::put('/{user}', [AuthController::class, 'update']);
        Route::delete('/{user}', [AuthController::class, 'delete']);
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('categories', CategoriesController::class)->except(['show'])->middleware(['index' => 'can:viewAny,App\Models\Categories', 'store' => 'can:create,App\Models\Categories', 'update' => 'can:update,App\Models\Categories', 'destroy' => 'can:delete,App\Models\Categories',]);
    Route::apiResource('campaigns', CampaignController::class);
    Route::apiResource('donations', DonationController::class);
    Route::apiResource('payments', PaymentController::class);
    Route::apiResource('articles', ArticleCampaignController::class);

});
Route::post('/donations/notify', [DonationController::class, 'notify']);
