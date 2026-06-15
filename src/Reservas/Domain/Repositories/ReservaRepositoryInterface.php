<?php

namespace Src\Reservas\Domain\Repositories;

use Src\Reservas\Domain\Entities\Reserva;
use Src\Reservas\Domain\ValueObjects\ReservaId;
use Src\Usuarios\Domain\ValueObjects\UsuarioId;

interface ReservaRepositoryInterface
{
    public function save(Reserva $reserva): void;
    public function findById(ReservaId $id): ?Reserva;
    public function findByUsuario(UsuarioId $usuarioId): array;
    public function findAll(): array;
    public function delete(ReservaId $id): void;
}
