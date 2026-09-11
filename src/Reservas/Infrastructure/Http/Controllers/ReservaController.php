<?php

namespace Src\Reservas\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Src\Reservas\Application\DTOs\CancelarReservaDTO;
use Src\Reservas\Application\DTOs\CrearReservaDTO;
use Src\Reservas\Application\UseCases\CancelarReserva;
use Src\Reservas\Application\UseCases\ConfirmarReserva;
use Src\Reservas\Application\UseCases\CrearReserva;
use Src\Reservas\Application\UseCases\ObtenerReservaPorId;
use Src\Reservas\Application\UseCases\ObtenerReservas;
use Src\Reservas\Domain\Exceptions\ReservaCanceladaException;
use Src\Reservas\Domain\Exceptions\ReservaNoEncontradaException;
use Src\Reservas\Infrastructure\Http\Requests\CrearReservaRequest;

class ReservaController extends Controller
{
    public function __construct(
        private CrearReserva        $crearReserva,
        private ObtenerReservas     $obtenerReservas,
        private ObtenerReservaPorId $obtenerReservaPorId,
        private CancelarReserva     $cancelarReserva,
        private ConfirmarReserva    $confirmarReserva,
    ) {}

    public function index(): JsonResponse
    {
        $reservas = $this->obtenerReservas->execute();
        return response()->json(['data' => $reservas]);
    }
    #comentario
    public function show(string $id): JsonResponse
    {
        try {
            $reserva = $this->obtenerReservaPorId->execute($id);
            return response()->json(['data' => $reserva]);
        } catch (ReservaNoEncontradaException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }
    #otro cambio
    public function store(CrearReservaRequest $request): JsonResponse
    {
        try {
            $dto = new CrearReservaDTO(
                usuarioId:   (string) auth()->id(),
                fecha:       $request->input('fecha'),
                descripcion: $request->input('descripcion'),
            );
            $reserva = $this->crearReserva->execute($dto);
            return response()->json(['data' => $reserva], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function cancelar(string $id): JsonResponse
    {
        try {
            $dto     = new CancelarReservaDTO($id);
            $reserva = $this->cancelarReserva->execute($dto);
            return response()->json(['data' => $reserva]);
        } catch (ReservaNoEncontradaException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        } catch (ReservaCanceladaException $e) {
            return response()->json(['error' => $e->getMessage()], 409);
        }
    }

    public function confirmar(string $id): JsonResponse
    {
        try {
            $reserva = $this->confirmarReserva->execute($id);
            return response()->json(['data' => $reserva]);
        } catch (ReservaNoEncontradaException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        } catch (ReservaCanceladaException $e) {
            return response()->json(['error' => $e->getMessage()], 409);
        }
    }
}
