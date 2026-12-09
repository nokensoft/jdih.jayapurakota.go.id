<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProposalStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Opd;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Usulan produk hukum OPD. Petugas Bagian Hukum mencatat usulan yang diterima dari OPD
 * (langsung berstatus Diajukan + nomor USL-tahun-urut), lalu menindaklanjuti sampai Ditetapkan/Ditolak.
 * Berkas draf disimpan privat (disk "local") dan hanya bisa diunduh petugas yang login.
 */
class ProposalController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $f = [
            'q' => trim((string) $request->query('q')),
            'status' => $status === 'menunggu' || in_array($status, ProposalStatus::values(), true) ? $status : null,
            'opd' => ctype_digit((string) $request->query('opd')) ? (int) $request->query('opd') : null,
        ];

        $proposals = Proposal::with(['opd', 'category', 'document:id,slug'])
            ->search($f['q'])
            ->when($f['status'] === 'menunggu', fn ($q) => $q->pending())
            ->when($f['status'] && $f['status'] !== 'menunggu', fn ($q) => $q->where('status', $f['status']))
            ->when($f['opd'], fn ($q, $id) => $q->where('opd_id', $id))
            ->orderByDesc('updated_at')
            ->paginate(15)->withQueryString();

        return view('admin.proposals.index', [
            'proposals' => $proposals,
            'f' => $f,
            'counts' => Proposal::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'opds' => Opd::orderBy('name')->get(['id', 'code', 'name']),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Proposal(['submitted_at' => now()]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);

        $proposal = DB::transaction(function () use ($data, $request) {
            $p = new Proposal($data);
            $p->number = Proposal::nextNumber((int) $data['submitted_at']->format('Y'));
            $p->status = ProposalStatus::Diajukan;
            $p->created_by = $request->user()->id;
            $this->attachFile($p, $request);
            $p->save();
            $p->record(ProposalStatus::Diajukan, $request->input('note'), $request->user(), $data['submitted_at'], $p->opd->name);

            return $p;
        });

        return redirect()->route('admin.proposals.show', $proposal)->with('toast', "Usulan {$proposal->number} dicatat.");
    }

    public function show(Proposal $proposal): View
    {
        $proposal->load(['opd', 'category', 'document', 'histories']);

        return view('admin.proposals.show', ['p' => $proposal]);
    }

    public function edit(Proposal $proposal): View|RedirectResponse
    {
        if ($proposal->status->isFinal()) {
            return redirect()->route('admin.proposals.show', $proposal)->with('toast', 'Usulan yang sudah selesai tidak dapat diubah.');
        }

        return $this->form($proposal);
    }

    public function update(Request $request, Proposal $proposal): RedirectResponse
    {
        abort_if($proposal->status->isFinal(), 403, 'Usulan yang sudah selesai tidak dapat diubah.');
        $data = $this->validated($request, false);
        unset($data['submitted_at']);

        $proposal->fill($data);
        $this->attachFile($proposal, $request);
        $proposal->save();

        return redirect()->route('admin.proposals.show', $proposal)->with('toast', 'Perubahan usulan disimpan.');
    }

    public function destroy(Proposal $proposal): RedirectResponse
    {
        if ($proposal->file_path) {
            Storage::disk(Proposal::DISK)->delete($proposal->file_path);
        }
        $number = $proposal->number;
        $proposal->delete();

        return redirect()->route('admin.proposals.index')->with('toast', "Usulan {$number} dihapus.");
    }

    /** Tindak lanjut: ubah status + catatan (tercatat di riwayat). */
    public function followUp(Request $request, Proposal $proposal): RedirectResponse
    {
        $allowed = array_map(fn ($s) => $s->value, $proposal->status->next());
        $data = $request->validate([
            'status' => ['required', Rule::in($allowed)],
            'note' => [Rule::requiredIf(fn () => in_array($request->input('status'), [ProposalStatus::PerluRevisi->value, ProposalStatus::Ditolak->value], true)), 'nullable', 'string', 'max:2000'],
        ], ['note.required' => 'Catatan wajib diisi untuk status Perlu Revisi atau Ditolak.'], ['status' => 'status', 'note' => 'catatan']);

        $status = ProposalStatus::from($data['status']);
        // Pengajuan ulang setelah revisi adalah tindakan OPD (dicatat petugas atas nama OPD)
        $actor = $status === ProposalStatus::Diajukan ? $proposal->opd?->name : null;
        $proposal->record($status, $data['note'] ?? null, $request->user(), null, $actor);

        return redirect()->route('admin.proposals.show', $proposal)->with('toast', "Status usulan diubah menjadi {$status->value}.");
    }

    public function file(Proposal $proposal): StreamedResponse
    {
        abort_unless($proposal->file_path && Storage::disk(Proposal::DISK)->exists($proposal->file_path), 404);

        return Storage::disk(Proposal::DISK)->download($proposal->file_path, $proposal->file_name ?: basename($proposal->file_path));
    }

    /** Usulan Ditetapkan → buka formulir dokumen baru yang terisi dari usulan. */
    public function publish(Proposal $proposal): RedirectResponse
    {
        if ($proposal->status !== ProposalStatus::Ditetapkan) {
            return back()->with('toast', 'Hanya usulan berstatus Ditetapkan yang dapat diterbitkan.');
        }
        if ($proposal->document_id) {
            return redirect()->route('admin.documents.edit', $proposal->document)->with('toast', 'Usulan ini sudah diterbitkan.');
        }

        return redirect()->route('admin.documents.create', ['usulan' => $proposal->id]);
    }

    // ------------------------------------------------------------------

    private function form(Proposal $p): View
    {
        return view('admin.proposals.form', [
            'p' => $p,
            'opds' => Opd::orderBy('name')->get(['id', 'code', 'name']),
            'categories' => Category::menu()->filter(fn ($c) => $c->code !== 'MONO'),
            'maxKb' => (int) config('jdih.max_proposal_kb'),
        ]);
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'opd_id' => ['required', Rule::exists('opds', 'id')],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNot('code', 'MONO')],
            'title' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'submitted_at' => [$creating ? 'required' : 'nullable', 'date', 'before_or_equal:now'],
            'note' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:'.config('jdih.max_proposal_kb')],
        ], [], [
            'opd_id' => 'OPD pengusul', 'category_id' => 'jenis produk hukum', 'title' => 'judul',
            'description' => 'latar belakang', 'submitted_at' => 'tanggal diterima', 'note' => 'catatan', 'file' => 'berkas draf',
        ]);
        if (! empty($data['submitted_at'])) {
            $data['submitted_at'] = \Illuminate\Support\Carbon::parse($data['submitted_at']);
        }
        unset($data['file'], $data['note']);

        return $data;
    }

    private function attachFile(Proposal $p, Request $request): void
    {
        $file = $request->file('file');
        if (! $file) {
            return;
        }
        if ($p->file_path) {
            Storage::disk(Proposal::DISK)->delete($p->file_path);
        }
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'draf';
        $p->file_path = $file->storeAs('usulan/'.date('Y'), Str::random(8).'-'.$name.'.'.$file->extension(), Proposal::DISK);
        $p->file_name = $file->getClientOriginalName();
    }
}
