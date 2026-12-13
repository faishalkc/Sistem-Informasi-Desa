<?php

namespace App\Http\Controllers;

use App\Models\Bpd;
use App\Models\Linmas;
use App\Models\Perangkat;
use Illuminate\View\View;

class OfficialController extends Controller
{
    public function perangkat(): View
    {
        $items = Perangkat::query()->orderBy('id')->get();

        return view('public.perangkat-desa', compact('items'));
    }

    public function bpd(): View
    {
        $items = Bpd::query()->orderBy('id')->get();

        return view('public.bpd', compact('items'));
    }

    public function linmas(): View
    {
        $items = Linmas::query()->orderBy('id')->get();

        return view('public.linmas', compact('items'));
    }
}
