<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\UserFactory;
use Database\Factories\UserFactoryFor27Factory;
use Database\Factories\UserFor27Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserFacke extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for($i = 0; $i< 250; $i++){

            $mobile = '0980'.rand(1111111, 9999999);

            User::create([
                'name' => fake()->name(),
                'email' => null,
                'mobile' => $mobile,
                'status' => 1,
                'code_verify' => 1,
                'world_id' => 21,
                'role_id' => 1,
                'total_debt' => 0,
                'token_mobile' => 0,
                'image' => 0,
                'home_parking'=>null,
                'home_size'=>null,
                'home_type'=>null,
                'home_family'=>null,
                'home_room'=>null,
                'home_store'=>null,
                'password' => Hash::make($mobile),

            ]);

        }
    }
}
