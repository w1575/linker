@extends('layouts.main')

@section('title', 'Пользователи')

@section('content')
    @include('admin.users.table', ['headingLevel' => 'h1'])
@endsection
