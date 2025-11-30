<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Product;
use MoonShine\Laravel\Models\MoonshineUser;

class ProductPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view the products list
     * Todos los roles pueden ver productos
     */
    public function viewAny(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can view a product
     * Todos los roles pueden ver un producto
     */
    public function view(MoonshineUser $user, Product $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 3, 4, 5]);
    }

    /**
     * Determine if user can create products
     * Solo Admin, Gerente y Bodeguero
     */
    public function create(MoonshineUser $user): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 4]);
    }

    /**
     * Determine if user can update products
     * Solo Admin, Gerente y Bodeguero
     */
    public function update(MoonshineUser $user, Product $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2, 4]);
    }

    /**
     * Determine if user can delete products
     * Solo Admin y Gerente
     */
    public function delete(MoonshineUser $user, Product $item): bool
    {
        return in_array($user->moonshine_user_role_id, [1, 2]);
    }

    /**
     * Determine if user can restore deleted products
     * Solo Admin
     */
    public function restore(MoonshineUser $user, Product $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can force delete products
     * Solo Admin
     */
    public function forceDelete(MoonshineUser $user, Product $item): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Determine if user can mass delete products
     * Solo Admin
     */
    public function massDelete(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }
}
