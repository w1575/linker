@extends('layouts.main')

@section('title', 'Ссылки')

@section('content')
    @include('admin.links.table', ['headingLevel' => 'h1'])
@endsection
