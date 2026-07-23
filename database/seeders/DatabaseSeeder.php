<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(['email' => 'ahmed.alfaqih.dev@gmail.com'], [
            'name' => 'Ahmed Mahmoud Ali Al-Faqih',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        PortfolioSeeder::run();
    }
}
