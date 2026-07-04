<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'prioridad_id' => ['required', 'integer', 'exists:prioridades,id'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
        ];
    }
}
