<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%");
            });
        }
        return view('inventory', [
            'products' => $query->orderBy('name')->get(),
            'allProducts' => Product::orderBy('name')->get(),
            'editing' => $request->filled('edit') ? Product::findOrFail($request->integer('edit')) : null,
            'movements' => StockMovement::with('product')->latest('id')->limit(8)->get(),
            'stats' => [
                'products' => Product::count(),
                'units' => Product::sum('quantity'),
                'low' => Product::whereColumn('quantity', '<=', 'reorder_level')->count(),
                'value' => Product::sum(DB::raw('quantity * unit_price')),
            ],
            'search' => $search,
        ]);
    }
    private function productRules(?Product $product = null): array
    {
        return [
            'sku' => ['required', 'string', 'max:40', Rule::unique('products', 'sku')->ignore($product?->id)],
            'name' => ['required', 'string', 'max:120'],
            'reorder_level' => ['required', 'integer', 'min:0', 'max:1000000'],
            'unit_price' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
        ];
    }
    public function store(Request $request)
    {
        $data = $request->validate($this->productRules() + ['quantity' => ['required', 'integer', 'min:0', 'max:1000000']]);
        DB::transaction(function () use ($data) {
            $product = Product::create($data);
            if ($product->quantity > 0) {
                $product->movements()->create(['type' => 'in', 'quantity' => $product->quantity, 'note' => 'Inventario inicial']);
            }
        });
        return redirect()->route('inventory')->with('success', 'Producto creado correctamente.');
    }
    public function update(Request $request, Product $product)
    {
        $product->update($request->validate($this->productRules($product)));
        return redirect()->route('inventory')->with('success', 'Producto actualizado.');
    }
    public function movement(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'type' => ['required', Rule::in(['in', 'out'])],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);
        DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            if ($data['type'] === 'out' && $data['quantity'] > $product->quantity) {
                throw ValidationException::withMessages(['quantity' => 'La salida supera las unidades disponibles.']);
            }
            $product->quantity += $data['type'] === 'in' ? (int) $data['quantity'] : -(int) $data['quantity'];
            $product->save();
            $product->movements()->create(collect($data)->only(['type', 'quantity', 'note'])->all());
        });
        return redirect()->route('inventory')->with('success', 'Movimiento registrado.');
    }
}
