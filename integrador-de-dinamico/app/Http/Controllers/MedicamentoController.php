<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicamento;
use App\Http\Requests\MedicamentoRequest;

class MedicamentoController extends Controller
{
    /**
     * Display a listing of the resource. Listar Medicamentos 
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $orden = $request->input('orden', 'nombre');
        $direccion = $request->input('direccion', 'asc');

        $columnasPermitidas = [
            'id',
            'nombre',
            'laboratorio',
            'precio',
            'stock',
            'vencimiento',
        ];

        if (!in_array($orden, $columnasPermitidas)) {
            $orden = 'nombre';
        }

        if (!in_array($direccion, ['asc', 'desc'])) {
            $direccion = 'asc';
        }

        $query = Medicamento::query();

        if ($buscar) {
            $query->where(function ($consulta) use ($buscar) {
                $consulta->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('laboratorio', 'like', "%{$buscar}%");
            });
        }

        $medicamentos = $query
            ->orderBy($orden, $direccion)
            ->paginate(10)
            ->withQueryString();

        return view('medicamentos.index', compact('medicamentos'));
        }

    /**
     * Show the form for creating a new resource.  Mostrar formulario de creación
     */
    public function create()
    {
          return view('medicamentos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MedicamentoRequest $request)
    {
       Medicamento::create($request->validated());

        return redirect()->route('medicamentos.index')
            ->with('success', 'Medicamento creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
     public function show(Medicamento $medicamento)
    {
          return view('medicamentos.show', compact('medicamento'));

    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicamento $medicamento)
    {   
          return view('medicamentos.edit', compact('medicamento'));
        //
    }
    /**
     * Update the specified resource in storage.
     */
    public function update( MedicamentoRequest $request, Medicamento $medicamento)
    {
         $medicamento->update($request->validated());

        return redirect()->route('medicamentos.index')
            ->with('success', 'Medicamento actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicamento $medicamento)
    {
        if ($medicamento->recetas()->exists()) {
            return redirect()->route('medicamentos.index')
                ->with('error', 'No se puede eliminar un medicamento con recetas asociadas.');
        }

        $medicamento->delete();

        return redirect()->route('medicamentos.index')
            ->with('success', 'Medicamento eliminado correctamente');
    }
}
