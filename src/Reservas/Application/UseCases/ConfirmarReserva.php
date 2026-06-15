<?php

namespace Src\Reservas\Application\UseCases;

use Src\Reservas\Domain\Exceptions\ReservaNoEncontradaException;
use Src\Reservas\Domain\Repositories\ReservaRepositoryInterface;
use Src\Reservas\Domain\ValueObjects\ReservaId;

final class ConfirmarReserva
{
    public function __construct(
        private ReservaRepositoryInterface $repository
    ) {}

    public function execute(string $id): array
    {
        $reservaId = ReservaId::fromString($id);
        $reserva   = $this->repository->findById($reservaId);

        if (!$reserva) {
            throw new ReservaNoEncontradaException($id);
        }

        $reserva->confirmar();
        $this->repository->save($reserva);

        return $reserva->toArray();
    }
}
