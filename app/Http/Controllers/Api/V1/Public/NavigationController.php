<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuResource;
use App\Repositories\MenuRepository;
use Illuminate\Http\JsonResponse;

class NavigationController extends Controller
{
    public function __construct(private readonly MenuRepository $menus)
    {
    }

    public function __invoke(): JsonResponse
    {
        return response()->json([
            'primary' => MenuResource::collection($this->menus->treeForLocation('primary')),
            'footer' => MenuResource::collection($this->menus->treeForLocation('footer')),
            'quick_links' => MenuResource::collection($this->menus->treeForLocation('quick-links')),
        ]);
    }
}
