<?php

namespace App\Services;

use App\Models\Estado;
use App\Traits\ApiResponseTrait;

class EstadoService
{
    use ApiResponseTrait;

    public function index()
    {
        return $this->successResponse(
            Estado::latest()->get(),
            'Estados obtenidos correctamente'
        );
    }

    public function store(array $data)
    {
        $estado = Estado::create($data);

        return $this->successResponse(
            $estado,
            'Estado creado correctamente',
            201
        );
    }

    public function show($id)
    {
        $estado = Estado::findOrFail($id);

        return $this->successResponse(
            $estado,
            'Estado obtenido correctamente'
        );
    }

    public function update($id, array $data)
    {
        $estado = Estado::findOrFail($id);
        $estado->update($data);

        return $this->successResponse(
            $estado,
            'Estado actualizado correctamente'
        );
    }

    public function delete($id)
    {
        $estado = Estado::findOrFail($id);
        $estado->delete();

        return $this->successResponse(
            null,
            'Estado eliminado correctamente'
        );
    }
}
