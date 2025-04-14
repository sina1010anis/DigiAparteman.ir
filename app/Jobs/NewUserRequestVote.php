<?php

namespace App\Jobs;

use App\Models\UserVote;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NewUserRequestVote implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $ids, public int $vote_id)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        foreach ($this->ids as $id) {

            UserVote::create([
                'user_id' => $id,
                'bst_vote_id' => $this->vote_id,
            ]);

        }

    }
}
