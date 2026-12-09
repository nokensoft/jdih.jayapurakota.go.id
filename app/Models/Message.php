<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Pesan dari formulir halaman Kontak. */
class Message extends Model
{
    protected $fillable = ['name', 'email', 'subject', 'body', 'read_at', 'ip'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public const SUBJECTS = [
        'Permintaan dokumen hukum',
        'Pertanyaan produk hukum',
        'Usulan produk hukum OPD',
        'Masukan untuk situs',
        'Lainnya',
    ];
}
