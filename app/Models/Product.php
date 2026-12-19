<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model
{
    protected $fillable = ['sku', 'name', 'quantity', 'reorder_level', 'unit_price'];
    protected function casts(): array { return ['quantity' => 'integer', 'reorder_level' => 'integer', 'unit_price' => 'decimal:2']; }
    public function movements(): HasMany { return $this->hasMany(StockMovement::class); }
}
