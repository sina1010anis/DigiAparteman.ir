<?php

namespace App\Jobs;

use App\Models\CostBreack;
use App\Models\User;
use App\Repo\Cost\HasCost;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class UserCostAll implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $users, public $mobiles, public int $cost_id, public $world_id, public $bodys, public $price)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        Log::info($this->mobiles);

        for ($i = 0 ; $i < count($this->mobiles) ; $i++) {

            if (HasCost::checkCustomeName($this->mobiles[$i], User::class, name:'mobile')) {

                $user = User::whereMobile($this->mobiles[$i])->first();

                if ($user->world_id == $this->world_id){

                    CostBreack::updateOrCreate([
                        'user_id' =>$user->id,
                        'cost_id' =>$this->cost_id,
                        ],[
                        'price' => ($this->price[$i]) ? filterPrice($this->price[$i]) : 0,
                        'body' => $this->bodys[$i],
                        'cost_id' =>$this->cost_id,
                        'user_id' =>$user->id,
                        'status' => 1,
                    ]);

                }
            }
        }
    }
}
