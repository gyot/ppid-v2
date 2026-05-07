<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'group' => $this->group,
            'key' => $this->key,
            'label' => $this->label,
            'type' => $this->type,
            'value' => $this->value,
            'is_public' => $this->is_public,
            'sort_order' => $this->sort_order,
        ];
    }
}
