<?php

namespace App\Data\TicketTier;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Support\Validation\ValidationContext;
use Illuminate\Validation\Rule;

class UpdateTicketTierData extends Data
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string|float $price = null,
        public readonly ?int $quantity = null,
        public readonly ?array $sales_channels = null,
        public readonly ?bool $is_active = null,
    ) {}

    public static function rules(ValidationContext $context): array
    {
        $tier = $context->payload['ticket_tier'] ?? null;

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                $tier
                    ? Rule::unique('ticket_tiers')->where(fn ($q) => $q->where('event_id', $tier->event_id))->ignore($tier->id)
                    : 'string',
            ],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'sales_channels' => ['nullable', 'array'],
            'sales_channels.*' => ['string', 'in:web,box_office,mobile'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
