<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestFindPokemon;
use App\Http\Resources\PokemonResource;
use App\Models\Pokemon;
use App\Repositories\PokemonRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    private $model;
    private $repository;

    public function __construct(Pokemon $model, PokemonRepository $repository)
    {
        $this->model = $model;
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RequestFindPokemon $request)
    {
        try {
            $users = $this->repository->find($request->validated());
            return PokemonResource::collection($users);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro inesperado'], $e->getCode() ?: 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $pokemonId)
    {
        try {
            $pokemon = $this->model->findOrFail($pokemonId);

            return response()->json($pokemon, 200);
        } catch(ModelNotFoundException $e) {
            return response()->json(['message' => 'Pokémon não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro inesperado'], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pokemon $pokemon)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pokemon $pokemon)
    {
        //
    }
}
