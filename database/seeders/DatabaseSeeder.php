<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\{Category, MenuItem, Table};
use Illuminate\Support\Str;
 
class DatabaseSeeder extends \Illuminate\Database\Seeder
{
    public function run(): void
    {
        // ── Admin user ──
        \App\Models\User::create([
            'name'     => 'Admin',
            'email'    => 'admin@foodorder.com',
            'password' => bcrypt('admin123'),
        ]);
    }
}
