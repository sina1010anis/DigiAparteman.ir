<?php

namespace App\Jobs;

use App\Repo\Messages\BaleBotClass;
use App\Repo\Messages\BaleMyClass;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class MyMessage implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $text)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $client = new BaleMyClass();

        $client->sendMessage($this->text);
    }
}
