<?php

namespace Src\Reservas\Domain\ValueObjects;

use DateTimeImmutable;
use InvalidArgumentException;

final class FechaReserva
{
    private DateTimeImmutable $value;

    public function __construct(DateTimeImmutable $value)
    {
        if ($value < new DateTimeImmutable('today')) {
            throw new InvalidArgumentException("La fecha de reserva no puede ser en el pasado.");
        }
        $this->value = $value;
    }

    public static function fromString(string $date): self
    {
        $parsed = DateTimeImmutable::createFromFormat('Y-m-d H:i', $date);
        if (!$parsed) {
            throw new InvalidArgumentException("Formato de fecha inválido. Use Y-m-d H:i");
        }
        return new self($parsed);
    }

    public function value(): DateTimeImmutable
    {
        return $this->value;
    }

    public function toString(): string
    {
        return $this->value->format('Y-m-d H:i');
    }

    public function equals(FechaReserva $other): bool
    {
        return $this->value == $other->value;
    }
}
