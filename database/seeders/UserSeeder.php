<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'john',
            'last_name' => 'doe',
            'email' => 'johndoe@gmail.com',
            'role' => 'responder',
            'password' => Hash::make('1324')
        ]);

        User::create([
            'first_name' => 'joseph kein',
            'last_name' => 'honrada',
            'email' => 'josephkeinhonrada@gmail.com',
            'role' => 'admin',
            'password' => Hash::make('1324')
        ]);
    }
}
