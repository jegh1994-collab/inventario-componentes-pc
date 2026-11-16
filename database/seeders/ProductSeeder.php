<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Location;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtain or create admin user for the initial movements attribution
        $admin = User::where('role', 'admin')->first() ?? User::factory()->admin()->create([
            'name' => 'Administrador Sistema',
            'email' => 'admin@inventario.test',
        ]);

        $cpuCategory = Category::where('name', 'like', 'Procesadores%')->first();
        $moboCategory = Category::where('name', 'like', 'Tarjetas Madre%')->first();
        $gpuCategory = Category::where('name', 'like', 'Tarjetas de Video%')->first();
        $ramCategory = Category::where('name', 'like', 'Memoria RAM%')->first();
        $storageCategory = Category::where('name', 'like', 'Almacenamiento%')->first();
        $psuCategory = Category::where('name', 'like', 'Fuentes de Poder%')->first();
        $caseCategory = Category::where('name', 'like', 'Gabinetes%')->first();
        $coolerCategory = Category::where('name', 'like', 'Refrigeración%')->first();

        $locA01 = Location::where('code', 'A-01')->first();
        $locA02 = Location::where('code', 'A-02')->first();
        $locB01 = Location::where('code', 'B-01')->first();
        $locB02 = Location::where('code', 'B-02')->first();
        $locC01 = Location::where('code', 'C-01')->first();
        $locC02 = Location::where('code', 'C-02')->first();
        $locD01 = Location::where('code', 'D-01')->first();
        $locE01 = Location::where('code', 'E-01')->first();

        $productsData = [
            // Procesadores
            [
                'sku' => 'CPU-AMD-7800X3D',
                'name' => 'AMD Ryzen 7 7800X3D Boxed',
                'brand' => 'AMD',
                'model' => 'Ryzen 7 7800X3D',
                'category_id' => $cpuCategory->id,
                'location_id' => $locA01->id,
                'description' => '8 núcleos, 16 hilos, 3D V-Cache, Socket AM5, 120W TDP.',
                'minimum_stock' => 5,
                'initial_stock' => 12,
            ],
            [
                'sku' => 'CPU-AMD-7600X',
                'name' => 'AMD Ryzen 5 7600X Boxed',
                'brand' => 'AMD',
                'model' => 'Ryzen 5 7600X',
                'category_id' => $cpuCategory->id,
                'location_id' => $locA01->id,
                'description' => '6 núcleos, 12 hilos, 4.7GHz base, 5.3GHz boost, Socket AM5.',
                'minimum_stock' => 4,
                'initial_stock' => 8,
            ],
            [
                'sku' => 'CPU-INT-14700K',
                'name' => 'Intel Core i7-14700K Unlocked',
                'brand' => 'Intel',
                'model' => 'Core i7-14700K',
                'category_id' => $cpuCategory->id,
                'location_id' => $locA01->id,
                'description' => '20 núcleos (8P + 12E), 28 hilos, Socket LGA1700, 125W TDP.',
                'minimum_stock' => 4,
                'initial_stock' => 6,
            ],

            // Tarjetas Madre
            [
                'sku' => 'MB-ASUS-B650EF',
                'name' => 'ASUS ROG STRIX B650E-F GAMING WIFI',
                'brand' => 'ASUS',
                'model' => 'ROG STRIX B650E-F',
                'category_id' => $moboCategory->id,
                'location_id' => $locC01->id,
                'description' => 'Formato ATX, Socket AM5, DDR5, PCIe 5.0 M.2 y ranura GPU.',
                'minimum_stock' => 3,
                'initial_stock' => 7,
            ],
            [
                'sku' => 'MB-MSI-B760TOMA',
                'name' => 'MSI MAG B760 TOMAHAWK WIFI',
                'brand' => 'MSI',
                'model' => 'MAG B760 TOMAHAWK',
                'category_id' => $moboCategory->id,
                'location_id' => $locC01->id,
                'description' => 'Formato ATX, Socket LGA1700, DDR5, 3 ranuras M.2 PCIe 4.0.',
                'minimum_stock' => 3,
                'initial_stock' => 5,
            ],

            // Tarjetas Gráficas
            [
                'sku' => 'GPU-ASUS-4070TIS',
                'name' => 'ASUS TUF Gaming GeForce RTX 4070 Ti SUPER 16GB',
                'brand' => 'ASUS',
                'model' => 'TUF-RTX4070TIS-16G-GAMING',
                'category_id' => $gpuCategory->id,
                'location_id' => $locB01->id,
                'description' => '16GB GDDR6X, conector 12VHPWR, longitud 305mm, 3.25 ranuras.',
                'minimum_stock' => 2,
                'initial_stock' => 4,
            ],
            [
                'sku' => 'GPU-MSI-4060V2X',
                'name' => 'MSI GeForce RTX 4060 VENTUS 2X BLACK 8G OC',
                'brand' => 'MSI',
                'model' => 'RTX 4060 VENTUS 2X 8G',
                'category_id' => $gpuCategory->id,
                'location_id' => $locB02->id,
                'description' => '8GB GDDR6, 1 conector 8-pin, longitud 199mm, perfil compacto.',
                'minimum_stock' => 4,
                'initial_stock' => 10,
            ],
            [
                'sku' => 'GPU-SAPH-7800XT',
                'name' => 'Sapphire PULSE AMD Radeon RX 7800 XT 16GB',
                'brand' => 'Sapphire',
                'model' => 'PULSE RX 7800 XT',
                'category_id' => $gpuCategory->id,
                'location_id' => $locB01->id,
                'description' => '16GB GDDR6, 2 conectores 8-pin, longitud 280mm, disipación Dual-X.',
                'minimum_stock' => 3,
                'initial_stock' => 6,
            ],

            // Memoria RAM
            [
                'sku' => 'RAM-COR-DDR5-32G',
                'name' => 'Corsair Vengeance DDR5 32GB (2x16GB) 6000MHz CL30',
                'brand' => 'Corsair',
                'model' => 'CMK32GX5M2B6000C30',
                'category_id' => $ramCategory->id,
                'location_id' => $locA02->id,
                'description' => 'Kit Dual Channel 32GB, 6000 MT/s, latencia CL30, soporte AMD EXPO.',
                'minimum_stock' => 6,
                'initial_stock' => 15,
            ],
            [
                'sku' => 'RAM-KNG-DDR5-32G',
                'name' => 'Kingston FURY Beast DDR5 32GB (2x16GB) 5600MHz',
                'brand' => 'Kingston',
                'model' => 'KF556C40BBK2-32',
                'category_id' => $ramCategory->id,
                'location_id' => $locA02->id,
                'description' => 'Kit 32GB, 5600 MT/s, perfil bajo, disipador de aluminio negro.',
                'minimum_stock' => 5,
                'initial_stock' => 9,
            ],

            // Almacenamiento
            [
                'sku' => 'SSD-SAM-990PRO-2TB',
                'name' => 'Samsung 990 PRO 2TB PCIe 4.0 NVMe M.2',
                'brand' => 'Samsung',
                'model' => 'MZ-V9P2T0B/AM',
                'category_id' => $storageCategory->id,
                'location_id' => $locA02->id,
                'description' => 'Formato M.2 2280, lectura secuencial 7450 MB/s, escritura 6900 MB/s.',
                'minimum_stock' => 5,
                'initial_stock' => 14,
            ],
            [
                'sku' => 'SSD-KNG-KC3000-1TB',
                'name' => 'Kingston KC3000 1024GB PCIe 4.0 NVMe M.2',
                'brand' => 'Kingston',
                'model' => 'SKC3000S/1024G',
                'category_id' => $storageCategory->id,
                'location_id' => $locA02->id,
                'description' => 'Formato M.2 2280, controlador Phison E18, 7000 MB/s de lectura.',
                'minimum_stock' => 6,
                'initial_stock' => 11,
            ],

            // Fuentes de Poder
            [
                'sku' => 'PSU-COR-RM850E',
                'name' => 'Corsair RM850e 850W 80 Plus Gold Modular',
                'brand' => 'Corsair',
                'model' => 'CP-9020263-NA',
                'category_id' => $psuCategory->id,
                'location_id' => $locC02->id,
                'description' => '850 Watts, totalmente modular, certificación 80 Plus Gold, cable 12VHPWR.',
                'minimum_stock' => 4,
                'initial_stock' => 8,
            ],
            [
                'sku' => 'PSU-BEQ-PP12M-750',
                'name' => 'be quiet! Pure Power 12 M 750W 80 Plus Gold',
                'brand' => 'be quiet!',
                'model' => 'BN343',
                'category_id' => $psuCategory->id,
                'location_id' => $locC02->id,
                'description' => '750 Watts, ATX 3.0, ventilador silencioso Silent Wings de 120mm.',
                'minimum_stock' => 3,
                'initial_stock' => 7,
            ],

            // Gabinetes
            [
                'sku' => 'CAB-NZXT-H9FLOW-B',
                'name' => 'NZXT H9 Flow Dual-Chamber Mid-Tower Negro',
                'brand' => 'NZXT',
                'model' => 'CM-H91FB-01',
                'category_id' => $caseCategory->id,
                'location_id' => $locE01->id,
                'description' => 'Doble cámara, vidrio templado envolvente, soporta radiadores hasta 360mm.',
                'minimum_stock' => 2,
                'initial_stock' => 5,
            ],

            // Enfriamiento
            [
                'sku' => 'COL-DPC-LT720-360',
                'name' => 'DeepCool LT720 360mm Liquid Cooler AIO',
                'brand' => 'DeepCool',
                'model' => 'R-LT720-BKAMNF-G-1',
                'category_id' => $coolerCategory->id,
                'location_id' => $locD01->id,
                'description' => 'Radiador de 360mm, bomba multidimensional de 4ta gen, 3 ventiladores FK120.',
                'minimum_stock' => 3,
                'initial_stock' => 6,
            ],
        ];

        foreach ($productsData as $data) {
            $initialStock = $data['initial_stock'];
            unset($data['initial_stock']);

            $product = Product::firstOrCreate(
                ['sku' => $data['sku']],
                array_merge($data, ['stock' => 0, 'is_active' => true])
            );

            // Register initial entry movement only if no movements exist for this product
            if ($product->movements()->count() === 0 && $initialStock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $admin->id,
                    'type' => 'entry',
                    'quantity' => $initialStock,
                    'stock_before' => 0,
                    'stock_after' => $initialStock,
                    'reason' => 'Inventario inicial',
                    'reference' => 'INIC-2026',
                    'operation_uuid' => (string) Str::uuid(),
                    'created_at' => now(),
                ]);

                $product->update(['stock' => $initialStock]);
            }
        }
    }
}
