<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'acong',
            'email' => 'acong@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'irfan',
            'email' => 'irfan@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'bolang',
            'email' => 'bolang@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'iko',
            'email' => 'iko@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'oyo',
            'email' => 'oyo@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif'
        ]);

        User::create([
            'name' => 'coco',
            'email' => 'guru1@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'lalalal',
            'email' => 'guru2@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'lalalal',
            'email' => 'guru3@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'status' => 'aktif'
        ]);

        User::create([
            'name' => 'Siswa 1',
            'email' => 'siswa1@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'Siswa 2',
            'email' => 'siswa2@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'status' => 'aktif'
        ]);
        User::create([
            'name' => 'Siswa 3',
            'email' => 'siswa3@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'status' => 'aktif'
        ]);
    }
}