<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSolicitudRequest;
use App\Http\Requests\UpdateSolicitudRequest;
use App\Services\SolicitudService;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function __construct(
        private SolicitudService $solicitudService
    ) {}

    public function index(Request $request)
    {
        return $this->solicitudService->index($request);
    }

    public function store(StoreSolicitudRequest $request)
    {
        return $this->solicitudService->store($request->validated());
    }

    public function show($id)
    {
        return $this->solicitudService->show($id);
    }

    public function update(UpdateSolicitudRequest $request, $id)
    {
        return $this->solicitudService->update($id, $request->validated());
    }

    public function destroy($id)
    {
        return $this->solicitudService->delete($id);
    }
}
