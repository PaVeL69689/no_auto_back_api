<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::call(function(){
    Artisan::call('send:email');
})->cron('45 20 * * *')->timezone('Europe/Moscow');
Schedule::call(function(){
    Artisan::call('check:emails');
})->cron('0 12 * * *')->timezone('Europe/Moscow');
Schedule::call(function(){
    Artisan::call('check:emails');
})->cron('0 19 * * *')->timezone('Europe/Moscow');