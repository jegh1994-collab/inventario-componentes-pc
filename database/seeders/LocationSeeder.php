<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            ['code' => 'A-01', 'description' => 'Pasillo A, Estante 1: Procesadores y chips de alta rotación'],
            ['code' => 'A-02', 'description' => 'Pasillo A, Estante 2: Memorias RAM y unidades M.2 NVMe'],
            ['code' => 'B-01', 'description' => 'Pasillo B, Estante 1: Tarjetas de Video de gama alta'],
            ['code' => 'B-02', 'description' => 'Pasillo B, Estante 2: Tarjetas de Video de gama media/baja'],
            ['code' => 'C-01', 'description' => 'Pasillo C, Estante 1: Tarjetas Madre (Motherboards)'],
            ['code' => 'C-02', 'description' => 'Pasillo C, Estante 2: Fuentes de poder (PSU)'],
            ['code' => 'D-01', 'description' => 'Pasillo D, Estante 1: Sistemas de enfriamiento AIO y aire'],
            ['code' => 'E-01', 'description' => 'Pasillo E, Nivel inferior: Gabinetes y paquetes de gran volumen'],
        ];

        foreach ($locations as $data) {
            Location::firstOrCreate(
                ['code' => $data['code']],
                ['description' => $data['description'], 'is_active' => true]
            );
        }
    }
}
