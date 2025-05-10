<?php

namespace App\Console\Commands;

use App\Models\World;
use Illuminate\Console\Command;

class NullLimitAi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:null-limit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $worlds = World::query();

        $worlds->update(['limit_ai' => 0]);
    }
}
