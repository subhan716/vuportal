<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Str::password(20, symbols: false);

        $user = User::firstOrCreate(
            ['email' => 'admin@cci.edu.pk'],
            [
                'name' => 'CCI Super Admin',
                'password' => Hash::make($password),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        if ($user->wasRecentlyCreated) {
            $this->command?->warn("Admin password for {$user->email}: {$password}");
        }
    }
}
