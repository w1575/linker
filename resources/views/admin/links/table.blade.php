<section class="panel overflow-hidden" aria-labelledby="admin-links-heading">
    <div class="border-b border-line px-5 py-5">
        <{{ $headingLevel ?? 'h2' }} id="admin-links-heading" class="text-xl font-bold">Ссылки</{{ $headingLevel ?? 'h2' }}>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-canvas text-muted">
                <tr>
                    <th class="px-5 py-3" scope="col">Код</th>
                    <th class="px-5 py-3" scope="col">Оригинальный адрес</th>
                    <th class="px-5 py-3" scope="col">Владелец</th>
                    <th class="px-5 py-3 text-right" scope="col">Переходы</th>
                    <th class="px-5 py-3" scope="col">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @php
                /** @var \App\Models\Link $link */
                @endphp
                @foreach ($links as $link)
                    <tr>
                        <th class="px-5 py-4 font-mono font-semibold" scope="row">/{{ $link->short }}</th>
                        <td class="px-5 py-4 wrap-anywhere">{{ $link->origin }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $link?->user->name }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $link['clicks_count'] }}</td>
                        <td class="px-5 py-4">
                            <span @class([
                                'inline-block rounded-full px-2.5 py-1 text-xs font-semibold',
                                'bg-lime-100 text-lime-900' => $link->isActive(),
                                'bg-red-100 text-red-800' => ! $link->isActive(),
                            ])>{{ $link->isActive() ? 'Активна' : 'Удалена' }}</span>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
        <hr class="hr border-b">
        <div class="px-5 py-5">
            {{ $links->links() }}
        </div>
    </div>
</section>
