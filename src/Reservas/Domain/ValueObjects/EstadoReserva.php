<?php

namespace Src\Reservas\Domain\ValueObjects;

use InvalidArgumentException;

final class EstadoReserva
{
    const PENDIENTE  = 'pendiente';
    const CONFIRMADA = 'confirmada';
    const CANCELADA  = 'cancelada';

    private string $value;

    private static array $validos = [
        self::PENDIENTE,
        self::CONFIRMADA,
        self::CANCELADA,
    ];

    public function __construct(string $value)
    {
        if (!in_array($value, self::$validos)) {
            throw new InvalidArgumentException("Estado inválido: {$value}");
        }
        $this->value = $value;
    }

    public static function pendiente(): self  { return new self(self::PENDIENTE); }
    public static function confirmada(): self { return new self(self::CONFIRMADA); }
    public static function cancelada(): self  { return new self(self::CANCELADA); }

    public function value(): string { return $this->value; }

    public function esCancelada(): bool  { return $this->value === self::CANCELADA; }
    public function esPendiente(): bool  { return $this->value === self::PENDIENTE; }
    public function esConfirmada(): bool { return $this->value === self::CONFIRMADA; }

    public function equals(EstadoReserva $other): bool
    {
        return $this->value === $other->value;
    }
}
