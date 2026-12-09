<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pengaturan situs (kontak di topbar/footer, dll.) — pasangan kunci/nilai
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Kategori produk hukum (urutan = urutan submenu "Produk Hukum")
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();   // PERDA, PERWALI, ...
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Organisasi Perangkat Daerah pengusul produk hukum
        Schema::create('opds', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->timestamps();
        });

        // Produk hukum
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();            // mis. perda-30-2024 (dipakai di URL)
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('number', 100)->nullable();
            $table->unsignedSmallInteger('year')->index();
            $table->text('title');
            $table->date('date')->index();                 // tanggal penetapan
            $table->date('date_promulgated')->nullable();  // tanggal pengundangan
            $table->date('date_effective')->nullable();    // tanggal berlaku
            $table->string('place', 100)->default('Jayapura');
            $table->string('source')->nullable();          // Lembaran/Berita Daerah
            $table->string('subject')->nullable();
            $table->string('field')->nullable();           // bidang hukum
            $table->string('status', 20)->default('Berlaku')->index(); // Berlaku | Diubah | Dicabut
            $table->text('description')->nullable();       // ringkasan
            $table->longText('abstract')->nullable();      // abstrak / menimbang
            $table->json('legal_basis')->nullable();       // dasar hukum (daftar)
            $table->json('relations')->nullable();         // relasi antarperaturan (daftar teks)
            $table->text('note')->nullable();              // catatan
            $table->string('file_path')->nullable();       // path di disk "public"
            $table->unsignedBigInteger('file_size')->nullable();
            $table->unsignedInteger('pages')->nullable();
            $table->unsignedInteger('downloads')->default(0);
            $table->string('source_url')->nullable();      // sumber metadata (mis. JDIH BPK)
            $table->boolean('is_sample')->default(false);  // dokumen contoh (belum ada naskah asli)
            $table->boolean('is_legacy')->default(false);  // diimpor dari arsip JDIH lama
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Usulan produk hukum dari OPD (dicatat & diproses petugas Bagian Hukum)
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->nullable()->unique(); // USL-2026-001
            $table->foreignId('opd_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->text('title');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();       // path di disk "local" (privat)
            $table->string('file_name')->nullable();       // nama berkas asli
            $table->string('status', 30)->default('Diajukan')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('document_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_sample')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Riwayat proses usulan (linimasa publik)
        Schema::create('proposal_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30);
            $table->text('note')->nullable();
            $table->string('actor')->nullable();           // nama pencatat (tetap ada walau akun dihapus)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->nullable();
        });

        // Pesan dari halaman Kontak
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('proposal_histories');
        Schema::dropIfExists('proposals');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('opds');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('settings');
    }
};
