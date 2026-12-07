<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Http\Requests\UpdateLinkRequest;
use App\Http\Resources\LinkResource;
use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class LinkController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Link::class);

        $links = Link::query()
            ->whereBelongsTo($request->user())
            ->latest()
            ->orderByDesc('id')
            ->paginate();

        return LinkResource::collection($links);
    }

    public function store(StoreLinkRequest $request): LinkResource
    {
        $link = Link::createFor($request->user(), $request->validated('origin'));

        return new LinkResource($link->refresh());
    }

    public function show(Link $link): LinkResource
    {
        Gate::authorize('view', $link);

        return new LinkResource($link);
    }

    public function update(UpdateLinkRequest $request, Link $link): LinkResource
    {
        $link->update($request->validated());

        return new LinkResource($link);
    }

    public function destroy(Link $link): Response
    {
        Gate::authorize('delete', $link);

        $link->delete();

        return response()->noContent();
    }
}
