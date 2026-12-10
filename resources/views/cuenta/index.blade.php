@extends('layouts.app')

@section('titulo', 'Mi cuenta')

@section('contenido')
    <h1>Mi cuenta</h1>

    <div class="card">
        <p><strong>Nombre:</strong> {{ $usuario['nombre'] }}</p>
        <p><strong>Correo electrónico:</strong> {{ $usuario['email'] }}</p>
        <p><strong>Rol:</strong> {{ \App\Enums\Rol::from($usuario['rol'])->etiqueta() }}</p>

        @if ($usuario['rol'] === 'admin')
            <p><a class="button" href="{{ route('admin.panel') }}">Ir al panel de administración</a></p>
        @endif
    </div>
@endsection
