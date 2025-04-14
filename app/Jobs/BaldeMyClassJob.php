<?php

namespace App\Jobs;

use App\Repo\Messages\BaleMyClass;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class BaldeMyClassJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $text)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $bale = new BaleMyClass();

        $bale->sendMessage($this->text);

    }
}
