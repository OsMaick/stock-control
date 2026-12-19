<?php
namespace Tests\Feature;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class InventoryTest extends TestCase
{
    use RefreshDatabase;
    public function test_inventory_and_product_creation(): void
    {
        $this->get('/')->assertOk()->assertSee('Inventario');
        $this->post('/products', ['sku' => 'TEST-1', 'name' => 'Monitor', 'quantity' => 10, 'reorder_level' => 3, 'unit_price' => 100])->assertRedirect('/');
        $this->assertDatabaseHas('products', ['sku' => 'TEST-1', 'quantity' => 10]);
        $this->assertDatabaseHas('stock_movements', ['type' => 'in', 'quantity' => 10]);
    }
    public function test_movements_update_stock_and_reject_excess_output(): void
    {
        $product = Product::create(['sku' => 'TEST-2', 'name' => 'Cable', 'quantity' => 5, 'reorder_level' => 2, 'unit_price' => 4]);
        $this->post('/movements', ['product_id' => $product->id, 'type' => 'out', 'quantity' => 2])->assertRedirect('/');
        $this->assertSame(3, $product->fresh()->quantity);
        $this->from('/')->post('/movements', ['product_id' => $product->id, 'type' => 'out', 'quantity' => 4])->assertSessionHasErrors('quantity');
        $this->assertSame(3, $product->fresh()->quantity);
    }
    public function test_product_can_be_edited(): void
    {
        $product = Product::create(['sku' => 'TEST-3', 'name' => 'Mouse', 'quantity' => 6, 'reorder_level' => 2, 'unit_price' => 8]);
        $this->put('/products/'.$product->id, ['sku' => 'TEST-3', 'name' => 'Mouse óptico', 'reorder_level' => 4, 'unit_price' => 9])->assertRedirect('/');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Mouse óptico', 'quantity' => 6]);
    }
}
