# Resposta

## Tarefa 01: o ponto de partida

```
  GET|HEAD   / ................................................................................................................................................................................................ inicio › routes/web.php:10
  GET|HEAD   cardapio ................................................................................................................................................................................ cardapio › CardapioController@index
  GET|HEAD   contato ......................................................................................................................................................................................... contato › routes/web.php:35
  GET|HEAD   feira ............................................................................................................................................................................................. feira › routes/web.php:17
  ANY        inicio .............................................................................................................................................................................. Illuminate\Routing › RedirectController
  GET|HEAD   inscricao ..................................................................................................................................................................... inscricao.create › InscricaoController@create
  POST       inscricao ....................................................................................................................................................................... inscricao.store › InscricaoController@store
  ANY        loja ................................................................................................................................................................................ Illuminate\Routing › RedirectController
  GET|HEAD   manutencao ................................................................................................................................................................................................ routes/web.php:75
  GET|HEAD   produtos ........................................................................................................................................................................... produtos.index › ProdutoController@index
  POST       produtos ........................................................................................................................................................................... produtos.store › ProdutoController@store
  ANY        produtos-antigos .................................................................................................................................................................... Illuminate\Routing › RedirectController
  GET|HEAD   produtos/categoria/{categoria} ............................................................................................................................................. produtos.categoria › ProdutoController@categoria
  GET|HEAD   produtos/criar ................................................................................................................................................................... produtos.create › ProdutoController@create
  GET|HEAD   produtos/json ........................................................................................................................................................................ produtos.json › ProdutoController@json
  GET|HEAD   produtos/{id} ........................................................................................................................................................................ produtos.show › ProdutoController@show
  GET|HEAD   produtos/{id}/json .......................................................................................................................................................... produtos.show-json › ProdutoController@showJson
  GET|HEAD   simular/{quantidade} ...................................................................................................................................................................................... routes/web.php:67
  GET|HEAD   sobre ........................................................................................................................................................................................ sobre › PaginaController@sobre
  GET|HEAD   status .................................................................................................................................................................................................... routes/web.php:74
  GET|HEAD   {fallbackPlaceholder} ..................................................................................................................................................................................... routes/web.php:63

                                                                                                                                                                                                                       Showing [21] routes
```

* **a)** Não se deve copiar a pasta `vendor` porque ela reúne milhares de arquivos pesados das bibliotecas externas do Laravel e do PHP, o que tornaria a cópia lenta e ocuparia espaço desnecessário, além de contrariar as boas práticas de versionamento, já que ela fica no `.gitignore` e pode ser reconstruída a partir dos arquivos `composer.json` e `composer.lock`. Da mesma forma, o arquivo `.env` não deve ser copiado diretamente por armazenar configurações sensíveis e específicas de cada máquina ou ambiente, como `APP_KEY`, dados de acesso ao banco, `APP_DEBUG` e `APP_URL`, sendo mais seguro e portátil criar um arquivo novo a partir do modelo `.env example`. Para preparar o projeto na nova pasta, o comando `composer install` lê o `composer.lock` (ou o `composer.json`), baixa e instala na pasta `vendor` as versões exatas das dependências e gera o arquivo `vendor autoload.php`, que permite ao PHP carregar as classes do Laravel e do namespace `App\` automaticamente pelo padrão PSR-4. Por fim, o comando `php artisan key:generate` gera uma chave criptográfica aleatória de 32 bytes (em Base64) e a grava na variável `APP_KEY` dentro do `.env`, sendo essa chave indispensável para o Laravel criptografar sessões, cookies e tokens CSRF, pois, sem ela, a aplicação falha com o erro de chave ausente (`MissingAppKeyException`).
* **b)** O projeto possui **21 rotas** no total (`Showing [21] routes`), divididas da seguinte forma:

* **7 rotas atendidas por Closure** (apontam diretamente para linhas do `routes/web.php`):
* `GET|HEAD /` (`inicio`) — `routes/web.php:10`
* `GET|HEAD /feira` (`feira`) — `routes/web.php:17`
* `GET|HEAD /contato` (`contato`) — `routes/web.php:35`
* `GET|HEAD /{fallbackPlaceholder}` (rota `Route::fallback`) — `routes/web.php:63`
* `GET|HEAD /simular/{quantidade}` — `routes/web.php:67`
* `GET|HEAD /status` — `routes/web.php:74`
* `GET|HEAD /manutencao` — `routes/web.php:75`


* **11 rotas atendidas por Controllers da aplicação:**
* **`ProdutoController` (7 rotas):** `GET /produtos` (`index`), `POST /produtos` (`store`), `GET /produtos/categoria/{categoria}` (`categoria`), `GET /produtos/criar` (`create`), `GET /produtos/json` (`json`), `GET /produtos/{id}` (`show`) e `GET /produtos/{id}/json` (`showJson`).
* **`InscricaoController` (2 rotas):** `GET /inscricao` (`create`) e `POST /inscricao` (`store`).
* **`CardapioController` (1 rota):** `GET /cardapio` (`index`).
* **`PaginaController` (1 rota):** `GET /sobre` (`sobre`).


* **3 rotas de redirecionamento (`Illuminate\Routing\RedirectController`):**
* `ANY /inicio`, `ANY /loja` e `ANY /produtos-antigos` (criadas com `Route::redirect`, que internamente delega ao `RedirectController` nativo do Laravel em vez de uma closure ou controller próprio).
* **c)** Terminei no sábado.

---

## Tarefa 02: lendo o mapa de rotas

```text
php artisan route:list --except-vendor --method=POST
  php artisan route:list --except-vendor --name=produtos
  php artisan route:list --except-vendor --path=produtos
  php artisan route:list --except-vendor -v

  ANY        inicio .............................................................................................................................................................................. Illuminate\Routing › RedirectController
  POST       inscricao ....................................................................................................................................................................... inscricao.store › InscricaoController@store
  ANY        loja ................................................................................................................................................................................ Illuminate\Routing › RedirectController
  POST       produtos ........................................................................................................................................................................... produtos.store › ProdutoController@store
  ANY        produtos-antigos .................................................................................................................................................................... Illuminate\Routing › RedirectController

                                                                                                                                                                                                                        Showing [5] routes


  GET|HEAD   produtos ........................................................................................................................................................................... produtos.index › ProdutoController@index
  POST       produtos ........................................................................................................................................................................... produtos.store › ProdutoController@store
  GET|HEAD   produtos/categoria/{categoria} ............................................................................................................................................. produtos.categoria › ProdutoController@categoria
  GET|HEAD   produtos/criar ................................................................................................................................................................... produtos.create › ProdutoController@create
  GET|HEAD   produtos/json ........................................................................................................................................................................ produtos.json › ProdutoController@json
  GET|HEAD   produtos/{id} ........................................................................................................................................................................ produtos.show › ProdutoController@show
  GET|HEAD   produtos/{id}/json .......................................................................................................................................................... produtos.show-json › ProdutoController@showJson

                                                                                                                                                                                                                        Showing [7] routes


  GET|HEAD   produtos ........................................................................................................................................................................... produtos.index › ProdutoController@index
  POST       produtos ........................................................................................................................................................................... produtos.store › ProdutoController@store
  ANY        produtos-antigos .................................................................................................................................................................... Illuminate\Routing › RedirectController
  GET|HEAD   produtos/categoria/{categoria} ............................................................................................................................................. produtos.categoria › ProdutoController@categoria
  GET|HEAD   produtos/criar ................................................................................................................................................................... produtos.create › ProdutoController@create
  GET|HEAD   produtos/json ........................................................................................................................................................................ produtos.json › ProdutoController@json
  GET|HEAD   produtos/{id} ........................................................................................................................................................................ produtos.show › ProdutoController@show
  GET|HEAD   produtos/{id}/json .......................................................................................................................................................... produtos.show-json › ProdutoController@showJson

                                                                                                                                                                                                                        Showing [8] routes


  GET|HEAD   / ................................................................................................................................................................................................ inicio › routes/web.php:10
             ⇂ web
  GET|HEAD   cardapio ................................................................................................................................................................................ cardapio › CardapioController@index
             ⇂ web
  GET|HEAD   contato ......................................................................................................................................................................................... contato › routes/web.php:35
             ⇂ web
  GET|HEAD   feira ............................................................................................................................................................................................. feira › routes/web.php:17
             ⇂ web
  ANY        inicio .............................................................................................................................................................................. Illuminate\Routing › RedirectController
             ⇂ web
  GET|HEAD   inscricao ..................................................................................................................................................................... inscricao.create › InscricaoController@create
             ⇂ web
  POST       inscricao ....................................................................................................................................................................... inscricao.store › InscricaoController@store
             ⇂ web
  ANY        loja ................................................................................................................................................................................ Illuminate\Routing › RedirectController
             ⇂ web
  GET|HEAD   manutencao ................................................................................................................................................................................................ routes/web.php:75
             ⇂ web
  GET|HEAD   produtos ........................................................................................................................................................................... produtos.index › ProdutoController@index
             ⇂ web
  POST       produtos ........................................................................................................................................................................... produtos.store › ProdutoController@store
             ⇂ web
  ANY        produtos-antigos .................................................................................................................................................................... Illuminate\Routing › RedirectController
             ⇂ web
  GET|HEAD   produtos/categoria/{categoria} ............................................................................................................................................. produtos.categoria › ProdutoController@categoria
             ⇂ web
  GET|HEAD   produtos/criar ................................................................................................................................................................... produtos.create › ProdutoController@create
             ⇂ web
  GET|HEAD   produtos/json ........................................................................................................................................................................ produtos.json › ProdutoController@json
             ⇂ web
  GET|HEAD   produtos/{id} ........................................................................................................................................................................ produtos.show › ProdutoController@show
             ⇂ web
  GET|HEAD   produtos/{id}/json .......................................................................................................................................................... produtos.show-json › ProdutoController@showJson
             ⇂ web
  GET|HEAD   simular/{quantidade} ...................................................................................................................................................................................... routes/web.php:67
             ⇂ web
  GET|HEAD   sobre ........................................................................................................................................................................................ sobre › PaginaController@sobre
             ⇂ web
  GET|HEAD   status .................................................................................................................................................................................................... routes/web.php:74
             ⇂ web
  GET|HEAD   {fallbackPlaceholder} ..................................................................................................................................................................................... routes/web.php:63
             ⇂ web

```

* **a)** As quatro saídas.
* **b)** O filtro --name busca rotas pelo nome interno definido no Laravel com ->name(...), enquanto o filtro --path busca pelo endereço da URL (URI) acessado pelo navegador. Na saída gerada, --name=produtos retornou 7 rotas, ao passo que --path=produtos retornou 8 rotas. A diferença acontece por causa da rota de redirecionamento ANY produtos-antigos (Illuminate\Routing\RedirectController): como o texto produtos faz parte do caminho da URL (/produtos-antigos), ela aparece no filtro --path=produtos, mas como não recebeu nenhum ->name(...), fica de fora do filtro --name=produtos.
* **c)** No `-v`, todas as rotas exibem o grupo de middleware `web` (`⇂ web`), do qual dependem três recursos já utilizados no projeto, especialmente no formulário de cadastro do R08: a sessão, que permite guardar os produtos cadastrados (`session()->push('produtos', $dados)`), manter os valores digitados após falha de validação (`withInput()` e `old()`), exibir mensagens de erro (`@error`) e mostrar o aviso temporário de sucesso (`with('sucesso', ...)`), a proteção CSRF, que exige e valida o token oculto gerado pela diretiva `@csrf` nos formulários `POST` para evitar envios forjados de outros sites (motivo pelo qual testar o `POST` direto pelo `curl` sem o token devolveu o erro `419 Page Expired`), e os cookies, que mantêm no navegador os identificadores necessários entre uma requisição e outra (como `laravel-session` e `XSRF-TOKEN`) para que o servidor reconheça a sessão e o token de segurança do usuário.

---

## Tarefa 03: `Route::view` e redirecionamento permanente

```text
HTTP/1.1 301 Moved Permanently
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Date: Wed, 09 Dec 2026 00:36:41 GMT
Location: /produtos
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkYyYlNoWkNVWHRveDRKMHFiSm1vSFE9PSIsInZhbHVlIjoiVUZVZllZL0Y3RGRSblB6Q3RtRjhJT094ckN0b042KzRWd2lSemVoOURoRjZhc0pCeFMwTHJiWUI0VU5lN2ZQYTlhcy9FUDYwRURDaEMrZ2FMQUY5WW5ReXZ1dzF3UktmVUpTUFgxVXBNakJ2SjMwaE9TNCtjTWxXZ3JDeG1VbkYiLCJtYWMiOiJlMjMyZjA3Yjc2ZTA2OGE2OGEwOWM1ODExZTM4ODQxOGE2MWM4MjU5MDNlOGI1M2M4OTJhYTFkMWY0ZDBhOWM3IiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 02:36:41 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImtLc3JiMW1vUFdpb1VPeWRyRkdJQmc9PSIsInZhbHVlIjoiSXFKR09uNGZ2LzMvU2c0UGNPenJTS1I0bzJ4YzNtbWlkNCt4RHdMOHBXUVI0d3RIVVlNOHZXcWJYSEpZNWQ2OXlCYSt0ZXNEWTNWOExKbmNKS0lHTlZ0cmxQby82amcvUWdWTjRCdldRQjJudXBVaEdsVCsrMFF2STR5MnllWDUiLCJtYWMiOiIzZTA5ZTBlMWFlYTg2Njg1N2YxZjA1YTk3ZmY0NjliZGMzZWMzNDhiYjliZjY4ZjM5MWVmMTI5YjAxOTQzYmMwIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 02:36:41 GMT; Max-Age=7200; path=/; httponly; samesite=lax

HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Wed, 09 Dec 2026 00:36:41 GMT
Location: /ola/visitante
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjdLOFFKb3lDMUdRSVp5WmxFMWdidUE9PSIsInZhbHVlIjoiZStyMVo3MWw3NHpzY0YvcUZGWkhxZXhKRW9KM3JmWHhHN2EyL2IzNWd1NlZtRTRPRWZOZSt0aDQrUUg0Ry9yWXdJdDAyVi9maEkyenU0SEdSTytJSHFyWTR1bFIwMVRRb3JJb2VCZThaV2J1ZFBmRFdua0hGczQrb0gzbnJMRTQiLCJtYWMiOiI5NDM2OThjNzgzOTkwNjAxNmZkMTYxYmE0Yzg0NjBjMDYzYzA1NmI5YTFmN2IyYjdmZmQ1YjY3MmRkOTg4MmVlIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 02:36:41 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImNCcERpalJCdWtEeExTdCtqbHdlNFE9PSIsInZhbHVlIjoiZ1lQdkU1K21Ld3p5QlMwMUtqbk50YVlhclhjbEhPSXM2S3BDcTczRnZBTkVNV1VsUUIrR25ydmZPdDQxdUJCclpvSWRrTkZ6MU9NQWxvam9rbjhQd256cmVQaktFOFA3NUJ0YVFtTGc3WG9NSkc4b1lBWGcyUDduOFRkWGNQNXIiLCJtYWMiOiI2N2I0NzcxMDY4OTg2NGM2ZjU1ZTU0Mzg2ZDkzNzgzYzc5YTJhOTI1ZWE2NzJkYjQ5YzQ2NDE5MDAyY2MxZTg3IiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 02:36:41 GMT; Max-Age=7200; path=/; httponly; samesite=lax

curl -i http://127.0.0.1:8000/manutencao
HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Wed, 09 Dec 2026 00:41:37 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6InVEOFc3Sjl5U3NnRk5GRVNVbFRSVkE9PSIsInZhbHVlIjoiZ1lHNldiYXZleWxEenlNUnM3eFhFbjkxRGNTMlZBMThZbVZ2VStRUld6UHZYQjRGWkJBQlV5R1VEVWRieXpzOS9XUWliV09yY2dsU1NsRS9mSUNndzdpZE5ZNGJpTkZRd3BhdEhsZ1ljQ3owUTFIcGdqZWQ2S2Ria09KZitSd2oiLCJtYWMiOiI2YmVhZTFiZTBmYWE1ZTRmMzU0NTNmNTI0NDVjNTEzOTc2ZmMwNTNmNWQwZDEwOTMxOTgxOTBkMTllODA5ZmM2IiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 02:41:37 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IjB2SXNUckhDUkZBZmhuMzdBZjhIM1E9PSIsInZhbHVlIjoiaHA1aFdpYWpsb3RLN3dqekRvMjVhZ2F5enl5VFIwU2UwMC9SRTBWRGkyMC90WEhkK1ZjbHNIMmVmcld4WnpEWTdlV3BtRC9KOWE0cHBERkZYSjlaaTB3dXBBcFZ2UWJIVDRoWHk2R241OURRU3pieWQ0WEU0NHpMRmN5SThBd2MiLCJtYWMiOiI3ZDM2Nzc5YjY5NWJlODhhM2VhOWYyNDVlNTdhZDNkMDhmNDUzOTRiOWI1ZjBkMDYwNjRiMjk0NGU5ODA1ZDlkIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 02:41:37 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Em manutenção | Feira Digital</title>
</head>
<body>
    <nav>
    <a href="http://127.0.0.1:8000">Início</a> |
    <a href="http://127.0.0.1:8000/produtos">Produtos</a> |
    <a href="http://127.0.0.1:8000/cardapio">Cardápio</a> |
    <a href="http://127.0.0.1:8000/sobre">Sobre</a> |
    <a href="http://127.0.0.1:8000/contato">Contato</a> |
    <a href="http://127.0.0.1:8000/inscricao">Inscrição</a>
</nav>
<hr>
    <main>
            <h1>Voltamos logo!</h1>
    <p>O sistema da Feira Digital está passando por manutenção no momento.</p>
    </main>

    <footer>IFCE Campus Boa Viagem</footer>
</body>
</html>
```

* **a)** O código 302 (Found) indica um redirecionamento temporário, avisando ao navegador que o recurso está provisoriamente em outro endereço, o que faz com que ele continue consultando a URL original nas próximas requisições e que os buscadores mantenham o endereço antigo indexado. Já o código 301 (Moved Permanently) indica um redirecionamento permanente, informando aos navegadores e mecanismos de busca que o endereço mudou de vez, permitindo que o navegador guarde o novo destino em cache e que os buscadores substituam a URL antiga pela nova. O endereço /catalogo merece um 301 porque representa uma rota antiga do sistema que foi definitivamente substituída pela nova rota oficial da lista de produtos (/produtos), não fazendo sentido manter o caminho antigo ativo.
* **b)** Tanto a primeira linha (HTTP/1.1 503 Service Unavailable) quanto o cabeçalho Content-Type (text/html; charset=utf-8) permaneceram iguais aos do sábado, pois o Laravel já envia esse cabeçalho por padrão ao responder texto ou HTML. O que mudou foi o corpo da resposta e a organização da rota: no sábado, /manutencao usava uma closure que devolvia apenas uma string pura (Voltamos logo!), sem estrutura de página; agora, com Route::view('/manutencao', 'manutencao', [], 503), o Laravel entrega uma view Blade completa que estende o layout da aplicação (layouts/app.blade.php), mantendo a estrutura HTML, o menu e o rodapé do sistema mesmo em manutenção e dispensando o uso de closure no routes/web.php.
* **c)** Deve-se usar Route::view quando a página for estática ou puramente informativa e não exigir processamento de lógica de negócio, consultas a dados dinâmicos, leitura de sessão ou validação de formulários, bastando renderizar uma view diretamente (eventualmente passando apenas um array simples de dados fixos na própria rota, como ocorre em /sobre ou /manutencao). Por outro lado, é preciso usar um controller quando a requisição envolve regras da aplicação, como listar ou filtrar itens, instanciar classes de domínio, ler ou gravar dados na sessão, validar entradas de formulários (POST), tratar erros com abort(404) ou retornar respostas em formatos diferentes conforme a requisição, como HTML ou JSON.

---

## Tarefa 04: uma rota, vários verbos

```text
Terminal (DELETE):
HTTP/1.1 405 Method Not Allowed

Terminal (POST):
HTTP/1.1 419 unknown status

HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Wed, 09 Dec 2026 00:50:59 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6Imtxb2NIeHlmSklLVGdFd3R3Z1NBaVE9PSIsInZhbHVlIjoiSytkSUhlbVlOcUNXcGNzSndnTUV0aWd0VEdrTmVGUVdUdjNGN08yZ0xTRnhMYzR0bm10anF3QnNDeUJqZlBvalBjblorSVlybTVhczdYTHNSNDU0NVZSbUNSQktFUEUyTjZydVYxaCt3RU1wTy9lTk9mdUt6U21ZT3dTT3FucGEiLCJtYWMiOiI4NTk5Y2I3ZGQyMWVjMzg2OGNmNmI2OTZlNzQ1ODFjOTgzZGIzMDEwMTlmODZjZDc5OTJjNmYxMTkxYjVkNzQzIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 02:50:59 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6InlBaUcvU3grYzlMbnRSOHBDQkcxckE9PSIsInZhbHVlIjoiZERSTHFoYk9Hbk5lVUV3SGRIaHpZTW8vOHhIc0JXZ3BtQy92NU1BNHh5dEEveW9sZkQ1cWR3YVU3NzN6eFhpSzVlSXo2UzhVcnV3aUprenA2cUs1V2F1SWtCUEZlOFI2LzQwbnlhdmhzcUFyK0FUUzg5WFdCQ1V5emplRENZWXciLCJtYWMiOiI3NWIxY2JlYmFmZjdmNmFhZDI0M2VlYjRhMDYyZTk0ZWU1OGUwNjIzOTJlMWE2NzVkMjcyY2JjZTk4ODk1YzViIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 02:50:59 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"verbo":"GET","dados":{"x":"1"}}

Primeira linha de PUT /eco:
HTTP/1.1 419 unknown status
```

* **a)** Navegador (envio vazio): A página permanece em /contato e exibe abaixo do campo a mensagem de erro da validação (The mensagem field is required. ou a tradução configurada). Navegador (envio certo, com 10 ou mais caracteres): O formulário é aceito, a página recarrega e exibe no topo a mensagem Mensagem recebida!..
* **b)** Mesmo que o Route::any aceite todos os verbos HTTP, o PUT não chegou a executar a closure porque toda rota declarada em routes/web.php passa antes pelo grupo de middleware web. Esse middleware aplica a proteção contra CSRF e exige um token válido para requisições que alteram dados (POST, PUT, PATCH e DELETE). Como o curl não possui sessão nem enviou o token CSRF, a requisição foi barrada na camada de middleware com o código 419.
* **c)** O DELETE recebeu 405 Method Not Allowed ainda na etapa de roteamento porque a rota /contato foi registrada com Route::match(['get', 'post'], ...), permitindo apenas GET e POST e recusando outros verbos antes mesmo de acionar os middlewares. Já o POST passou pela verificação de verbo do roteador por estar na lista do match, mas foi bloqueado logo em seguida pelo middleware de proteção CSRF do grupo web por não conter o token _token gerado pela diretiva @csrf, resultando no código 419.

---

## Tarefa 05: parâmetros para o controller

```text
2026-12-08 22:11:35 /produtos/1/simular .................................................................................................................................................................................... ~ 500.58ms
  2026-12-08 22:11:51 /produtos/1/simular/2.5 .................................................................................................................................................................................. ~ 0.16ms
  2026-12-08 22:12:14 /produtos/1/simular/2.5 .................................................................................................................................................................................. ~ 0.26ms
  2026-12-08 22:12:14 /favicon.ico ............................................................................................................................................................................................. ~ 0.08ms
  2026-12-08 22:12:24 /produtos/99/simular/2 ................................................................................................................................................................................... ~ 0.17ms

ArgumentCountError
Too few arguments to function App\Http\Controllers\ProdutoController::simular(), 2 passed in .../vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php on line 46 and exactly 3 expected

```

* **a)**  /produtos/0/simular: Como a quantidade foi omitida na URL, o método assume o valor padrão 1 e renderiza a view produtos.simular (status 200 OK) exibindo o produto Queijo coalho (ProdutoPorPeso, preço base R$ 25,50), quantidade 1 e total R$ 25,50. /produtos/0/simular/2.5: O método recebe 2.5 como quantidade, executa o cálculo polimórfico calcularPreco(2.5) no objeto ProdutoPorPeso e renderiza a view produtos.simular (status 200 OK) mostrando Queijo coalho, quantidade 2.5 e total R$ 63,75. /produtos/0/simular/2.5?formato=json: Realiza o mesmo cálculo (25.5 * 2.5), mas o if ($request->query('formato') === 'json') intercepta a resposta e devolve um JSON (status 200 OK, Content-Type: application/json) com {"produto":"Queijo coalho","quantidade":2.5,"total":63.75}. /produtos/99/simular/2: O valor 99 passa pela validação numérica da rota, mas ao procurar $this->itens()[99] dentro do controller o índice não existe, acionando abort(404) e retornando a página de erro 404 Not Found.
* **b)** Na rota /produtos/{indice}/simular/{quantidade?}, o roteador do Laravel extrai os segmentos variáveis da URL e os entrega aos parâmetros do método simular(Request $request, int $indice, float $quantidade = 1) fazendo a correspondência pelo nome definido entre chaves. O trecho {indice} (como 0) é validado por ->whereNumbe ('indice') e convertido automaticamente pelo PHP para int $indice; já o trecho {quantidade?} (como 2.5) é validado pela expressão regular ->where('quantidade', '[0-9]+(\.[0-9]+)?') e convertido para float $quantidade, assumindo o valor padrão 1 quando não é informado na URL . Por sua vez, a query string ?formato=json não faz parte dos segmentos da rota, ficando armazenada dentro do objeto de requisição e sendo lida por $request->query('formato'). O primeiro parâmetro, Request $request, não vem da URL: ele é fornecido automaticamente pelo Service Container (injeção de dependência) do Laravel. Sempre que o framework identifica o tipo Illuminate\Http\Request na assinatura de um método de controller, ele instancia e injeta o objeto que representa toda a requisição HTTP atual (contendo query strings, dados de formulário, cabeçalhos e verbo HTTP) antes dos parâmetros vindos da rota.
* **c)** O ponto de interrogação em {quantidade?} informa apenas ao roteador do Laravel que a URL pode ser acessada sem esse último segmento, fazendo com que /produtos/0/simular case com a rota normalmente. No entanto, ao chamar o método simular() no PHP passando apenas o $request e o $indice (2 argumentos), o PHP dispara ArgumentCountError porque o terceiro parâmetro (float $quantidade) deixou de ter um valor padrão e passou a ser obrigatório na assinatura da função. Por isso, todo parâmetro opcional na rota exige um valor padrão correspondente no método do controller (float $quantidade = 1).

---

## Tarefa 06: agrupando as rotas

```text
diff --git a/rotas-t05.txt b/rotas-t06.txt
index a53d037..f962be1 100644
--- a/rotas-t05.txt
+++ b/rotas-t06.txt
@@ -1,10 +1,10 @@
 
-  GET|HEAD   / ................................................................................................................................................................................................ inicio › routes/web.php:10
+  GET|HEAD   / .......................................................................................................................................................................................... inicio › PaginaController@inicio
   GET|HEAD   cardapio ................................................................................................................................................................................ cardapio › CardapioController@index
   ANY        catalogo ............................................................................................................................................................................ Illuminate\Routing › RedirectController
-  GET|POST|HEAD contato ...................................................................................................................................................................................... contato › routes/web.php:39
-  ANY        eco ....................................................................................................................................................................................................... routes/web.php:49
-  GET|HEAD   feira ............................................................................................................................................................................................. feira › routes/web.php:17
+  GET|POST|HEAD contato ............................................................................................................................................................................... contato › PaginaController@contato
+  ANY        eco ....................................................................................................................................................................................................... routes/web.php:37
+  GET|HEAD   feira ............................................................................................................................................................................................. feira › routes/web.php:15
   ANY        inicio .............................................................................................................................................................................. Illuminate\Routing › RedirectController
   GET|HEAD   inscricao ..................................................................................................................................................................... inscricao.create › InscricaoController@create
   POST       inscricao ....................................................................................................................................................................... inscricao.store › InscricaoController@store
@@ -20,8 +20,8 @@
   GET|HEAD   produtos/{id}/json .......................................................................................................................................................... produtos.show-json › ProdutoController@showJson
   GET|HEAD   produtos/{indice}/simular/{quantidade?} ........................................................................................................................................ produtos.simular › ProdutoController@simular
   GET|HEAD   sobre ................................................................................................................................................................................................................. sobre
-  GET|HEAD   status .................................................................................................................................................................................................... routes/web.php:91
-  GET|HEAD   {fallbackPlaceholder} ..................................................................................................................................................................................... routes/web.php:93
+  GET|HEAD   status .................................................................................................................................................................................................... routes/web.php:73
+  GET|HEAD   {fallbackPlaceholder} ..................................................................................................................................................................................... routes/web.php:75
```

* **a)** No git diff, as únicas rotas que mudaram de destino foram / (inicio) e /contato (contato), que deixaram de apontar para funções anônimas declaradas diretamente no routes/web.php (linhas 10 e 39) e passaram a apontar para PaginaController@inicio e PaginaController@contato. As demais closures que permaneceram no arquivo (/eco, /feira, /status e {fallbackPlaceholder}) apareceram no diff apenas porque seus números de linha foram deslocados para cima após a extração das funções para o controller. Nenhuma das rotas de produtos sofreu alteração, comprovando que o grupo configurado com controller, prefix e name manteve exatamente os mesmos verbos HTTP, endereços, restrições de parâmetros e nomes de antes.
* **b)** Com o uso dos grupos de rotas, deixou de se repetir a referência à classe do controller (PaginaController::class e ProdutoController::class) em cada definição individual, além do prefixo /produtos no início de cada URI e do prefixo produtos. no início de cada ->name(...). Com a remoção dessas repetições e a transferência da lógica de / e /contato para o PaginaController, o routes/web.php caiu de 95 linhas (antes da refatoração, quando o Route::fallback começava na linha 93) para 77 linhas (quando o Route::fallback passou a começar na linha 75).

---

## Tarefa 07: uma área administrativa

```text
  GET|HEAD   admin ................................................................................................................................................................................. admin.painel › AdminController@painel
  GET|HEAD   admin/ajuda ..................................................................................................................................................................................................... admin.ajuda
  POST       admin/limpar .......................................................................................................................................................................... admin.limpar › AdminController@limpar

```

* **a)** A saída de `php artisan route:list --path=admin`.
* **b)** Durante o cadastro dos dois itens (acessando `/produtos/criar`, enviando para `POST /produtos` e retornando a `/produtos`), a cada envio válido o `ProdutoController@store` valida os campos, instancia o objeto correspondente (`ProdutoPorPeso` ou `ProdutoUnitario`), salva os dados na chave `produtos` da sessão (`session()->push('produtos', $dados)`) e redireciona (302) para `/produtos`, fazendo com que os dois novos produtos apareçam logo abaixo dos 5 itens fixos da feira (totalizando 7 produtos). Em seguida, ao abrir o painel (`GET /admin`), o `AdminController@painel` lê `session('produtos', [])`, conta o total de registros armazenados (2) e agrupa as quantidades por tipo usando `array_count_values(array_column($cadastrados, 'tipo'))`, exibindo na view `admin.painel` o total de itens na sessão e quantos são de cada tipo (`peso` e `unidade`). Depois, ao clicar em "Limpar cadastros" (`POST /admin/limpar`), o formulário envia o token `@csrf` para `AdminController@limpar`, que executa `session()->forget('produtos')` e redireciona (302) de volta para `admin.painel` (`GET /admin`) com a mensagem flash "Cadastros apagados.", fazendo o contador na tela cair para 0 e a lista por tipo passar a exibir "Nenhum produto cadastrado na sessão.". Por fim, ao reabrir a lista (`GET /produtos`), o `ProdutoController@itens()` lê `session('produtos', [])`, encontra um array vazio e volta a renderizar apenas os 5 produtos fixos originais da feira.
* **c)** Ao remover o ponto final de `name('admin')`, o `route:list` mostra que o Laravel concatena o prefixo de nome do grupo diretamente com o nome de cada rota interna, sem inserir um separador automático, fazendo com que as rotas passem a se chamar `adminpainel`, `adminajuda` e `adminlimpar` (em vez de `admin.painel`, `admin.ajuda` e `admin.limpar`). Com essa mudança, o menu quebra porque o arquivo `partials/menu.blade.php` é carregado pelo layout principal (`layouts/app.blade.php`) e chama `route('admin.painel')`, o que leva o Laravel a disparar a exceção `RouteNotFoundException` (`Route [admin.painel] not defined.`) com erro HTTP 500 em todas as páginas do sistema que exibem o menu. Por fim, ao devolver o ponto (`name('admin.')`), o nome `admin.painel` volta a existir e toda a navegação da aplicação retorna ao normal.

---

## Tarefa 08: do grupo ao resource

```text
GET|HEAD   produtos ........................................................................................................................................................................... produtos.index › ProdutoController@index
  POST       produtos ........................................................................................................................................................................... produtos.store › ProdutoController@store
  GET|HEAD   produtos/categoria/{categoria} ............................................................................................................................................. produtos.categoria › ProdutoController@categoria
  GET|HEAD   produtos/create .................................................................................................................................................................. produtos.create › ProdutoController@create
  GET|HEAD   produtos/json ........................................................................................................................................................................ produtos.json › ProdutoController@json
  GET|HEAD   produtos/{id}/json .......................................................................................................................................................... produtos.show-json › ProdutoController@showJson
  GET|HEAD   produtos/{indice} .................................................................................................................................................................... produtos.show › ProdutoController@show
  GET|HEAD   produtos/{indice}/simular/{quantidade?} ........................................................................................................................................ produtos.simular › ProdutoController@simular
  
Showing [8] routes


GET|HEAD   produtos/{produto} ................................................................... produtos.show › ProdutoController@show
```

* **a)** `Ao remover ->parameters(['produtos' => 'indice']) e rodar o comando novamente, o Laravel singulariza automaticamente o nome do recurso em inglês (produtos → produto), alterando a rota de detalhe de produtos/{indice} para produtos/{produto}, Com o parâmetro renomeado para {produto}, a regra global Route::pattern('indice', '[0-9]+') do AppServiceProvider deixa de ser aplicada à rota produtos.show (pois o nome do parâmetro não é mais indice), além de quebrar chamadas de URL que passem explicitamente a chave 'indice'. (Lembre-se de devolver ->parameters(['produtos' => 'indice']) após o teste.)
* **b)** O link Cadastrar do menu continuou funcionando mesmo após a mudança de /produtos/criar (ou /produtos/novo) para /produtos/create porque o resources/views/partials/menu.blade.php não fixa a URL manualmente, mas usa o helper route('produtos.create'). Como o Laravel resolve o endereço pelo nome da rota e o Route::resource registra a rota de cadastro com o mesmo nome produtos.create, o link passou a apontar automaticamente para /produtos/create sem exigir edição na view.
* **c)** Antes do `Route::pattern('indice', '[0-9]+')`, como o `Route::resource` cria `GET /produtos/{indice}` sem restrição de formato, a rota aceitou `'abc'` como parâmetro e acionou `ProdutoController@show`, resultando em erro 500 Internal Server Error com `TypeError: App\Http\Controllers\ProdutoController::show(): Argument #1 ($id) must be of type int, string given` (e, antes de devolver o método `show` ao controller, `Error: Call to undefined method App\Http\Controllers\ProdutoController::show()`). Depois da adição do `Route::pattern('indice', '[0-9]+')`, o roteador passou a exigir apenas dígitos para `{indice}`, ignorou `produtos.show` ao receber `'abc'` e seguiu até o `Route::fallback`, retornando a página personalizada 404 Not Found (`nao-encontrada.blade.php`). Esse comportamento ocorreu agora e não no sábado porque, anteriormente, a rota de detalhe era definida manualmente com `->whereNumber(...)`, o que já bloqueava textos como `abc` antes de chegar ao controller, mas ao trocar as rotas manuais pelo `Route::resource`, o Laravel gerou `produtos/{indice}` sem restrição numérica por padrão, tornando necessária a definição do `Route::pattern` global para recuperar essa proteção.
* **d)** Antes do `Route::pattern('indice', '[0-9]+')`, o Laravel avaliava as rotas de cima para baixo e executava a primeira que casasse com a URL, e como `GET /produtos/{indice}` no `resource` aceitava qualquer texto, caso o `resource` estivesse acima do `permanentRedirect`, o segmento `novo` em `/produtos/novo` seria capturado como `{indice}` e enviado para `ProdutoController@show` (gerando erro 500) antes de alcançar o redirecionamento, motivo pelo qual o `permanentRedirect` precisava ficar acima. Depois de adicionar o `Route::pattern('indice', '[0-9]+')`, ao mover `Route::permanentRedirect('/produtos/novo', '/produtos/create')` para baixo do `Route::resource` e testar `curl.exe -I [http://127.0.0.1:8000/produtos/novo](http://127.0.0.1:8000/produtos/novo)`, o redirecionamento continua funcionando normalmente (`HTTP/1.1 301 Moved Permanently` para `/produtos/create`), porque o `Route::pattern` impede que `produtos/{indice}` case com a palavra não numérica `novo`, fazendo o roteador ignorar o `resource` e continuar lendo o arquivo até encontrar o `permanentRedirect` abaixo.

---

## Tarefa 09: um segundo resource, só de leitura

```text
  GET|HEAD       barracas ....................................................................................................................................................................... barracas.index › BarracaController@index
  GET|HEAD       barracas/{barraca} ............................................................................................................................................................... barracas.show › BarracaController@show

```

* **a)** `php artisan route:list --name=NOME-DA-ENTIDADE`.
* **b)** Como o Route::resource gera 7 rotas padrão (index, create, store, show, edit, update e destroy), o ->only([...]) fica mais curto quando queremos aproveitar a minoria das rotas (3 ou menos rotas, como em um recurso apenas de leitura com index e show), enquanto o ->except([...]) fica mais curto quando queremos manter a maioria das rotas (4 ou mais) e remover apenas uma pequena parte delas, como excluir somente edit, update e destroy.
* **c)** AAo acessar /barracas/create (com a restrição numérica ->whereNumber('barraca') ativa na rota barracas.show), a rota que atendeu a requisição foi o Route::fallback (GET|HEAD {fallbackPlaceholder}), exibindo a página personalizada de erro 404 Not Found (nao-encontrada.blade.php), pois a rota barracas.create foi removida pelo ->except e a palavra create não é numérica para casar com barracas/{barraca} (sem o whereNumber, barracas.show capturaria create como parâmetro e dispararia um erro 500 TypeError no show(int $id)). Não se deve deixar as 7 rotas registradas com métodos vazios no controller porque isso expõe endpoints falsos no route:list e quebra o comportamento esperado do HTTP: em vez de informar corretamente 404 Not Found (ou 405 Method Not Allowed em envios POST, PUT e DELETE), a aplicação responderia com status 200 OK e uma página completamente em branco, além de acumular código morto e rotas inativas no sistema.

---

## Tarefa 10: cache, mapa final e perguntas

```text
 php artisan route:cache

   LogicException 

  Unable to prepare route [produtos] for serialization. Another route has already been assigned name [produtos.index].

  at vendor/laravel/framework/src/Illuminate/Routing/AbstractRouteCollection.php:257
    253▕             $route->name($this->generateRouteName());
    254▕ 
    255▕             $this->add($route);
    256▕         } elseif (! is_null($symfonyRoutes->get($name))) {
  ➜ 257▕             throw new LogicException("Unable to prepare route [{$route->uri}] for serialization. Another route has already been assigned name [{$name}].");
    258▕         }
    259▕ 
    260▕         $symfonyRoutes->add($route->getName(), $route->toSymfonyRoute());
    261▕ 

      +19 vendor frames 

  20  artisan:16
      Illuminate\Foundation\Application::handleCommand()

```

* **a)** Com o php artisan route:cache ativo, ao adicionar a rota nova /teste-cache no routes/web.php e acessá-la no navegador, o Laravel retornou 404 Not Found, porque ignorou o routes/web.php e leu apenas o arquivo compilado em bootstrap/cache/routes-v7.php. Depois de rodar php artisan route:clear, o framework voltou a ler o routes/web.php em tempo real e /teste-cache abriu normalmente (200 OK). Por que não usar durante o desenvolvimento: Porque qualquer rota criada, alterada ou removida no código é ignorada enquanto o cache existir, obrigando a limpar o cache a cada edição e causando falsos erros 404 durante os testes.
* **b)** Sem o cache, o Laravel não exibe erro e sobrescreve a entrada na tabela interna de nomes com a última rota registrada com aquele nome. Como o Route::resource('produtos', ...) estava declarado abaixo de /catalogo no routes/web.php, a definição do resource prevaleceu e o link Produtos no menu continuou apontando para http://127.0.0.1:8000/produtos. É bom o cache recusar porque evita colisões silenciosas de nomes em produção, garantindo que cada rota tenha um identificador único e que o helper route() nunca gere uma URL errada por sobrescrita acidental.
* **c)** Comparando os dois arquivos, havia 21 rotas e agora há 30 rotas, restando apenas 4 closures (`eco`, `feira`, `status` e `{fallbackPlaceholder}`), já que `/`, `contato`, `manutencao` e `simular` migraram para controllers ou `Route::view`. Nos endereços (URIs), `produtos/criar` mudou para `produtos/create` (com redirecionamentos 301 em `/produtos/novo` e `/produtos/criar`), `produtos/{id}` passou a ser `produtos/{indice}`, `simular/{quantidade}` foi agrupado em `produtos/{indice}/simular/{quantidade?}`, `/contato` passou a aceitar `GET|POST|HEAD` e entraram as rotas de `/admin` (`admin`, `admin/ajuda`, `admin/limpar`), `/barracas` (`barracas` e `barracas/{barraca}`) e os redirecionamentos 301 (`/catalogo` e `/produtos-antigos`). Por outro lado, os nomes das rotas principais (`inicio`, `feira`, `cardapio`, `sobre`, `contato`, `produtos.index`, `produtos.create`, `produtos.store`, `produtos.show`, `produtos.json`, `produtos.categoria`, `produtos.show-json`, `inscricao.create` e `inscricao.store`) não mudaram e permaneceram idênticos, mantendo todos os links com `route('...')` nas views funcionando sem alterações.
* **d)** As 12 respostas.

## As 12 perguntas de revisão

1. O que é uma rota, e por que o Laravel usa rotas em vez de deixar a URL acessar os arquivos direto? Uma rota associa um verbo HTTP e uma URI à ação que deve responder à requisição (controller, view, redirecionamento ou closure). O Laravel centraliza todas as requisições em public/index.php e resolve o destino pelo roteador para garantir segurança (não expõe arquivos internos de código e configuração), organização (desacopla URLs amigáveis da estrutura física de pastas) e controle (permite aplicar validações de parâmetros, middlewares, proteção CSRF e respostas padronizadas de erro).
2. O que vai no `routes/web.php`? Por que o projeto novo não tem o `routes/api.php`, e como criá-lo? O routes/web.php reúne as rotas da aplicação web acessadas pelo navegador, que utilizam sessão, cookies, mensagens flash e proteção CSRF (web middleware). Nas versões recentes do Laravel (a partir do 11, incluindo o 13), o routes/api.php não vem criado por padrão para manter a instalação inicial enxuta; para criá-lo e habilitar o suporte a APIs stateless, executa-se php artisan install:api.
3. Qual a diferença entre `{nome}` e `{nome?}` numa rota? O que mais o parâmetro opcional exige? {nome} define um parâmetro obrigatório na URL (se omitido, a rota não casa e retorna 404), enquanto {nome?} define um parâmetro opcional. Além do ? na URI, o parâmetro opcional exige que o argumento correspondente no método do controller ou closure possua um valor padrão (por exemplo, string $nome = 'visitante').
4. Quando usar `Route::view` e quando usar `Route::redirect`? Qual a diferença entre os códigos 302 e 301? Route::view é usado para páginas estáticas que apenas renderizam um template Blade sem lógica de processamento em controller; Route::redirect (ou permanentRedirect) é usado quando uma URL antiga ou alternativa precisa encaminhar o usuário para outro endereço. O código 302 (Found) indica redirecionamento temporário (não fica em cache permanente no navegador), enquanto o 301 (Moved Permanently) indica mudança definitiva (o navegador guarda o destino em cache e buscadores atualizam a indexação para a nova URL).
5. Para que servem o `Route::any` e o `Route::match`? Por que um POST feito pelo `curl` recebe 419? Route::any registra uma rota que responde a todos os verbos HTTP (GET, POST, PUT, PATCH, DELETE, OPTIONS), enquanto Route::match(['get', 'post'], ...) restringe a rota apenas aos verbos informados na lista. Um POST feito pelo curl recebe status 419 Page Expired porque o middleware CSRF do grupo web exige um token válido (_token, gerado pelo @csrf nos formulários) vinculado à sessão; sem esse token na requisição, o Laravel bloqueia o envio.
6. Por que dar nome às rotas? O que a função `route()` faz? Dar nome às rotas desacopla os links das views das URLs literais: se o caminho da URL mudar no routes/web.php, basta preservar o mesmo nome para não quebrar links no sistema. A função route('nome.da.rota', $parametros) recebe o nome registrado da rota (e eventuais parâmetros) e gera automaticamente a URL correspondente.
7. Por que tirar a lógica da rota e colocar num controller? Como a rota indica qual método chamar? Mover a lógica para controllers deixa o routes/web.php limpo, legível e focado apenas no mapeamento de endereços, além de organizar o código por responsabilidade e permitir o uso otimizado do cache de rotas. A rota indica o método passando um array [ClasseController::class, 'metodo'] (ou apenas 'metodo' dentro de um grupo Route::controller(ClasseController::class)).
8. Como um parâmetro da URL chega ao controller e, depois, à view? O roteador captura o segmento dinâmico da URL (como {indice} em /produtos/0), injeta o valor como argumento no método do controller (show(int $id)) e o controller envia o dado para o template Blade por meio do array passado no segundo argumento de view('produtos.show', ['id' => $id]), tornando-o acessível como $id na view.
9. O que fazem o `@extends`, o `@section`, o `@yield` e o `@include`? @extends define qual layout base a view filha herda; @yield marca no layout base o local onde um bloco dinâmico será exibido; @section ... @endsection define na view filha o conteúdo HTML que preencherá o @yield correspondente; e @include insere um fragmento/parcial Blade reutilizável (como menus ou rodapés) dentro de outra view.
10. O que um grupo de rotas economiza? O que fazem o `Route::controller`, o `prefix` e o `name` num grupo? Um grupo de rotas evita repetir configurações comuns em várias rotas seguidas. Nele, Route::controller(Classe::class) define o controller padrão para todas as rotas do bloco, ->prefix('admin') adiciona um segmento inicial comum a todas as URIs (ex.: /admin/...), e ->name('admin.') concatena um prefixo comum a todos os nomes das rotas internas (ex.: admin.painel).
11. O que o `Route::resource` cria? E o comando `make:controller --resource`? Para que servem o `->only` e o `->except`? Route::resource cria automaticamente as 7 rotas padrão de um CRUD (index, create, store, show, edit, update e destroy) com URIs, verbos HTTP e nomes padronizados. O comando php artisan make:controller NomeController --resource gera a classe do controller já com esses 7 métodos prontos. ->only([...]) registra apenas as ações listadas (mais curto quando se usa a minoria), enquanto ->except([...]) registra todas exceto as listadas (mais curto quando se usa a maioria).
12. Para que servem o `route:cache` e o `route:clear`? Por que não usar o cache durante o desenvolvimento? php artisan route:cache compila todas as rotas em um único arquivo otimizado (bootstrap/cache/routes-v7.php) para acelerar o carregamento em produção, enquanto php artisan route:clear apaga esse cache para que o Laravel volte a ler o routes/web.php diretamente. Não se deve usar o cache durante o desenvolvimento porque qualquer rota nova ou alterada no routes/web.php será ignorada até que o cache seja limpo manualmente, provocando falsos erros 404.