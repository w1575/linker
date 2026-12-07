@extends('layouts.main')

@section('title', 'Мои ссылки')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
        <h1 class="page-title">Мои ссылки</h1>
        <p class="max-w-full break-all text-sm text-muted">{{ auth('web')->user()->email }}</p>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section class="panel order-2 min-w-0 overflow-hidden lg:order-1" aria-labelledby="links-heading">
            <div class="flex items-center justify-between gap-2 border-b border-line px-5 py-5 sm:px-6">
                <h2 class="text-lg font-bold" id="links-heading">Все ссылки</h2>
                <span class="rounded-full bg-canvas px-3 py-1 text-sm tabular-nums text-muted">{{ $links->total() }}</span>
            </div>
            @forelse ($links as $listedLink)
                <article class="grid gap-4 border-b border-line px-5 py-5 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center sm:px-6">
                    <div class="min-w-0">
                        <h3 class="font-mono text-sm font-semibold break-all">/{{ $listedLink->short }}</h3>
                        <p class="mt-1 break-all text-sm text-muted">{{ $listedLink->origin }}</p>
                        <p class="mt-2 text-xs tabular-nums text-muted">Переходы: {{ $listedLink->clicks_count }}</p>
                    </div>
                    <div class="grid gap-2 justify-self-start">
                        <a class="button button-outline" href="{{ route('web.links.edit', $listedLink) }}">Изменить</a>
                        <a class="button button-primary" target="_blank" href="{{ route('go-to-origin', $listedLink->short) }}">Перейти</a>
                    </div>
                </article>
            @empty
                <p class="px-5 py-10 text-sm text-muted sm:px-6">Здесь появятся созданные вами ссылки.</p>
            @endforelse
            @if ($links->hasPages())
                <div class="px-5 py-4 sm:px-6">{{ $links->links() }}</div>
            @endif
        </section>

        <section class="panel order-1 p-5 sm:p-6 lg:order-2" aria-labelledby="new-link-heading">
            <h2 class="text-lg font-bold" id="new-link-heading">Новая ссылка</h2>
            <form class="mt-5 grid gap-4" method="post" action="{{ route('web.links.store') }}">
                @csrf
                @include('dashboard.fields')
                <button class="button button-primary mt-1" type="submit">Создать ссылку <span aria-hidden="true">↗</span></button>
            </form>
        </section>
    </div>
@endsection
