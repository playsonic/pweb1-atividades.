# Respostas: Laravel na prática (rotas, views e controllers)

Nome: Dan Mendes
Tema: 02 Biblioteca do Campus

## R01: Classes do domínio

### Saída do curl
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Sun, 29 Nov 2026 22:18:47 GMT
Set-Cookie: 
XSRF-TOKEN=eyJpdiI6IlAvRU9ZYktIb3pHbVRDb3VMclAwc1E9PSIsInZhbHVlIjoiN0prbDkwbkZMdjQ0UE9rcEF0VHJkaUQ3U2xsME93ekY0ZWhuZ2hjKy9STzlRendoUFUzSXQvTHloMVcyMm83dEhpRlRBSnpSVWg4SVF4TnFDUHp1emg0dXoxVEVhT3hoYlpUc2VOUVdDaGFweHlnRFJxa1VZTVF1L0ZqbDFnRmQiLCJtYWMiOiJlYjRiZWE4NDAxMmUyZmE3ZjFjMjUyMjA5NjA2ZWY5NWJmMGE3YWZjYmE4YzAyMDYzMzhkYzk2ODE4MjMwNDBiIiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 00:18:47 GMT; Max-Age=7200; path=/
; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Ikd2ZW03Y2Q4cUpVM3hBOE1FZS9DaVE9PSIsInZhbHVlIjoiOWJDcHRFRlFVL3gxeXdqWERFcHo0MnB6NDRNT0NlQnVHclRreDlIU0xCYlVJbjRBdTBzNUJVSVhDTU5kQjBDSTMycFdYZ0pGN2ExTldHc2FsVmhudU4xL3R6NlpsMnFPZldYT3hiQ2oyNEt2d2VvYkMra0YwTFM5aWNJdU5OaG0iLCJtYWMiOiIxOWNlNmUwOWQxM2MzYTUzY2M2ZjRmOWU3MTg4ZTc1ZmJiZWNkYTJhOTcyNzU0Zjc5MzYxNzZlNWRkZjVjMDU3IiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 00:18:47 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Sistema de Gestão da Biblioteca do Campus
```

### Saída do route:list
```
  GET|HEAD  / .......................................................................................................................................................................................................... routes/web.php:11
  GET|HEAD  alugar ..................................................................................................................................................................................................... routes/web.php:33
  GET|HEAD  cadastro ................................................................................................................................................................................................... routes/web.php:29
  GET|HEAD  contato .................................................................................................................................................................................................... routes/web.php:37
  GET|HEAD  livros ..................................................................................................................................................................................................... routes/web.php:25
  GET|HEAD  sobre ...................................................................................................................................................................................................... routes/web.php:16
  GET|HEAD  status ..................................................................................................................................................................................................... routes/web.php:20
  GET|HEAD  storage/{path} .......................................................................................................... storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT       storage/{path} ................................................................................................... storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
  GET|HEAD  up ....................................................................................................................................................................................... Illuminate\Foundation › HealthCheck
```

1. Em ambas as rotas (`/sobre` e `/contato`), o cabeçalho retornado é `Content-Type: text/html; charset=UTF-8`. Eles são iguais porque, no Laravel, tanto uma `string` pura retornada diretamente pela rota (`/sobre`) quanto uma *view* Blade compilada (`/contato`, que o motor Blade transforma em uma `string` HTML antes de enviar) são automaticamente convertidas pelo framework em um objeto `Illuminate\Http\Response`. Por padrão, a classe de resposta do Laravel (baseada no componente `HttpFoundation` do Symfony) define o cabeçalho `text/html; charset=UTF-8` sempre que nenhum outro formato (como JSON ou texto puro via `header('Content-Type', 'text/plain')`) é explicitamente configurado.
2. Na saída do comando `php artisan route:list`, a primeira coluna representa o **Método HTTP** (`GET|HEAD`), indicando os verbos aceitos pela rota, já que toda declaração `Route::get()` registra automaticamente tanto o `GET` (para buscar e exibir o conteúdo) quanto o `HEAD` (usado por clientes HTTP para obter apenas os cabeçalhos da resposta sem baixar o corpo). A segunda coluna corresponde à **URI ou Caminho** (`/`, `sobre`, `contato`, etc.), que é o endereço relativo na URL que o usuário ou navegador acessa para acionar a rota. A terceira coluna refere-se ao **Nome da Rota**, onde é exibido o apelido interno definido via `->name('...')` para geração dinâmica de links com `route('nome')`, permanecendo vazio enquanto nenhuma rota for nomeada. Por fim, a quarta coluna indica a **Ação**, mostrando qual código será executado quando a URI for acessada, aparecendo como `Closure` quando a lógica está dentro de uma função anônima no `web.php`, ou no formato `Controller@metodo` quando delegada a um controlador.

---

## R02: Parâmetros na rota

### Saída do curl

```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Sun, 29 Nov 2026 22:18:47 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IlAvRU9ZYktIb3pHbVRDb3VMclAwc1E9PSIsInZhbHVlIjoiN0prbDkwbkZMdjQ0UE9rcEF0VHJkaUQ3U2xsME93ekY0ZWhuZ2hjKy9STzlRendoUFUzSXQvTHloMVcyMm83dEhpRlRBSnpSVWg4SVF4TnFDUHp1emg0dXoxVEVhT3hoYlpUc2VOUVdDaGFweHlnRFJxa1VZTVF1L0ZqbDFnRmQiLCJtYWMiOiJlYjRiZWE4NDAxMmUyZmE3ZjFjMjUyMjA5NjA2ZWY5NWJmMGE3YWZjYmE4YzAyMDYzMzhkYzk2ODE4MjMwNDBiIiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 00:18:47 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Ikd2ZW03Y2Q4cUpVM3hBOE1FZS9DaVE9PSIsInZhbHVlIjoiOWJDcHRFRlFVL3gxeXdqWERFcHo0MnB6NDRNT0NlQnVHclRreDlIU0xCYlVJbjRBdTBzNUJVSVhDTU5kQjBDSTMycFdYZ0pGN2ExTldHc2FsVmhudU4xL3R6NlpsMnFPZldYT3hiQ2oyNEt2d2VvYkMra0YwTFM5aWNJdU5OaG0iLCJtYWMiOiIxOWNlNmUwOWQxM2MzYTUzY2M2ZjRmOWU3MTg4ZTc1ZmJiZWNkYTJhOTcyNzU0Zjc5MzYxNzZlNWRkZjVjMDU3IiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 00:18:47 GMT; Max-Age=7200; path=/; httponly; samesite=lax
```

```
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
date: Sun, 29 Nov 2026 22:32:25 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Not Found</title>

        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}*,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}a{color:inherit;text-decoration:inherit}code{font-family:Menlo,Monaco,Consolas,Liberation Mono,Courier New,monospace}svg,video{display:block;vertical-align:middle}video{max-width:100%;height:auto}.bg-white{--bg-opacity:1;background-color:#fff;background-color:rgba(255,255,255,var(--bg-opacity))}.bg-gray-100{--bg-opacity:1;background-color:#f7fafc;background-color:rgba(247,250,252,var(--bg-opacity))}.border-gray-200{--border-opacity:1;border-color:#edf2f7;border-color:rgba(237,242,247,var(--border-opacity))}.border-gray-400{--border-opacity:1;border-color:#cbd5e0;border-color:rgba(203,213,224,var(--border-opacity))}.border-t{border-top-width:1px}.border-r{border-right-width:1px}.flex{display:flex}.grid{display:grid}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.font-semibold{font-weight:600}.h-5{height:1.25rem}.h-8{height:2rem}.h-16{height:4rem}.text-sm{font-size:.875rem}.text-lg{font-size:1.125rem}.leading-7{line-height:1.75rem}.mx-auto{margin-left:auto;margin-right:auto}.ml-1{margin-left:.25rem}.mt-2{margin-top:.5rem}.mr-2{margin-right:.5rem}.ml-2{margin-left:.5rem}.mt-4{margin-top:1rem}.ml-4{margin-left:1rem}.mt-8{margin-top:2rem}.ml-12{margin-left:3rem}.-mt-px{margin-top:-1px}.max-w-xl{max-width:36rem}.max-w-6xl{max-width:72rem}.min-h-screen{min-height:100vh}.overflow-hidden{overflow:hidden}.p-6{padding:1.5rem}.py-4{padding-top:1rem;padding-bottom:1rem}.px-4{padding-left:1rem;padding-right:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.pt-8{padding-top:2rem}.fixed{position:fixed}.relative{position:relative}.top-0{top:0}.right-0{right:0}.shadow{box-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px 0 rgba(0,0,0,.06)}.text-center{text-align:center}.text-gray-200{--text-opacity:1;color:#edf2f7;color:rgba(237,242,247,var(--text-opacity))}.text-gray-300{--text-opacity:1;color:#e2e8f0;color:rgba(226,232,240,var(--text-opacity))}.text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.text-gray-500{--text-opacity:1;color:#a0aec0;color:rgba(160,174,192,var(--text-opacity))}.text-gray-600{--text-opacity:1;color:#718096;color:rgba(113,128,150,var(--text-opacity))}.text-gray-700{--text-opacity:1;color:#4a5568;color:rgba(74,85,104,var(--text-opacity))}.text-gray-900{--text-opacity:1;color:#1a202c;color:rgba(26,32,44,var(--text-opacity))}.uppercase{text-transform:uppercase}.underline{text-decoration:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.tracking-wider{letter-spacing:.05em}.w-5{width:1.25rem}.w-8{width:2rem}.w-auto{width:auto}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}@-webkit-keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@-webkit-keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@-webkit-keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@-webkit-keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@media (min-width:640px){.sm\:rounded-lg{border-radius:.5rem}.sm\:block{display:block}.sm\:items-center{align-items:center}.sm\:justify-start{justify-content:flex-start}.sm\:justify-between{justify-content:space-between}.sm\:h-20{height:5rem}.sm\:ml-0{margin-left:0}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}.sm\:pt-0{padding-top:0}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width:768px){.md\:border-t-0{border-top-width:0}.md\:border-l{border-left-width:1px}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){.lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (prefers-color-scheme:dark){.dark\:bg-gray-800{--bg-opacity:1;background-color:#2d3748;background-color:rgba(45,55,72,var(--bg-opacity))}.dark\:bg-gray-900{--bg-opacity:1;background-color:#1a202c;background-color:rgba(26,32,44,var(--bg-opacity))}.dark\:border-gray-700{--border-opacity:1;border-color:#4a5568;border-color:rgba(74,85,104,var(--border-opacity))}.dark\:text-white{--text-opacity:1;color:#fff;color:rgba(255,255,255,var(--text-opacity))}.dark\:text-gray-300 { --text-opacity: 1; color: #e2e8f0; color: rgba(226,232,240,var(--text-opacity)) }}
        </style>

        <style>
            body {
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            }
        </style>
    </head>
    <body class="antialiased bg-white text-black">
        <div class="relative flex items-top justify-center min-h-screen bg-white text-black sm:items-center sm:pt-0" role="main">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">
                        404                    </h1>

                    <div class="ml-4 text-lg text-black">
                        Not Found                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
```

```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Sun, 29 Nov 2026 22:36:38 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IllFRGUzbUpNc3VlbE1ZbHlwSWVhSWc9PSIsInZhbHVlIjoiaC9aZG5mZlJhbStsQU4zT0ZGbjRrVzNrL3VPWGRFc2U5SHVNMGFzaWFUcXNGWnQ1bHJVeWVQMzczejVRVTJwM1Q0Qk5xT1BnOEdWL1RtRi9vU3RrdkNIWUlaRFNsZG5zVTVMMzZzbkFEWjFWc0xyRm1hTmp4dWFqYzdNVXF6RE0iLCJtYWMiOiI4MTk1YzZkMGEwNzE5ZDZkMWQ2M2M3NGQyZDlhZWJlMjBlMmQwOThjZGYxMTJiYTM5YjQ1YWFmYzE5YmQ4YTE0IiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 00:36:38 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImlNV3BhQ3Y5eWhoVzlqaUJnQkxVMHc9PSIsInZhbHVlIjoiaTVBdVZvQXJCS2xRYU1TTnRDdzcybGFOajduWmQwKzM2Y01LekxCRFZhT1FBTkJ4TnNqd0JzM3BFWG5WWXRsRTNnVFZvR0NNV3IvbDVmUEg0V2taRXR6ZXA4ZHh5TkxaSXRyOTFqaUFHMlptUDhzVHBOTWs0b3d3UlNrak5NZDgiLCJtYWMiOiI0MmFjMjQzNzYwYmMwZDE3ZDMxNDAzNmE1MjdkODRiZWFmZjVmYWJmOGUzM2ZkOTNiOTYwN2ZhZDYzN2IxY2IzIiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 00:36:38 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Olá, Ana! Bem-vindo à Biblioteca do Campus.
```

1. A URL `/produtos/abc` (ou `/livros/abc`) devolve erro `404 Not Found` porque a rota possui uma restrição de expressão regular que exige que o parâmetro `{id}` seja composto exclusivamente por dígitos numéricos (`0-9`). Esse comportamento é causado pelo método encadeado `->whereNumber('id')` no final da definição da rota (que aplica internamente a regra regex `[0-9]+`). Como `"abc"` contém letras e não corresponde ao padrão esperado, o roteador do Laravel ignora essa rota e, por não encontrar nenhuma outra rota cadastrada que aceite esse caminho, retorna `404 Not Found`.
2. O ponto de interrogação ao final do nome do parâmetro (`{nome?}`) transforma o parâmetro de obrigatório para opcional, permitindo que tanto `/saudacao` quanto `/saudacao/Ana` sejam aceitos pela mesma rota, sem o `?`, acessar `/saudacao` sem um segundo segmento na URL geraria um erro `404 Not Found`. Porém, se você remover o valor padrão `= 'visitante'` da assinatura da função (`function (string $nome)`) e acessar `/saudacao` vazio, o Laravel chamará a função anônima sem passar nenhum argumento, fazendo o PHP disparar a exceção fatal `ArgumentCountError` (*"Too few arguments to function, 0 passed and exactly 1 expected"*) e retornar um erro `500 Internal Server Error`.

---

## R03: Rotas nomeadas, redirecionamento e 404 próprio

### Saída do curl

```
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sun, 29 Nov 2026 22:48:08 GMT
Location: /
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6InhZa011NGpmR0d1YVNKUFg5NFVVMEE9PSIsInZhbHVlIjoiTnc4M3B6eVptRU9nWGMzclROb0F5Yk9aQlNZT0dxZUJaaWNraGIrbmJMdjZWdll4Y2lGUVJUOEZOdFZtNU0yNHhDY3pzd3BzTjd5TDQ0SExzeGRNVkNzdGhZaW1OYmI4bm8zdDNFdFh3dzR4UG42ejU2dzJZMTJyV1F0aEp2OTEiLCJtYWMiOiI0MGJlOWIwMGQ3ZWUxNWJiMjBhMWZiMGNhMTFiMGZmYWZkMDk4OGQwNjAxZTQ1MTVjNzgwNmNjNWE4MDY1NmY2IiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 00:48:08 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlpoUE16M1crb1FWbHZFeURvbnR2SEE9PSIsInZhbHVlIjoiV2pCQnVhcUF2bnVHK08wdVlOTHhGWkdBcnRGOXBvVkcwa3AzbC9VTlFXdk5aa2tha3cvMVJndURuY0ttZXBscHpzcE9wU3g1MVlRSHhQWnFGQk4zVVZUWG1yaXFJaW1Kd3ZhZXVLajdJYXk5WE9lSWJRbWNDSi9JWVA5ZVdJRUwiLCJtYWMiOiIzZmQwMTlkNmM1N2Q4NjdlZGZmOTdhMDkyY2NlMGM4ZGM3NTQzODA2NmQwMDRmZDFjNjRhNmM0MTg2NTQ4OTM3IiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 00:48:08 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/'" />

        <title>Redirecting to /</title>
    </head>
    <body>
        Redirecting to <a href="/">/</a>.
    </body>
</html>
```

### Registro do que aconteceu no Passo 5 (/sobre → /quem-somos): 
Ao alterar a URI da rota de /sobre para /quem-somos mantendo ->name('sobre') e recarregar a página /contato, o helper {{ route('sobre') }} no Blade resolveu automaticamente o novo endereço e gerou o link <a href="[http://127.0.0.1:8000/quem-somos](http://127.0.0.1:8000/quem-somos)">Sobre o sistema</a> sem exigir nenhuma alteração no arquivo contato.blade.php. Ao clicar no link, o navegador abriu diretamente [http://127.0.0.1:8000/quem-somos](http://127.0.0.1:8000/quem-somos) exibindo o texto "Sistema de Gestão da Biblioteca do Campus", demonstrando que o uso de rotas nomeadas desacopla os links das views em relação às URLs definidas em routes/web.php (enquanto tentar acessar a antiga URL /sobre diretamente passou a cair na rota fallback com status 404 Not Found).

1. Na saída de /inicio, o status retornado é 302 Found (redirecionamento temporário) e o cabeçalho que indica o destino para onde o navegador deve ir é o Location (Location: [http://127.0.0.1:8000](http://127.0.0.1:8000)). Vimos esse mesmo mecanismo na Aula 01 ao estudar o funcionamento do protocolo HTTP (ciclo requisição/resposta e códigos de status da família 3xx, como no padrão Post/Redirect/Get com header('Location: ...') em PHP puro, em que o servidor responde com status de redirecionamento e o cabeçalho Location faz o cliente disparar automaticamente uma nova requisição GET para a nova URL).
2. O link continuou funcionando porque na view contato.blade.php ele não foi escrito com o caminho fixo (hardcoded) /sobre, mas sim utilizando o helper {{ route('sobre') }}, que referencia a rota pelo seu nome interno (->name('sobre')). Como o nome da rota permaneceu 'sobre' mesmo após a alteração da URI de /sobre para /quem-somos em routes/web.php, o Laravel resolveu dinamicamente o novo endereço correspondente a esse identificador e atualizou o atributo href da tag <a> automaticamente.

---

## R04: Verbos HTTP e os erros 405 e 419

### Saída do Erro

```
Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException
vendor/laravel/framework/src/Illuminate/Routing/AbstractRouteCollection.php:130

The GET method is not supported for route mensagem. Supported methods: POST
```
### Saída do Curl -i -X POST

```
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
date: Sun, 29 Nov 2026 23:32:59 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: laravel-session=eyJpdiI6ImYzZTZybVZjUVVhZVFacW95WUVib1E9PSIsInZhbHVlIjoicWJYVysySmdZMFNRa0R5VHpPRTczTkdWVkFXb0E0TDY1NGljL1BGWjhLVmNhUXkyUG12cUF5MU84UVFjb0loaW01UmxQZzV1LzcrUEV3VnZuMjZXMkxZYjk3MUpEWHVPdk0yU04wakh0OWZTS3ZtOFlHdE1mdGU3VDQySUZCaTciLCJtYWMiOiJiNmNiOTYwNTE4ZGNkZGU5NWZmYjA4MTIwMTFkMjA4NjM5OTQ3MmUwNjEwYWNkNzg3ZmMxN2JlYTI4YTY3ZjJhIiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 01:32:59 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Page Expired</title>

        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}*,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}a{color:inherit;text-decoration:inherit}code{font-family:Menlo,Monaco,Consolas,Liberation Mono,Courier New,monospace}svg,video{display:block;vertical-align:middle}video{max-width:100%;height:auto}.bg-white{--bg-opacity:1;background-color:#fff;background-color:rgba(255,255,255,var(--bg-opacity))}.bg-gray-100{--bg-opacity:1;background-color:#f7fafc;background-color:rgba(247,250,252,var(--bg-opacity))}.border-gray-200{--border-opacity:1;border-color:#edf2f7;border-color:rgba(237,242,247,var(--border-opacity))}.border-gray-400{--border-opacity:1;border-color:#cbd5e0;border-color:rgba(203,213,224,var(--border-opacity))}.border-t{border-top-width:1px}.border-r{border-right-width:1px}.flex{display:flex}.grid{display:grid}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.font-semibold{font-weight:600}.h-5{height:1.25rem}.h-8{height:2rem}.h-16{height:4rem}.text-sm{font-size:.875rem}.text-lg{font-size:1.125rem}.leading-7{line-height:1.75rem}.mx-auto{margin-left:auto;margin-right:auto}.ml-1{margin-left:.25rem}.mt-2{margin-top:.5rem}.mr-2{margin-right:.5rem}.ml-2{margin-left:.5rem}.mt-4{margin-top:1rem}.ml-4{margin-left:1rem}.mt-8{margin-top:2rem}.ml-12{margin-left:3rem}.-mt-px{margin-top:-1px}.max-w-xl{max-width:36rem}.max-w-6xl{max-width:72rem}.min-h-screen{min-height:100vh}.overflow-hidden{overflow:hidden}.p-6{padding:1.5rem}.py-4{padding-top:1rem;padding-bottom:1rem}.px-4{padding-left:1rem;padding-right:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.pt-8{padding-top:2rem}.fixed{position:fixed}.relative{position:relative}.top-0{top:0}.right-0{right:0}.shadow{box-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px 0 rgba(0,0,0,.06)}.text-center{text-align:center}.text-gray-200{--text-opacity:1;color:#edf2f7;color:rgba(237,242,247,var(--text-opacity))}.text-gray-300{--text-opacity:1;color:#e2e8f0;color:rgba(226,232,240,var(--text-opacity))}.text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.text-gray-500{--text-opacity:1;color:#a0aec0;color:rgba(160,174,192,var(--text-opacity))}.text-gray-600{--text-opacity:1;color:#718096;color:rgba(113,128,150,var(--text-opacity))}.text-gray-700{--text-opacity:1;color:#4a5568;color:rgba(74,85,104,var(--text-opacity))}.text-gray-900{--text-opacity:1;color:#1a202c;color:rgba(26,32,44,var(--text-opacity))}.uppercase{text-transform:uppercase}.underline{text-decoration:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.tracking-wider{letter-spacing:.05em}.w-5{width:1.25rem}.w-8{width:2rem}.w-auto{width:auto}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}@-webkit-keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@-webkit-keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@-webkit-keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@-webkit-keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@media (min-width:640px){.sm\:rounded-lg{border-radius:.5rem}.sm\:block{display:block}.sm\:items-center{align-items:center}.sm\:justify-start{justify-content:flex-start}.sm\:justify-between{justify-content:space-between}.sm\:h-20{height:5rem}.sm\:ml-0{margin-left:0}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}.sm\:pt-0{padding-top:0}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width:768px){.md\:border-t-0{border-top-width:0}.md\:border-l{border-left-width:1px}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){.lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (prefers-color-scheme:dark){.dark\:bg-gray-800{--bg-opacity:1;background-color:#2d3748;background-color:rgba(45,55,72,var(--bg-opacity))}.dark\:bg-gray-900{--bg-opacity:1;background-color:#1a202c;background-color:rgba(26,32,44,var(--bg-opacity))}.dark\:border-gray-700{--border-opacity:1;border-color:#4a5568;border-color:rgba(74,85,104,var(--border-opacity))}.dark\:text-white{--text-opacity:1;color:#fff;color:rgba(255,255,255,var(--text-opacity))}.dark\:text-gray-300 { --text-opacity: 1; color: #e2e8f0; color: rgba(226,232,240,var(--text-opacity)) }}
        </style>

        <style>
            body {
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            }
        </style>
    </head>
    <body class="antialiased bg-white text-black">
        <div class="relative flex items-top justify-center min-h-screen bg-white text-black sm:items-center sm:pt-0" role="main">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">
                        419                    </h1>

                    <div class="ml-4 text-lg text-black">
                        Page Expired                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
```

### Tabela de resultados

| Situação | Status | O que significa |
| :--- | :--- | :--- |
| `GET` em `/sobre` | `404 Not Found` *(e `200 OK` em `/quem-somos`)* | Como a URL `/sobre` foi renomeada para `/quem-somos` na Atividade 03, o endereço antigo cai na rota `fallback` personalizada, enquanto `/quem-somos` responde normalmente. |
| `GET` em `/inicio` | `302 Found` | Redirecionamento temporário configurado via `Route::redirect`, enviando o cabeçalho `Location` para levar o cliente até `/`. |
| `GET` em `/livros/abc` | `404 Not Found` | A restrição `->whereNumber('id')` exige apenas números no parâmetro; como `"abc"` é texto, a rota é ignorada e cai no 404. |
| `GET` em `/mensagem` | `405 Method Not Allowed` *(ou `404` com `fallback` ativo)* | A rota `/mensagem` aceita apenas o verbo `POST`, rejeitando requisições `GET` feitas pela barra de endereços do navegador (`MethodNotAllowedHttpException`). |
| `POST` em `/mensagem` pelo `curl` | `419 Page Expired` | O verbo `POST` foi reconhecido pela rota, mas a proteção CSRF do Laravel bloqueou a requisição por não conter um token de sessão (`_token`) válido. |

1. Essa é a proteção contra CSRF , um mecanismo de segurança nativo do Laravel que bloqueia requisições POST, PUT, PATCH e DELETE que não comprovem ter partido da própria aplicação, evitando que sites externos maliciosos enviem comandos em nome de um usuário. Eu não entendi qual é essa "Qual cookie da atividade 02 da
aula anterior tem relação com ela?" mas se for a relação com o cookie seria essa proteção é o XSRF-TOKEN (em conjunto com o cookie laravel_session, que identifica a sessão do usuário no servidor onde o token original fica armazenado para comparação).
2. Um formulário criado dentro de uma view Blade da própria aplicação passa por essa verificação ao incluir a diretiva @csrf dentro da tag <form>. Durante a renderização da página, o motor Blade substitui @csrf por um campo oculto <input type="hidden" name="_token" value="..."> contendo o token exclusivo da sessão atual do usuário; ao enviar o formulário, o Laravel compara esse valor enviado em _token com o token guardado na sessão (laravel_session) e, confirmando que são iguais, autoriza o processamento da requisição.

---

## R05: Um layout para todas as páginas

![Tela de Bem-vindo](Docs/bem-vindo)
![Tela de Contato](Docs/contato.png)
![Tela Sobre](Docs/sobre.png)

1. Não. No código-fonte exibido pelo navegador (Ctrl+U), não aparece nenhuma diretiva @extends, @yield, @section ou @include, apenas HTML puro. Isso acontece porque essas diretivas são instruções exclusivas do lado do servidor e não fazem parte da linguagem HTML; antes de enviar a resposta HTTP, o servidor resolve todas as diretivas, mescla o layout com o conteúdo da página e entrega apenas o documento HTML final ao cliente.
2. O próprio motor de templates Blade do Laravel, executado pelo interpretador PHP no servidor. Internamente, o Blade compila os arquivos .blade.php em código PHP puro (armazenado em cache dentro de storage/framework/views/), que é então executado pelo PHP para gerar o HTML enviado ao navegador. Porque a pasta public/ é a raiz pública (Document Root) do servidor web, é o único diretório do projeto Laravel exposto diretamente ao navegador via HTTP para servir arquivos estáticos (CSS, JavaScript, imagens e fontes) sem passar pelo roteador PHP. Já a pasta resources/views/ fica protegida fora da raiz pública e armazena arquivos-fonte internos que precisam ser compilados pelo servidor; se o CSS estivesse em resources/views/, o navegador não teria acesso direto a ele pela URL.
3. Diferente de esquecer um `@endif` (que dispara `ParseError: syntax error, unexpected end of file`), omitir o `@endsection` não gera uma tela vermelha de exceção, mas quebra silenciosamente a montagem do HTML da página: como `@section('conteudo')` chama `$__env->startSection('conteudo')` e o fechamento `$__env->stopSection()` nunca é executado, o conteúdo não é registrado no array de seções do Blade, fazendo com que `<main>@yield('conteudo')</main>` seja renderizado vazio, e o buffer de saída aberto por `startSection()` fica pendente quando o `@extends('layouts.app')` (movido pelo Blade para o fim do arquivo compilado) é executado, fazendo o conteúdo da página vazar antes do `<!DOCTYPE html>`.

---

## R06: Dados na view, diretivas e segurança

![Tela de Acervo com Nenhum Dado](Docs/nenhum_acervo)
![Tela de Acervo com Dado Invadido](Docs/invadido_acervo)
![Tela Sobre](Docs/sobre.png)

Ao utilizar `{{ $livro['titulo'] }}` (protegido) e recarregar `/livros`, nenhum alerta é disparado, pois o Blade aplica automaticamente `htmlspecialchars()` por baixo dos panos, convertendo `<` e `>` em `&lt;` e `&gt;` e fazendo com que `<script>alert('invadido')</script>` apareça na célula da tabela apenas como texto comum. Em contrapartida, ao trocar `{{ }}` por `{!! $livro['titulo'] !!}` (sem escape) na coluna do título e recarregar a página, o Blade imprime o HTML bruto sem filtrar caracteres especiais, fazendo com que o navegador interprete a tag `<script>` como código executável e abra uma janela pop-up de alerta exibindo `invadido` — o que demonstra na prática uma vulnerabilidade de XSS armazenado.

1. A diretiva {{ }} escapa automaticamente caracteres especiais de HTML antes de enviá-los ao navegador, convertendo símbolos como < e > em entidades de texto seguro (&lt; e &gt;) para que tags maliciosas sejam exibidas apenas como texto comum, protegendo a aplicação contra ataques de XSS (Cross-Site Scripting). Já {!! !!} exibe o conteúdo bruto (sem escape), fazendo com que o navegador interprete e execute qualquer tag HTML ou JavaScript contida na variável, devendo ser usada apenas para conteúdos cuja origem seja totalmente confiável. Por baixo dos panos, o {{ }} utiliza a função htmlspecialchars() do PHP (executada internamente pelo helper e() do Laravel).
2. O @forelse combina o laço de repetição e o tratamento para coleções vazias em uma única estrutura por meio da cláusula @empty, dispensando a necessidade de envolver todo o @foreach dentro de um bloco @if (count($lista) > 0) e @else. Isso reduz os níveis de indentação do HTML, deixa o template mais limpo e legível, e evita código repetitivo sempre que uma listagem precisa exibir uma mensagem alternativa quando não há registros.

---

## R07: Dados na view, diretivas e segurança

 Saída do route:list
```
  GET|HEAD  / ........................................................................................................................................................................................... inicio › PaginaController@inicio
  GET|HEAD  alugar ............................................................................................................................................................................................ alugar › routes/web.php:30
  GET|HEAD  cadastro ........................................................................................................................................................................................ cadastro › routes/web.php:26
  GET|HEAD  contato ................................................................................................................................................................................... contato › PaginaController@contato
  ANY       inicio ............................................................................................................................................................................... Illuminate\Routing › RedirectController
  GET|HEAD  livros ...................................................................................................................................................................................... livros.index › routes/web.php:14
  GET|HEAD  livros/{id} ................................................................................................................................................................................................ routes/web.php:34
  GET|HEAD  membros/{matricula} ........................................................................................................................................................................................ routes/web.php:38
  POST      mensagem ................................................................................................................................................................................................... routes/web.php:49
  GET|HEAD  quem-somos .................................................................................................................................................................................... sobre › PaginaController@sobre
  GET|HEAD  saudacao/{nome?} ........................................................................................................................................................................................... routes/web.php:42
  GET|HEAD  status ..................................................................................................................................................................................................... routes/web.php:10
  GET|HEAD  storage/{path} .......................................................................................................... storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT       storage/{path} ................................................................................................... storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
  GET|HEAD  up ....................................................................................................................................................................................... Illuminate\Foundation › HealthCheck
  GET|HEAD  {fallbackPlaceholder} ...................................................................................................................................................................................... routes/web.php:53
```

1. Na coluna da direita do comando php artisan route:list, o identificador genérico Closure (função anônima) foi substituído pelo nome da classe do controller e do método responsável por atender cada requisição: PaginaController@inicio, PaginaController@sobre e PaginaController@contato (acompanhados dos seus respectivos nomes de rota). Isso deixa explícito qual classe da camada Controller assumiu a responsabilidade de cada URL.
2. O namespace é App\Http\Controllers. Ele corresponde exatamente ao caminho físico app/Http/Controllers/PaginaController.php por causa do padrão de carregamento automático PSR-4, configurado no arquivo composer.json do Laravel ("App\\": "app/"). Pelo PSR-4, o autoloader do Composer traduz cada segmento do namespace em uma subpasta a partir do diretório base (App\ → app/), permitindo que o PHP encontre e carregue a classe automaticamente sem precisar de require ou include manuais.
3. Ao acessar a página no navegador com o nome do método errado na rota, o roteador localiza e instancia o `PaginaController` normalmente, mas ao tentar invocar o método inexistente `sobr()`, o método mágico `__call()` da classe base `Illuminate\Routing\Controller` dispara uma exceção `BadMethodCallException`, retornando uma página de erro com status `500 Internal Server Error` e a mensagem `Method App\Http\Controllers\PaginaController::sobr does not exist.`; para corrigir o problema no arquivo `routes/web.php`, basta ajustar o segundo item do array da rota para o nome exato do método definido no controller (`'sobre'`), deixando a definição como `Route::get('/quem-somos', [PaginaController::class, 'sobre'])->name('sobre');`.

---

## R08: Um controller para o seu tema

1. 
2. 

---

## R09: Formulário com validação

1. 
2. 

---

## R10: Um CRUD com resource controller

1. 
2. 