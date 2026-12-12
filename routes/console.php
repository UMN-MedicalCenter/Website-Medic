<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Deploy otomatis: server Plesk tidak bisa dijangkau webhook GitHub, jadi server
// sendiri yang memeriksa commit terbaru di GitHub dan memicu webhook deploy Plesk
// hanya bila commit-nya berubah. Aktif bila DEPLOY_WEBHOOK_URL diisi di .env.
Artisan::command('deploy:check', function () {
    $webhook = config('services.deploy.webhook');
    if (! $webhook) {
        $this->info('DEPLOY_WEBHOOK_URL kosong, dilewati.');
        return;
    }

    $repo = config('services.deploy.repo');
    $branch = config('services.deploy.branch');
    try {
        $res = Http::timeout(20)
            ->withHeaders(['Accept' => 'application/vnd.github.sha'])
            ->get("https://api.github.com/repos/{$repo}/commits/{$branch}");
    } catch (\Throwable $e) {
        Log::warning('deploy:check gagal menghubungi GitHub', ['error' => $e->getMessage()]);
        return;
    }

    if (! $res->successful()) {
        Log::warning('deploy:check gagal membaca GitHub', ['status' => $res->status()]);
        return;
    }

    $sha = trim($res->body());
    if ($sha === Cache::get('deploy:last_sha')) {
        $this->info("Tidak ada commit baru ({$sha}).");
        return;
    }

    try {
        $hook = Http::timeout(60)->get($webhook);
    } catch (\Throwable $e) {
        Log::warning('deploy:check gagal memanggil webhook', ['error' => $e->getMessage()]);
        return;
    }
    if ($hook->successful()) {
        Cache::forever('deploy:last_sha', $sha);
        Log::info('deploy:check memicu deploy', ['sha' => $sha]);
        $this->info("Deploy dipicu untuk {$sha}.");
    } else {
        Log::warning('deploy:check gagal memanggil webhook', ['status' => $hook->status()]);
    }
})->purpose('Picu deploy Plesk bila ada commit baru di GitHub');

Schedule::command('deploy:check')->everyFiveMinutes()->withoutOverlapping();