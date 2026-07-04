<?php

namespace App\Services;

use App\Models\Prioridad;
use App\Traits\ApiResponseTrait;

class PrioridadService
{
    use ApiResponseTrait;

    public function index()
    {
        return $this->successResponse(
            Prioridad::latest()->get(),
            'Prioridades obtenidas correctamente'
        );
    }

    public function store(array $data)
    {
        $prioridad = Prioridad::create($data);

        return $this->successResponse(
            $prioridad,
            'Prioridad creada correctamente',
            201
        );
    }

    public function show($id)
    {
        $prioridad = Prioridad::findOrFail($id);

        return $this->successResponse(
            $prioridad,
            'Prioridad obtenida correctamente'
        );
    }

    public function update($id, array $data)
    {
        $prioridad = Prioridad::findOrFail($id);
        $prioridad->update($data);

        return $this->successResponse(
            $prioridad,
            'Prioridad actualizada correctamente'
        );
    }

    public function delete($id)
    {
        $prioridad = Prioridad::findOrFail($id);
        $prioridad->delete();

        return $this->successResponse(
            null,
            'Prioridad eliminada correctamente'
        );
    }
}
