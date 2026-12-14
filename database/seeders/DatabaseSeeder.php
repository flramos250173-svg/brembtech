<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo accounts through registration so Firebase Authentication
        // and the Laravel role records stay linked. Never seed a known password.
    }
}
