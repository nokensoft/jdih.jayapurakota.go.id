<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Kategori Media (khusus admin). Urutan = urutan tab filter di halaman Media. */
class PostCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.post-categories.index', [
            'categories' => PostCategory::ordered()->withCount('posts')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) PostCategory::max('sort_order') + 1;
        PostCategory::create($data);

        return back()->with('toast', "Kategori media {$data['name']} ditambahkan.");
    }

    public function update(Request $request, PostCategory $postCategory): RedirectResponse
    {
        $postCategory->update($this->validated($request, $postCategory));

        return back()->with('toast', 'Kategori media diperbarui.');
    }

    public function move(PostCategory $postCategory, string $direction): RedirectResponse
    {
        $list = PostCategory::ordered()->get()->values();
        $i = $list->search(fn ($c) => $c->is($postCategory));
        $j = $direction === 'naik' ? $i - 1 : $i + 1;

        if ($j >= 0 && $j < $list->count()) {
            DB::transaction(function () use ($list, $i, $j) {
                [$list[$i], $list[$j]] = [$list[$j], $list[$i]];
                foreach ($list as $pos => $c) {
                    $c->update(['sort_order' => $pos + 1]);
                }
            });
        }

        return back();
    }

    public function destroy(PostCategory $postCategory): RedirectResponse
    {
        if ($postCategory->posts()->exists()) {
            return back()->with('toast', 'Kategori masih dipakai postingan sehingga tidak dapat dihapus.');
        }
        $postCategory->delete();

        return back()->with('toast', "Kategori media {$postCategory->name} dihapus.");
    }

    private function validated(Request $request, ?PostCategory $category = null): array
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('post_categories')->ignore($category?->id)],
        ], [], ['name' => 'nama', 'slug' => 'slug']);
    }
}
