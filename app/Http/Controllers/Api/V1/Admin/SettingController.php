<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(private readonly SettingService $settings)
    {
    }

    public function show(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Setting::class);

        return response()->json([
            'data' => SettingResource::collection($this->settings->grouped()->flatten(1)),
        ]);
    }

    public function update(UpdateSettingsRequest $request): JsonResponse
    {
        $this->authorize('update', Setting::class);
        $this->settings->update($request->validated('settings'), $request->user(), $request);

        return response()->json([
            'message' => 'Pengaturan berhasil diperbarui.',
        ]);
    }
}
