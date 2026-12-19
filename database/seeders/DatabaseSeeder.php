<?php
namespace Database\Seeders;
use App\Models\Product;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['TEC-001', 'Teclado inalámbrico', 24, 8, 38.50],
            ['TEC-002', 'Mouse ergonómico', 6, 8, 24.90],
            ['TEC-003', 'Monitor 24 pulgadas', 12, 4, 185.00],
            ['ACC-001', 'Soporte de aluminio', 3, 5, 29.00],
            ['ACC-002', 'Cable USB-C', 48, 12, 9.50],
            ['TEC-004', 'Auriculares estéreo', 16, 5, 52.00],
        ];
        foreach ($items as [$sku, $name, $quantity, $level, $price]) {
            $product = Product::firstOrCreate(['sku' => $sku], [
                'name' => $name, 'quantity' => $quantity, 'reorder_level' => $level, 'unit_price' => $price,
            ]);
            if ($product->wasRecentlyCreated) {
                $product->movements()->create(['type' => 'in', 'quantity' => $quantity, 'note' => 'Inventario inicial']);
            }
        }
    }
}
