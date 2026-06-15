<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Reservas\Domain\Repositories\ReservaRepositoryInterface;
use Src\Reservas\Infrastructure\Persistence\EloquentReservaRepository;

class ReservaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ReservaRepositoryInterface::class,
            EloquentReservaRepository::class
        );
    }

    public function boot(): void {}
}
