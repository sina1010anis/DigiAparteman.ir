<?php

namespace App\Jobs;

use App\Models\CostBreack;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UserCostIfMode implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $users, public int $cost_id, public $price)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->users as $user) {

            CostBreack::updateOrCreate([
                'user_id' =>$user->id,
                'cost_id' =>$this->cost_id,
                ],[
                'price' => $this->price,
                'body' => 'بدون توضیحات',
                'cost_id' =>$this->cost_id,
                'user_id' =>$user->id,
                'status' => 1,
            ]);

        }
    }
}
