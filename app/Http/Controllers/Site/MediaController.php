<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Media publik: daftar postingan (filter kategori & kata kunci) dan halaman baca. */
class MediaController extends Controller
{
    public const PER_PAGE = 9;

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', '')) ?: null;
        $categories = PostCategory::ordered()->withCount(['posts' => fn ($p) => $p->published()])->get();
        $category = $categories->firstWhere('slug', (string) $request->query('kategori'));

        return view('public.media.index', [
            'q' => $q,
            'category' => $category,
            'categories' => $categories,
            'total' => Post::published()->count(),
            'posts' => Post::published()->with('categories')
                ->when($category, fn ($p) => $p->whereHas('categories', fn ($c) => $c->whereKey($category->id)))
                ->search($q)->latestFirst()
                ->paginate(self::PER_PAGE)->withQueryString(),
        ]);
    }

    public function show(Request $request, Post $post): View
    {
        // Draf/terjadwal hanya dapat dipratinjau petugas yang masuk
        abort_unless($post->isPublished() || $request->user(), 404);

        if ($post->isPublished()) {
            $post->recordVisit($request); // dibaca +1, pengunjung +1 hanya untuk perangkat (IP) baru
        }
        $post->load('categories');
        $catIds = $post->categories->modelKeys();

        return view('public.media.show', [
            'post' => $post,
            'related' => Post::published()->with('categories')->whereKeyNot($post->id)
                ->when($catIds, fn ($q) => $q->whereHas('categories', fn ($c) => $c->whereKey($catIds)))
                ->latestFirst()->limit(3)->get(),
            'categories' => PostCategory::ordered()->withCount(['posts' => fn ($p) => $p->published()])->get(),
        ]);
    }
}
