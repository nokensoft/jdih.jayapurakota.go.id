<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Kategori produk hukum (khusus admin). Urutan = urutan submenu "Produk Hukum" di situs. */
class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::ordered()->withCount(['documents', 'proposals'])->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) Category::max('sort_order') + 1;
        Category::create($data);

        return back()->with('toast', "Kategori {$data['name']} ditambahkan.");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return back()->with('toast', 'Kategori diperbarui.');
    }

    public function move(Category $category, string $direction): RedirectResponse
    {
        $list = Category::ordered()->get()->values();
        $i = $list->search(fn ($c) => $c->is($category));
        $j = $direction === 'naik' ? $i - 1 : $i + 1;

        if ($j >= 0 && $j < $list->count()) {
            DB::transaction(function () use ($list, $i, $j) {
                [$a, $b] = [$list[$i], $list[$j]];
                $list[$i] = $b;
                $list[$j] = $a;
                foreach ($list as $pos => $c) {
                    $c->update(['sort_order' => $pos + 1]);
                }
            });
        }

        return back();
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->documents()->exists() || $category->proposals()->exists()) {
            return back()->with('toast', 'Kategori masih dipakai dokumen atau usulan sehingga tidak dapat dihapus.');
        }
        $category->delete();

        return back()->with('toast', "Kategori {$category->name} dihapus.");
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $request->merge(['code' => Str::upper(trim((string) $request->input('code')))]);

        return $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('categories')->ignore($category?->id)],
            'name' => ['required', 'string', 'max:100'],
        ], ['code.regex' => 'Kode hanya boleh huruf kapital, angka, garis bawah, atau tanda hubung.'], ['code' => 'kode', 'name' => 'nama']);
    }
}
