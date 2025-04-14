<?php

namespace App\Jobs;

use App\Models\CostBreack;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UserCostSelect implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $datas, public int $cost_id)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        foreach ($this->datas as $data) {

            CostBreack::updateOrCreate([
                'user_id' => $data['user_id'],
                'cost_id' =>$this->cost_id,
                ],[
                'price' =>$data['price'],
                'body' => null,
                'cost_id' =>$this->cost_id,
                'user_id' =>$data['user_id'],
                'status' => 1,
            ]);

        }
    }
}
