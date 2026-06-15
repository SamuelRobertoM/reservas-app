<?php

namespace Src\Reservas\Application\DTOs;

final class CrearReservaDTO
{
    public function __construct(
        public readonly string $usuarioId,
        public readonly string $fecha,
        public readonly string $descripcion,
    ) {}
}
