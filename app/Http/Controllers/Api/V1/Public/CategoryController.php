<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Repositories\CategoryRepository;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function __construct(private readonly CategoryRepository $categories)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => CategoryResource::collection($this->categories->allPublic()),
        ]);
    }
}
