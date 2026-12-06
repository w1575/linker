@extends('layouts.main')

@section('title', 'Вход')

@section('content')
    <section class="auth-panel">
        <h1 class="page-title">Вход</h1>
        <form class="mt-7 grid gap-5" method="post" action="{{ route('login.store') }}">
            @csrf
            <x-form-field name="email" label="Электронная почта" type="email" autocomplete="email" required />
            <x-form-field name="password" label="Пароль" type="password" autocomplete="current-password" required />
            <button class="button button-primary mt-1" type="submit">Войти <span aria-hidden="true">↗</span></button>
        </form>
        <p class="mt-6 border-t border-line pt-5 text-sm text-muted">Нет аккаунта? <a class="text-link" href="{{ route('register') }}">Зарегистрироваться</a></p>
    </section>
@endsection
