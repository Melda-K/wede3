<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Str;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
     {
        // Role::create([
        //     'name' => 'Staff',
        //     'guard_name' => 'web'
        // ]);
        
        $data = [
            [
                'name' => 'Staff',
                'email' => 'staff@gmail.com',
                'password' => Hash::make('staff25'),
            ],
        ];

        foreach ($data as $item) {
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => $item['password'],
            ]);
            
            // $user->assignRole('Staff');
        }
    }
}
