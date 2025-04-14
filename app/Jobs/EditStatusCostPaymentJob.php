<?php

namespace App\Jobs;

use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\EditStatusCostPaymentNotife;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class EditStatusCostPaymentJob implements ShouldQueue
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
        Message::send(new EditStatusCostPaymentNotife($this->mobile_sms, $this->mobile_other, $this->world, $this->data), $this->plane_id);

    }
}
