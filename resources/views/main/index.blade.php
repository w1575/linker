@extends('layouts.main')

@section('title', 'Сокращение ссылок')

@section('content')
    <section class="grid overflow-hidden rounded-3xl border border-line bg-white lg:grid-cols-[1.1fr_0.9fr]">
        <div class="flex flex-col items-start justify-center gap-6 p-8 sm:p-14 lg:min-h-120">
            <h1 class="max-w-xl text-5xl leading-[1.02] font-bold tracking-[-0.06em] sm:text-7xl">Длинный адрес.<br>Короткая ссылка.</h1>
            <p class="max-w-sm text-base leading-relaxed text-muted sm:text-lg">Создавайте короткие ссылки, управляйте ими и смотрите количество переходов в личном кабинете.</p>
            @auth('web')
                <a class="button button-primary mt-2" href="{{ route('dashboard') }}">Мои ссылки <span aria-hidden="true">↗</span></a>
            @else
                <a class="button button-primary mt-2" href="{{ route('register') }}">Создать аккаунт <span aria-hidden="true">↗</span></a>
            @endauth
        </div>
        <div class="link-preview flex min-h-70 items-center justify-center bg-ink px-7 py-12 sm:px-12">
            <div class="w-full max-w-sm rounded-2xl border border-white/15 bg-white/10 p-4 text-white shadow-2xl sm:p-6">
                <p class="mb-3 text-xs font-medium text-zinc-300">Оригинальный адрес</p>
                <p class="mb-5 overflow-hidden rounded-lg border border-white/15 px-3 py-3 font-mono text-xs text-zinc-200">example.com/articles/long-address</p>
                <p class="mb-3 text-xs font-medium text-zinc-300">Короткий код</p>
                <p class="flex items-center justify-between rounded-lg bg-accent px-3 py-3 font-mono text-sm font-bold text-ink">/e13dkd7d <span aria-hidden="true">↗</span></p>
            </div>
        </div>
    </section>
@endsection
