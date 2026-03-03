<?php

namespace App\Repositories;

use App\Models\Pokemon;
use Illuminate\Support\Arr;

Class PokemonRepository
{
    public function find(array $filters = [])
    {
        $query = Pokemon::query();

        $name = Arr::get($filters, 'name');
        $page = Arr::get($filters, 'page', 1);
        $perPage = Arr::get($filters, 'per_page', 15);

        if (isset($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        return $query->paginate($perPage, ['*'], 'page', Arr::get($filters, 'page', $page));
    }
}