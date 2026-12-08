# Revisão Laravel: código da Feira Digital, etapa por etapa

Programação Web I | IFCE Campus Boa Viagem | Prof. Dr. Renato William Rodrigues de Souza

Cada pasta `etapa-NN` é **acumulada**: tem todos os arquivos do projeto até aquela
etapa (só os arquivos que criamos ou mudamos; o resto vem do Laravel). Para
chegar a uma etapa, copie o conteúdo da pasta por cima de um projeto novo.

## Criar o projeto

```bash
composer create-project laravel/laravel revisao-feira
cd revisao-feira
php artisan serve
```

## Copiar uma etapa por cima do projeto

Windows (PowerShell, na pasta onde o zip foi extraído):

```powershell
robocopy .\etapa-03-views C:\xampp\htdocs\revisao-feira /E
```

Linux:

```bash
cp -r etapa-03-views/. ~/revisao-feira/
```

Depois de copiar: `php artisan route:clear` e recarregue o navegador.

## As etapas

| Etapa | Parte dos slides | O que acrescenta |
|---|---|---|
| 01-rotas | Parte 2 | Rotas com closure: texto, parâmetro com `whereNumber`, parâmetro opcional, `Route::view`, `redirect` (302) e `permanentRedirect` (301), `any`, `match`, rota com nome e `/links` com `route()` |
| 02-controller | Parte 3 | `PaginaController` com `inicio`, `sobre`, `saudacao` (opcional) e `soma` (dois parâmetros) |
| 03-views | Parte 4 | Layout, menu, views das páginas, `ProdutoController@index` com lista fixa, `@forelse` e `@if`, CSS em `public/css` |
| 04-grupos | Parte 5 | `Route::controller(...)->group`, área `admin` com `prefix` e `name`, view `admin/painel` |
| 05-formulario | Parte 6 | Cadastro de produtos: `create`, `store`, `validate`, `@csrf`, `old`, `@error`, sessão e `with('sucesso')` |
| 06-resource | Parte 7 | `BarracaController` (resource) com `->only(['index', 'show'])`, `abort(404)` e views das barracas |

A Parte 8 (`route:list`, `route:cache`, `route:clear`) usa o projeto da etapa 06,
sem arquivos novos.

## Testes rápidos no terminal

No Windows, use `curl.exe` em vez de `curl`.

```bash
curl -I http://127.0.0.1:8000/loja          # 302
curl -I http://127.0.0.1:8000/mercado       # 301
curl -i -X DELETE http://127.0.0.1:8000/contato   # 405
curl -i -X POST http://127.0.0.1:8000/contato     # 419 (CSRF)
php artisan route:list --except-vendor
php artisan route:list --path=admin
php artisan route:list --name=barracas
```

## Observações

- Os produtos cadastrados ficam na **sessão**: somem numa janela anônima. É o gancho
  para a Aula 07 (banco de dados).
- Teste o 301 numa janela anônima: o navegador pode guardar o redirecionamento.
- Não deixe o `route:cache` ligado durante a aula: rotas novas seriam ignoradas.
