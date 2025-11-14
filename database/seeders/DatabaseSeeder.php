<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@sabores.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insertar productos de prueba
        DB::table('products')->insert([
            [
                'sku' => 'SKU001',
                'name' => 'Mermelada de Frutilla',
                'description' => 'Mermelada casera elaborada con frutillas frescas del bosque.',
                'price' => 3500,
                'stock' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'sku' => 'SKU002',
                'name' => 'Miel Orgánica de Ulmo',
                'description' => 'Miel pura de flores de ulmo, 100% natural.',
                'price' => 4200,
                'stock' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'sku' => 'SKU003',
                'name' => 'Confitura de Mosqueta',
                'description' => 'Deliciosa confitura artesanal de rosa mosqueta.',
                'price' => 3800,
                'stock' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
