<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $userRole = Role::firstOrCreate(
            ['name' => 'user'],
            ['description' => 'Standard Customer']
        );

        $normalUser = User::updateOrCreate(
            ['email' => 'user@mysite.com'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make(env('SEED_USER_PASSWORD', 'user123')),
            ]
        );

        $normalUser->roles()->syncWithoutDetaching([
            $userRole->id,
        ]);
    }
}
