<?php

namespace App\Policies;

use App\Models\Revenue;
use App\Models\User;

class RevenuePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['owner', 'admin']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Revenue $revenue): bool
    {
        if ($user->role === 'owner') {
            return true;
        }

        return $user->role === 'admin' && $user->branch_id === $revenue->branch_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin' && !is_null($user->branch_id);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Revenue $revenue): bool
    {
        return $user->role === 'admin' && $user->branch_id === $revenue->branch_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Revenue $revenue): bool
    {
        return $user->role === 'admin' && $user->branch_id === $revenue->branch_id;
    }
}
