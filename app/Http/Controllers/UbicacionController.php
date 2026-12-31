<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class UbicacionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Maestros/Ubicaciones/Index', [
            'ubicaciones' => Ubicacion::orderBy('region')->orderBy('provincia')->orderBy('distrito')->get(),
            'regiones' => Ubicacion::REGIONES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Ubicacion::create([...$this->validar($request), 'activo' => true]);

        return back()->with('success', 'Ubicación creada correctamente.');
    }

    public function update(Request $request, Ubicacion $ubicacion): RedirectResponse
    {
        $ubicacion->update($this->validar($request, $ubicacion));

        return back()->with('success', 'Ubicación actualizada correctamente.');
    }

    public function toggleEstado(Ubicacion $ubicacion): RedirectResponse
    {
        $ubicacion->update(['activo' => !$ubicacion->activo]);

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(Ubicacion $ubicacion): RedirectResponse
    {
        try {
            $ubicacion->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'No se puede eliminar: tiene reuniones registradas. Desactívala.');
            }

            throw $e;
        }

        return back()->with('success', 'Ubicación eliminada correctamente.');
    }

    private function validar(Request $request, ?Ubicacion $ubicacion = null): array
    {
        return $request->validate([
            'region' => ['required', Rule::in(Ubicacion::REGIONES)],
            'provincia' => ['required', 'string', 'max:80'],
            'distrito' => [
                'required',
                'string',
                'max:80',
                Rule::unique(Ubicacion::class)
                    ->where('region', $request->input('region'))
                    ->where('provincia', $request->input('provincia'))
                    ->ignore($ubicacion),
            ],
        ], ['distrito.unique' => 'Esa ubicación ya está registrada.'], ['region' => 'región']);
    }
}