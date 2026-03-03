<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Arr;

class UserRepository
{
    protected $modelClass;

    public function __construct(User $modelClass)
    {
        $this->modelClass = $modelClass;
    }

    public function find(array $filters)
    {
        $name = Arr::get($filters, 'name', null);
        $email = Arr::get($filters, 'email', null);

        $query = $this->modelClass::query();

        if ($name) {
            $query->where('name', 'like', "%$name%");
        }

        if ($email) {
            $query->where('email', 'like', "%$email%");
        }
        
        return $query !== null ? $query->paginate() : collect();
    }
}