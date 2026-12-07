<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Http\Requests\UpdateLinkRequest;
use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WebLinkController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Link::class);

        $links = Link::query()
            ->whereBelongsTo($request->user())
            ->latest()
            ->orderByDesc('id')
            ->paginate();

        return view('dashboard.index', compact('links'));
    }

    public function store(StoreLinkRequest $request): RedirectResponse
    {
        Link::createFor($request->user(), $request->validated('origin'));

        return to_route('dashboard')->with('status', 'Ссылка создана.');
    }

    public function edit(Link $link): View
    {
        Gate::authorize('update', $link);

        return view('dashboard.edit', compact('link'));
    }

    public function update(UpdateLinkRequest $request, Link $link): RedirectResponse
    {
        $link->update($request->validated());

        return to_route('dashboard')->with('status', 'Изменения сохранены.');
    }

    public function destroy(Link $link): RedirectResponse
    {
        Gate::authorize('delete', $link);
        $link->delete();

        return to_route('dashboard')->with('status', 'Ссылка удалена.');
    }
}
