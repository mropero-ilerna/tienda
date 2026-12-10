@extends('layouts.app')

@section('titulo', 'Productos agotados')

@section('contenido')
    <h1>Productos agotados</h1>

    @forelse ($productos as $producto)
        <article class="card" style="margin-bottom: 1rem;">
            <p class="brand-name">{{ $producto->categoria }} · {{ $producto->pesoG }} g</p>
            <h2>{{ $producto->nombre }}</h2>
            <p class="price">{{ $producto->precioFormateado() }}</p>
            <p class="stock out">Agotado</p>
        </article>
    @empty
        <p>¡Hoy no se ha agotado nada!</p>
    @endforelse

    <p><a class="button" href="{{ route('catalogo') }}">Volver al catálogo</a></p>
@endsection
