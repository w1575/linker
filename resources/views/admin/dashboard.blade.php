@extends('layouts.main')

@section('title', 'Панель управления')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
        <h1 class="page-title">Панель управления</h1>
        <p class="max-w-full break-all text-sm text-muted">{{ auth('web')->user()->email }}</p>
    </div>

    <div class="grid gap-6">
        @include('admin.links.table', ["links" => $links])
        @include('admin.users.table')
    </div>
@endsection
