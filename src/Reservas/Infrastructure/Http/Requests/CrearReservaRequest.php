<?php

namespace Src\Reservas\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearReservaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'fecha'       => ['required', 'date_format:Y-m-d H:i'],
            'descripcion' => ['required', 'string', 'max:500'],
        ];
    }
}
