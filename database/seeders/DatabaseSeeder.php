<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Administrador de prueba
        User::firstOrCreate(
            ['email' => 'admin@inventario.test'],
            [
                'name' => 'Eduardo Administrador',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Almacenista de prueba
        User::firstOrCreate(
            ['email' => 'almacen@inventario.test'],
            [
                'name' => 'Carlos Almacenista',
                'password' => Hash::make('password123'),
                'role' => 'warehouse',
                'is_active' => true,
            ]
        );

        $this->call([
            CategorySeeder::class,
            LocationSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
