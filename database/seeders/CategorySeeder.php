<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Procesadores (CPU)',
                'description' => 'Unidades centrales de procesamiento para sockets AMD AM4, AM5 e Intel LGA1700.',
            ],
            [
                'name' => 'Tarjetas Madre (Motherboard)',
                'description' => 'Placas base en formatos ATX, Micro-ATX y Mini-ITX con chipsets B650, Z790, X670, etc.',
            ],
            [
                'name' => 'Tarjetas de Video (GPU)',
                'description' => 'Tarjetas gráficas dedicadas NVIDIA GeForce RTX y AMD Radeon RX.',
            ],
            [
                'name' => 'Memoria RAM',
                'description' => 'Módulos de memoria DDR4 y DDR5 para computadoras de escritorio.',
            ],
            [
                'name' => 'Almacenamiento (SSD / NVMe)',
                'description' => 'Unidades de estado sólido M.2 PCIe Gen4/Gen5 y SATA 2.5 pulgadas.',
            ],
            [
                'name' => 'Fuentes de Poder (PSU)',
                'description' => 'Fuentes de poder ATX estándar con certificación 80 Plus (Bronze, Gold, Platinum).',
            ],
            [
                'name' => 'Gabinetes (Chasis)',
                'description' => 'Gabinetes Mid Tower, Full Tower y Mini-ITX con soporte para distintos factores de forma.',
            ],
            [
                'name' => 'Refrigeración (Coolers / AIO)',
                'description' => 'Sistemas de refrigeración líquida Todo-en-Uno (AIO) y disipadores de aire para CPU.',
            ],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(
                ['name' => $data['name']],
                ['description' => $data['description'], 'is_active' => true]
            );
        }
    }
}
