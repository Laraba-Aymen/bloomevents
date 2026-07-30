<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Admin::firstOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@bloomevents.dz',
                'password' => Hash::make('admin123'),
                'fullName' => 'مدير الموقع',
                'role' => 'admin',
            ]
        );
    }
}
