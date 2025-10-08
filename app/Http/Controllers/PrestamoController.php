<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Http\Resources\PrestamoResource;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Prestamo::query();

        if ($s = $request->query('search')) {
            $query->where('prestamo_id', 'like', "%$s%")
                ->orWhereHas('libro', function ($q) use ($s) {
                    $q->where('autor', 'like', "%$s%");
                });
        }

        if ($desde = $request->query('fecha_devolucion_esperada_desde')) {
            $query->whereDate('fecha_devolucion_esperada', '>=', $desde);
        }

        if ($hasta = $request->query('fecha_devolucion_esperada_hasta')) {
            $query->whereDate('fecha_devolucion_esperada', '<=', $hasta);
        }

        if ($desde = $request->query('fecha_devolucion_real_desde')) {
            $query->whereDate('fecha_devolucion_real', '>=', $desde);
        }

        if ($hasta = $request->query('fecha_devolucion_real_hasta')) {
            $query->whereDate('fecha_devolucion_real', '<=', $hasta);
        }

        if ($estado = $request->query('estado')) {
            $query->where('estado', $estado);
        }

        return PrestamoResource::collection(
            $query->orderBy('prestamo_id', 'asc')->paginate(2)
        );
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Prestamo $prestamo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestamo $prestamo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestamo $prestamo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestamo $prestamo)
    {
        //
    }
}
