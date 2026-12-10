<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Post;
use Illuminate\Http\Response;

/**
 * sitemap.xml untuk mesin pencari: halaman utama, setiap produk hukum (kecuali dokumen contoh yang noindex)
 * dan setiap postingan Media yang sudah terbit. Dirujuk dari public/robots.txt.
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            [route('home'), null, 'daily', '1.0'],
            [route('documents.index'), null, 'daily', '0.9'],
            [route('media.index'), null, 'weekly', '0.7'],
            [route('statistics'), null, 'weekly', '0.6'],
            [route('proposals.index'), null, 'weekly', '0.6'],
            [route('profile'), null, 'monthly', '0.5'],
            [route('contact'), null, 'monthly', '0.4'],
        ]);

        Document::query()->where('is_sample', false)->orderByDesc('date')->get(['slug', 'updated_at'])
            ->each(fn ($d) => $urls->push([route('documents.show', $d), $d->updated_at, 'monthly', '0.8']));

        Post::published()->latestFirst()->get(['id', 'slug', 'updated_at'])
            ->each(fn ($p) => $urls->push([route('media.show', $p), $p->updated_at, 'monthly', '0.6']));

        return response()->view('sitemap', ['urls' => $urls], 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
