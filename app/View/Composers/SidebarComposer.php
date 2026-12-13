<?php

namespace App\View\Composers;

use App\Models\Post;
use Illuminate\View\View;

class SidebarComposer
{
    public function compose(View $view): void
    {
        $categories = Post::query()
            ->selectRaw('category, COUNT(*) as total')
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->groupBy('category')
            ->get();

        $latestPosts = Post::query()
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $view->with([
            'sidebarCategories' => $categories,
            'sidebarLatestPosts' => $latestPosts,
        ]);
    }
}
