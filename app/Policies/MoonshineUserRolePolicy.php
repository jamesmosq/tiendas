<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\Models\MoonshineUserRole;

class MoonshineUserRolePolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view the roles list
     * Solo Admin puede gestionar roles del sistema
     */
    public function viewAny(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can view a role
     * Solo Admin
     */
    public function view(MoonshineUser $user, MoonshineUserRole $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can create roles
     * Solo Admin
     */
    public function create(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can update roles
     * Solo Admin
     */
    public function update(MoonshineUser $user, MoonshineUserRole $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can delete roles
     * Solo Admin
     */
    public function delete(MoonshineUser $user, MoonshineUserRole $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can restore deleted roles
     * Solo Admin
     */
    public function restore(MoonshineUser $user, MoonshineUserRole $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can force delete roles
     * Solo Admin
     */
    public function forceDelete(MoonshineUser $user, MoonshineUserRole $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can mass delete roles
     * Solo Admin
     */
    public function massDelete(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }
}
