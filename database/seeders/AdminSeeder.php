<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kumpulan data 3 Operator Admin SPKT
        $admins = [
            [
                'nik' => '1111111111111111', // 16 Digit NIK khusus admin 1
                'name' => 'Admin SPKT 1',
                'no_telepon' => '081111111111',
                'email' => 'admin1@polres-sukabumikota.go.id',
                'password' => Hash::make('adminspkt123'), // Password default
                'role' => 'admin',
            ],
            [
                'nik' => '2222222222222222', // 16 Digit NIK khusus admin 2
                'name' => 'Admin SPKT 2',
                'no_telepon' => '082222222222',
                'email' => 'admin2@polres-sukabumikota.go.id',
                'password' => Hash::make('adminspkt123'),
                'role' => 'admin',
            ],
            [
                'nik' => '3333333333333333', // 16 Digit NIK khusus admin 3
                'name' => 'Admin SPKT 3',
                'no_telepon' => '083333333333',
                'email' => 'admin3@polres-sukabumikota.go.id',
                'password' => Hash::make('adminspkt123'),
                'role' => 'admin',
            ]
        ];

        // Eksekusi penyimpanan ke database
        foreach ($admins as $admin) {
            // Cek agar tidak terjadi duplikat jika seeder dijalankan 2 kali
            if (User::where('nik', $admin['nik'])->count() == 0) {
                User::create($admin);
            }
        }
    }
}