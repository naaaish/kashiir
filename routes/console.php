<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\SUpport\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('prediksi:hitung-harian')
    ->dailyAt('16:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();