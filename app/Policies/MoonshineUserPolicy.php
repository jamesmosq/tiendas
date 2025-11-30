<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use MoonShine\Laravel\Models\MoonshineUser;

class MoonshineUserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view the users list
     * Solo Admin puede gestionar usuarios del sistema
     */
    public function viewAny(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can view a user
     * Solo Admin
     */
    public function view(MoonshineUser $user, MoonshineUser $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can create users
     * Solo Admin
     */
    public function create(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can update users
     * Solo Admin
     */
    public function update(MoonshineUser $user, MoonshineUser $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can delete users
     * Solo Admin
     */
    public function delete(MoonshineUser $user, MoonshineUser $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can restore deleted users
     * Solo Admin
     */
    public function restore(MoonshineUser $user, MoonshineUser $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can force delete users
     * Solo Admin
     */
    public function forceDelete(MoonshineUser $user, MoonshineUser $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can mass delete users
     * Solo Admin
     */
    public function massDelete(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }
}
