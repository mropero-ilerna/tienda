<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') — Obrador Navideño</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="theme-{{ request()->cookie('theme') === 'dark' ? 'dark' : 'light' }}">
<header class="site-header">
    <a class="brand" href="{{ route('catalogo') }}">Obrador Navideño</a>
    <nav>
        <a href="{{ route('catalogo') }}">Catálogo</a>
        <a href="{{ route('carrito') }}">Carrito ({{ array_sum(session('carrito', [])) }})</a>
        @if (session('usuario'))
            <a href="{{ route('cuenta') }}">Mi cuenta</a>
            @if (session('usuario.rol') === 'admin')
                <a href="{{ route('admin.panel') }}">Admin</a>
            @endif
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="link-button">Salir</button>
            </form>
        @else
            <a href="{{ route('login') }}">Entrar</a>
        @endif
    </nav>
</header>
<main class="container">
    @foreach (['ok', 'error'] as $tipo)
        @if (session($tipo))
            <p class="flash flash-{{ $tipo }}">{{ session($tipo) }}</p>
        @endif
    @endforeach

    @yield('contenido')
</main>
<footer class="site-footer">
    Obrador Navideño — Proyecto 1.ª evaluación 2.º DAW
</footer>
</body>
</html>
