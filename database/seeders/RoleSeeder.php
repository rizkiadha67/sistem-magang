<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'admin_kampus',
            'admin_prodi',
            'dosen_pembimbing',
            'mahasiswa',
            'mitra',
            'supervisor_mitra',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $admin = User::firstOrCreate(
        ['email' => 'admin@kampus.com'],
        [
            'name' => 'Admin Kampus',
            'password' => bcrypt('password'),
        ]
        );

        $admin->assignRole('admin_kampus');
    }
}
