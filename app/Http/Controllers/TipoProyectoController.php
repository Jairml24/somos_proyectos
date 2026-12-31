<?php

namespace App\Http\Controllers;

use App\Models\TipoProyecto;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TipoProyectoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Maestros/TiposProyecto/Index', [
            'tipos' => TipoProyecto::orderBy('nombre')->get(['id', 'nombre', 'descripcion', 'activo']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        TipoProyecto::create([...$this->validar($request), 'activo' => true]);

        return back()->with('success', 'Tipo de proyecto creado correctamente.');
    }

    public function update(Request $request, TipoProyecto $tipo): RedirectResponse
    {
        $tipo->update($this->validar($request, $tipo));

        return back()->with('success', 'Tipo de proyecto actualizado correctamente.');
    }

    public function toggleEstado(TipoProyecto $tipo): RedirectResponse
    {
        $tipo->update(['activo' => ! $tipo->activo]);

        return back()->with('success', $tipo->activo ? 'Tipo de proyecto activado.' : 'Tipo de proyecto desactivado.');
    }

    public function destroy(TipoProyecto $tipo): RedirectResponse
    {
        try {
            $tipo->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'No se puede eliminar: tiene registros relacionados. Desactívalo en su lugar.');
            }

            throw $e;
        }

        return back()->with('success', 'Tipo de proyecto eliminado correctamente.');
    }

    private function validar(Request $request, ?TipoProyecto $tipo = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique(TipoProyecto::class)->ignore($tipo)],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ], [], ['descripcion' => 'descripción']);
    }
}