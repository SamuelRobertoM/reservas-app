<?php

namespace Src\Reservas\Application\UseCases;

use Src\Reservas\Domain\Exceptions\ReservaNoEncontradaException;
use Src\Reservas\Domain\Repositories\ReservaRepositoryInterface;
use Src\Reservas\Domain\ValueObjects\ReservaId;

final class ObtenerReservaPorId
{
    public function __construct(
        private ReservaRepositoryInterface $repository
    ) {}

    public function execute(string $id): array
    {
        $reserva = $this->repository->findById(ReservaId::fromString($id));

        if (!$reserva) {
            throw new ReservaNoEncontradaException($id);
        }

        return $reserva->toArray();
    }
}
