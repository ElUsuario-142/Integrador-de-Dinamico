<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receta;
use App\Models\Medicamento;
use App\Http\Requests\RecetaRequest;

class RecetaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
            $buscar = $request->input('buscar');
            $orden = $request->input('orden', 'fecha_emision');
            $direccion = $request->input('direccion', 'desc');

            $columnasPermitidas = [
                'id',
                'paciente',
                'medico',
                'fecha_emision',
            ];

            if (!in_array($orden, $columnasPermitidas)) {
                $orden = 'fecha_emision';
            }

            if (!in_array($direccion, ['asc', 'desc'])) {
                $direccion = 'desc';
            }

            $query = Receta::with('medicamento');

            if ($buscar) {
                $query->where(function ($consulta) use ($buscar) {

                    $consulta->where('paciente', 'like', "%{$buscar}%")
                        ->orWhere('medico', 'like', "%{$buscar}%")
                        ->orWhereHas('medicamento', function ($medicamento) use ($buscar) {
                            $medicamento->where('nombre', 'like', "%{$buscar}%");
                        });

                });
            }

            $recetas = $query
                ->orderBy($orden, $direccion)
                ->paginate(10)
                ->withQueryString();

            return view('recetas.index', compact('recetas'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $medicamentos = Medicamento::all();
            return view('recetas.create', compact('medicamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RecetaRequest $request)
    {
        Receta::create($request->validated());

        return redirect()->route('recetas.index')
            ->with('success', 'Receta creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Receta $receta)
    {
        $receta->load('medicamento');
            return view('recetas.show', compact('receta'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Receta $receta)
    {
        $medicamentos = Medicamento::all();
            return view('recetas.edit', compact('receta', 'medicamentos'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(RecetaRequest $request, Receta $receta)
    {
        $receta->update($request->validated());

        return redirect()->route('recetas.index')
            ->with('success', 'Receta actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Receta $receta)
    {
        $receta->delete();

        return redirect()->route('recetas.index')
            ->with('success', 'Receta eliminada correctamente.');
    }
}
