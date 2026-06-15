<?php

namespace Src\Reservas\Application\UseCases;

use Src\Reservas\Application\DTOs\CancelarReservaDTO;
use Src\Reservas\Domain\Exceptions\ReservaNoEncontradaException;
use Src\Reservas\Domain\Repositories\ReservaRepositoryInterface;
use Src\Reservas\Domain\ValueObjects\ReservaId;

final class CancelarReserva
{
    public function __construct(
        private ReservaRepositoryInterface $repository
    ) {}

    public function execute(CancelarReservaDTO $dto): array
    {
        $id      = ReservaId::fromString($dto->reservaId);
        $reserva = $this->repository->findById($id);

        if (!$reserva) {
            throw new ReservaNoEncontradaException($dto->reservaId);
        }

        $reserva->cancelar();
        $this->repository->save($reserva);

        return $reserva->toArray();
    }
}
