<?php

use App\Jobs\TestJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Schedule;

Schedule::command('queue:work --queue=default,new,select')->everyMinute();
