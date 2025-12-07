<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'username' => 'test',
        ]);

        DB::table('rumahsakit')->insert([
            [
                'id' => '1',
                'nama' => 'rumahku sakit',
                'alamat' => 'jalan',
                'email' => 'mail@mail.com',
                'telepon' => '08123456789',
            ],
            [
                'id' => '2',
                'nama' => 'rumahku sehat',
                'alamat' => 'jalan 2',
                'email' => 'mail2@mail.com',
                'telepon' => '08987654321',
            ],
            [
                'id' => '3',
                'nama' => 'rumahku kenapa',
                'alamat' => 'jalan 3',
                'email' => 'mail3@mail.com',
                'telepon' => '08333333333',
            ],
        ]);
    }
}
