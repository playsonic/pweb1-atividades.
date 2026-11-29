# Respostas: Laravel na prática (rotas, views e controllers)

Nome: Dan Mendes
Tema: 02 Biblioteca do Campus

## R02: Classes do domínio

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
2. Na saída do comando `php artisan route:list`, a primeira coluna representa o **Método HTTP** (`GET|HEAD`), indicando os verbos aceitos pela rota, já que toda declaração `Route::get()` registra automaticamente tanto o `GET` (para buscar e exibir o conteúdo) quanto o `HEAD` (usado por clientes HTTP para obter apenas os cabeçalhos da resposta sem baixar o corpo). A segunda coluna corresponde à **URI ou Caminho** (`/`, `sobre`, `contato`, etc.), que é o endereço relativo na URL que o usuário ou navegador acessa para acionar a rota. A terceira coluna refere-se ao **Nome da Rota** (`Name`), onde é exibido o apelido interno definido via `->name('...')` para geração dinâmica de links com `route('nome')`, permanecendo vazio enquanto nenhuma rota for nomeada. Por fim, a quarta coluna indica a **Ação** (`Action`), mostrando qual código será executado quando a URI for acessada, aparecendo como `Closure` quando a lógica está dentro de uma função anônima no `web.php`, ou no formato `Controller@metodo` quando delegada a um controlador.

