<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Client;
use MoonShine\Laravel\Models\MoonshineUser;

class ClientPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view the clients list
     * Todos los roles pueden ver clientes
     */
    public function viewAny(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can view a client
     * Todos los roles pueden ver un cliente
     */
    public function view(MoonshineUser $user, Client $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can create clients
     * Admin, Gerente, Vendedor y Secretaria
     */
    public function create(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 5]);
    }

    /**
     * Determine if user can update clients
     * Admin, Gerente, Vendedor y Secretaria
     */
    public function update(MoonshineUser $user, Client $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 5]);
    }

    /**
     * Determine if user can delete clients
     * Solo Admin
     */
    public function delete(MoonshineUser $user, Client $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can restore deleted clients
     * Solo Admin
     */
    public function restore(MoonshineUser $user, Client $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can force delete clients
     * Solo Admin
     */
    public function forceDelete(MoonshineUser $user, Client $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can mass delete clients
     * Solo Admin
     */
    public function massDelete(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }
}
