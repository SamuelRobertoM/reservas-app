<?php

namespace Src\Reservas\Application\UseCases;

use Src\Reservas\Application\DTOs\CrearReservaDTO;
use Src\Reservas\Domain\Entities\Reserva;
use Src\Reservas\Domain\Repositories\ReservaRepositoryInterface;
use Src\Reservas\Domain\ValueObjects\FechaReserva;
use Src\Usuarios\Domain\ValueObjects\UsuarioId;

final class CrearReserva
{
    public function __construct(
        private ReservaRepositoryInterface $repository
    ) {}

    public function execute(CrearReservaDTO $dto): array
    {
        $reserva = Reserva::crear(
            UsuarioId::fromString($dto->usuarioId),
            FechaReserva::fromString($dto->fecha),
            $dto->descripcion
        );

        $this->repository->save($reserva);

        return $reserva->toArray();
    }
}
