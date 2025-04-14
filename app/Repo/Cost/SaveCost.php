<?php

namespace App\Repo\Cost;

use App\Models\SaveCost as ModelsSaveCost;
use App\Models\SaveCostItem;
use App\Models\User;
use App\Repo\CheckInWorld\Has;
use App\Repo\World\GetDataWorld;

class SaveCost
{

    public static function saveCostForSize($data, $save_name)
    {

        $save = ModelsSaveCost::create([
            'name' => $save_name,
            'world_id' => GetDataWorld::get()->id
        ]);

        foreach ($data as $item) {

            if (isset($item['id']) and isset($item['total'])) {

                $id = $item['id'];

                if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                    $price = intval($item['total']);


                    SaveCostItem::create([
                        'user_id' => $id,
                        'price' => $price,
                        'save_cost_id' => $save->id,
                    ]);

                }

                continue;

            }

        }

    }

    public static function saveCostForFamily($data, $save_name)
    {

        $save = ModelsSaveCost::create([
            'name' => $save_name,
            'world_id' => GetDataWorld::get()->id
        ]);

        foreach ($data as $item) {

            if (isset($item['id']) and isset($item['total'])) {

                $id = $item['id'];

                if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                    $price = intval($item['total']);


                    SaveCostItem::create([
                        'user_id' => $id,
                        'price' => $price,
                        'save_cost_id' => $save->id,
                    ]);

                }

                continue;


            }

        }

    }

    public static function saveCostForAll($data, $save_name)
    {

        $save = ModelsSaveCost::create([
            'name' => $save_name,
            'world_id' => GetDataWorld::get()->id
        ]);

        foreach ($data as $item) {

            if (isset($item['id']) and isset($item['total'])) {

                $id = $item['id'];

                if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                    $price = intval($item['total']);


                    SaveCostItem::create([
                        'user_id' => $id,
                        'price' => $price,
                        'save_cost_id' => $save->id,
                    ]);

                }

                continue;

            }

        }

    }

}
