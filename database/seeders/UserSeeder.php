<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun awal. Kata sandi bawaan dapat diatur lewat .env (JDIH_ADMIN_PASSWORD, JDIH_OPERATOR_PASSWORD)
     * dan WAJIB diganti setelah instalasi produksi.
     */
    public function run(): void
    {
        User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Administrator JDIH',
            'email' => 'admin@jdih.jayapurakota.go.id',
            'password' => config('jdih.seed_admin_password'),
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        User::firstOrCreate(['username' => 'operator'], [
            'name' => 'Operator Bagian Hukum',
            'email' => 'operator@jdih.jayapurakota.go.id',
            'password' => config('jdih.seed_operator_password'),
            'role' => Role::Operator,
            'is_active' => true,
        ]);
    }
}
