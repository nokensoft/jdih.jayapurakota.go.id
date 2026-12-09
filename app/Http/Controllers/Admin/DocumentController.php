<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentStatus;
use App\Enums\ProposalStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Kelola produk hukum (admin & operator). Berkas PDF disimpan di disk "public" → dokumen/<kategori>/<tahun>/. */
class DocumentController extends Controller
{
    private const PER_PAGE = [10, 25, 50, 100];

    public function index(Request $request): View
    {
        $f = [
            'q' => trim((string) $request->query('q')),
            'kategori' => $request->query('kategori'),
            'status' => in_array($request->query('status'), DocumentStatus::values(), true) ? $request->query('status') : null,
            'berkas' => in_array($request->query('berkas'), ['ada', 'tidak'], true) ? $request->query('berkas') : null,
            'urut' => $request->query('urut'),
        ];
        $perPage = in_array((int) $request->query('per'), self::PER_PAGE, true) ? (int) $request->query('per') : 10;

        $docs = Document::with('category')
            ->filter($f)
            ->when($f['berkas'] === 'ada', fn ($q) => $q->whereNotNull('file_path'))
            ->when($f['berkas'] === 'tidak', fn ($q) => $q->whereNull('file_path'))
            ->sorted($f['urut'])
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.documents.index', [
            'docs' => $docs,
            'f' => $f,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE,
            'categories' => Category::menu(),
        ]);
    }

    public function create(Request $request): View
    {
        $doc = new Document(['place' => 'Jayapura', 'status' => DocumentStatus::Berlaku, 'year' => (int) date('Y')]);
        $proposal = null;

        // Dari usulan yang sudah Ditetapkan: isi otomatis judul & jenis
        if ($id = $request->query('usulan')) {
            $proposal = Proposal::with('opd')->where('status', ProposalStatus::Ditetapkan)->whereNull('document_id')->find($id);
            if ($proposal) {
                $doc->fill([
                    'category_id' => $proposal->category_id,
                    'title' => Str::upper($proposal->title),
                    'description' => $proposal->description,
                    'note' => 'Berasal dari usulan '.$proposal->number.' ('.$proposal->opd?->name.').',
                ]);
            }
        }

        return $this->form($doc, $proposal);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $category = Category::findOrFail($data['category_id']);

        $doc = new Document($data);
        $doc->slug = Document::makeSlug($category, $data['number'] ?? null, (int) $data['year']);
        $doc->created_by = $doc->updated_by = $request->user()->id;
        $doc->downloads = 0;

        if ($file = $request->file('file')) {
            $this->storeFile($doc, $file, $category);
        }
        $doc->save();

        if ($proposalId = $request->input('proposal_id')) {
            Proposal::whereKey($proposalId)->where('status', ProposalStatus::Ditetapkan)->whereNull('document_id')
                ->update(['document_id' => $doc->id]);
        }

        return redirect()->route('admin.documents.index')->with('toast', 'Dokumen "'.Str::limit($doc->title, 60).'" ditambahkan.');
    }

    public function edit(Document $document): View
    {
        return $this->form($document);
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $data = $this->validated($request);
        $category = Category::findOrFail($data['category_id']);

        $document->fill($data);
        if ($document->isDirty(['category_id', 'number', 'year'])) {
            $document->slug = Document::makeSlug($category, $data['number'] ?? null, (int) $data['year'], $document->id);
        }
        $document->updated_by = $request->user()->id;

        if ($file = $request->file('file')) {
            $old = $document->file_path;
            $this->storeFile($document, $file, $category);
            if ($old && $old !== $document->file_path) {
                Storage::disk(Document::DISK)->delete($old);
            }
        }
        $document->save();

        return redirect()->route('admin.documents.index')->with('toast', 'Perubahan dokumen disimpan.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        if ($document->file_path) {
            Storage::disk(Document::DISK)->delete($document->file_path);
        }
        $title = $document->title;
        $document->delete();

        return redirect()->route('admin.documents.index')->with('toast', 'Dokumen "'.Str::limit($title, 60).'" dihapus.');
    }

    /** Hapus berkas PDF saja (metadata tetap). */
    public function destroyFile(Document $document): RedirectResponse
    {
        if ($document->file_path) {
            Storage::disk(Document::DISK)->delete($document->file_path);
        }
        $document->forceFill(['file_path' => null, 'file_size' => null, 'pages' => null, 'updated_by' => auth()->id()])->save();

        return redirect()->route('admin.documents.edit', $document)->with('toast', 'Berkas PDF dihapus.');
    }

    // ------------------------------------------------------------------

    private function form(Document $doc, ?Proposal $proposal = null): View
    {
        return view('admin.documents.form', [
            'doc' => $doc,
            'proposal' => $proposal,
            'categories' => Category::menu(),
            'statuses' => DocumentStatus::cases(),
            'maxKb' => (int) config('jdih.max_pdf_kb'),
        ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'number' => ['nullable', 'string', 'max:100'],
            'year' => ['required', 'integer', 'between:1945,'.(date('Y') + 1)],
            'title' => ['required', 'string', 'max:1000'],
            'date' => ['required', 'date'],
            'date_promulgated' => ['nullable', 'date', 'after_or_equal:date'],
            'date_effective' => ['nullable', 'date'],
            'place' => ['nullable', 'string', 'max:100'],
            'source' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'field' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::enum(DocumentStatus::class)],
            'description' => ['nullable', 'string', 'max:2000'],
            'abstract' => ['nullable', 'string', 'max:20000'],
            'legal_basis_text' => ['nullable', 'string', 'max:20000'],
            'relations_text' => ['nullable', 'string', 'max:5000'],
            'note' => ['nullable', 'string', 'max:2000'],
            'source_url' => ['nullable', 'url', 'max:255'],
            'is_sample' => ['boolean'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:'.config('jdih.max_pdf_kb')],
            'proposal_id' => ['nullable', 'integer'],
        ], [], [
            'category_id' => 'jenis', 'number' => 'nomor', 'year' => 'tahun', 'title' => 'judul',
            'date' => 'tanggal penetapan', 'date_promulgated' => 'tanggal pengundangan', 'date_effective' => 'tanggal berlaku',
            'place' => 'tempat penetapan', 'source' => 'sumber', 'subject' => 'subjek', 'field' => 'bidang hukum',
            'description' => 'ringkasan', 'abstract' => 'abstrak', 'legal_basis_text' => 'dasar hukum',
            'relations_text' => 'relasi', 'note' => 'catatan', 'source_url' => 'tautan sumber', 'file' => 'berkas PDF',
        ]);

        $lines = fn (?string $t) => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $t)))) ?: null;
        $data['legal_basis'] = $lines($data['legal_basis_text'] ?? null);
        $data['relations'] = $lines($data['relations_text'] ?? null);
        $data['is_sample'] = $request->boolean('is_sample');
        $data['place'] = ($data['place'] ?? null) ?: 'Jayapura';
        unset($data['legal_basis_text'], $data['relations_text'], $data['file'], $data['proposal_id']);

        return $data;
    }

    private function storeFile(Document $doc, UploadedFile $file, Category $category): void
    {
        $base = $doc->slug ?: 'dokumen';
        $dir = Document::storageDir($category, (int) $doc->year);
        $name = $base.'.pdf';
        $disk = Storage::disk(Document::DISK);
        // Hindari menimpa berkas dokumen lain
        for ($i = 2; $disk->exists("$dir/$name") && "$dir/$name" !== $doc->file_path; $i++) {
            $name = "$base-$i.pdf";
        }
        $path = $file->storeAs($dir, $name, Document::DISK);

        $doc->file_path = $path;
        $doc->file_size = $file->getSize();
        $doc->pages = Document::countPdfPages($disk->path($path));
    }
}
