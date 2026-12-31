<?php

namespace App\Http\Controllers;

use App\Models\TipoTerreno;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TipoTerrenoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Maestros/TiposTerreno/Index', [
            'terrenos' => TipoTerreno::orderBy('nombre')->get(['id', 'nombre', 'descripcion', 'activo']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        TipoTerreno::create([...$this->validar($request), 'activo' => true]);

        return back()->with('success', 'Tipo de terreno creado correctamente.');
    }

    public function update(Request $request, TipoTerreno $terreno): RedirectResponse
    {
        $terreno->update($this->validar($request, $terreno));

        return back()->with('success', 'Tipo de terreno actualizado correctamente.');
    }

    public function toggleEstado(TipoTerreno $terreno): RedirectResponse
    {
        $terreno->update(['activo' => ! $terreno->activo]);

        return back()->with('success', $terreno->activo ? 'Tipo de terreno activado.' : 'Tipo de terreno desactivado.');
    }

    public function destroy(TipoTerreno $terreno): RedirectResponse
    {
        try {
            $terreno->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'No se puede eliminar: tiene registros relacionados. Desactívalo en su lugar.');
            }

            throw $e;
        }

        return back()->with('success', 'Tipo de terreno eliminado correctamente.');
    }

    private function validar(Request $request, ?TipoTerreno $terreno = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique(TipoTerreno::class)->ignore($terreno)],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ], [], ['descripcion' => 'descripción']);
    }
}