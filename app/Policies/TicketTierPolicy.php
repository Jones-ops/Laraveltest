<?php

namespace App\Policies;

use App\Models\TicketTier;
use App\Models\User;

class TicketTierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ticket_tiers.view');
    }

    public function view(User $user, TicketTier $ticketTier): bool
    {
        return $user->hasPermissionTo('ticket_tiers.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('ticket_tiers.create');
    }

    public function update(User $user, TicketTier $ticketTier): bool
    {
        return $user->hasPermissionTo('ticket_tiers.update');
    }

    public function delete(User $user, TicketTier $ticketTier): bool
    {
        return $user->hasPermissionTo('ticket_tiers.delete');
    }

    public function publish(User $user, TicketTier $ticketTier): bool
    {
        return $user->hasPermissionTo('ticket_tiers.publish');
    }
}
