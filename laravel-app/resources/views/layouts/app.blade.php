<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Сайт') - Пример</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mini.css@3.0.1/dist/mini-default.min.css">
    <style>
        .site-header, .site-footer { padding: 1rem; background:#f5f5f5 }
        .nav { display:flex; gap:1rem }
        .container { max-width:900px; margin:1.5rem auto }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1>Мой сайт</h1>
            <nav class="nav">
                <a href="{{ route('home') }}">Главная</a>
                <a href="{{ route('about') }}">О нас</a>
                <a href="{{ route('contacts') }}">Контакты</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <small>Андреев Анатолий Русланович 241-321</small>
        </div>
    </footer>

</body>
</html>
