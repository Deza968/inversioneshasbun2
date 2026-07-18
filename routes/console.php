<?php

use App\Console\Commands\DeltronSync;
use App\Console\Commands\SegoSync;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(DeltronSync::class, ['--limit=100'])
    ->everySixHours()
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command(SegoSync::class, ['--limit=100'])
    ->everySixHours()
    ->withoutOverlapping()
    ->runInBackground();
