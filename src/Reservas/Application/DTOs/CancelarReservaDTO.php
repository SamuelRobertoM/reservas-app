<?php

namespace Src\Reservas\Application\DTOs;

final class CancelarReservaDTO
{
    public function __construct(
        public readonly string $reservaId,
    ) {}
}
