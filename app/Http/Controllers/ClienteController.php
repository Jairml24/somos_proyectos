<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ClienteController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Maestros/Clientes/Index', [
            'clientes' => Cliente::orderBy('nombre')->get([
                'id', 'tipo_documento', 'numero_documento', 'nombre',
                'telefono', 'email', 'direccion', 'activo',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Cliente::create([...$this->validar($request), 'activo' => true]);

        return back()->with('success', 'Cliente creado correctamente.');
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $cliente->update($this->validar($request, $cliente));

        return back()->with('success', 'Cliente actualizado correctamente.');
    }

    public function toggleEstado(Cliente $cliente): RedirectResponse
    {
        $cliente->update(['activo' => ! $cliente->activo]);

        return back()->with(
            'success',
            $cliente->activo ? 'Cliente activado correctamente.' : 'Cliente desactivado correctamente.'
        );
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        try {
            $cliente->delete();
        } catch (QueryException $e) {
            // SQLSTATE 23000 = otras tablas usan a este cliente
            if ((string) $e->getCode() === '23000') {
                return back()->with(
                    'error',
                    'No se puede eliminar: el cliente tiene registros relacionados. Desactívalo en su lugar.'
                );
            }

            throw $e;
        }

        return back()->with('success', 'Cliente eliminado correctamente.');
    }

    /** Validación compartida: $cliente es null al crear. */
    private function validar(Request $request, ?Cliente $cliente = null): array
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
                Rule::unique(Cliente::class)
                    ->where('tipo_documento', $request->input('tipo_documento'))
                    ->ignore($cliente),
            ],
            'nombre' => ['required', 'string', 'max:200'],
            'telefono' => ['nullable', 'digits:9'],
            'email' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ], [], [
            'tipo_documento' => 'tipo de documento',
            'numero_documento' => 'número de documento',
            'nombre' => 'nombre o razón social',
            'telefono' => 'teléfono',
            'email' => 'correo electrónico',
            'direccion' => 'dirección',
        ]);
    }
}