<?php

namespace App\Providers;

use App\Contracts\TaskLoggerInterface;
use App\Service\TaskLogService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

        $this->app->bind(TaskLoggerInterface::class, TaskLogService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
