<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $dataNewAdmin = [
        'nik'    => '123456',
        'name'   => 'Aldi Gow',
        'jeniskelamin' => 'Laki-laki',
        'alamat'       => 'Jl. Indonesia Raya',
        'notelepon'    => '08123456789',
        'role'         => 'Admin',
        'email'        => 'aldidwiandika@gmail.com',
        'password'     => bcrypt('123456'),
        ]; 
        User::create($dataNewAdmin);
    }
}
