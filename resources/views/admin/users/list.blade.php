@extends('layouts.main')

@section('title', 'Пользователи')

@section('content')
    <h1 class="page-title mb-7">Пользователи</h1>

    <section class="panel overflow-hidden" aria-label="Список пользователей">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-canvas text-muted">
                    <tr>
                        <th class="px-5 py-3" scope="col">Имя</th>
                        <th class="px-5 py-3" scope="col">Электронная почта</th>
                        <th class="px-5 py-3" scope="col">Регистрация</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($users as $user)
                        <tr>
                            <th class="px-5 py-4 font-semibold" scope="row">
                                @if (Route::has('admin.users.show'))
                                    <a class="text-link" href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a>
                                @else
                                    {{ $user->name }}
                                @endif
                            </th>
                            <td class="px-5 py-4 break-all">{{ $user->email }}</td>
                            <td class="px-5 py-4 whitespace-nowrap text-muted">{{ $user->created_at?->format('d.m.Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-8 text-muted" colspan="3">Пользователей пока нет.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users instanceof \Illuminate\Contracts\Pagination\Paginator && $users->hasPages())
            <div class="border-t border-line px-5 py-4">{{ $users->links() }}</div>
        @endif
    </section>
@endsection
