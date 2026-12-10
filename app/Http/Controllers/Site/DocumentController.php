<?php

namespace App\Http\Controllers\Site;

use App\Enums\DocumentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\Post;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public const PER_PAGE = 6;

    public function index(Request $request): View
    {
        $f = $this->filters($request);
        $category = $f['kategori'] ? Category::menu()->firstWhere('code', $f['kategori']) : null;
        if ($f['kategori'] && ! $category) {
            $f['kategori'] = null;
        }

        $counts = Document::selectRaw('category_id, count(*) as total')->groupBy('category_id')->pluck('total', 'category_id');

        return view('public.documents.index', [
            'f' => $f,
            'category' => $category,
            'documents' => Document::with('category')->filter($f)->sorted($f['urut'])
                ->paginate(self::PER_PAGE)->withQueryString(),
            'years' => Document::query()->distinct()->orderByDesc('year')->pluck('year'),
            'statuses' => DocumentStatus::values(),
            'categories' => Category::menu()->map(fn ($c) => tap(clone $c, fn ($x) => $x->total = (int) ($counts[$c->id] ?? 0))),
            'total' => $counts->sum(),
            'posts' => Post::published()->latestFirst()->limit(3)->get(),
        ]);
    }

    /** Jumlah dokumen yang cocok (kotak pencarian beranda). */
    public function count(Request $request): JsonResponse
    {
        return response()->json(['count' => Document::filter($this->filters($request))->count()]);
    }

    public function show(Request $request, Document $document): View
    {
        $document->recordVisit($request); // dilihat +1, pengunjung +1 hanya untuk perangkat (IP) baru
        $document->load('category');

        return view('public.documents.show', [
            'doc' => $document,
            'related' => Document::where('category_id', $document->category_id)->whereKeyNot($document->id)
                ->sorted('new')->limit(4)->get(['id', 'slug', 'title', 'date']),
        ]);
    }

    /** Unduh PDF + catat jumlah unduhan. */
    public function download(Request $request, Document $document): StreamedResponse|RedirectResponse
    {
        if (! $document->hasFile()) {
            return redirect()->route('documents.show', $document)
                ->with('toast', $document->is_sample
                    ? 'Berkas belum tersedia — dokumen ini masih contoh.'
                    : 'Berkas dokumen ini belum tersedia.');
        }
        if (! Visit::isBot($request->userAgent())) {
            $document->bumpCounter('downloads');
        }

        return Storage::disk(Document::DISK)->download($document->file_path, $document->fileName());
    }

    /** Tampilkan PDF di browser (pratinjau iframe), tanpa menambah hitungan unduhan. */
    public function file(Document $document): StreamedResponse
    {
        abort_unless($document->hasFile(), 404);

        return Storage::disk(Document::DISK)->response($document->file_path, $document->fileName(), [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function filters(Request $request): array
    {
        $status = $request->query('status');

        return [
            'q' => trim((string) $request->query('q', '')) ?: null,
            'kategori' => strtoupper((string) $request->query('kategori', '')) ?: null,
            'tahun' => ctype_digit((string) $request->query('tahun')) ? (int) $request->query('tahun') : null,
            'status' => in_array($status, DocumentStatus::values(), true) ? $status : null,
            'urut' => in_array($request->query('urut'), ['new', 'old', 'pop'], true) ? $request->query('urut') : 'new',
        ];
    }
}
