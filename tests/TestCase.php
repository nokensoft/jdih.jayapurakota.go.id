<?php

namespace Tests;

use App\Enums\DocumentStatus;
use App\Models\Category;
use App\Models\Document;
use App\Models\Opd;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /** Kategori & OPD minimal untuk pengujian (tanpa seeder dokumen yang menyalin PDF). */
    protected function seedMaster(): void
    {
        foreach ([['PERDA', 'Peraturan Daerah'], ['PERWALI', 'Peraturan Walikota'], ['MONO', 'Monografi Hukum']] as $i => [$code, $name]) {
            Category::create(['code' => $code, 'name' => $name, 'sort_order' => $i + 1]);
        }
        Opd::create(['code' => 'DINKES', 'name' => 'Dinas Kesehatan']);
    }

    /** Kategori Media: Berita, Pengumuman, Artikel, Panduan. */
    protected function seedPostCategories(): void
    {
        foreach (['Berita', 'Pengumuman', 'Artikel', 'Panduan'] as $i => $name) {
            PostCategory::create(['name' => $name, 'slug' => strtolower($name), 'sort_order' => $i + 1]);
        }
    }

    /** Postingan Media; $categories = slug kategori. */
    protected function makePost(array $attrs = [], array $categories = ['berita']): Post
    {
        $post = Post::create(array_merge([
            'slug' => 'jdih-tampil-baru', 'title' => 'JDIH Tampil Baru', 'body' => "Isi **tebal** berita.\n\n<script>alert(1)</script>",
            'status' => Post::PUBLISHED, 'published_at' => now()->subDay(),
        ], $attrs));
        $post->categories()->sync(PostCategory::whereIn('slug', $categories)->pluck('id'));

        return $post;
    }

    protected function makeDocument(array $attrs = []): Document
    {
        $cat = Category::where('code', 'PERDA')->first();

        return Document::create(array_merge([
            'slug' => 'perda-1-2025', 'category_id' => $cat->id, 'number' => '1', 'year' => 2025,
            'title' => 'PERATURAN DAERAH TENTANG PAJAK DAERAH', 'date' => '2025-01-10',
            'status' => DocumentStatus::Berlaku, 'downloads' => 0,
        ], $attrs));
    }
}
