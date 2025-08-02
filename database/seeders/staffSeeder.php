<?php

namespace Database\Seeders;

use App\Models\staff;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class staffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        staff::create([
            'nik' => '12345',
            'departemen_id' => '1',
            'nama_lengkap' => 'Ucup',
            'foto' => '12345.jpg',
            'jabatan' => 'staff',
            'telepon' => '08123456789',
            'email' => 'ucup@gmail.com',
            'password' => Hash::make('password'),
        ]);

        staff::create([
            'nik' => '12346',
            'departemen_id' => '2',
            'nama_lengkap' => 'Wati',
            'jabatan' => 'staff',
            'telepon' => '08123456780',
            'email' => 'wati@gmail.com',
            'password' => Hash::make('password'),
        ]);

        staff::create([
            'nik' => '12347',
            'departemen_id' => '3',
            'nama_lengkap' => 'Mawar',
            'jabatan' => 'staff',
            'telepon' => '08123456781',
            'email' => 'mawar@gmail.com',
            'password' => Hash::make('password'),
        ]);
    }
}
