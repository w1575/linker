<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Linker</title>
    @fonts
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
    <header class="border-b border-line bg-white">
        <nav class="shell flex min-h-17 items-center justify-between gap-4 py-3" aria-label="Основная навигация">
            <a class="flex items-center gap-2.5 text-xl font-bold tracking-tight" href="{{ route('home') }}">
                <span class="grid size-8 place-items-center rounded-lg bg-accent text-ink" aria-hidden="true">↗</span>
                Linker
            </a>
            <div class="flex items-center gap-2 sm:gap-4">
                @auth('web')
                    <a class="nav-link" href="{{ route('dashboard') }}">Мои ссылки</a>
                    @php
                    /* @var \App\Models\User $user */
                    $user = auth('web')->user();
                    @endphp
                    @if($user->isAdmin())
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Панель администратора</a>
                    @endif
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="button button-outline" type="submit">Выйти</button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Войти</a>
                    <a class="button button-outline" href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="shell py-10 sm:py-16">
        @if (session('status'))
            <p class="mb-6 rounded-xl border border-lime-200 bg-lime-50 px-4 py-3 text-sm text-lime-950" role="status">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
