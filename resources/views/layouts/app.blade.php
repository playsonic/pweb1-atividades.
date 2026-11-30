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
        @yield('conteudo')
    </main>

    <footer>
        Programação Web I | IFCE Campus Boa Viagem — Sistema de Gestão da Biblioteca do Campus
    </footer>
</body>
</html>