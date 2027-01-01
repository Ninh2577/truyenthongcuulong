<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('backup:database')
    ->dailyAt('02:00')
    ->withoutOverlapping()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/backup.log'));

// Tự động dọn các bản ghi cache hết hạn trong bảng `cache` (khi dùng driver database)
Schedule::call(function () {
    if (config('cache.default') === 'database') {
        $table = config('cache.stores.database.table', 'cache');
        \Illuminate\Support\Facades\DB::table($table)
            ->where('expiration', '<', now()->timestamp)
            ->delete();
    }
})
    ->name('prune-expired-database-cache')
    ->dailyAt('03:00')
    ->withoutOverlapping();

// Tự động dọn log hoạt động cũ hơn 30 ngày
Schedule::command('activitylog:clean --days=30 --force')
    ->dailyAt('03:15')
    ->withoutOverlapping();

