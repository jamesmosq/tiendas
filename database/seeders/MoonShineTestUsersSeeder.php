<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use MoonShine\Laravel\Models\MoonshineUser;

class MoonShineTestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Crea usuarios de prueba para cada rol del sistema:
     * 1 - Admin
     * 2 - Gerente
     * 3 - Vendedor
     * 4 - Bodeguero
     * 5 - Secretaria
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@tienda.com',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => 1, // Admin
            ],
            [
                'name' => 'Gerente',
                'email' => 'gerente@tienda.com',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => 2, // Gerente
            ],
            [
                'name' => 'Vendedor',
                'email' => 'vendedor@tienda.com',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => 3, // Vendedor
            ],
            [
                'name' => 'Bodeguero',
                'email' => 'bodeguero@tienda.com',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => 4, // Bodeguero
            ],
            [
                'name' => 'Secretaria',
                'email' => 'secretaria@tienda.com',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => 5, // Secretaria
            ],
        ];

        foreach ($users as $userData) {
            MoonshineUser::updateOrCreate(
                ['email' => $userData['email']], // Buscar por email
                $userData // Actualizar o crear con estos datos
            );
        }

        $this->command->info('✅ Usuarios de prueba creados exitosamente:');
        $this->command->info('   - admin@tienda.com (Admin) - password: password');
        $this->command->info('   - gerente@tienda.com (Gerente) - password: password');
        $this->command->info('   - vendedor@tienda.com (Vendedor) - password: password');
        $this->command->info('   - bodeguero@tienda.com (Bodeguero) - password: password');
        $this->command->info('   - secretaria@tienda.com (Secretaria) - password: password');
    }
}
