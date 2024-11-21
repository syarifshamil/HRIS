<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'HRD']);
        Role::create(['name' => 'Manager Divisi']);
        Role::create(['name' => 'Karyawan']);
        Role::create(['name' => 'Pelamar']);
    }
}
