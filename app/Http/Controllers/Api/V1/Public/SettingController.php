<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function __construct(private readonly SettingService $settings)
    {
    }

    public function __invoke(): JsonResponse
    {
        return response()->json([
            'data' => SettingResource::collection($this->settings->grouped(true)->flatten(1)),
        ]);
    }
}
