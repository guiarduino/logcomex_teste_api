<?php

use App\Http\Controllers\PokemonController;
use Illuminate\Support\Facades\Route;

Route::prefix('pokemons')->group(function () {
    
    // GET api/pokemons
    Route::get('/', [PokemonController::class, 'index'])
        ->name('api.pokemons.index');

    // GET api/pokemons/{pokemonId}
    Route::get('/{pokemonId}', [PokemonController::class, 'show'])
        ->name('api.pokemons.show');
});