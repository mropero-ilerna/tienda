@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <h1>Editar precio y stock</h1>

    <div class="card form-card">
        <p><strong>Producto:</strong> {{ $producto->nombre }}</p>
        <p><strong>Categoría:</strong> {{ $producto->categoria }}</p>

        <form method="POST" action="{{ route('admin.productos.update', $producto->id) }}">
            @csrf
            @method('PUT')

            <label for="precio">Precio (€)</label>
            <input type="number" id="precio" name="precio" value="{{ old('precio', $producto->precio) }}" step="0.01" min="0" max="999.99" required>
            @error('precio')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock', $producto->stock) }}" min="0" required>
            @error('stock')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <button type="submit">Guardar cambios</button>
        </form>
    </div>

    <p style="margin-top: 1rem;"><a href="{{ route('admin.productos.index') }}">Volver a la gestión de productos</a></p>
@endsection
