# Revisão Laravel: código da Feira Digital, etapa por etapa

Programação Web I | IFCE Campus Boa Viagem | Prof. Dr. Renato William Rodrigues de Souza | Dan Mendes de Souza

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

## Tabela de rotas final

Total: **30 rotas** registradas (`php artisan route:list --except-vendor`).

| Verbo(s) | URI | Nome | Ação / Controller |
|---|---|---|---|
| GET\|HEAD | `/` | `inicio` | `PaginaController@inicio` |
| GET\|HEAD | `/admin` | `admin.painel` | `AdminController@painel` |
| GET\|HEAD | `/admin/ajuda` | `admin.ajuda` | `ViewController` (`view('admin.ajuda')`) |
| POST | `/admin/limpar` | `admin.limpar` | `AdminController@limpar` |
| GET\|HEAD | `/barracas` | `barracas.index` | `BarracaController@index` |
| GET\|HEAD | `/barracas/{barraca}` | `barracas.show` | `BarracaController@show` |
| GET\|HEAD | `/cardapio` | `cardapio` | `CardapioController@index` |
| ANY | `/catalogo` | - | `RedirectController` (`301` para `/produtos`) |
| GET\|POST\|HEAD | `/contato` | `contato` | `PaginaController@contato` |
| ANY | `/eco` | - | Closure (`routes/web.php`) |
| GET\|HEAD | `/feira` | `feira` | Closure (`view('feira')`) |
| ANY | `/inicio` | - | `RedirectController` (`302` para `/ola/visitante`) |
| GET\|HEAD | `/inscricao` | `inscricao.create` | `InscricaoController@create` |
| POST | `/inscricao` | `inscricao.store` | `InscricaoController@store` |
| ANY | `/loja` | - | `RedirectController` (`302` para `/feira`) |
| GET\|HEAD | `/manutencao` | - | `ViewController` (`view('manutencao')`, `503`) |
| GET\|HEAD | `/produtos` | `produtos.index` | `ProdutoController@index` |
| POST | `/produtos` | `produtos.store` | `ProdutoController@store` |
| ANY | `/produtos-antigos` | - | `RedirectController` (`301` para `/produtos`) |
| GET\|HEAD | `/produtos/categoria/{categoria}` | `produtos.categoria` | `ProdutoController@categoria` |
| GET\|HEAD | `/produtos/create` | `produtos.create` | `ProdutoController@create` |
| ANY | `/produtos/criar` | - | `RedirectController` (`301` para `/produtos/create`) |
| GET\|HEAD | `/produtos/json` | `produtos.json` | `ProdutoController@json` |
| ANY | `/produtos/novo` | - | `RedirectController` (`301` para `/produtos/create`) |
| GET\|HEAD | `/produtos/{id}/json` | `produtos.show-json` | `ProdutoController@showJson` |
| GET\|HEAD | `/produtos/{indice}` | `produtos.show` | `ProdutoController@show` |
| GET\|HEAD | `/produtos/{indice}/simular/{quantidade?}` | `produtos.simular` | `ProdutoController@simular` |
| GET\|HEAD | `/sobre` | `sobre` | `ViewController` (`view('sobre')`) |
| GET\|HEAD | `/status` | - | Closure (`['status' => 'ok']`) |
| GET\|HEAD | `{fallbackPlaceholder}` | - | `Route::fallback` (`nao-encontrada`, `404`) |

## Observações

- Os produtos cadastrados ficam na **sessão**: somem numa janela anônima. É o gancho
  para a Aula 07 (banco de dados).
- Teste o 301 numa janela anônima: o navegador pode guardar o redirecionamento.
- Não deixe o `route:cache` ligado durante a aula: rotas novas seriam ignoradas.