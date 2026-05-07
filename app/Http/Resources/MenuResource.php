<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'type' => $this->type?->value ?? $this->type,
            'url' => $this->url,
            'target' => $this->target?->value ?? $this->target,
            'route_name' => $this->route_name,
            'location' => $this->location,
            'parent_id' => $this->parent_id,
            'page_id' => $this->page_id,
            'sort_order' => $this->sort_order,
            'icon' => $this->icon,
            'is_active' => $this->is_active,
            'page' => new PageResource($this->whenLoaded('page')),
            'children' => MenuResource::collection($this->whenLoaded('children')),
        ];
    }
}
