<nav aria-label="Menu principal">
    <a href="{{ route('inicio') }}" @if (request()->routeIs('inicio')) aria-current="page" @endif>Início</a> |
    <a href="{{ route('produtos.index') }}" @if (request()->routeIs('produtos.index', 'produtos.show', 'produtos.categoria', 'produtos.simular')) aria-current="page" @endif>Produtos</a> |
    <a href="{{ route('produtos.create') }}" @if (request()->routeIs('produtos.create')) aria-current="page" @endif>Cadastrar</a> |
    <a href="{{ route('barracas.index') }}" @if (request()->routeIs('barracas.*')) aria-current="page" @endif>Barracas</a> |
    <a href="{{ route('cardapio') }}" @if (request()->routeIs('cardapio')) aria-current="page" @endif>Cardápio</a> |
    <a href="{{ route('sobre') }}" @if (request()->routeIs('sobre')) aria-current="page" @endif>Sobre</a> |
    <a href="{{ route('contato') }}" @if (request()->routeIs('contato')) aria-current="page" @endif>Contato</a> |
    <a href="{{ route('inscricao.create') }}" @if (request()->routeIs('inscricao.*')) aria-current="page" @endif>Inscrição</a> |
    <a href="{{ route('admin.painel') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif>Painel</a>
</nav>
<hr>