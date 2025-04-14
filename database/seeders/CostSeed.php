<?php

namespace Database\Seeders;

use App\Models\Cost;
use App\Models\CostBreack;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\User\GetUserWorld;
use App\Repo\World\GetDataWorld;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CostSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $users = [2, 3, 4, 5, 7, 13];

        for ($i = 0; $i < 1000; $i++) {

            $cost = Cost::create([
                'title' => fake()->title(),
                'total_price' => rand(200000, 1000000),
                'exp_date' => '2025-02-18 00:00:00',
                'world_id' => 1,
                'type' => 'public',
                'category_id' => rand(1, 4),
            ]);

            echo $i.PHP_EOL;

            foreach ($users as $user) {

                CostBreack::create([
                    'price' => rand(20000, 1000000),
                    'status' => 1,
                    'cost_id' => $cost->id,
                    'user_id' => $user
                ]);

            }

        }

    }
}
