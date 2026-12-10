<?php

namespace Tests\Feature;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedMaster();
    }

    public function test_public_pages_render(): void
    {
        $doc = $this->makeDocument();

        foreach (['home', 'profile', 'terms', 'privacy', 'status', 'documents.index', 'media.index', 'statistics', 'proposals.index', 'contact', 'login'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('documents.show', $doc))->assertOk()->assertSee('PAJAK DAERAH');
        $this->get(route('documents.index', ['kategori' => 'PERDA', 'q' => 'pajak']))->assertOk()->assertSee('PAJAK DAERAH');
        $this->get(route('documents.count', ['q' => 'pajak']))->assertOk()->assertJson(['count' => 1]);
    }

    public function test_topbar_has_no_login_button(): void
    {
        $this->get(route('home'))->assertOk()->assertDontSee('>Masuk<', false)->assertSee('Masuk Petugas');
    }

    public function test_home_hero_is_image_slider_without_video(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('images/hero-beranda.jpg')->assertSee('images/hero-jembatan.jpg')
            ->assertSeeInOrder(['images/hero-pelabuhan.jpg', 'images/hero-beranda.jpg', 'images/hero-jembatan.jpg'])->assertSee('heroSlider(3)', false)->assertSee('Tampilkan gambar 3')->assertSee('images/logo-kota-560.webp')->assertSee('hero-float')
            ->assertDontSee('youtube', false);
    }

    public function test_header_shows_head_of_legal_division(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Hellena Dawir, S.H., M.H.')->assertSee('Kepala Bagian Hukum')->assertSeeInOrder(['JDIH Kota Jayapura', 'Jaringan Dokumentasi dan Informasi Hukum', 'Bagian Hukum Sekretariat Daerah Kota Jayapura'])->assertSee('x-data="clock"', false)->assertSee(now()->translatedFormat('l, j F Y'))
            ->assertSee('images/kabag-hukum.jpg')
            ->assertSee('Dr. Abisai Rollo, S.H., M.H.')->assertSee('Wali Kota Jayapura')->assertSee('images/walikota.jpg')
            ->assertSee('Dr. Ir. H. Rustan Saru, M.M.')->assertSee('Wakil Wali Kota Jayapura')->assertSee('images/wakil-walikota.jpg');

        config(['jdih.header_official.name' => '']);
        $this->get(route('documents.index'))->assertOk()->assertDontSee('images/kabag-hukum.jpg');
    }

    public function test_login_page_hides_demo_accounts_unless_enabled(): void
    {
        config(['jdih.show_demo_accounts' => false]);
        $this->get(route('login'))->assertOk()->assertDontSee('Akun bawaan');

        config(['jdih.show_demo_accounts' => true]);
        $this->get(route('login'))->assertOk()->assertSee('Akun bawaan');

        $this->app['env'] = 'production';
        $this->get(route('login'))->assertOk()->assertDontSee('Akun bawaan');
    }

    public function test_download_counts_and_serves_pdf(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')->storeAs('dokumen/peraturan-daerah/2025', 'perda-1-2025.pdf', 'public');
        $doc = $this->makeDocument(['file_path' => $path]);

        $this->get(route('documents.download', $doc))->assertOk()->assertDownload();
        $this->assertSame(1, $doc->fresh()->downloads);
    }

    public function test_download_without_file_redirects(): void
    {
        $doc = $this->makeDocument();
        $this->get(route('documents.download', $doc))->assertRedirect();
        $this->assertSame(0, $doc->fresh()->downloads);
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Warga', 'email' => 'warga@example.com', 'subject' => Message::SUBJECTS[0], 'body' => 'Mohon salinan Perda pajak daerah.',
        ])->assertRedirect();

        $this->assertDatabaseHas('messages', ['email' => 'warga@example.com']);
    }

    public function test_contact_form_uses_custom_validation_with_server_messages(): void
    {
        // Formulir tanpa validasi bawaan browser
        $this->get(route('contact'))->assertOk()
            ->assertSee('novalidate', false)->assertSee('x-data="contactForm(', false)
            ->assertDontSee(' required', false);

        // Galat dari Laravel tampil per kolom dengan pesan kustom, isian lama dipertahankan
        $this->from(route('contact'))->followingRedirects()->post(route('contact.store'), [
            'name' => 'Yo', 'email' => 'abc@', 'subject' => 'Lainnya-tidak-valid', 'body' => 'Halo',
        ])->assertOk()
            ->assertSee('Nama lengkap minimal 3 karakter.')
            ->assertSee('Format email belum benar, contoh: nama@domain.com.')
            ->assertSee('Pilih perihal dari daftar yang tersedia.')
            ->assertSee('Pesan minimal 10 karakter.')
            ->assertSee('id="err-email"', false);

        $this->assertDatabaseCount('messages', 0);
    }

    // ------------------------------------------------------------ kunjungan (pengunjung unik vs dilihat)

    public function test_document_visits_count_views_and_unique_visitors_per_ip(): void
    {
        $doc = $this->makeDocument();
        $url = route('documents.show', $doc);
        $ip = fn (string $a) => $this->withServerVariables(['REMOTE_ADDR' => $a]);

        $ip('10.0.0.1')->get($url)->assertOk();
        $ip('10.0.0.1')->get($url)->assertOk();          // perangkat sama: dilihat +1, pengunjung tetap
        $ip('10.0.0.2')->get($url)->assertOk()->assertSee('Pengunjung')->assertSee('Dilihat');

        $doc->refresh();
        $this->assertSame(3, $doc->views);
        $this->assertSame(2, $doc->visitors);
        $this->assertDatabaseCount('visits', 2);
        $this->assertDatabaseMissing('visits', ['ip_hash' => '10.0.0.1']); // IP tidak disimpan mentah

        // Bot / pratinjau tautan tidak dihitung; updated_at tidak berubah karena kunjungan
        $before = $doc->updated_at;
        $this->withHeader('User-Agent', 'facebookexternalhit/1.1')->get($url)->assertOk();
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1)')->get($url)->assertOk();
        $doc->refresh();
        $this->assertSame(3, $doc->views);
        $this->assertEquals($before, $doc->updated_at);
    }

    public function test_post_visits_are_unique_per_ip_and_staff_not_counted(): void
    {
        $this->seedPostCategories();
        $post = $this->makePost();
        $url = route('media.show', $post);

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5'])->get($url)->assertOk();
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5'])->get($url)->assertOk()->assertSee('1 pengunjung');
        $this->actingAs(\App\Models\User::factory()->create())->get($url)->assertOk();   // petugas yang masuk tidak dihitung

        $post->refresh();
        $this->assertSame(2, $post->views);
        $this->assertSame(1, $post->visitors);

        // Hapus postingan → jejak kunjungan ikut terhapus
        $post->delete();
        $this->assertDatabaseCount('visits', 0);
    }

    // ------------------------------------------------------------ footer, CTA & tombol kontak

    public function test_footer_area_has_related_links_portal_cta_and_floating_contact(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Tautan Terkait')
            ->assertSee('https://jdihn.go.id/', false)->assertSee('https://jdih.mahkamahagung.go.id/', false)->assertSee('https://peraturan.bpk.go.id/', false)
            ->assertSee('Pemerintah Kota Jayapura')->assertSee('Kunjungi portal resmi Pemerintah Kota Jayapura (jayapurakota.go.id)')->assertDontSee('Kunjungi Portal<')
            ->assertSee('x-data="contactFloat(', false)->assertSee('Butuh bantuan? Hubungi kami')
            ->assertDontSee('Status Sistem');

        // Di halaman Kontak sendiri tombol mengambang tidak ditampilkan
        $this->get(route('contact'))->assertOk()->assertDontSee('x-data="contactFloat(', false);
    }

    // ------------------------------------------------------------ SEO & berbagi (detail produk hukum)

    public function test_document_detail_has_seo_meta_structured_data_and_share_buttons(): void
    {
        $doc = $this->makeDocument(['subject' => 'Pajak']);
        $url = route('documents.show', $doc);

        $res = $this->get($url)->assertOk()
            ->assertSee('<link rel="canonical" href="'.$url.'">', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('images/og-produk-hukum.jpg')
            ->assertSee('Produk Hukum Kota Jayapura — Peraturan Daerah Nomor 1 Tahun 2025')
            ->assertSee('Status: Berlaku, ditetapkan 10 Januari 2025.')
            ->assertSee('index, follow, max-image-preview:large')
            ->assertSee('<meta property="article:section" content="Peraturan Daerah">', false)
            ->assertSee('Bagikan Dokumen')
            ->assertSee('https://wa.me/?text=', false)->assertSee('https://www.facebook.com/sharer/sharer.php?u='.urlencode($url), false)
            ->assertSee('https://twitter.com/intent/tweet', false)->assertSee('https://t.me/share/url', false);

        // JSON-LD valid: Legislation (berlaku) + BreadcrumbList
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $res->getContent(), $m);
        $ld = array_map(fn ($j) => json_decode($j, true, flags: JSON_THROW_ON_ERROR), $m[1]);
        $this->assertSame(['Legislation', 'BreadcrumbList'], array_column($ld, '@type'));
        $this->assertSame('Peraturan Daerah Nomor 1 Tahun 2025', $ld[0]['legislationIdentifier']);
        $this->assertSame('https://schema.org/InForce', $ld[0]['legislationLegalForce']);
        $this->assertSame('2025-01-10', $ld[0]['legislationDate']);
        $this->assertCount(4, $ld[1]['itemListElement']);
    }

    public function test_sample_documents_are_noindex_and_left_out_of_sitemap(): void
    {
        $real = $this->makeDocument();
        $sample = $this->makeDocument(['slug' => 'sk-contoh', 'number' => '9', 'is_sample' => true, 'title' => 'CONTOH']);

        $this->get(route('documents.show', $sample))->assertOk()->assertSee('noindex, follow');
        $this->get(route('sitemap'))->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('documents.show', $real).'</loc>', false)
            ->assertDontSee(route('documents.show', $sample))
            ->assertSee('<loc>'.route('media.index').'</loc>', false);
    }

    // ------------------------------------------------------------ media

    public function test_media_lists_published_posts_with_multiple_categories(): void
    {
        $this->seedPostCategories();
        $this->makePost([], ['berita', 'pengumuman']);
        $this->makePost(['slug' => 'draf', 'title' => 'Draf Rahasia', 'status' => 'draft']);
        $this->makePost(['slug' => 'nanti', 'title' => 'Terjadwal Besok', 'published_at' => now()->addDay()]);
        $this->makePost(['slug' => 'artikel-hukum', 'title' => 'Artikel Hukum Daerah'], ['artikel']);

        $this->get(route('media.index'))->assertOk()
            ->assertSee('JDIH Tampil Baru')->assertSee('Artikel Hukum Daerah')
            ->assertDontSee('Draf Rahasia')->assertDontSee('Terjadwal Besok');

        // Satu postingan muncul di setiap kategorinya
        $this->get(route('media.index', ['kategori' => 'berita']))->assertSee('JDIH Tampil Baru')->assertDontSee('Artikel Hukum Daerah');
        $this->get(route('media.index', ['kategori' => 'pengumuman']))->assertSee('JDIH Tampil Baru');
        $this->get(route('media.index', ['q' => 'hukum daerah']))->assertSee('Artikel Hukum Daerah')->assertDontSee('JDIH Tampil Baru');
        $this->get(route('home'))->assertSee('Media Terbaru')->assertSee('Postingan Terbaru')->assertSee('JDIH Tampil Baru');

        // Sidebar "Postingan Terbaru" di bawah Kategori Hukum pada daftar produk hukum (hanya yang terbit)
        $this->get(route('documents.index'))->assertOk()
            ->assertSee('Postingan Terbaru')->assertSee('JDIH Tampil Baru')->assertDontSee('Draf Rahasia');
    }

    public function test_media_show_renders_markdown_safely_and_counts_views(): void
    {
        $this->seedPostCategories();
        $post = $this->makePost();

        $this->get(route('media.show', $post))->assertOk()
            ->assertSee('<strong>tebal</strong>', false)->assertDontSee('<script>alert(1)</script>', false);
        $this->assertSame(1, $post->fresh()->views);
    }

    public function test_draft_post_hidden_from_public_but_previewable_by_staff(): void
    {
        $this->seedPostCategories();
        $post = $this->makePost(['status' => 'draft']);

        $this->get(route('media.show', $post))->assertNotFound();
        $this->actingAs(\App\Models\User::factory()->create())->get(route('media.show', $post))->assertOk()->assertSee('Pratinjau petugas');
        $this->assertSame(0, $post->fresh()->views);
    }

    // ------------------------------------------------------------ statistik

    public function test_statistics_page_shows_charts_and_tables(): void
    {
        $this->makeDocument(['downloads' => 15]);
        $this->makeDocument(['slug' => 'perda-2-2023', 'number' => '2', 'year' => 2023, 'date' => '2023-02-01', 'status' => 'Dicabut', 'title' => 'PERDA RETRIBUSI']);
        $perwali = \App\Models\Category::where('code', 'PERWALI')->first();
        $this->makeDocument(['slug' => 'perwali-1-2025', 'category_id' => $perwali->id, 'title' => 'PERWALI TARIF', 'downloads' => 4]);

        $res = $this->get(route('statistics'))->assertOk()
            ->assertSee('data-chart', false)->assertSee('Jumlah per Tahun Penetapan')
            ->assertSee('PERATURAN DAERAH TENTANG PAJAK DAERAH');
        // Rentang tahun lengkap: 2024 (tanpa dokumen) tetap muncul
        $res->assertSee('2023–2025')->assertSeeInOrder(['2025', '2024', '2023']);
        $this->assertSame(3, $res->viewData('summary')['total']);
        $this->assertSame(19, $res->viewData('summary')['downloads']);
        $this->assertSame(1, $res->viewData('byStatus')->firstWhere('status', 'Dicabut')['total']);

        $filtered = $this->get(route('statistics', ['kategori' => 'PERWALI']))->assertOk();
        $this->assertSame(1, $filtered->viewData('summary')['total']);
    }

    public function test_legacy_html_urls_redirect(): void
    {
        $this->get('/dokumen.html?kategori=PERDA')->assertRedirect(route('documents.index', ['kategori' => 'PERDA']))->assertStatus(301);
        $this->get('/login.html')->assertRedirect(route('login'));
    }
}
