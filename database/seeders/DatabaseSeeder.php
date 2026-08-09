<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        AdminUser::updateOrCreate(
            ['email' => 'admin@sivil.go.id'],
            [
                'name' => 'Admin SIVIL',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}
