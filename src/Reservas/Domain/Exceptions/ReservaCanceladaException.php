<?php

namespace Src\Reservas\Domain\Exceptions;

use Exception;

final class ReservaCanceladaException extends Exception
{
    public function __construct()
    {
        parent::__construct("No se puede modificar una reserva cancelada.");
    }
}
