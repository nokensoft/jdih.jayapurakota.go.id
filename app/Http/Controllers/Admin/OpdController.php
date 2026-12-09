<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Daftar OPD pengusul produk hukum (khusus admin). */
class OpdController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        return view('admin.opds.index', [
            'opds' => Opd::withCount('proposals')
                ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")))
                ->orderBy('name')->get(),
            'q' => $q,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $opd = Opd::create($this->validated($request));

        return back()->with('toast', "OPD {$opd->name} ditambahkan.");
    }

    public function update(Request $request, Opd $opd): RedirectResponse
    {
        $opd->update($this->validated($request, $opd));

        return back()->with('toast', 'Data OPD diperbarui.');
    }

    public function destroy(Opd $opd): RedirectResponse
    {
        if ($opd->proposals()->exists()) {
            return back()->with('toast', 'OPD masih memiliki usulan sehingga tidak dapat dihapus.');
        }
        $opd->delete();

        return back()->with('toast', "OPD {$opd->name} dihapus.");
    }

    private function validated(Request $request, ?Opd $opd = null): array
    {
        $request->merge(['code' => Str::upper(trim((string) $request->input('code')))]);

        return $request->validate([
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('opds')->ignore($opd?->id)],
            'name' => ['required', 'string', 'max:150'],
        ], ['code.regex' => 'Kode hanya boleh huruf kapital, angka, garis bawah, atau tanda hubung.'], ['code' => 'singkatan', 'name' => 'nama OPD']);
    }
}
