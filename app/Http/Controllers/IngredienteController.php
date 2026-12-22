<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use Illuminate\Http\Request;

class IngredienteController extends Controller
{
    public function index()
    {
        $ingredientes = Ingrediente::orderBy('nombre')->get();

        return view('ingredientes.index', compact('ingredientes'));
    }

    public function create()
    {
        return view('ingredientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:ingredientes,nombre',
        ]);

        Ingrediente::create($validated);

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente creado correctamente.');
    }

    public function show(Ingrediente $ingrediente)
    {
        $ingrediente->load([
            'recetas' => fn($query) => $query->where('es_publica', true)
        ]);

        return view('ingredientes.show', compact('ingrediente'));
    }

    public function edit(Ingrediente $ingrediente)
    {
        return view('ingredientes.edit', compact('ingrediente'));
    }

    public function update(Request $request, Ingrediente $ingrediente)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:ingredientes,nombre,' . $ingrediente->id,
        ]);

        $ingrediente->update($validated);

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente actualizado correctamente.');
    }

    public function destroy(Ingrediente $ingrediente)
    {
        if ($ingrediente->recetas()->exists()) {
            return redirect()->route('ingredientes.index')
                ->with('error', 'No se puede eliminar el ingrediente porque se usa en alguna receta.');
        }

        $ingrediente->delete();

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente eliminado correctamente.');
    }
}