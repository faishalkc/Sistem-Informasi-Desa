<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function showByQuery(Request $request): View
    {
        $id = (int) $request->query('id', 0);
        $page = Page::query()->findOrFail($id);

        return $this->show($page);
    }

    public function show(Page $page): View
    {
        return view('public.page', compact('page'));
    }
}
