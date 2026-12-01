<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@uta.edu.ec'],
            [
                'name' => 'Administrador HCI',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'evaluador@uta.edu.ec'],
            [
                'name' => 'Evaluador UX',
                'role' => 'evaluator',
                'password' => Hash::make('password'),
            ]
        );
    }
}
