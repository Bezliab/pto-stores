<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@ptostores.com'], [
            'name'     => 'PTO Admin',
            'password' => bcrypt('password'),
            'role'     => 'admin',
            'is_active'=> true,
        ]);
    }
}
