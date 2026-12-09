<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('header-title')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="/" class="logo">
                <img src="{{ asset('images/logo.png') }} " alt="Доска объявлений" class="site-logo">
                <span class="site-name">Доска объявлений</span>
            </a>
            <nav class="main-nav">
                @auth
                <a href="{{ route('ads.index') }}">Главная</a> 
                <a href="{{ route('my-ads.index') }}">Мои объявления</a>
                <a href="{{ route('ads.create') }}">Создать объявление</a>
                <a href="{{ route('favorites.index') }}">Избранное</a>
                @if(Auth::user()->role_id ==2)
                <a href="{{ route('admin.moderation.index') }}">Панель администратора</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="link-btn">Выйти</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}">Регистрация</a>
                <a href="{{ route('login') }}">Войти</a>
            @endguest
            </nav>
        </div>

    </header>
    <main class="container">
    @yield('content')
    </main>
</body>
</html>