<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canDo('sales.view');
    }

    public function view(User $user, Sale $sale): bool
    {
        if ($user->canDo('sales.view-all')) {
            return true;
        }

        return $user->id === $sale->created_by
            || $user->id === $sale->salesman?->user_id
            || $user->id === $sale->recoveryOfficer?->user_id;
    }

    public function create(User $user): bool
    {
        return $user->canDo('sales.create');
    }

    public function update(User $user, Sale $sale): bool
    {
        return $user->canDo('sales.update');
    }

    public function delete(User $user, Sale $sale): bool
    {
        return $user->canDo('sales.delete');
    }
}
