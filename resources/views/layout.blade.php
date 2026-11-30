<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Афіша кінотеатру')</title>
    <style>
        body { max-width: 54rem; margin: 2rem auto; padding: 0 1rem; font: 1rem/1.5 system-ui, sans-serif; color: #191d29; }
        nav { display: flex; align-items: baseline; gap: 1rem; border-bottom: 1px solid #d7dae1; padding-bottom: .8rem; }
        input, select, button { font: inherit; }
        input, select { padding: .2rem .4rem; }
        button { padding: .2rem .7rem; cursor: pointer; }
        article { padding: .5rem 0; border-top: 1px solid #d7dae1; }
        .error { color: #922529; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('movies.index') }}">Афіша</a>
        @auth
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit">Вийти</button>
            </form>
        @else
            <a href="{{ route('login') }}">Увійти</a>
        @endauth
    </nav>
    <main>
        @if ($errors->any())
            <ul class="error" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</body>
</html>
