@extends('layouts.main')

@section('title', 'Ссылки')

@section('content')
    <h1 class="page-title mb-7">Ссылки</h1>

    <section class="panel overflow-hidden" aria-label="Список ссылок">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-canvas text-muted">
                    <tr>
                        <th class="px-5 py-3" scope="col">Код</th>
                        <th class="px-5 py-3" scope="col">Оригинальный адрес</th>
                        <th class="px-5 py-3 text-right" scope="col">Переходы</th>
                        <th class="px-5 py-3" scope="col">Статус</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($links as $link)
                        <tr>
                            <th class="px-5 py-4 font-mono font-semibold" scope="row">
                                @if (Route::has('admin.links.show'))
                                    <a class="text-link" href="{{ route('admin.links.show', $link) }}">/{{ $link->short }}</a>
                                @else
                                    /{{ $link->short }}
                                @endif
                            </th>
                            <td class="px-5 py-4 break-all">{{ $link->origin }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">{{ $link->clicks_count }}</td>
                            <td class="px-5 py-4 whitespace-nowrap text-muted">{{ $link->trashed() ? 'Удалена' : 'Активна' }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-8 text-muted" colspan="4">Ссылок пока нет.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($links instanceof \Illuminate\Contracts\Pagination\Paginator && $links->hasPages())
            <div class="border-t border-line px-5 py-4">{{ $links->links() }}</div>
        @endif
    </section>
@endsection
