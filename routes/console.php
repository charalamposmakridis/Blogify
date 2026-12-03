<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule my custom commands to run at a certain time
// Cleans orphan data every day at 3:00
Schedule::command('app:clean-orphan-media')->dailyAt('3:00');

// Fetches external articles every five minutes
Schedule::command('app:fetch-external-articles')->everyFiveMinutes();
