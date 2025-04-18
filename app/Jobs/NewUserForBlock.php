<?php

namespace App\Jobs;

use App\Models\Block;
use App\Models\User;
use App\Repo\CheckInWorld\Has;
use App\Repo\Cost\HasCost;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NewUserForBlock implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $ids, public int $block_id, public int $world_id)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->ids as $id) {

            if (HasCost::check(collect:[$id=> User::class, $this->block_id => Block::class])) {

                $user = User::find($id);

                $block = Block::find($this->block_id);

                if ($user->world_id == $this->world_id and $block->world_id == $user->world_id) {

                    $user->update(['block_id' => $this->block_id]);

                }

            }



        }
    }
}
