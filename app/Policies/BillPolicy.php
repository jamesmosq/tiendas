<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Bill;
use MoonShine\Laravel\Models\MoonshineUser;

class BillPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view the bills list
     * Todos los roles pueden ver facturas
     */
    public function viewAny(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can view a bill
     * Todos los roles pueden ver una factura
     */
    public function view(MoonshineUser $user, Bill $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can create bills
     * Admin, Gerente, Vendedor y Secretaria
     */
    public function create(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 5]);
    }

    /**
     * Determine if user can update bills
     * Admin, Gerente y Secretaria
     */
    public function update(MoonshineUser $user, Bill $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 5]);
    }

    /**
     * Determine if user can delete bills
     * Solo Admin
     */
    public function delete(MoonshineUser $user, Bill $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can restore deleted bills
     * Solo Admin
     */
    public function restore(MoonshineUser $user, Bill $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can force delete bills
     * Solo Admin
     */
    public function forceDelete(MoonshineUser $user, Bill $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can mass delete bills
     * Solo Admin
     */
    public function massDelete(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }
}
