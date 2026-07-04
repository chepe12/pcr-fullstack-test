<?php

namespace App\Services;

use App\Models\Cliente;
use App\Traits\ApiResponseTrait;

class ClienteService
{
    use ApiResponseTrait;

    public function index()
    {
        return $this->successResponse(
            Cliente::latest()->get(),
            'Clientes obtenidos correctamente'
        );
    }

    public function store(array $data)
    {
        $cliente = Cliente::create($data);

        return $this->successResponse(
            $cliente,
            'Cliente creado correctamente',
            201
        );
    }

    public function show($id)
    {
        $cliente = Cliente::findOrFail($id);

        return $this->successResponse(
            $cliente,
            'Cliente obtenido correctamente'
        );
    }

    public function update($id, array $data)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($data);

        return $this->successResponse(
            $cliente,
            'Cliente actualizado correctamente'
        );
    }

    public function delete($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return $this->successResponse(
            null,
            'Cliente eliminado correctamente'
        );
    }
}
