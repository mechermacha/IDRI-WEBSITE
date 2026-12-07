<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the first Super Admin and one Department Manager per department.
 * Set IDRI_ADMIN_EMAIL and IDRI_ADMIN_PASSWORD in .env before seeding.
 * Passwords are hashed; change them after the first login.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('IDRI_ADMIN_EMAIL', 'admin@idri.test');
        $password = env('IDRI_ADMIN_PASSWORD', 'ChangeMe-2026!');

        $admin = User::where('email', $email)->first() ?? new User();
        $admin->forceFill([
            'name' => 'IDRI Super Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'department_id' => null,
            'email_verified_at' => now(),
        ])->save();

        // Example managers so you can test department-limited access.
        foreach (Department::all() as $department) {
            $manager = User::where('email', "manager.{$department->slug}@idri.test")->first() ?? new User();
            $manager->forceFill([
                'name' => $department->name_en . ' Manager',
                'email' => "manager.{$department->slug}@idri.test",
                'password' => Hash::make($password),
                'role' => 'department_manager',
                'department_id' => $department->id,
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
