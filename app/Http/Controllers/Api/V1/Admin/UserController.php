<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly UserService $service,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', User::class);
        $users = $this->users->paginate($request->only(['search', 'per_page']));

        return response()->json($users->through(fn ($user) => UserResource::make($user)->resolve()));
    }

    public function store(UpsertUserRequest $request): JsonResponse
    {
        $this->authorize('create', User::class);
        $user = $this->service->store($request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'User berhasil dibuat.',
            'data' => new UserResource($user),
        ], 201);
    }

    public function show(User $user): JsonResponse
    {
        $this->authorize('view', $user);

        return response()->json([
            'data' => new UserResource($user->load(['roles', 'avatar'])),
        ]);
    }

    public function update(UpsertUserRequest $request, User $user): JsonResponse
    {
        $this->authorize('update', $user);
        $user = $this->service->update($user, $request->validated(), $request->user(), $request);

        return response()->json([
            'message' => 'User berhasil diperbarui.',
            'data' => new UserResource($user),
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $this->authorize('delete', $user);
        $this->service->destroy($user, $request->user(), $request);

        return response()->json(['message' => 'User dihapus.']);
    }
}
