<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::controller(AdminController::class)->group(function () {

    Route::middleware(['auth'])->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');

        Route::prefix('applications')->group(function () {
            Route::get('/', 'applicationsList')->name('applicationsList');
            Route::get('/delete/{id}', 'deleteApplications')->name('deleteApplications');
        });
    });
    Route::get('/sort-id', 'sortId');
    Route::get('/run-parsers', 'runParser')->name('parsers');
    Route::get('/parser-dispatch', 'parserDispatch');
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'loginRequest')->name('loginRequest');

});
Route::get('/graphiql', function(){
    return view('graphiql.graphiql');
});
Route::get('/test', [IndexController::class, 'test']);