<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario Administrador
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@stemfounding.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Usuario Emprendedor de ejemplo
        User::create([
            'name' => 'Emprendedor Ejemplo',
            'email' => 'entrepreneur@stemfounding.com',
            'password' => Hash::make('password123'),
            'role' => 'entrepreneur',
        ]);

        // Usuario Inversor de ejemplo
        User::create([
            'name' => 'Inversor Ejemplo',
            'email' => 'investor@stemfounding.com',
            'password' => Hash::make('password123'),
            'role' => 'investor',
        ]);

        echo "Usuarios de prueba creados:\n";
        echo "1. Admin: admin@stemfounding.com / password123\n";
        echo "2. Emprendedor: entrepreneur@stemfounding.com / password123\n";
        echo "3. Inversor: investor@stemfounding.com / password123\n";
    }
}
