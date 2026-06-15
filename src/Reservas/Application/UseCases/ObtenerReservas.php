<?php

namespace Src\Reservas\Application\UseCases;

use Src\Reservas\Domain\Repositories\ReservaRepositoryInterface;

final class ObtenerReservas
{
    public function __construct(
        private ReservaRepositoryInterface $repository
    ) {}

    public function execute(): array
    {
        $reservas = $this->repository->findAll();
        return array_map(fn($r) => $r->toArray(), $reservas);
    }
}
