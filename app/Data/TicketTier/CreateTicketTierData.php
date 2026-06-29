<?php

namespace App\Data\TicketTier;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Support\Validation\ValidationContext;
use Illuminate\Validation\Rule;

class CreateTicketTierData extends Data
{
    public function __construct(
        public readonly string $event_id,
        public readonly string $name,
        public readonly string|float $price,
        public readonly int $quantity,
        public readonly ?array $sales_channels = null,
        public readonly ?bool $is_active = true,
    ) {}

    public static function rules(ValidationContext $context): array
    {
        return [
            'event_id' => ['required', 'exists:events,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ticket_tiers')->where(fn ($q) => $q->where('event_id', $context->payload['event_id'] ?? '')),
            ],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:1'],
            'sales_channels' => ['nullable', 'array'],
            'sales_channels.*' => ['string', 'in:web,box_office,mobile'],
            'is_active' => ['boolean'],
        ];
    }
}
