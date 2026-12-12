<?php

use App\Support\DeployTrigger;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Deploy otomatis. Jalur utama: GitHub Actions mengetuk POST /_deploy setiap
// push ke main (lihat .github/workflows/deploy.yml). Perintah ini untuk uji
// manual dari tab Artisan, dan untuk scheduler bila kelak cron tersedia.
Artisan::command('deploy:check', function () {
    $this->info(DeployTrigger::run());
})->purpose('Picu deploy Plesk bila ada commit baru di GitHub');

Schedule::command('deploy:check')->everyFiveMinutes()->withoutOverlapping();
