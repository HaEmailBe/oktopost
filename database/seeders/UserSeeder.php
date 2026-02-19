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
        $password = Hash::make('password123');
        User::factory()
            ->count(10)
            ->state([
                'password' => $password,
            ])
            ->sequence(fn($sequence) => [
                'name' => 'driver' . ($sequence->index + 1),
                'email' => 'driver' . ($sequence->index + 1) . '@parking.com',
            ])
            ->create();
    }
}
