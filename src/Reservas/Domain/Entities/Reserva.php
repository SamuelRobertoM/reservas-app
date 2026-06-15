<?php

namespace Src\Reservas\Domain\Entities;

use Src\Reservas\Domain\ValueObjects\ReservaId;
use Src\Reservas\Domain\ValueObjects\FechaReserva;
use Src\Reservas\Domain\ValueObjects\EstadoReserva;
use Src\Reservas\Domain\Exceptions\ReservaCanceladaException;
use Src\Usuarios\Domain\ValueObjects\UsuarioId;

final class Reserva
{
    private ReservaId     $id;
    private UsuarioId     $usuarioId;
    private FechaReserva  $fecha;
    private EstadoReserva $estado;
    private string        $descripcion;
    private \DateTimeImmutable $creadoEn;

    private function __construct(
        ReservaId     $id,
        UsuarioId     $usuarioId,
        FechaReserva  $fecha,
        EstadoReserva $estado,
        string        $descripcion,
        \DateTimeImmutable $creadoEn
    ) {
        $this->id          = $id;
        $this->usuarioId   = $usuarioId;
        $this->fecha       = $fecha;
        $this->estado      = $estado;
        $this->descripcion = $descripcion;
        $this->creadoEn    = $creadoEn;
    }

    public static function crear(
        UsuarioId    $usuarioId,
        FechaReserva $fecha,
        string       $descripcion
    ): self {
        return new self(
            ReservaId::generate(),
            $usuarioId,
            $fecha,
            EstadoReserva::pendiente(),
            $descripcion,
            new \DateTimeImmutable()
        );
    }

    public static function reconstituir(
        string $id,
        string $usuarioId,
        string $fecha,
        string $estado,
        string $descripcion,
        string $creadoEn
    ): self {
        return new self(
            ReservaId::fromString($id),
            \Src\Usuarios\Domain\ValueObjects\UsuarioId::fromString($usuarioId),
            FechaReserva::fromString($fecha),
            new EstadoReserva($estado),
            $descripcion,
            new \DateTimeImmutable($creadoEn)
        );
    }

    public function confirmar(): void
    {
        if ($this->estado->esCancelada()) {
            throw new ReservaCanceladaException();
        }
        $this->estado = EstadoReserva::confirmada();
    }

    public function cancelar(): void
    {
        if ($this->estado->esCancelada()) {
            throw new ReservaCanceladaException();
        }
        $this->estado = EstadoReserva::cancelada();
    }

    public function id(): ReservaId          { return $this->id; }
    public function usuarioId(): UsuarioId   { return $this->usuarioId; }
    public function fecha(): FechaReserva    { return $this->fecha; }
    public function estado(): EstadoReserva  { return $this->estado; }
    public function descripcion(): string    { return $this->descripcion; }
    public function creadoEn(): \DateTimeImmutable { return $this->creadoEn; }

    public function toArray(): array
    {
        return [
            'id'          => $this->id->value(),
            'usuario_id'  => $this->usuarioId->value(),
            'fecha'       => $this->fecha->toString(),
            'estado'      => $this->estado->value(),
            'descripcion' => $this->descripcion,
            'creado_en'   => $this->creadoEn->format('Y-m-d H:i:s'),
        ];
    }
}
