<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RumahSakitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rumahsakit')->insert([
            [
                'id' => '1',
                'nama' => 'rumahku sakit',
                'alamat' => 'jalan',
                'email' => 'mail@mail.com',
                'telepon' => '08123456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '2',
                'nama' => 'rumahku sehat',
                'alamat' => 'jalan 2',
                'email' => 'mail2@mail.com',
                'telepon' => '08987654321',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '3',
                'nama' => 'rumahku kenapa',
                'alamat' => 'jalan 3',
                'email' => 'mail3@mail.com',
                'telepon' => '08333333333',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
