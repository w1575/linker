@extends('layouts.main')

@section('title', 'Ссылка')

@section('content')
    <div class="mx-auto max-w-2xl">
        @if (Route::has('admin.links.index'))
            <a class="text-link text-sm" href="{{ route('admin.links.index') }}">← Ссылки</a>
        @endif

        <section class="panel mt-5 p-6 sm:p-8">
            <h1 class="page-title font-mono break-all">/{{ $link->short }}</h1>
            <dl class="mt-6 grid gap-5 border-t border-line pt-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <dt class="text-sm text-muted">Оригинальный адрес</dt>
                    <dd class="mt-1 break-all">{{ $link->origin }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Переходы</dt>
                    <dd class="mt-1 tabular-nums">{{ $link->clicks_count }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Статус</dt>
                    <dd class="mt-1">{{ $link->trashed() ? 'Удалена' : 'Активна' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Создана</dt>
                    <dd class="mt-1">{{ $link->created_at?->format('d.m.Y H:i') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Владелец</dt>
                    <dd class="mt-1 font-mono text-sm break-all">
                        @if (Route::has('admin.users.show'))
                            <a class="text-link" href="{{ route('admin.users.show', $link->user_id) }}">{{ $link->user_id }}</a>
                        @else
                            {{ $link->user_id }}
                        @endif
                    </dd>
                </div>
            </dl>
        </section>
    </div>
@endsection
