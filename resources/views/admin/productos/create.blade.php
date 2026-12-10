@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <h1>Nuevo producto</h1>

    <div class="card form-card">
        <form method="POST" action="{{ route('admin.productos.store') }}">
            @csrf

            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="120" required>
            @error('nombre')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <label for="categoria">Categoría</label>
            <input type="text" id="categoria" name="categoria" value="{{ old('categoria') }}" maxlength="80" required>
            @error('categoria')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <label for="precio">Precio (€)</label>
            <input type="number" id="precio" name="precio" value="{{ old('precio') }}" step="0.01" min="0" max="999.99" required>
            @error('precio')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0" required>
            @error('stock')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <label for="peso_g">Peso (g)</label>
            <input type="number" id="peso_g" name="peso_g" value="{{ old('peso_g') }}" min="1" required>
            @error('peso_g')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <button type="submit">Guardar producto</button>
        </form>
    </div>

    <p style="margin-top: 1rem;"><a href="{{ route('admin.productos.index') }}">Volver a la gestión de productos</a></p>
@endsection
