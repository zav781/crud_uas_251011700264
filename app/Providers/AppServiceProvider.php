<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            try {
                if (!Schema::hasTable('agendas')) {
                    Artisan::call('migrate', ['--force' => true]);
                    Artisan::call('db:seed', ['--force' => true]);
                } elseif (Schema::getColumnType('agendas', 'gambar') !== 'longtext') {
                    Artisan::call('migrate', ['--force' => true]);
                }
            } catch (\Throwable $e) {
                
            }
        }
    }
}
