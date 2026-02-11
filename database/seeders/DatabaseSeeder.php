<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create only the admin user; you will add others manually.
        User::factory()->create([
            'name' => 'مدير النظام',
            'email' => 'admin@datainsight.com.sa',
            'role' => 'admin',
            'password' => 'password', // casts() will hash
            'must_change_password' => true,
        ]);
    }
}
