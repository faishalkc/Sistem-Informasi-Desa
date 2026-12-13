<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galeri = Galeri::query()->orderByDesc('id')->paginate(9);

        return view('public.galeri', compact('galeri'));
    }
}
