<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    
    // GET api/users
    Route::get('/', [UserController::class, 'index'])
        ->name('api.users.index');

    // GET api/users/{userId}
    Route::get('/{userId}', [UserController::class, 'show'])
        ->name('api.users.show');
});