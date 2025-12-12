<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada
        $adminExists = User::where('email', 'admin@unai.edu')->exists();

        if (!$adminExists) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@unai.edu',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]);

            $this->command->info('Admin user berhasil dibuat!');
            $this->command->info('Email: admin@unai.edu');
            $this->command->info('Password: 12345678');
        } else {
            $this->command->info('Admin user sudah ada.');
        }
    }
}




