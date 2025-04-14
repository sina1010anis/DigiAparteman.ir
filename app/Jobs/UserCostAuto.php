<?php

namespace App\Jobs;

use App\Models\Cost;
use App\Models\CostBreack;
use App\Models\User;
use App\Repo\Cost\HasCost;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UserCostAuto implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $world_id, public int $cost_id)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $users = collect(User::whereWorld_id($this->world_id)->get())->all();

        $breack_price_cost = intval(ceil(Cost::find($this->cost_id)->total_price / count($users)));

        $cost = Cost::find($this->cost_id);

        for ($i = 0 ; $i < count($users) ; $i++) {

            $user = $users[$i];

            CostBreack::updateOrCreate([
                    'user_id' =>$user->id,
                    'cost_id' =>$cost->id,
                ],[
                'price' => $breack_price_cost,
                'body' => null,
                'cost_id' =>$cost->id,
                'user_id' =>$user->id,
                'status' => 1,
            ]);
        }
    }
}
