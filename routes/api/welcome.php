<?php

use Illuminate\Support\Facades\Route;

Route::get('/fake-users', function () {
    return response()->json([
        'data' => [
            [
                'id' => 1,
                'name' => 'Fake User 1',
                'email' => 'fakeuser1@example.com',
            ],
            [
                'id' => 2,
                'name' => 'Fake User 2',
                'email' => 'fakeuser2@example.com',
            ],
        ],
    ]);
});
