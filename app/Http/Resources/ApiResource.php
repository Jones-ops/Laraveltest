<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ApiResource extends JsonResource
{
    public function toArray($request): array
    {
        if (is_array($this->resource) && isset($this->resource['message'])) {
            return [
                'message' => $this->resource['message'],
                'data' => $this->resource['data'] ?? $this->resource,
            ];
        }

        return [
            'message' => __('api.success'),
            'data' => $this->resource,
        ];
    }
}
