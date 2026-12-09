@extends('layouts.app')

@section('titulo', 'Entrar')

@section('contenido')
    <h1>Entrar</h1>

    <div class="card form-card">
        <form method="POST" action="{{ route('login.entrar') }}">
            @csrf

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <p class="flash flash-error">{{ $message }}</p>
            @enderror

            <button type="submit">Entrar</button>
        </form>
    </div>

    {{-- Credenciales de demostración para facilitar la corrección de la práctica. --}}
    <p class="stock">
        Admin: admin@obrador.test / Admin123!<br>
        Cliente: cliente@obrador.test / Cliente123!
    </p>
@endsection
