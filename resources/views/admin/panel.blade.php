@extends('layouts.app')

@section('titulo', 'Panel de administración')

@section('contenido')
    <h1>Panel de administración</h1>

    <p>
        <a class="button" href="{{ route('admin.productos.index') }}">Gestionar productos</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo electrónico</th>
                <th>Rol</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td><span class="badge">{{ $usuario->rol->etiqueta() }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
