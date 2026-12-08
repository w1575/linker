@php
    $sampleUsers = [
        ['name' => 'Анна Орлова', 'email' => 'anna@example.com', 'registered' => '2026-12-01', 'registeredLabel' => '01.12.2026', 'links' => 1],
        ['name' => 'Илья Соколов', 'email' => 'ilya@example.org', 'registered' => '2026-12-03', 'registeredLabel' => '03.12.2026', 'links' => 1],
        ['name' => 'Мария Волкова', 'email' => 'maria@example.net', 'registered' => '2026-12-05', 'registeredLabel' => '05.12.2026', 'links' => 0],
    ];
@endphp

<section class="panel overflow-hidden" aria-labelledby="admin-users-heading">
    <div class="border-b border-line px-5 py-5">
        <{{ $headingLevel ?? 'h2' }} id
        ="admin-users-heading" class="text-xl font-bold">Пользователи
    </{{ $headingLevel ?? 'h2' }}>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-canvas text-muted">
            <tr>
                <th class="px-5 py-3" scope="col">Имя</th>
                <th class="px-5 py-3" scope="col">Электронная почта</th>
                <th class="px-5 py-3" scope="col">Регистрация</th>
                <th class="px-5 py-3 text-right" scope="col">Активные ссылки</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-line">
            @foreach ($users as $user)
                <tr>
                    <th class="px-5 py-4 font-semibold whitespace-nowrap" scope="row">{{ $user['name'] }}</th>
                    <td class="px-5 py-4 wrap-anywhere">{{ $user['email'] }}</td>
                    <td class="px-5 py-4 whitespace-nowrap text-muted">
                        <time datetime="{{ $user['created_at'] }}">{{ $user['created_at'] }}</time>
                    </td>
                    <td class="px-5 py-4 text-right tabular-nums">{{ $user['links_count'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="px-5 py-5">
            {{ $users->links() }}
        </div>
    </div>
</section>
