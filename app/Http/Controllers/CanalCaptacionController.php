<?php

namespace App\Http\Controllers;

use App\Models\CanalCaptacion;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CanalCaptacionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Maestros/CanalesCaptacion/Index', [
            'canales' => CanalCaptacion::orderBy('nombre')->get(['id', 'nombre', 'activo']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        CanalCaptacion::create([...$this->validar($request), 'activo' => true]);

        return back()->with('success', 'Canal de captación creado correctamente.');
    }

    public function update(Request $request, CanalCaptacion $canal): RedirectResponse
    {
        $canal->update($this->validar($request, $canal));

        return back()->with('success', 'Canal de captación actualizado correctamente.');
    }

    public function toggleEstado(CanalCaptacion $canal): RedirectResponse
    {
        $canal->update(['activo' => ! $canal->activo]);

        return back()->with('success', $canal->activo ? 'Canal de captación activado.' : 'Canal de captación desactivado.');
    }

    public function destroy(CanalCaptacion $canal): RedirectResponse
    {
        try {
            $canal->delete();
        } catch (QueryException $e) {
            // 23000 = la llave foránea impide borrarlo porque está en uso
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            return back()->with('error', 'No se puede eliminar porque tiene registros relacionados. Desactívalo.');
        }

        return back()->with('success', 'Canal de captación eliminado correctamente.');
    }

    /**
     * Validación compartida: $canal es null al crear.
     */
    private function validar(Request $request, ?CanalCaptacion $canal = null): array
    {
        $request->merge(['nombre' => trim((string) $request->input('nombre'))]);

        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('canal_captacion', 'nombre')->ignore($canal)],
        ], [], [
            'nombre' => 'nombre',
        ]);
    }
}
