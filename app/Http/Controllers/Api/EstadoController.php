<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEstadoRequest;
use App\Http\Requests\UpdateEstadoRequest;
use App\Services\EstadoService;

class EstadoController extends Controller
{
    public function __construct(
        private EstadoService $estadoService
    ) {}

    public function index()
    {
        return $this->estadoService->index();
    }

    public function store(StoreEstadoRequest $request)
    {
        return $this->estadoService->store($request->validated());
    }

    public function show($id)
    {
        return $this->estadoService->show($id);
    }

    public function update(UpdateEstadoRequest $request, $id)
    {
        return $this->estadoService->update($id, $request->validated());
    }

    public function destroy($id)
    {
        return $this->estadoService->delete($id);
    }
}
