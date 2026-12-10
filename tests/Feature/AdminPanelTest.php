<?php

namespace Tests\Feature;

use App\Enums\ProposalStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Document;
use App\Models\Opd;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedMaster();
    }

    // ------------------------------------------------------------ login

    public function test_login_with_username(): void
    {
        $user = User::factory()->create(['username' => 'operator', 'password' => 'rahasia123']);

        $this->post(route('login.attempt'), ['username' => 'Operator', 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_login_rejects_wrong_password_and_inactive_user(): void
    {
        User::factory()->create(['username' => 'operator', 'password' => 'rahasia123']);
        User::factory()->inactive()->create(['username' => 'lama', 'password' => 'rahasia123']);

        $this->post(route('login.attempt'), ['username' => 'operator', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->post(route('login.attempt'), ['username' => 'lama', 'password' => 'rahasia123'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_deactivated_user_is_logged_out(): void
    {
        $this->actingAs(User::factory()->inactive()->create())->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    // ------------------------------------------------------------ peran

    public function test_operator_can_open_shared_pages_but_not_admin_pages(): void
    {
        $this->makeDocument();
        $op = User::factory()->create();

        foreach (['admin.dashboard', 'admin.documents.index', 'admin.documents.create', 'admin.proposals.index', 'admin.proposals.create', 'admin.posts.index', 'admin.posts.create', 'admin.messages.index', 'admin.profile', 'admin.guide'] as $r) {
            $this->actingAs($op)->get(route($r))->assertOk();
        }
        foreach (['admin.users.index', 'admin.categories.index', 'admin.post-categories.index', 'admin.opds.index', 'admin.settings'] as $r) {
            $this->actingAs($op)->get(route($r))->assertForbidden();
        }
        $this->actingAs($op)->get(route('admin.dashboard'))->assertDontSee(route('admin.users.index'));
    }

    public function test_admin_can_open_all_pages(): void
    {
        $admin = User::factory()->admin()->create();
        foreach (['admin.dashboard', 'admin.users.index', 'admin.users.create', 'admin.categories.index', 'admin.post-categories.index', 'admin.opds.index', 'admin.settings', 'admin.guide'] as $r) {
            $this->actingAs($admin)->get(route($r))->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.users.edit', $admin))->assertOk();
    }

    // ------------------------------------------------------------ dokumen

    public function test_operator_creates_document_with_pdf(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $cat = Category::where('code', 'PERDA')->first();

        $this->actingAs($op)->post(route('admin.documents.store'), [
            'category_id' => $cat->id, 'number' => '7', 'year' => 2026, 'title' => 'PERATURAN DAERAH TENTANG RETRIBUSI',
            'date' => '2026-03-01', 'status' => 'Berlaku', 'legal_basis_text' => "UU 1/2022\n\nUU 23/2014",
            'file' => UploadedFile::fake()->create('naskah.pdf', 50, 'application/pdf'),
        ])->assertRedirect(route('admin.documents.index'));

        $doc = Document::where('slug', 'perda-7-2026')->firstOrFail();
        $this->assertSame(['UU 1/2022', 'UU 23/2014'], $doc->legal_basis);
        $this->assertSame('dokumen/peraturan-daerah/2026/perda-7-2026.pdf', $doc->file_path);
        Storage::disk('public')->assertExists($doc->file_path);
        $this->assertSame($op->id, $doc->created_by);
    }

    public function test_document_validation_and_update_and_delete(): void
    {
        Storage::fake('public');
        $op = User::factory()->create();
        $doc = $this->makeDocument();

        $this->actingAs($op)->post(route('admin.documents.store'), ['title' => ''])->assertSessionHasErrors(['category_id', 'year', 'title', 'date']);

        $this->actingAs($op)->put(route('admin.documents.update', $doc), [
            'category_id' => $doc->category_id, 'number' => '2', 'year' => 2025, 'title' => 'JUDUL BARU',
            'date' => '2025-01-10', 'status' => 'Dicabut',
        ])->assertRedirect();
        $doc->refresh();
        $this->assertSame('perda-2-2025', $doc->slug);
        $this->assertSame('Dicabut', $doc->status->value);

        $this->actingAs($op)->delete(route('admin.documents.destroy', $doc))->assertRedirect();
        $this->assertModelMissing($doc);
    }

    public function test_rejects_non_pdf_upload(): void
    {
        $op = User::factory()->create();
        $cat = Category::first();
        $this->actingAs($op)->post(route('admin.documents.store'), [
            'category_id' => $cat->id, 'year' => 2026, 'title' => 'X', 'date' => '2026-01-01', 'status' => 'Berlaku',
            'file' => UploadedFile::fake()->create('virus.exe', 10),
        ])->assertSessionHasErrors('file');
    }

    // ------------------------------------------------------------ usulan

    public function test_proposal_flow_from_submission_to_publication(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $op = User::factory()->create(['name' => 'Petugas Hukum']);
        $opd = Opd::first();
        $cat = Category::where('code', 'PERWALI')->first();

        $this->actingAs($op)->post(route('admin.proposals.store'), [
            'opd_id' => $opd->id, 'category_id' => $cat->id, 'title' => 'Rancangan Perwali tentang Posyandu',
            'submitted_at' => now()->subHour()->format('Y-m-d\TH:i'),
            'file' => UploadedFile::fake()->create('draf.docx', 20),
        ])->assertRedirect();

        $p = Proposal::firstOrFail();
        $this->assertSame('USL-'.date('Y').'-001', $p->number);
        $this->assertSame(ProposalStatus::Diajukan, $p->status);
        Storage::disk('local')->assertExists($p->file_path);
        $this->actingAs($op)->get(route('admin.proposals.file', $p))->assertDownload('draf.docx');

        // Perlu Revisi wajib catatan; lompatan status tidak sah ditolak
        $this->actingAs($op)->post(route('admin.proposals.follow-up', $p), ['status' => 'Perlu Revisi'])->assertSessionHasErrors('note');
        $this->actingAs($op)->post(route('admin.proposals.follow-up', $p), ['status' => 'Ditetapkan'])->assertSessionHasErrors('status');

        $this->actingAs($op)->post(route('admin.proposals.follow-up', $p), ['status' => 'Dalam Pembahasan'])->assertRedirect();
        $this->actingAs($op)->post(route('admin.proposals.follow-up', $p), ['status' => 'Ditetapkan', 'note' => 'Disahkan'])->assertRedirect();
        $p->refresh();
        $this->assertSame(ProposalStatus::Ditetapkan, $p->status);
        $this->assertSame(3, $p->histories()->count());
        $this->assertSame('Petugas Hukum', $p->histories()->reorder()->latest('id')->value('actor'));

        // Final: tidak dapat diubah
        $this->actingAs($op)->get(route('admin.proposals.edit', $p))->assertRedirect(route('admin.proposals.show', $p));

        // Terbitkan → formulir dokumen terisi → simpan → tertaut
        $this->actingAs($op)->get(route('admin.proposals.publish', $p))->assertRedirect(route('admin.documents.create', ['usulan' => $p->id]));
        $this->actingAs($op)->get(route('admin.documents.create', ['usulan' => $p->id]))->assertOk()->assertSee('RANCANGAN PERWALI TENTANG POSYANDU');
        $this->actingAs($op)->post(route('admin.documents.store'), [
            'category_id' => $cat->id, 'number' => '9', 'year' => 2026, 'title' => 'PERATURAN WALIKOTA TENTANG POSYANDU',
            'date' => '2026-04-01', 'status' => 'Berlaku', 'proposal_id' => $p->id,
        ])->assertRedirect();
        $this->assertNotNull($p->fresh()->document_id);

        // Publik melihat riwayat
        $this->get(route('proposals.index'))->assertOk()->assertSee($p->number);
    }

    // ------------------------------------------------------------ pengguna

    public function test_admin_manages_operator_accounts(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Operator Bagian Hukum', 'username' => 'Hukum.Satu', 'role' => 'operator', 'is_active' => '1',
            'password' => 'sandi12345', 'password_confirmation' => 'sandi12345',
        ])->assertRedirect(route('admin.users.index'));

        $op = User::where('username', 'hukum.satu')->firstOrFail();
        $this->assertSame(Role::Operator, $op->role);

        $this->actingAs($admin)->put(route('admin.users.update', $op), [
            'name' => 'Operator Bagian Hukum', 'username' => 'hukum.satu', 'role' => 'operator', 'is_active' => '0',
        ])->assertRedirect();
        $this->assertFalse($op->fresh()->is_active);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $op))->assertRedirect();
        $this->assertModelMissing($op);
    }

    public function test_admin_cannot_demote_or_delete_self_and_last_admin_is_kept(): void
    {
        $admin = User::factory()->admin()->create(['username' => 'admin']);

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name, 'username' => 'admin', 'role' => 'operator', 'is_active' => '1',
        ])->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->isAdmin());

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));
        $this->assertModelExists($admin);

        // Admin lain tidak boleh menonaktifkan admin aktif terakhir... kecuali masih ada admin aktif lain
        $other = User::factory()->admin()->create();
        $this->actingAs($admin)->put(route('admin.users.update', $other), [
            'name' => $other->name, 'username' => $other->username, 'role' => 'operator', 'is_active' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertFalse($other->fresh()->isAdmin());
    }

    public function test_operator_cannot_manage_users(): void
    {
        $op = User::factory()->create();
        $this->actingAs($op)->post(route('admin.users.store'), [])->assertForbidden();
    }

    // ------------------------------------------------------------ master & profil

    public function test_category_in_use_cannot_be_deleted_and_can_be_reordered(): void
    {
        $admin = User::factory()->admin()->create();
        $this->makeDocument();
        $perda = Category::where('code', 'PERDA')->first();

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $perda));
        $this->assertModelExists($perda);

        $this->actingAs($admin)->post(route('admin.categories.move', [$perda, 'turun']));
        $this->assertSame('PERWALI', Category::ordered()->first()->code);
    }

    public function test_settings_update_shows_on_public_site(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'phone' => '(0967) 555111', 'email' => 'hukum@jayapurakota.go.id', 'address' => 'Kantor Walikota Jayapura',
        ])->assertRedirect();

        $this->get(route('home'))->assertSee('(0967) 555111')->assertSee('Kantor Walikota Jayapura');
    }

    public function test_change_own_password(): void
    {
        $user = User::factory()->create(['password' => 'lama12345']);

        $this->actingAs($user)->put(route('admin.profile.password'), [
            'current_password' => 'salah', 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
        ])->assertSessionHasErrorsIn('password', 'current_password');

        $this->actingAs($user)->put(route('admin.profile.password'), [
            'current_password' => 'lama12345', 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('baru12345', $user->fresh()->password));
    }

    public function test_messages_can_be_marked_read(): void
    {
        $op = User::factory()->create();
        $m = \App\Models\Message::create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 'Lainnya', 'body' => 'Halo']);

        $this->actingAs($op)->patch(route('admin.messages.read', $m))->assertRedirect();
        $this->assertNotNull($m->fresh()->read_at);
    }
    // ------------------------------------------------------------ media

    public function test_operator_writes_post_with_multiple_categories_and_images(): void
    {
        Storage::fake('public');
        $this->seedPostCategories();
        $op = User::factory()->create();
        $ids = PostCategory::whereIn('slug', ['berita', 'panduan'])->pluck('id')->all();

        $this->actingAs($op)->post(route('admin.posts.store'), ['title' => 'X', 'body' => 'Isi', 'status' => 'published'])
            ->assertSessionHasErrors('category_ids');

        $this->actingAs($op)->post(route('admin.posts.store'), [
            'title' => 'Panduan Unduh PDF', 'body' => 'Langkah unduh.', 'status' => 'published', 'category_ids' => $ids,
            'cover' => UploadedFile::fake()->image('sampul.jpg', 1280, 720),
            'images' => [UploadedFile::fake()->image('Langkah 1.png', 800, 500)],
        ])->assertRedirect();

        $post = Post::where('slug', 'panduan-unduh-pdf')->firstOrFail();
        $this->assertEqualsCanonicalizing($ids, $post->categories->modelKeys());
        $this->assertTrue($post->isPublished());
        $this->assertSame($op->id, $post->created_by);
        Storage::disk('public')->assertExists($post->cover_path);
        Storage::disk('public')->assertExists($post->mediaDir().'/langkah-1.png');
        $this->assertCount(1, $post->attachments());
        $this->actingAs($op)->get(route('admin.posts.edit', $post))->assertOk()->assertSee('langkah-1.png');

        // Ubah: jadi draf, satu kategori, hapus gambar lampiran
        $this->actingAs($op)->put(route('admin.posts.update', $post), [
            'title' => 'Panduan Unduh PDF', 'body' => 'Langkah unduh.', 'status' => 'draft', 'category_ids' => [$ids[0]],
        ])->assertRedirect();
        $this->assertFalse($post->fresh()->isPublished());
        $this->assertCount(1, $post->fresh()->categories);
        $this->actingAs($op)->delete(route('admin.posts.image.destroy', [$post, 'langkah-1.png']))->assertRedirect();
        Storage::disk('public')->assertMissing($post->mediaDir().'/langkah-1.png');

        $this->actingAs($op)->delete(route('admin.posts.destroy', $post))->assertRedirect();
        $this->assertModelMissing($post);
        Storage::disk('public')->assertMissing($post->cover_path);
    }

    public function test_admin_manages_post_categories(): void
    {
        $this->seedPostCategories();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.post-categories.store'), ['name' => 'Siaran Pers'])->assertRedirect();
        $this->assertDatabaseHas('post_categories', ['slug' => 'siaran-pers', 'sort_order' => 5]);

        $this->makePost([], ['berita']);
        $berita = PostCategory::where('slug', 'berita')->first();
        $this->actingAs($admin)->delete(route('admin.post-categories.destroy', $berita))->assertRedirect();
        $this->assertModelExists($berita);
        $this->actingAs(User::factory()->create())->post(route('admin.post-categories.store'), ['name' => 'Y'])->assertForbidden();
    }
}
