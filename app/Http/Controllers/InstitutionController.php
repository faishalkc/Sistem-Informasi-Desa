<?php

namespace App\Http\Controllers;

use App\Models\Lembaga;
use Illuminate\View\View;

class InstitutionController extends Controller
{
    public function index(): View
    {
        $lembagaItems = Lembaga::query()->get();

        return view('public.lembaga-desa', compact('lembagaItems'));
    }
}
