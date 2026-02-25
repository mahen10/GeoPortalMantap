<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Failed;
use App\Models\SystemLog;

class EventServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Event::listen(Login::class, function ($event) {
            SystemLog::create([
                'user_id'    => $event->user->id,
                'opd_id'     => $event->user->opd_id,
                'event'      => 'login',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        Event::listen(Logout::class, function ($event) {
            SystemLog::create([
                'user_id'    => $event->user?->id,
                'opd_id'     => $event->user?->opd_id,
                'event'      => 'logout',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        Event::listen(Failed::class, function ($event) {
            SystemLog::create([
                'event'      => 'failed_login',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'notes'      => 'Email: ' . ($event->credentials['email'] ?? 'unknown'),
            ]);
        });
    }
}
