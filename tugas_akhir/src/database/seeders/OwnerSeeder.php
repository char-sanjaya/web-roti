<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            
            [
                'name' => 'Owner',
                'password' => bcrypt('owner123'),
                'email' => 'owner@gmail.com',
                'role' => 'owner',
                'created_at' => now(),
            ]
        ];
        
        \DB::table('users')->insert($user);
    }
}
