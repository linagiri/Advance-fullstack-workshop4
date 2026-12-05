<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Create (or update) the administrator account.
     *
     * Email:    admin@example.com
     * Password: Admin@123
     */
    public function run(): void
    {
        // Look the admin up by email only, so running the seeder twice
        // updates the same account instead of failing on a duplicate email.
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@123'),
            ]
        );

        // "role" is not mass assignable (so nobody can register as admin),
        // so it is set directly here, in trusted code.
        $admin->role = 'admin';
        $admin->save();
    }
}
