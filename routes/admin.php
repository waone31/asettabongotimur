<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\Utility\LabelGeneratorController;
use App\Http\Controllers\Admin\Utility\ImageManagerController;
use App\Http\Controllers\Admin\Page\MenuManagerController;
use App\Http\Controllers\Admin\Page\HomepageManagerController;
use App\Http\Controllers\Admin\Page\VillageOfficialController;
use App\Http\Controllers\Admin\Homepage\StoreHeroController;
use App\Http\Controllers\Admin\Homepage\StoreVisionMissionController;
use App\Http\Controllers\Admin\Homepage\StoreIdentityController;
use App\Http\Controllers\Admin\Homepage\StoreLogoController;
use App\Http\Controllers\Admin\Homepage\StoreAssetSummarySettingsController;
use App\Http\Controllers\Admin\JenisBarangController;





/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/', function() {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Barang Routes
    Route::post('barang/bulk-share', [BarangController::class, 'bulkShare'])->name('barang.bulkShare');
    Route::post('barang/bulk-destroy', [BarangController::class, 'bulkDestroy'])->name('barang.bulkDestroy');
    Route::post('barang/{barang}/share', [BarangController::class, 'share'])->name('barang.share');
    Route::resource('barang', BarangController::class);

    // Utility Routes
    Route::prefix('utility')->name('utility.')->group(function () {
        Route::match(['get', 'post'], 'label-generator', [LabelGeneratorController::class, 'index'])->name('labelGenerator');
        Route::get('image-manager', [ImageManagerController::class, 'index'])->name('imageManager.index');
        Route::post('image-manager/upload', [ImageManagerController::class, 'upload'])->name('imageManager.upload');
        Route::post('image-manager/delete', [ImageManagerController::class, 'destroy'])->name('imageManager.destroy');
    });

    // Page Management Routes
    Route::prefix('pages')->name('pages.')->group(function () {
        Route::get('menu-manager', [MenuManagerController::class, 'index'])->name('menuManager.index');
        Route::post('menu-manager', [MenuManagerController::class, 'store'])->name('menuManager.store');
        
        Route::get('homepage-manager', [HomepageManagerController::class, 'index'])->name('homepageManager.index');
        Route::post('homepage-manager/hero', StoreHeroController::class)->name('homepageManager.storeHero');
        Route::post('homepage-manager/vision-mission', StoreVisionMissionController::class)->name('homepageManager.storeVisionMission');
        Route::post('homepage-manager/identity', StoreIdentityController::class)->name('homepageManager.storeIdentity');
        Route::post('homepage-manager/logo', StoreLogoController::class)->name('homepageManager.storeLogo');
        Route::post('homepage-manager/asset-summary', StoreAssetSummarySettingsController::class)->name('homepageManager.storeAssetSummarySettings');

        Route::post('village-officials/reorder', [VillageOfficialController::class, 'reorder'])->name('village-officials.reorder');
        Route::resource('village-officials', VillageOfficialController::class);
    });
});