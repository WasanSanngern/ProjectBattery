<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Broadcast::routes();

        /*
         * This line is crucial for enabling private channel authorization.
         * It tells Laravel to load our channel routes from the specified file.
         */
        require base_path('routes/channels.php');
    }
}

