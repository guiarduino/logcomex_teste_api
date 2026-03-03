<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Repositories\UserRepository;
use App\Http\Requests\SearchUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class UserController extends Controller
{

    private $model;
    private $repository;

    public function __construct(User $model, UserRepository $repository)
    {
        $this->model = $model;
        $this->repository = $repository;
    }

    /**
     * Return all users.    
     */
    public function index(SearchUserRequest $request)
    {
        try {
            $users = $this->repository->find($request->validated());
            return UserResource::collection($users);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro inesperado'], $e->getCode() ?: 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $userId)
    {
        try {
            $user = $this->model->findOrFail($userId);

            return response()->json($user, 200);
        } catch(ModelNotFoundException $e) {
            return response()->json(['message' => 'Usuário não encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro inesperado'], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        try {
            $user = $this->model->create($request->validated());
            return response()->json($user, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro inesperado'], $e->getCode() ?: 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
