<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TicketTierResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'event_id' => $this->whenHas('event_id'),
            'name' => $this->whenHas('name'),
            'price' => $this->whenHas('price'),
            'quantity' => $this->whenHas('quantity'),
            'sales_channels' => $this->whenHas('sales_channels'),
            'is_published' => $this->whenHas('is_published'),
            'is_active' => $this->whenHas('is_active'),
            'created_at' => $this->whenHas('created_at'),
            'updated_at' => $this->whenHas('updated_at'),
            'event' => $this->whenLoaded('event'),
        ];
    }
}
