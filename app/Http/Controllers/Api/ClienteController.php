<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Services\ClienteService;

class ClienteController extends Controller
{
    public function __construct(
        private ClienteService $clienteService
    ) {}

    public function index()
    {
        return $this->clienteService->index();
    }

    public function store(StoreClienteRequest $request)
    {
        return $this->clienteService->store($request->validated());
    }

    public function show($id)
    {
        return $this->clienteService->show($id);
    }

    public function update(UpdateClienteRequest $request, $id)
    {
        return $this->clienteService->update($id, $request->validated());
    }

    public function destroy($id)
    {
        return $this->clienteService->delete($id);
    }
}