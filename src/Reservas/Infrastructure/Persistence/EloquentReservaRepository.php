<?php

namespace Src\Reservas\Infrastructure\Persistence;

use App\Models\ReservaModel;
use Src\Reservas\Domain\Entities\Reserva;
use Src\Reservas\Domain\Repositories\ReservaRepositoryInterface;
use Src\Reservas\Domain\ValueObjects\ReservaId;
use Src\Usuarios\Domain\ValueObjects\UsuarioId;

final class EloquentReservaRepository implements ReservaRepositoryInterface
{
    public function save(Reserva $reserva): void
    {
        ReservaModel::updateOrCreate(
            ['id' => $reserva->id()->value()],
            [
                'usuario_id'  => $reserva->usuarioId()->value(),
                'fecha'       => $reserva->fecha()->toString(),
                'estado'      => $reserva->estado()->value(),
                'descripcion' => $reserva->descripcion(),
                'creado_en'   => $reserva->creadoEn()->format('Y-m-d H:i:s'),
            ]
        );
    }

    public function findById(ReservaId $id): ?Reserva
    {
        $model = ReservaModel::find($id->value());
        return $model ? $this->toDomain($model) : null;
    }

    public function findByUsuario(UsuarioId $usuarioId): array
    {
        return ReservaModel::where('usuario_id', $usuarioId->value())
            ->get()
            ->map(fn($m) => $this->toDomain($m))
            ->toArray();
    }

    public function findAll(): array
    {
        return ReservaModel::orderBy('fecha', 'asc')
            ->get()
            ->map(fn($m) => $this->toDomain($m))
            ->toArray();
    }

    public function delete(ReservaId $id): void
    {
        ReservaModel::destroy($id->value());
    }

    private function toDomain(ReservaModel $model): Reserva
    {
        return Reserva::reconstituir(
            $model->id,
            $model->usuario_id,
            $model->fecha->format('Y-m-d H:i'),
            $model->estado,
            $model->descripcion,
            $model->creado_en->format('Y-m-d H:i:s'),
        );
    }
}
