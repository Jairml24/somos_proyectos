<?php

namespace App\Http\Controllers;

use App\Models\Profesional;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProfesionalController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Maestros/Profesionales/Index', [
            'profesionales' => Profesional::orderBy('nombre')->get([
                'id', 'tipo_documento', 'numero_documento', 'nombre', 'profesion',
                'numero_colegiatura', 'telefono', 'email', 'activo',
            ]),
            'profesiones' => Profesional::PROFESIONES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Profesional::create([...$this->validar($request), 'activo' => true]);

        return back()->with('success', 'Profesional creado correctamente.');
    }

    public function update(Request $request, Profesional $profesional): RedirectResponse
    {
        $profesional->update($this->validar($request, $profesional));

        return back()->with('success', 'Profesional actualizado correctamente.');
    }

    public function toggleEstado(Profesional $profesional): RedirectResponse
    {
        $profesional->update(['activo' => ! $profesional->activo]);

        return back()->with(
            'success',
            $profesional->activo ? 'Profesional activado correctamente.' : 'Profesional desactivado correctamente.'
        );
    }

    public function destroy(Profesional $profesional): RedirectResponse
    {
        try {
            $profesional->delete();
        } catch (QueryException $e) {
            // SQLSTATE 23000 = otras tablas usan a este profesional
            if ((string) $e->getCode() === '23000') {
                return back()->with(
                    'error',
                    'No se puede eliminar: el profesional tiene registros relacionados. Desactívalo en su lugar.'
                );
            }

            throw $e;
        }

        return back()->with('success', 'Profesional eliminado correctamente.');
    }

    /** Validación compartida: $profesional es null al crear. */
    private function validar(Request $request, ?Profesional $profesional = null): array
    {
        $request->merge([
            'numero_documento' => mb_strtoupper(trim((string) $request->input('numero_documento'))),
            'telefono' => filled($request->input('telefono')) ? trim($request->input('telefono')) : null,
            'email' => filled($request->input('email')) ? mb_strtolower(trim($request->input('email'))) : null,
        ]);

        $formato = $request->input('tipo_documento') === 'DNI'
            ? 'digits:8'
            : 'max:12'; // carné de extranjería: formato libre

        return $request->validate([
            'tipo_documento' => ['required', Rule::in(['DNI', 'CE'])],
            'numero_documento' => [
                'required', 'string', $formato,
                Rule::unique(Profesional::class)
                    ->where('tipo_documento', $request->input('tipo_documento'))
                    ->ignore($profesional),
            ],
            'nombre' => ['required', 'string', 'max:200'],
            'profesion' => ['required', Rule::in(Profesional::PROFESIONES)],
            'numero_colegiatura' => ['nullable', 'string', 'max:20'],
            'telefono' => ['nullable', 'digits:9'],
            'email' => ['nullable', 'email', 'max:255'],
        ], [], [
            'tipo_documento' => 'tipo de documento',
            'numero_documento' => 'número de documento',
            'nombre' => 'nombres y apellidos',
            'profesion' => 'profesión',
            'numero_colegiatura' => 'número de colegiatura',
            'telefono' => 'teléfono',
            'email' => 'correo electrónico',
        ]);
    }
}