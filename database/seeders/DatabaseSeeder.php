<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data demo hanya dibuat di environment local. Di produksi, buat akun admin
     * lewat `php artisan tinker` atau antarmuka, JANGAN memakai password demo.
     */
    public function run(): void
    {
        if (app()->environment('local', 'testing')) {
            $this->call(BkDemoSeeder::class);
        }
    }
}
