<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrioridadRequest;
use App\Http\Requests\UpdatePrioridadRequest;
use App\Services\PrioridadService;
use Illuminate\Http\Request;

class PrioridadController extends Controller
{
    public function __construct(
        private PrioridadService $prioridadService
    ) {}

    public function index()
    {
        return $this->prioridadService->index();
    }

    public function store(StorePrioridadRequest $request)
    {
        return $this->prioridadService->store($request->validated());
    }

    public function show($id)
    {
        return $this->prioridadService->show($id);
    }

    public function update(UpdatePrioridadRequest $request, $id)
    {
        return $this->prioridadService->update($id, $request->validated());
    }

    public function destroy($id)
    {
        return $this->prioridadService->delete($id);
    }
}
