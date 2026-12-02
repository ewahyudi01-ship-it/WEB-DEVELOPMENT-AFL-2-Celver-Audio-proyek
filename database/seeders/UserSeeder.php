<?php

namespace Database\Seeders;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
        'name' => 'Admin-CA',
        'email' => 'celveraudio@pm.me',
        'password' => \Illuminate\Support\Facades\Hash::make('demo1234'),
        ]);
    }
}
