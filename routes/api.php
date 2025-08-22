<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\JWTAuthenticate;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', [LoginController::class, 'apiLogin']);


Route::middleware([JWTAuthenticate::class])->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => auth()->user(),
            'message' => 'JWT authentication is working!'
        ]);
    });
});
