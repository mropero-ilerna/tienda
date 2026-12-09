@extends('layouts.app')

@section('titulo', 'Gestionar productos')

@section('contenido')
    <h1>Gestionar productos</h1>

    <p><a class="button" href="{{ route('admin.productos.create') }}">Nuevo producto</a></p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Categoría</th>
                <th class="num">Precio</th>
                <th class="num">Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria }}</td>
                    <td class="num">{{ $producto->precioFormateado() }}</td>
                    <td class="num">{{ $producto->stock }}</td>
                    <td>
                        <a class="button" href="{{ route('admin.productos.edit', $producto->id) }}">Editar</a>
                        <form class="inline" method="POST" action="{{ route('admin.productos.destroy', $producto->id) }}" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?')">
                            @csrf
                            @method('DELETE')
                            {{-- onsubmit pide confirmación sin depender de JavaScript en archivos externos. --}}
                            <button type="submit" class="secondary">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay productos en el catálogo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 1rem;"><a href="{{ route('admin.panel') }}">Volver al panel</a></p>
@endsection
