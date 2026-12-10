<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Penghitung kunjungan yang membedakan:
 *  - views    = jumlah dilihat/dibaca (setiap kali halaman dibuka),
 *  - visitors = jumlah pengunjung unik (satu perangkat/IP dihitung sekali per dokumen/postingan).
 * IP tidak disimpan mentah: hanya hash HMAC (kunci aplikasi) di tabel visits.
 * Sekaligus mereset unduhan dokumen dan jumlah dibaca postingan menjadi 0 (data contoh lama).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->morphs('visitable');
            $table->string('ip_hash', 64);
            $table->timestamps();
            $table->unique(['visitable_type', 'visitable_id', 'ip_hash']);
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->unsignedInteger('views')->default(0)->after('downloads');
            $table->unsignedInteger('visitors')->default(0)->after('views');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->unsignedInteger('visitors')->default(0)->after('views');
        });

        DB::table('documents')->update(['downloads' => 0]);
        DB::table('posts')->update(['views' => 0]);
    }

    public function down(): void
    {
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn('visitors'));
        Schema::table('documents', fn (Blueprint $table) => $table->dropColumn(['views', 'visitors']));
        Schema::dropIfExists('visits');
    }
};
