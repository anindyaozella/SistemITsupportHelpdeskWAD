<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Technician;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@helpdesk.test'], [
            'name' => 'Admin',
            'password' => Hash::make('password123'),
        ]);

        $data = [
            ['IT-001', 'Andi Pratama', 'IT Infrastructure', 'Network', '081234567801'],
            ['IT-002', 'Sinta Maharani', 'IT Support', 'Hardware', '081234567802'],
            ['IT-003', 'Raka Wijaya', 'IT Application', 'Database', '081234567803'],
        ];

        foreach ($data as $item) {
            Technician::updateOrCreate(['kode' => $item[0]], [
                'nama' => $item[1], 'departemen' => $item[2],
                'keahlian' => $item[3], 'telepon' => $item[4], 'status' => 'Aktif'
            ]);
        }
    }
}
