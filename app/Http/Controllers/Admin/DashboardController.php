<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\Message;
use App\Models\Proposal;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $categories = Category::ordered()->withCount('documents')->withSum('documents', 'downloads')->get();

        return view('admin.dashboard', [
            'tiles' => [
                ['label' => 'Total Dokumen', 'value' => Document::count(), 'icon' => 'fa-solid fa-file-lines', 'color' => 'bg-navy-700', 'href' => route('admin.documents.index')],
                ['label' => 'Total Unduhan', 'value' => (int) Document::sum('downloads'), 'icon' => 'fa-solid fa-download', 'color' => 'bg-emerald-600', 'href' => route('admin.documents.index', ['urut' => 'pop'])],
                ['label' => 'Usulan Menunggu', 'value' => Proposal::pending()->count(), 'icon' => 'fa-solid fa-inbox', 'color' => 'bg-orange-500', 'href' => route('admin.proposals.index', ['status' => 'menunggu'])],
                ['label' => 'Pesan Belum Dibaca', 'value' => Message::whereNull('read_at')->count(), 'icon' => 'fa-solid fa-envelope', 'color' => 'bg-sky-600', 'href' => route('admin.messages.index', ['filter' => 'baru'])],
            ],
            'categories' => $categories,
            'maxCount' => max(1, (int) $categories->max('documents_count')),
            'popular' => Document::with('category')->orderByDesc('downloads')->limit(5)->get(),
            'recent' => Document::with('category')->latest('updated_at')->limit(5)->get(),
            'pending' => Proposal::with('opd')->pending()->orderBy('submitted_at')->limit(5)->get(),
        ]);
    }
}
