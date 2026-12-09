<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Support\SystemStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Halaman statis: profil, prasyarat, privasi, status sistem. */
class PageController extends Controller
{
    public function profile(): View
    {
        return view('public.profile');
    }

    public function terms(): View
    {
        return view('public.terms');
    }

    public function privacy(): View
    {
        return view('public.privacy');
    }

    public function status(): View
    {
        return view('public.status', ['checks' => SystemStatus::check()]);
    }

    /** Arahkan tautan lama prototype (index.html, dokumen.html?kategori=, detail.html?id=, ...). */
    public function legacy(Request $request, string $page): RedirectResponse
    {
        $query = $request->query();

        $target = match ($page) {
            'index' => route('home'),
            'dokumen' => route('documents.index', $query),
            'detail' => ($id = $request->query('id')) && Document::where('slug', $id)->exists()
                ? route('documents.show', $id)
                : route('documents.index'),
            'tentang' => route('profile'),
            'usulan' => route('proposals.index', $query),
            'kontak' => route('contact'),
            'prasyarat' => route('terms'),
            'privasi' => route('privacy'),
            'status' => route('status'),
            'login' => route('login'),
            'admin' => route('admin.dashboard'),
            default => abort(404),
        };

        return redirect($target, 301);
    }
}
