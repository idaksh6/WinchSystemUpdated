<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SEOController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//Route::get('/robots.txt', [SEOController::class, 'robots'])
//    ->name('robots');


Route::get('/products/{product_id}', [ProductController::class, 'single'])
    ->name('product.show');

Route::group(['prefix'=>'category','as'=>'products.'], function () {
    Route::group(['prefix'=>'{category_id}','as'=>'category.'], function () {

        Route::get('/', [BrandController::class, 'index'])
            ->name('index');

        Route::group(['prefix'=>'{brand_id}','as'=>'brand.'], function () {

            Route::get('/', [ProductController::class, 'index'])
                ->name('index');

            Route::get('/{product_id}', [ProductController::class, 'show'])
                ->name('product.show');
        });
    });
});
