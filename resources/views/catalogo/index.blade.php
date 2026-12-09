@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('contenido')
    <div class="toolbar">
        <span>Tema:</span>
        {{-- En la fase 4 estos enlaces pasarán a usar la ruta con nombre "tema". --}}
        <a href="{{ url('/tema/light') }}">Claro</a>
        <a href="{{ url('/tema/dark') }}">Oscuro</a>
        <a href="{{ url('/tema/reset') }}">Restablecer</a>
        <a href="{{ route('agotados') }}">Ver agotados</a>
    </div>

    <div class="grid">
        @foreach ($productos as $producto)
            <article class="card product-card">
                <img class="product-img" src="{{ asset($producto->imagen()) }}" alt="{{ $producto->nombre }}" width="320" height="200">
                <p class="brand-name">{{ $producto->categoria }} · {{ $producto->pesoG }} g</p>
                <h2>{{ $producto->nombre }}</h2>
                <p class="price">{{ $producto->precioFormateado() }}</p>

                @if ($producto->estaAgotado())
                    <p class="stock out">Agotado</p>
                @else
                    <p class="stock">Quedan {{ $producto->stock }} unidades</p>
                    <form method="POST" action="{{ url('/carrito/anadir') }}">
                        @csrf
                        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                        <div class="row">
                            <input type="number" name="cantidad" value="1" min="1" max="{{ $producto->stock }}" aria-label="Cantidad de {{ $producto->nombre }}">
                            <button type="submit">Añadir al carrito</button>
                        </div>
                    </form>
                @endif
            </article>
        @endforeach
    </div>
@endsection
