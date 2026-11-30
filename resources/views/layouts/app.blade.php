<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') | Biblioteca do Campus</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @include('partials.menu')

    <main>
        @if (session('sucesso'))
            <p class="sucesso">{{ session('sucesso') }}</p>
        @endif

        @yield('conteudo')
    </main>

    <footer>
        <p>Sistema de Biblioteca do Campus &copy; {{ date('Y') }}</p>
    </footer>
</body>
</html>