<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Link;
use App\Models\User;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $links = Link::with("user")
            ->paginate(5, pageName: "links");
        ;
        $users = User::withCount("links")
            ->paginate(5)
        ;

        return view(
            'admin.dashboard',
            compact('links', 'users')
        );
    }
}
