<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StockControl · Gestión de inventario</title>
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
</head>
<body>
<header class="topbar">
    <div class="shell top-inner">
        <a class="brand" href="{{ route('inventory') }}">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4 10 16 4l12 6v13l-12 6-12-6V10Zm0 0 12 6 12-6M16 16v13M10 7l12 6v5" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg></span>
            <span><strong>StockControl</strong><small>Gestión de inventario</small></span>
        </a>
        <span class="edition">Portafolio · Laravel</span>
    </div>
</header>
<main class="shell">
    <section class="hero">
        <div><span class="eyebrow">Panel de operaciones</span><h1>Inventario</h1><p>Consulta productos, controla existencias y registra movimientos.</p></div>
        <div class="hero-art" aria-hidden="true"><svg viewBox="0 0 140 100" fill="none"><path d="m20 38 31-15 31 15-31 16-31-16Zm0 0v29l31 16 31-16V38M51 54v29M36 30l31 16v12M72 20l22-11 25 12-25 13-22-14Zm22 14v23l25-13V21M72 20v12" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/></svg></div>
    </section>
    @if(session('success')) <p class="notice success" role="status">{{ session('success') }}</p> @endif
    @if($errors->any())
        <div class="notice error" role="alert"><strong>Revisa los datos ingresados.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <section class="metrics" aria-label="Resumen de inventario">
        <article class="metric"><span>Productos</span><strong>{{ number_format($stats['products']) }}</strong><small>Referencias activas</small></article>
        <article class="metric"><span>Unidades</span><strong>{{ number_format($stats['units']) }}</strong><small>Disponibles</small></article>
        <article class="metric"><span>Stock bajo</span><strong class="pink">{{ number_format($stats['low']) }}</strong><small>En el umbral de reposición</small></article>
        <article class="metric"><span>Valor estimado</span><strong>US$ {{ number_format($stats['value'], 2) }}</strong><small>Según precio unitario</small></article>
    </section>
    <section class="panel">
        <div class="panel-head"><div><span class="eyebrow">Catálogo</span><h2>Productos</h2></div>
            <form class="search" method="get" action="{{ route('inventory') }}"><label class="sr-only" for="q">Buscar por nombre o SKU</label><input id="q" name="q" value="{{ $search }}" placeholder="Buscar nombre o SKU"><button>Buscar</button></form>
        </div>
        <div class="table-wrap"><table><thead><tr><th>Producto</th><th>SKU</th><th>Existencias</th><th>Precio unitario</th><th>Estado</th><th><span class="sr-only">Editar</span></th></tr></thead>
            <tbody>@forelse($products as $product)
                <tr><td class="name">{{ $product->name }}</td><td>{{ $product->sku }}</td><td>{{ $product->quantity }}</td><td>US$ {{ number_format((float) $product->unit_price, 2) }}</td><td><span class="pill {{ $product->quantity <= $product->reorder_level ? 'low' : 'good' }}">{{ $product->quantity <= $product->reorder_level ? 'Stock bajo' : 'Disponible' }}</span></td><td><a class="edit" href="{{ route('inventory', ['edit' => $product->id]) }}#product-form">Editar</a></td></tr>
            @empty <tr><td colspan="6">No hay productos para mostrar.</td></tr> @endforelse</tbody>
        </table></div>
    </section>
    <div class="forms">
        <section class="panel" id="product-form">
            <span class="eyebrow">Catálogo</span><h2>{{ $editing ? 'Editar producto' : 'Nuevo producto' }}</h2>
            <form method="post" action="{{ $editing ? route('products.update', $editing) : route('products.store') }}" class="fields">
                @csrf @if($editing) @method('PUT') @endif
                <label>Nombre<input name="name" required maxlength="120" value="{{ old('name', $editing?->name) }}"></label>
                <label>SKU<input name="sku" required maxlength="40" value="{{ old('sku', $editing?->sku) }}"></label>
                <label>Precio unitario (USD)<input type="number" name="unit_price" required min="0" step="0.01" value="{{ old('unit_price', $editing?->unit_price ?? '0.00') }}"></label>
                <label>Umbral de reposición<input type="number" name="reorder_level" required min="0" max="1000000" value="{{ old('reorder_level', $editing?->reorder_level ?? 5) }}"></label>
                @unless($editing)<label>Unidades iniciales<input type="number" name="quantity" required min="0" max="1000000" value="{{ old('quantity', 0) }}"></label>@endunless
                <div class="actions"><button>{{ $editing ? 'Guardar cambios' : 'Crear producto' }}</button>@if($editing)<a href="{{ route('inventory') }}#product-form">Cancelar</a>@endif</div>
            </form>
        </section>
        <section class="panel">
            <span class="eyebrow">Operaciones</span><h2>Registrar movimiento</h2>
            <form method="post" action="{{ route('movements.store') }}" class="fields">
                @csrf
                <label>Producto<select name="product_id" required><option value="">Selecciona un producto</option>@foreach($allProducts as $product)<option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} · {{ $product->quantity }} uds.</option>@endforeach</select></label>
                <label>Tipo<select name="type" required><option value="in" @selected(old('type') === 'in')>Entrada</option><option value="out" @selected(old('type') === 'out')>Salida</option></select></label>
                <label>Unidades<input type="number" name="quantity" required min="1" max="1000000" value="{{ old('quantity', 1) }}"></label>
                <label>Nota opcional<input name="note" maxlength="200" value="{{ old('note') }}" placeholder="Ej. Venta de mostrador"></label>
                <div class="actions"><button>Registrar movimiento</button></div>
            </form>
        </section>
    </div>
    <section class="panel"><span class="eyebrow">Actividad</span><h2>Movimientos recientes</h2>
        <div class="table-wrap"><table><thead><tr><th>Producto</th><th>Tipo</th><th>Unidades</th><th>Fecha</th><th>Nota</th></tr></thead><tbody>
        @forelse($movements as $movement)<tr><td class="name">{{ $movement->product->name }}</td><td>{{ $movement->type === 'in' ? 'Entrada' : 'Salida' }}</td><td>{{ $movement->quantity }}</td><td>{{ $movement->created_at->format('d/m/Y H:i') }}</td><td>{{ $movement->note ?? '—' }}</td></tr>
        @empty<tr><td colspan="5">Aún no hay movimientos.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</main>
<footer class="shell">StockControl · Proyecto de portafolio · Datos de demostración</footer>
</body>
</html>
