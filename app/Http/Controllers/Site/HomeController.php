<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $counts = Document::selectRaw('category_id, count(*) as total')->groupBy('category_id')->pluck('total', 'category_id');
        $categories = Category::menu()->map(fn ($c) => tap(clone $c, fn ($x) => $x->total = (int) ($counts[$c->id] ?? 0)));
        $byCode = $categories->keyBy('code');

        return view('public.home', [
            'categories' => $categories,
            'total' => $counts->sum(),
            'stats' => [
                ['label' => 'Peraturan Daerah', 'value' => $byCode['PERDA']->total ?? 0, 'href' => route('documents.index', ['kategori' => 'PERDA'])],
                ['label' => 'Peraturan Walikota', 'value' => $byCode['PERWALI']->total ?? 0, 'href' => route('documents.index', ['kategori' => 'PERWALI'])],
                ['label' => 'Total Dokumen', 'value' => $counts->sum(), 'href' => route('documents.index')],
            ],
            'latest' => Document::with('category')->sorted('new')->limit(4)->get(),
            'posts' => Post::published()->with('categories')->latestFirst()->limit(3)->get(),
        ]);
    }
}
