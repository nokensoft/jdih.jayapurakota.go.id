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

        foreach (['home', 'profile', 'terms', 'privacy', 'status', 'documents.index', 'proposals.index', 'contact', 'login'] as $route) {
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

    public function test_legacy_html_urls_redirect(): void
    {
        $this->get('/dokumen.html?kategori=PERDA')->assertRedirect(route('documents.index', ['kategori' => 'PERDA']))->assertStatus(301);
        $this->get('/login.html')->assertRedirect(route('login'));
    }
}
