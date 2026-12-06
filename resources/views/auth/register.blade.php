@extends('layouts.main')

@section('title', 'Регистрация')

@section('content')
    <section class="auth-panel">
        <h1 class="page-title">Регистрация</h1>
        <form class="mt-7 grid gap-5" method="post" action="{{ route('register.store') }}">
            @csrf
            <x-form-field name="name" label="Имя" autocomplete="name" maxlength="255" required />
            <x-form-field name="email" label="Электронная почта" type="email" autocomplete="email" required />
            <x-form-field name="password" label="Пароль" type="password" autocomplete="new-password" minlength="8" required />
            <x-form-field name="password_confirmation" label="Повторите пароль" type="password" autocomplete="new-password" minlength="8" required />
            <button class="button button-primary mt-1" type="submit">Создать аккаунт <span aria-hidden="true">↗</span></button>
        </form>
        <p class="mt-6 border-t border-line pt-5 text-sm text-muted">Уже есть аккаунт? <a class="text-link" href="{{ route('login') }}">Войти</a></p>
    </section>
@endsection
