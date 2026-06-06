<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canDo('products.view');
    }

    public function create(User $user): bool
    {
        return $user->canDo('products.create');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->canDo('products.update');
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->canDo('products.delete');
    }
}
