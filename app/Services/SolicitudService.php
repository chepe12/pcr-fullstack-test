<?php

namespace App\Services;

use App\Models\Solicitud;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class SolicitudService
{
    use ApiResponseTrait;

    /**
     * Listado de solicitudes
     */
    public function index(Request $request)
    {
        $solicitudes = Solicitud::with([
            'cliente',
            'prioridad',
            'estado'
        ])
            ->when($request->filled('cliente_id'), function ($query) use ($request) {
                $query->where('cliente_id', $request->cliente_id);
            })
            ->when($request->filled('estado_id'), function ($query) use ($request) {
                $query->where('estado_id', $request->estado_id);
            })
            ->when($request->filled('prioridad_id'), function ($query) use ($request) {
                $query->where('prioridad_id', $request->prioridad_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('titulo', 'like', '%' . $request->search . '%')
                        ->orWhere('descripcion', 'like', '%' . $request->search . '%');
                });
            })
            ->latest()
            ->paginate($request->get('per_page', 10));

        return $this->successResponse(
            $solicitudes,
            'Solicitudes obtenidas correctamente.'
        );
    }

    /**
     * Crear solicitud
     */
    public function store(array $data)
    {
        $solicitud = Solicitud::create($data);

        $solicitud->load([
            'cliente',
            'prioridad',
            'estado'
        ]);

        return $this->successResponse(
            $solicitud,
            'Solicitud creada correctamente.',
            201
        );
    }

    /**
     * Obtener una solicitud
     */
    public function show($id)
    {
        $solicitud = Solicitud::with([
            'cliente',
            'prioridad',
            'estado'
        ])->find($id);

        if (!$solicitud) {
            return $this->errorResponse(
                'La solicitud no fue encontrada.',
                404
            );
        }

        return $this->successResponse(
            $solicitud,
            'Solicitud obtenida correctamente.'
        );
    }

    /**
     * Actualizar solicitud
     */
    public function update($id, array $data)
    {
        $solicitud = Solicitud::find($id);

        if (!$solicitud) {
            return $this->errorResponse(
                'La solicitud no fue encontrada.',
                404
            );
        }

        $solicitud->update($data);

        $solicitud->load([
            'cliente',
            'prioridad',
            'estado'
        ]);

        return $this->successResponse(
            $solicitud,
            'Solicitud actualizada correctamente.'
        );
    }

    /**
     * Eliminar solicitud
     */
    public function destroy($id)
    {
        $solicitud = Solicitud::find($id);

        if (!$solicitud) {
            return $this->errorResponse(
                'La solicitud no fue encontrada.',
                404
            );
        }

        $solicitud->delete();

        return $this->successResponse(
            null,
            'Solicitud eliminada correctamente.'
        );
    }
}
