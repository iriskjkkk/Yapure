<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('IMAGE/sereia.ico') }}">

    {{-- O @yield define uma seção que pode ser preenchida pelas páginas filhas --}}
    <title>@yield('title', 'Yapure')</title> {{-- 'Yapure' é o título padrão --}}
</head>
<body>
    {{-- Coloque aqui seu header, que será igual em todas as páginas --}}
   

    <main>
        {{-- Esta é a seção mais importante: o conteúdo da página será injetado aqui. --}}


        @yield('content')
    </main>

    {{-- Se você tiver um footer, ele pode vir aqui --}}
    {{-- <footer>
        <p>&copy; 2025 Yapure. Todos os direitos reservados.</p>
    </footer> --}}
</body>
</html>