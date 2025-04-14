<?php

namespace App\Jobs;

use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\CreateCostPublic;
use App\Repo\MessageNotife\SendMessage\CreateCostSingelUser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NewUserSingelForCostJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $mobile_sms, public array $mobile_other, public $world, public string $data, public $plane_id)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Message::send(new CreateCostSingelUser($this->mobile_sms, $this->mobile_other, $this->world, $this->data), $this->plane_id);

    }
}
