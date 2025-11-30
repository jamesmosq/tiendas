<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Order;
use MoonShine\Laravel\Models\MoonshineUser;

class OrderPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view the orders list
     * Todos los roles pueden ver ordenes
     */
    public function viewAny(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can view an order
     * Todos los roles pueden ver una orden
     */
    public function view(MoonshineUser $user, Order $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can create orders
     * Admin, Gerente y Vendedor
     */
    public function create(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3]);
    }

    /**
     * Determine if user can update orders
     * Admin, Gerente, Vendedor y Secretaria
     */
    public function update(MoonshineUser $user, Order $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 5]);
    }

    /**
     * Determine if user can delete orders
     * Solo Admin y Gerente
     */
    public function delete(MoonshineUser $user, Order $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2]);
    }

    /**
     * Determine if user can restore deleted orders
     * Solo Admin
     */
    public function restore(MoonshineUser $user, Order $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can force delete orders
     * Solo Admin
     */
    public function forceDelete(MoonshineUser $user, Order $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can mass delete orders
     * Solo Admin
     */
    public function massDelete(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }
}
