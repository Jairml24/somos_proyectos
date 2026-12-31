<?php

namespace App\Http\Controllers;

use App\Models\FormaPago;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class FormaPagoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Maestros/FormasPago/Index', [
            'formas' => FormaPago::with('cuotas')->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guardar(new FormaPago(['activo' => true]), $this->validar($request));

        return back()->with('success', 'Forma de pago creada correctamente.');
    }

    public function update(Request $request, FormaPago $forma): RedirectResponse
    {
        $this->guardar($forma, $this->validar($request, $forma));

        return back()->with('success', 'Forma de pago actualizada correctamente.');
    }

    private function guardar(FormaPago $forma, array $datos): void
    {
        DB::transaction(function () use ($forma, $datos) {
            $forma->fill(['nombre' => $datos['nombre']])->save();
            $forma->cuotas()->delete();

            foreach (array_values($datos['cuotas']) as $i => $cuota) {
                $forma->cuotas()->create(['numero' => $i + 1, 'porcentaje' => $cuota['porcentaje']]);
            }
        });
    }



    public function toggleEstado(FormaPago $forma): RedirectResponse
    {
        $forma->update(['activo' => !$forma->activo]);

        return back()->with('success', $forma->activo ? 'Forma de pago activada.' : 'Forma de pago desactivada.');
    }

    public function destroy(FormaPago $forma): RedirectResponse
    {
        try {
            $forma->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return back()->with('error', 'No se puede eliminar: tiene registros relacionados. Desactívala en su lugar.');
            }

            throw $e;
        }

        return back()->with('success', 'Forma de pago eliminada correctamente.');
    }

    private function validar(Request $request, ?FormaPago $forma = null): array
    {
        $sumaCien = function (string $campo, mixed $cuotas, \Closure $fail) {
            $total = collect($cuotas)->sum(fn($c) => (int) round((float) ($c['porcentaje'] ?? 0) * 100));

            if ($total !== 10000) {
                $fail('Los porcentajes deben sumar 100 %.');
            }
        };

        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique(FormaPago::class)->ignore($forma)],
            'cuotas' => ['bail', 'required', 'array', 'max:12', $sumaCien],
            'cuotas.*.porcentaje' => ['required', 'numeric', 'gt:0', 'max:100', 'decimal:0,2'],
        ], [], ['cuotas.*.porcentaje' => 'porcentaje']);
    }
}