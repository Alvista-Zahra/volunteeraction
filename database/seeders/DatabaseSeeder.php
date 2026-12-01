<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hanya data acuan. Event dan pengguna diisi lewat aplikasi.
        $this->call(KategoriSeeder::class);
    }
}
