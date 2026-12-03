<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
        {
            User::updateOrCreate(

            [
                'email' => 'dhikaadinugroho12@gmail.com',
            ],
            [
                'name' => 'Dhika',
                'password' => Hash::make('password'),
            ]
            );

        $this->call([
            ProjectSeeder::class,
        ]);
    }
}
