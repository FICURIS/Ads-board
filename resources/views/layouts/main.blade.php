<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('header-title')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=115065722', 'ym');

        ym(115065722, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/115065722" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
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