<?php

namespace App\Actions\TicketTier;

use App\Data\TicketTier\CreateTicketTierData;
use App\Models\TicketTier;

class CreateTicketTierAction
{
    public function execute(CreateTicketTierData $data): TicketTier
    {
        return TicketTier::create($data->toArray());
    }
}
