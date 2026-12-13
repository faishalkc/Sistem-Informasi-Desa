<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class VillageProfileController extends Controller
{
    public function location(): View
    {
        return view('public.wilayah-lokasi');
    }
}
