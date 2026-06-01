<?php

namespace App\Policies;

use App\Models\Delivery;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DeliveryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Delivery $delivery): bool
    {   
        if ($user->can('deliveries.view_all')) return true;
        if ($delivery->client_id && $delivery->client_id === $user->id) return true;
        if ($delivery->courier_id && $delivery->courier_id === $user->id) return true;

        return false;
    }

    /**
     * Determine whether the user can update status.
    */

    public function updateStatus(User $user, Delivery $delivery): bool
    {
        if ($user->can('deliveries.update_status') && $delivery->courier_id === $user->id) return true;
        if ($user->hasRole('Admin') || $user->hasRole('SuperAdmin')) return true;
        return false;
    }

    /**
     * Determine whether the user can confirm otp.
    */
    public function confirmOtp(User $user, Delivery $delivery): bool
    {
        return $user->can('deliveries.confirm_otp') && $delivery->courier_id === $user->id;
    }

    /**
     * Determine whether the user can asign a courier for a delevery.
    */
    public function assign(User $user): bool
    {
        return $user->can('deliveries.assign');
    }


    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Delivery $delivery): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Delivery $delivery): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Delivery $delivery): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Delivery $delivery): bool
    {
        return false;
    }
}
