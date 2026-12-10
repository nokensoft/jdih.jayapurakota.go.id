<?php

namespace App\Http\Controllers\Site;

use App\Enums\DocumentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Statistik umum produk hukum (publik): ringkasan, per jenis, per tahun, per status, dan unduhan terbanyak.
 * Setiap grafik (Chart.js, lihat resources/js/charts.js) disertai tabel data. Filter opsional ?kategori=KODE.
 */
class StatisticController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::menu();
        $category = $categories->firstWhere('code', strtoupper((string) $request->query('kategori')));
        $scope = fn () => Document::query()->when($category, fn ($q) => $q->where('category_id', $category->id));

        /** @var Collection $rows */
        $rows = $scope()->get(['id', 'category_id', 'year', 'status', 'downloads', 'file_path', 'is_sample']);
        $statuses = DocumentStatus::values();
        $shownCats = $category ? collect([$category]) : $categories;

        // Per jenis (kategori)
        $byCategory = $shownCats->map(function ($c) use ($rows, $statuses) {
            $docs = $rows->where('category_id', $c->id);

            return [
                'code' => $c->code,
                'name' => $c->name,
                'total' => $docs->count(),
                'downloads' => (int) $docs->sum('downloads'),
                'pdf' => $docs->whereNotNull('file_path')->count(),
                'status' => collect($statuses)->mapWithKeys(fn ($s) => [$s => $docs->filter(fn ($d) => $d->status->value === $s)->count()])->all(),
            ];
        })->values();

        // Per tahun penetapan × jenis
        // Rentang tahun lengkap (tahun tanpa dokumen tetap tampil bernilai 0)
        $years = $rows->isEmpty() ? collect() : collect(range($rows->min('year'), $rows->max('year')));
        $byYear = $years->map(fn ($y) => [
            'year' => $y,
            'counts' => $shownCats->mapWithKeys(fn ($c) => [$c->code => $rows->where('year', $y)->where('category_id', $c->id)->count()])->all(),
            'total' => $rows->where('year', $y)->count(),
        ]);

        // Per status
        $byStatus = collect($statuses)->map(fn ($s) => [
            'status' => $s,
            'total' => $rows->filter(fn ($d) => $d->status->value === $s)->count(),
        ]);

        $total = $rows->count();
        $top = $scope()->with('category')->where('downloads', '>', 0)->orderByDesc('downloads')->orderByDesc('date')->limit(10)
            ->get(['id', 'slug', 'category_id', 'number', 'year', 'title', 'downloads']);

        return view('public.statistics', [
            'categories' => $categories,
            'category' => $category,
            'summary' => [
                'total' => $total,
                'downloads' => (int) $rows->sum('downloads'),
                'pdf' => $rows->whereNotNull('file_path')->count(),
                'samples' => $rows->where('is_sample', true)->count(),
                'berlaku' => $byStatus->firstWhere('status', DocumentStatus::Berlaku->value)['total'] ?? 0,
                'yearMin' => $years->first(),
                'yearMax' => $years->last(),
            ],
            'byCategory' => $byCategory,
            'byYear' => $byYear,
            'byStatus' => $byStatus,
            'top' => $top,
            'statuses' => $statuses,
            'shownCats' => $shownCats,
            'percent' => fn (int $n) => $total ? number_format($n / $total * 100, 1, ',', '.').'%' : '0%',
        ]);
    }
}
