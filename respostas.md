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

**Commit sugerido:** `feat(revisao-t04): cria contato com match e eco com any`

---

## Tarefa 05: parâmetros para o controller
*Revisa: sábado R03 (`/simular`) e R06 (`show`)*

> **O que é novo nesta tarefa:**  
> No sábado, o `show` recebia **um** parâmetro e o `/simular` era uma closure com um item fixo. Agora a simulação vai para o controller, com **dois** parâmetros (o item e a quantidade), um deles **opcional**, uma **expressão regular** e o `Request` junto, para ler a *query string*.

### O que fazer
1. Apague a rota `/simular/{quantidade}` do sábado.
2. No seu controller, crie o método `simular`: pega o item pela posição (ou `abort(404)`), calcula o método polimórfico com a quantidade e mostra o resultado numa view. Com `?formato=json` no endereço, devolve JSON.
3. Na página de detalhe, crie links para simular com três quantidades, usando `route()` com os dois parâmetros.

### Exemplo com o tema 01 (Feira Digital do Sertão)
```php
Route::get('/produtos/{indice}/simular/{quantidade?}',
        [ProdutoController::class, 'simular'])
    ->whereNumber('indice')
    ->where('quantidade', '[0-9]+(\.[0-9]+)?')
    ->name('produtos.simular');

// No ProdutoController (use Illuminate\Http\Request; no topo)
public function simular(Request $request, int $indice, float $quantidade = 1)
{
    $produto = $this->itens()[$indice] ?? abort(404);
    $total = $produto->calcularPreco($quantidade);

    if ($request->query('formato') === 'json') {
        return response()->json([
            'produto' => $produto->getNome(),
            'quantidade' => $quantidade,
            'total' => $total,
        ]);
    }
    return view('produtos.simular', compact('produto', 'quantidade', 'total'));
}
```
Na view `produtos.show`: `route('produtos.simular', ['indice' => $indice, 'quantidade' => 2])`.

### Registre no `respostas.md`
* **a)** O resultado de `/produtos/0/simular`, `/produtos/0/simular/2.5`, `/produtos/0/simular/2.5?formato=json` e `/produtos/99/simular/2`.
* **b)** Explique como cada pedaço da URL chegou a cada parâmetro do método. O `Request` é o primeiro parâmetro e não está na URL: de onde ele vem?
* **c)** Tire o `= 1` do método e acesse `/produtos/0/simular`. Copie o erro, explique e devolva o valor padrão.

**Commit sugerido:** `feat(revisao-t05): move a simulacao para o controller com dois parametros`

---

## Tarefa 06: agrupando as rotas
*Revisa: rotas com nome e controllers*

> **O que é novo nesta tarefa:**  
> Até agora, toda rota repetia o controller, o começo do endereço e o começo do nome. O grupo escreve isso uma vez. E o resultado precisa ser **idêntico**: você vai provar com o `route:list`.

### O que fazer
1. Antes de mexer: `php artisan route:list --except-vendor > rotas-t05.txt`.
2. Crie o `PaginaController` com `inicio()` e `contato(Request $request)`, levando para ele as closures de `/` e de `/contato`. Registre as duas num grupo `Route::controller(PaginaController::class)`.
3. Reescreva as rotas do seu controller (lista, JSON, cadastro, detalhe, simular) num grupo só, com `controller`, `prefix` e `name`. Mantenha o `whereNumber` e os nomes.
4. Depois: `php artisan route:list --except-vendor > rotas-t06.txt` e compare:
   ```bash
   git diff --no-index rotas-t05.txt rotas-t06.txt
   ```

### Exemplo com o tema 01 (Feira Digital do Sertão)
```php
Route::controller(ProdutoController::class)
    ->prefix('produtos')->name('produtos.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/json', 'json')->name('json');
        Route::get('/novo', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{indice}', 'show')->whereNumber('indice')->name('show');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });
```

### Registre no `respostas.md`
* **a)** A saída do `git diff --no-index`. Quais linhas mudaram e por quê? (Se o grupo dos produtos estiver certo, as rotas dele não mudam.)
* **b)** O que deixou de se repetir no `web.php`? Quantas linhas ele tinha antes e quantas tem agora?

**Commit sugerido:** `refactor(revisao-t06): organiza as rotas em grupos`

---

## Tarefa 07: uma área administrativa
*Revisa: sessão (sábado R08) e formulário com `@csrf`*

> **O que é novo nesta tarefa:**  
> Um grupo que junta **os três**: prefixo no endereço, prefixo no nome e controller. É assim que se monta uma área do sistema (mais adiante, é nesse grupo que entra o login).

### O que fazer
1. `php artisan make:controller AdminController`, com:
   * `painel()`: mostra quantos itens foram cadastrados na sessão e quantos de cada tipo;
   * `limpar()`: apaga os cadastrados da sessão e volta ao painel com mensagem.
2. As rotas num grupo com `prefix('admin')`, `name('admin.')` e `controller(AdminController::class)`: `GET /admin` (painel), `POST /admin/limpar` e uma página fixa `/admin/ajuda` com `Route::view`.
3. No painel, um botão "Limpar cadastros" num formulário POST com `@csrf`. Ponha o painel no menu.

### Exemplo com o tema 01 (Feira Digital do Sertão)
```php
Route::prefix('admin')->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

// No AdminController
public function painel()
{
    $cadastrados = session('produtos', []);
    $porTipo = array_count_values(array_column($cadastrados, 'tipo'));
    return view('admin.painel', compact('cadastrados', 'porTipo'));
}

public function limpar()
{
    session()->forget('produtos');
    return redirect()->route('admin.painel')->with('sucesso', 'Cadastros apagados.');
}
```

### Registre no `respostas.md`
* **a)** A saída de `php artisan route:list --path=admin`.
* **b)** Cadastre dois itens, abra o painel, limpe e abra a lista de novo. O que aconteceu em cada passo?
* **c)** Tire o ponto de `name('admin.')` e rode o `route:list` de novo. O que mudou? O que quebrou no menu? Devolva o ponto.

**Commit sugerido:** `feat(revisao-t07): cria area administrativa com grupo`

---

## Tarefa 08: do grupo ao resource
*Revisa: Aula 05 A10 (`Route::resource`)*

> **O que é novo nesta tarefa:**  
> Na Aula 05 você criou um resource **do zero**, com as 7 rotas. Aqui é o caminho de um sistema real: as rotas `index`, `create`, `store` e `show` já existem e funcionam, e você as troca por um resource **sem quebrar o sistema**. Isso traz três cuidados novos: o nome do parâmetro, a ordem das rotas e a restrição de número.

### O que fazer
1. No grupo dos produtos, tire as rotas `index`, `create`, `store` e `show` e deixe só `json` e `simular`.
2. **Abaixo** desse grupo, crie o resource com `->only` e `->parameters`, para o parâmetro continuar se chamando `{indice}`.
3. O cadastro mudou de `/produtos/novo` para `/produtos/create`. Crie um `permanentRedirect` do endereço antigo para o novo, **acima** do resource.
4. Acesse `/produtos/abc`. Depois, acrescente a restrição global no `boot()` do `app/Providers/AppServiceProvider.php` e acesse de novo.

### Exemplo com o tema 01 (Feira Digital do Sertão)
```php
Route::permanentRedirect('/produtos/novo', '/produtos/create');

Route::resource('produtos', ProdutoController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['produtos' => 'indice']);

// app/Providers/AppServiceProvider.php
// (use Illuminate\Support\Facades\Route; no topo)
public function boot(): void
{
    Route::pattern('indice', '[0-9]+');
}
```

### Registre no `respostas.md`
* **a)** `php artisan route:list --name=produtos`. Sem o `->parameters`, qual seria o nome do parâmetro? Teste e diga.
* **b)** O link "Cadastrar" do menu continuou funcionando, mesmo com o endereço novo. Por quê? E o `curl.exe -I` de `/produtos/novo`?
* **c)** O que apareceu em `/produtos/abc` antes e depois do `Route::pattern`? Por que o problema apareceu agora, e não no sábado?
* **d)** Antes do `Route::pattern`, por que o redirecionamento de `/produtos/novo` precisava ficar acima do resource? E depois do `Route::pattern`, ainda precisa? Teste mudando a linha de lugar.

**Commit sugerido:** `refactor(revisao-t08): troca as rotas dos produtos por resource`

---

## Tarefa 09: um segundo resource, só de leitura
*Revisa: `make:controller --resource`, `abort(404)`*

> **O que é novo nesta tarefa:**  
> O `->except` e o resource **só de leitura**: o sistema mostra, mas não deixa cadastrar, editar nem excluir. Use a entidade da coluna "Tarefa 09" da tabela abaixo.

| Nº | Tema | Tarefa 09 | Nº | Tema | Tarefa 09 |
| --- | --- | --- | --- | --- | --- |
| 01 | Feira Digital | barracas | 09 | Pousada | hóspedes |
| 02 | Biblioteca | livros | 10 | Restaurante | mesas |
| 03 | Clínica Veterinária | veterinários | 11 | Locação de Equip. | clientes |
| 04 | Apiário | colmeias | 12 | Oficina Mecânica | mecânicos |
| 05 | Eventos do IFCE | palestrantes | 13 | Farmácia | fornecedores |
| 06 | Cooperativa de Leite | produtores | 14 | Transporte Escolar | motoristas |
| 07 | Academia | instrutores | 15 | Doação de Alimentos | instituições |
| 08 | Estacionamento | vagas | | | |

### O que fazer
1. `php artisan make:controller BarracaController --resource` (com a sua entidade).
2. Rotas com `->except`, deixando só `index` e `show`. Plural irregular (`-ais`, `-éis`, `-ões`, `-ães`, `-res`) pede `->parameters`, como na Tarefa 08.
3. Um método privado com um array de pelo menos 3 itens, o `index` (lista com links) e o `show` (detalhe, ou `abort(404)`). Apague do controller os métodos que não têm rota. Ponha no menu.

### Exemplo com o tema 01 (Feira Digital do Sertão)
```php
Route::resource('barracas', BarracaController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy']);
```

### Registre no `respostas.md`
* **a)** `php artisan route:list --name=NOME-DA-ENTIDADE`.
* **b)** Aqui você usou `except`; na Tarefa 08, `only`. Reescreva cada um com o outro método. Quando cada um fica mais curto?
* **c)** Acesse `/barracas/create`: qual rota atendeu? (Veja o `route:list`.) Na Aula 05 (A10), o resource tinha as 7 rotas. Por que não deixar as 7 aqui, com os métodos vazios?

**Commit sugerido:** `feat(revisao-t09): cria resource somente leitura`

---

## Tarefa 10: cache, mapa final e perguntas
*Revisa: tudo*

### O que fazer
1. `php artisan route:cache`. Crie uma rota nova e acesse. Rode `php artisan route:clear` e acesse de novo.
2. Dê a uma rota um nome que já existe (ex.: `->name('produtos.index')` no `/catalogo`) e rode `route:cache`. Copie o erro. Rode `route:clear`, abra o site e passe o mouse no link da lista no menu. Depois, tire o nome repetido.
3. `php artisan route:list --except-vendor > rotas-depois.txt` e `git diff --no-index rotas-antes.txt rotas-depois.txt`.
4. Complete no `README.md` a tabela de rotas final e responda às **12 perguntas de revisão** no fim do `respostas.md`.

### Registre no `respostas.md`
* **a)** O que aconteceu com a rota nova antes e depois do `route:clear`? Por que não usar o cache durante o desenvolvimento?
* **b)** O erro do nome repetido. Sem o cache, o Laravel não avisou: para onde o link do menu apontava, e por quê? Por que é bom o cache recusar?
* **c)** Comparando `rotas-antes.txt` e `rotas-depois.txt`: quantas rotas havia e quantas há? Quantas closures sobraram? O que mudou nos endereços, e o que **não** mudou nos nomes?
* **d)** As 12 respostas.

**Commit sugerido:** `docs(revisao-t10): registra cache, mapa final e respostas`

---

## As 12 perguntas de revisão

1. O que é uma rota, e por que o Laravel usa rotas em vez de deixar a URL acessar os arquivos direto?
2. O que vai no `routes/web.php`? Por que o projeto novo não tem o `routes/api.php`, e como criá-lo?
3. Qual a diferença entre `{nome}` e `{nome?}` numa rota? O que mais o parâmetro opcional exige?
4. Quando usar `Route::view` e quando usar `Route::redirect`? Qual a diferença entre os códigos 302 e 301?
5. Para que servem o `Route::any` e o `Route::match`? Por que um POST feito pelo `curl` recebe 419?
6. Por que dar nome às rotas? O que a função `route()` faz?
7. Por que tirar a lógica da rota e colocar num controller? Como a rota indica qual método chamar?
8. Como um parâmetro da URL chega ao controller e, depois, à view?
9. O que fazem o `@extends`, o `@section`, o `@yield` e o `@include`?
10. O que um grupo de rotas economiza? O que fazem o `Route::controller`, o `prefix` e o `name` num grupo?
11. O que o `Route::resource` cria? E o comando `make:controller --resource`? Para que servem o `->only` e o `->except`?
12. Para que servem o `route:cache` e o `route:clear`? Por que não usar o cache durante o desenvolvimento?

---

## Entrega

1. Faça `git push` após cada tarefa. Os arquivos `rotas-antes.txt`, `rotas-t05.txt`, `rotas-t06.txt` e `rotas-depois.txt` vão para o GitHub.
2. Edite o `.entregaveis` com os nomes dos **seus** controllers e views e confira a aba **Actions**.
3. Entregue no Classroom o link do repositório `pweb1-atividades`, até o prazo.

Cada tarefa vale **1,0 ponto**:

| Critério | Pontos | O que é avaliado |
| --- | --- | --- |
| **Execução** | 0,3 | O que a tarefa pede funcionando no projeto do seu tema |
| **Saídas** | 0,3 | Saídas do terminal, do navegador e mensagens de erro nos lugares indicados |
| **Explicações** | 0,4 | Respostas com suas palavras, coerentes com as suas saídas |

O projeto precisa ser a continuação do **seu** `sabado-letivo`: o professor compara as duas pastas. Respostas que não correspondem às suas saídas não são pontuadas. Commits fora do padrão ou um único commit para tudo podem reduzir a nota.