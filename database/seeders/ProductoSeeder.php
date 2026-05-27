<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
   
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Laptop Dell',
            'descripcion' => '16GB RAM, 512GB SSD',
            'precio' => 15000.00,
            'stock' => 10
        ]);

        Producto::create([
            'nombre' => 'Mouse Logi',
            'descripcion' => 'Inalámbrico ergonómico',
            'precio' => 450.00,
            'stock' => 25
        ]);
    }
}