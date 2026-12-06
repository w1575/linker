@extends('layouts.main')

@section('title', 'Редактирование ссылки')

@section('content')
    <div class="mx-auto max-w-xl">
        <a class="text-link text-sm" href="{{ route('dashboard') }}">← Мои ссылки</a>
        <section class="panel mt-5 p-6 sm:p-8">
            <h1 class="page-title">Редактирование</h1>
            <form class="mt-7 grid gap-5" method="post" action="{{ route('web.links.update', $link) }}">
                @csrf
                @method('PUT')
                @include('dashboard.fields')
                <button class="button button-primary justify-self-start" type="submit">Сохранить</button>
            </form>
            <form class="mt-7 border-t border-line pt-5" method="post" action="{{ route('web.links.destroy', $link) }}">
                @csrf
                @method('DELETE')
                <button class="button button-outline text-red-700" type="submit">Удалить ссылку</button>
            </form>
        </section>
    </div>
@endsection
