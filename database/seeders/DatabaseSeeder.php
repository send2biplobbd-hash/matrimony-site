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
        $this->call(MatrimonySeeder::class);
        $this->call(OwnerSeeder::class);
        $this->call(ChatSeeder::class);
    }
}
