<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // Pemanggilan ini akan menjalankan AdminSeeder
        // untuk membuat akun admin default.
        $this->call([
        AdminSeeder::class,
        PaymentMethodSeeder::class, // Tambahkan ini
        ]);
    }
}