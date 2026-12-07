@extends('layouts.main')

@section('title', 'Пользователь')

@section('content')
    <div class="mx-auto max-w-2xl">
        @if (Route::has('admin.users.index'))
            <a class="text-link text-sm" href="{{ route('admin.users.index') }}">← Пользователи</a>
        @endif

        <section class="panel mt-5 p-6 sm:p-8">
            <h1 class="page-title break-words">{{ $user->name }}</h1>
            <dl class="mt-6 grid gap-5 border-t border-line pt-5 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-muted">Электронная почта</dt>
                    <dd class="mt-1 break-all">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Регистрация</dt>
                    <dd class="mt-1">{{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Подтверждение почты</dt>
                    <dd class="mt-1">{{ $user->email_verified_at?->format('d.m.Y H:i') ?? 'Ожидает подтверждения' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">ID пользователя</dt>
                    <dd class="mt-1 font-mono text-sm break-all">{{ $user->id }}</dd>
                </div>
            </dl>
        </section>
    </div>
@endsection
