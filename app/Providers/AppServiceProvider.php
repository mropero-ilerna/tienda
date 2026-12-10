<?php

namespace App\Providers;

use App\Repositories\ArrayUsuarioRepositorio;
use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;
use App\Repositories\UsuarioRepositorio;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

/**
 * Proveedor principal de servicios de la aplicación.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra los enlaces entre las interfaces de repositorio y sus
     * implementaciones concretas.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(ProductoRepositorio::class, JsonProductoRepositorio::class);
        $this->app->bind(UsuarioRepositorio::class, ArrayUsuarioRepositorio::class);
    }

    /**
     * Arranca los servicios de la aplicación.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configura los comportamientos por defecto de Laravel.
     *
     * @return void
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
