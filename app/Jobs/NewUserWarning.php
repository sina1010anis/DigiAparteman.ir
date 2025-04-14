<?php

namespace App\Jobs;

use App\Models\UserWarning;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NewUserWarning implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public  array $ids, public int $warning_id)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        foreach ($this->ids as $id) {

            UserWarning::create([
                'user_id' => $id,
                'warning_id' => $this->warning_id,
            ]);

        }

    }
}
