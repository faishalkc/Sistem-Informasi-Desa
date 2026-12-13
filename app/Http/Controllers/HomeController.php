<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Perangkat;
use App\Models\Post;
use App\Services\PopulationStatisticsService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(PopulationStatisticsService $populationService): View
    {
        $carouselPosts = Post::query()->inRandomOrder()->limit(3)->get();
        $latestNews = Post::query()->orderByDesc('id')->limit(5)->get();
        $pengumuman = Post::query()
            ->whereRaw('LOWER(category) = ?', ['pengumuman'])
            ->orderByDesc('id')
            ->get();
        $agendaKegiatan = Post::query()
            ->whereRaw('LOWER(category) = ?', ['agenda kegiatan'])
            ->orderByDesc('id')
            ->get();
        $galeriItems = Galeri::query()->orderByDesc('id')->limit(6)->get();
        $perangkatItems = Perangkat::query()->orderBy('id')->get();
        $populationStats = $populationService->getSummary();

        return view('public.home', compact(
            'carouselPosts',
            'latestNews',
            'pengumuman',
            'agendaKegiatan',
            'galeriItems',
            'perangkatItems',
            'populationStats'
        ));
    }
}
