<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Memicu webhook deploy Plesk hanya bila commit terbaru di GitHub berbeda
 * dari commit yang terakhir dipicu. Dipanggil dari perintah deploy:check dan
 * dari endpoint POST /_deploy (diketuk GitHub Actions setiap push ke main).
 */
class DeployTrigger
{
    public static function run(): string
    {
        $webhook = config('services.deploy.webhook');
        if (! $webhook) {
            return 'skipped: DEPLOY_WEBHOOK_URL kosong';
        }

        $repo = config('services.deploy.repo');
        $branch = config('services.deploy.branch');

        try {
            $res = Http::timeout(20)
                ->withHeaders(['Accept' => 'application/vnd.github.sha'])
                ->get("https://api.github.com/repos/{$repo}/commits/{$branch}");
        } catch (\Throwable $e) {
            Log::warning('deploy: gagal menghubungi GitHub', ['error' => $e->getMessage()]);
            return 'error: gagal menghubungi GitHub';
        }

        if (! $res->successful()) {
            Log::warning('deploy: gagal membaca GitHub', ['status' => $res->status()]);
            return 'error: GitHub status '.$res->status();
        }

        $sha = trim($res->body());
        if ($sha === Cache::get('deploy:last_sha')) {
            return "unchanged: {$sha}";
        }

        try {
            $hook = Http::timeout(60)
                ->withOptions(['verify' => (bool) config('services.deploy.verify_ssl')])
                ->post($webhook, ['source' => 'github-actions']);
        } catch (\Throwable $e) {
            Log::warning('deploy: gagal memanggil webhook', ['error' => $e->getMessage()]);
            return 'error: gagal memanggil webhook';
        }

        if (! $hook->successful()) {
            Log::warning('deploy: webhook membalas gagal', ['status' => $hook->status()]);
            return 'error: webhook status '.$hook->status();
        }

        Cache::forever('deploy:last_sha', $sha);
        Log::warning('deploy: deploy dipicu', ['sha' => $sha]);

        return "triggered: {$sha}";
    }
}