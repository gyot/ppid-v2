<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MentionController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        $search = $request->string('search')->toString();

        $users = User::query()
            ->where('name', 'like', "%{$search}%")
            ->take(5)
            ->get()
            ->map(fn ($user) => ['id' => "user-{$user->id}", 'label' => $user->name, 'type' => 'user']);

        $pages = Page::query()
            ->where('title', 'like', "%{$search}%")
            ->take(5)
            ->get()
            ->map(fn ($page) => ['id' => "page-{$page->id}", 'label' => $page->title, 'type' => 'page']);

        return response()->json([
            'data' => $users->concat($pages)->values(),
        ]);
    }
}
