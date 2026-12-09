<?php

namespace App\Http\Controllers\Site;

use App\Enums\ProposalStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Opd;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Halaman publik pemantauan usulan produk hukum OPD. */
class ProposalController extends Controller
{
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ProposalStatus::values(), true) ? $request->query('status') : null;
        $f = [
            'q' => trim((string) $request->query('q', '')) ?: null,
            'status' => $status,
            'jenis' => $request->query('jenis') ?: null,
            'opd' => ctype_digit((string) $request->query('opd')) ? (int) $request->query('opd') : null,
        ];

        $proposals = Proposal::with(['opd', 'category', 'histories', 'document:id,slug'])
            ->search($f['q'])
            ->when($f['status'], fn ($q, $s) => $q->where('status', $s))
            ->when($f['jenis'], fn ($q, $c) => $q->whereHas('category', fn ($x) => $x->where('code', $c)))
            ->when($f['opd'], fn ($q, $id) => $q->where('opd_id', $id))
            ->orderByDesc('updated_at')
            ->paginate(10)->withQueryString();

        $statusCounts = Proposal::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('public.proposals', [
            'f' => $f,
            'proposals' => $proposals,
            'tiles' => collect([ProposalStatus::Diajukan, ProposalStatus::DalamPembahasan, ProposalStatus::PerluRevisi, ProposalStatus::Ditetapkan])
                ->map(fn ($s) => ['status' => $s, 'count' => (int) ($statusCounts[$s->value] ?? 0)]),
            'opds' => Opd::withCount('proposals')->orderBy('name')->get(),
            'categories' => Category::menu()->filter(fn ($c) => $c->code !== 'MONO'),
            'statuses' => ProposalStatus::cases(),
        ]);
    }
}
