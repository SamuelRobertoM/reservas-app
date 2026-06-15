<?php

namespace Src\Reservas\Domain\Exceptions;

use Exception;

final class ReservaNoEncontradaException extends Exception
{
    public function __construct(string $id)
    {
        parent::__construct("Reserva no encontrada con id: {$id}");
    }
}
