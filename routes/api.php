<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Rebing\GraphQL\GraphQLController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/test', function (Request $request) {
    return [1,3];
});


Route::post('/graphql', [GraphQLController::class, 'query']);


Route::controller(UserController::class)->group(function () {

    Route::post('/registration', 'registration');
    Route::post('/auth', 'auth');
    Route::post('/check-user', 'checkUser');
    Route::post('/download', 'download');
    Route::post('/unload', 'unload');

    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('card')->group(function () {

            Route::get('/', 'listCard');
            Route::post('/create', 'createCard');
            Route::post('/delete/{id}', 'deleteCard');
            Route::post('/update/{id}', 'updateCard');
            Route::post('/get-card-lk', 'getCardLk');
        });
        Route::post('/get-recomendation', 'getRecomendation');

    });
    Route::prefix('user')->group(function () {
        Route::post('/change', 'changeUser');
    });
});

Route::controller(IndexController::class)->group(function () {
    Route::post('/recomendation-dispatch', 'recomendationDispatch');
    Route::post('/mail', 'mail');
    Route::post('/recomendation-dispatch-auth', 'recomendationDispatchAuth')->middleware('auth:sanctum');
    Route::get('/test', 'test');
    Route::get('/get-card', 'getCards');
    Route::post('/get-personal', 'getPersonal');
    Route::get('/get-field-cars', 'getFieldCars')->middleware('auth:sanctum');
    Route::post('/get-specifications', 'getSpecifications')->middleware('auth:sanctum');
});


