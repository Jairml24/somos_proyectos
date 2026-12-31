<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProveedorController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Maestros/Proveedores/Index', [
            'proveedores' => Proveedor::orderBy('nombre')->get([
                'id', 'tipo_documento', 'numero_documento', 'nombre',
                'contacto', 'telefono', 'email', 'direccion', 'activo',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Proveedor::create([...$this->validar($request), 'activo' => true]);

        return back()->with('success', 'Proveedor creado correctamente.');
    }

    public function update(Request $request, Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update($this->validar($request, $proveedor));

        return back()->with('success', 'Proveedor actualizado correctamente.');
    }

    public function toggleEstado(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update(['activo' => ! $proveedor->activo]);

        return back()->with(
            'success',
            $proveedor->activo ? 'Proveedor activado correctamente.' : 'Proveedor desactivado correctamente.'
        );
    }

    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        try {
            $proveedor->delete();
        } catch (QueryException $e) {
            // SQLSTATE 23000 = otras tablas usan a este proveedor
            if ((string) $e->getCode() === '23000') {
                return back()->with(
                    'error',
                    'No se puede eliminar: el proveedor tiene registros relacionados. Desactívalo en su lugar.'
                );
            }

            throw $e;
        }

        return back()->with('success', 'Proveedor eliminado correctamente.');
    }

    /** Validación compartida: $proveedor es null al crear. */
    private function validar(Request $request, ?Proveedor $proveedor = null): array
    {
        $request->merge([
            'numero_documento' => mb_strtoupper(trim((string) $request->input('numero_documento'))),
            'telefono' => filled($request->input('telefono')) ? trim($request->input('telefono')) : null,
            'email' => filled($request->input('email')) ? mb_strtolower(trim($request->input('email'))) : null,
        ]);

        $formato = match ($request->input('tipo_documento')) {
            'DNI' => 'digits:8',
            'RUC' => 'digits:11',
            default => 'max:12', // carné de extranjería: formato libre
        };

        return $request->validate([
            'tipo_documento' => ['required', Rule::in(['DNI', 'RUC', 'CE'])],
            'numero_documento' => [
                'required', 'string', $formato,
                Rule::unique(Proveedor::class)
                    ->where('tipo_documento', $request->input('tipo_documento'))
                    ->ignore($proveedor),
            ],
            'nombre' => ['required', 'string', 'max:200'],
            'contacto' => ['nullable', 'string', 'max:150'],
            'telefono' => ['nullable', 'digits:9'],
            'email' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ], [], [
            'tipo_documento' => 'tipo de documento',
            'numero_documento' => 'número de documento',
            'nombre' => 'nombre o razón social',
            'contacto' => 'persona de contacto',
            'telefono' => 'teléfono',
            'email' => 'correo electrónico',
            'direccion' => 'dirección',
        ]);
    }
}