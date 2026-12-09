<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Início') | Feira Digital</title>
</head>
<body>
    @includeIf('partials.menu')

    <main>
        @yield('conteudo')
    </main>

    <footer>IFCE Campus Boa Viagem</footer>
</body>
</html>