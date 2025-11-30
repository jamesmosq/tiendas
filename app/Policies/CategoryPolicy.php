<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Category;
use MoonShine\Laravel\Models\MoonshineUser;

class CategoryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view the categories list
     * Todos los roles pueden ver categorias
     */
    public function viewAny(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can view a category
     * Todos los roles pueden ver una categoria
     */
    public function view(MoonshineUser $user, Category $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can create categories
     * Solo Admin, Gerente y Bodeguero
     */
    public function create(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 4]);
    }

    /**
     * Determine if user can update categories
     * Solo Admin, Gerente y Bodeguero
     */
    public function update(MoonshineUser $user, Category $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 4]);
    }

    /**
     * Determine if user can delete categories
     * Solo Admin
     */
    public function delete(MoonshineUser $user, Category $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can restore deleted categories
     * Solo Admin
     */
    public function restore(MoonshineUser $user, Category $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can force delete categories
     * Solo Admin
     */
    public function forceDelete(MoonshineUser $user, Category $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can mass delete categories
     * Solo Admin
     */
    public function massDelete(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }
}
