<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Kelola Media (admin & operator): berita, pengumuman, artikel, panduan.
 * Satu postingan minimal satu kategori. Sampul & gambar lampiran disimpan di disk "public" → media/<id>/.
 */
class PostController extends Controller
{
    private const IMAGE_RULE = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

    public function index(Request $request): View
    {
        $f = [
            'q' => trim((string) $request->query('q')),
            'kategori' => $request->query('kategori'),
            'status' => in_array($request->query('status'), ['terbit', 'terjadwal', 'draf'], true) ? $request->query('status') : null,
        ];

        $posts = Post::with('categories', 'creator')
            ->search($f['q'])
            ->when($f['kategori'], fn ($q, $slug) => $q->whereHas('categories', fn ($c) => $c->where('slug', $slug)))
            ->when($f['status'] === 'terbit', fn ($q) => $q->published())
            ->when($f['status'] === 'terjadwal', fn ($q) => $q->where('status', Post::PUBLISHED)->where('published_at', '>', now()))
            ->when($f['status'] === 'draf', fn ($q) => $q->where('status', Post::DRAFT))
            ->orderByRaw('published_at is null desc')->latestFirst()
            ->paginate(10)->withQueryString();

        return view('admin.posts.index', ['posts' => $posts, 'f' => $f, 'categories' => PostCategory::ordered()->get()]);
    }

    public function create(): View
    {
        return $this->form(new Post(['status' => Post::PUBLISHED, 'published_at' => now()]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $post = new Post($data);
        $post->slug = Post::makeSlug($data['title']);
        $post->created_by = $post->updated_by = $request->user()->id;
        $post->save();
        $post->categories()->sync($data['category_ids']);
        $this->storeImages($request, $post);

        return redirect()->route('admin.posts.edit', $post)
            ->with('toast', 'Postingan "'.Str::limit($post->title, 60).'" disimpan. Gambar lampiran dapat disisipkan ke isi.');
    }

    public function edit(Post $post): View
    {
        return $this->form($post->load('categories'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request, $post);

        $post->fill($data);
        if ($post->isDirty('title') && $request->boolean('regenerate_slug')) {
            $post->slug = Post::makeSlug($data['title'], $post->id);
        }
        $post->updated_by = $request->user()->id;
        if ($request->boolean('remove_cover') && $post->cover_path) {
            Storage::disk(Post::DISK)->delete($post->cover_path);
            $post->cover_path = null;
        }
        $post->save();
        $post->categories()->sync($data['category_ids']);
        $this->storeImages($request, $post);

        return redirect()->route('admin.posts.edit', $post)->with('toast', 'Perubahan postingan disimpan.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Storage::disk(Post::DISK)->deleteDirectory($post->mediaDir());
        $title = $post->title;
        $post->delete();

        return redirect()->route('admin.posts.index')->with('toast', 'Postingan "'.Str::limit($title, 60).'" dihapus.');
    }

    /** Hapus satu gambar lampiran. */
    public function destroyImage(Post $post, string $name): RedirectResponse
    {
        $path = $post->mediaDir().'/'.basename($name);
        abort_if($path === $post->cover_path, 422);
        Storage::disk(Post::DISK)->delete($path);

        return redirect()->route('admin.posts.edit', $post)->with('toast', 'Gambar '.basename($name).' dihapus. Hapus juga sisipannya dari isi bila ada.');
    }

    // ------------------------------------------------------------------

    private function form(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'categories' => PostCategory::ordered()->get(),
        ]);
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:100000'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['integer', Rule::exists('post_categories', 'id')],
            'status' => ['required', Rule::in([Post::DRAFT, Post::PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'cover' => ['nullable', ...self::IMAGE_RULE],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => self::IMAGE_RULE,
        ], [
            'category_ids.required' => 'Pilih minimal satu kategori.',
        ], [
            'title' => 'judul', 'excerpt' => 'ringkasan', 'body' => 'isi', 'category_ids' => 'kategori',
            'published_at' => 'tanggal terbit', 'cover' => 'gambar sampul', 'images' => 'gambar lampiran', 'images.*' => 'gambar lampiran',
        ]);

        // Terbit tanpa tanggal = sekarang
        if ($data['status'] === Post::PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = $post?->published_at ?? now();
        }
        unset($data['cover'], $data['images']);

        return $data;
    }

    /** Simpan sampul (ganti yang lama) dan gambar lampiran baru ke media/<id>/. */
    private function storeImages(Request $request, Post $post): void
    {
        $disk = Storage::disk(Post::DISK);

        if ($file = $request->file('cover')) {
            $old = $post->cover_path;
            $post->cover_path = $this->putImage($file, $post, 'sampul');
            $post->save();
            if ($old && $old !== $post->cover_path) {
                $disk->delete($old);
            }
        }
        foreach ((array) $request->file('images', []) as $file) {
            $this->putImage($file, $post);
        }
    }

    private function putImage(UploadedFile $file, Post $post, ?string $prefix = null): string
    {
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $base = $prefix ?? (Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'gambar');
        $name = Str::limit($base, 60, '').'.'.$ext;
        $disk = Storage::disk(Post::DISK);
        for ($i = 2; $disk->exists($post->mediaDir().'/'.$name); $i++) {
            $name = Str::limit($base, 60, '')."-$i.$ext";
        }

        return $file->storeAs($post->mediaDir(), $name, Post::DISK);
    }
}
