<?php

namespace App\Providers;

use App\Repositories\ArrayUsuarioRepositorio;
use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;
use App\Repositories\UsuarioRepositorio;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductoRepositorio::class, JsonProductoRepositorio::class);
        $this->app->bind(UsuarioRepositorio::class, ArrayUsuarioRepositorio::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
