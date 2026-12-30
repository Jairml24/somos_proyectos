<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Reunion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ReunionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Agenda/Index', [
            'reuniones' => Reunion::with('cliente:id,nombre,telefono')
                ->orderBy('fecha')->orderBy('hora_inicio')->get()
                ->map(fn (Reunion $r) => [
                    ...$r->only('id', 'cliente_id', 'titulo', 'fecha', 'lugar', 'apuntes'),
                    'hora_inicio' => substr($r->hora_inicio, 0, 5),
                    'hora_fin' => substr($r->hora_fin, 0, 5),
                    'clientes' => Cliente::orderBy('nombre')->get(['id', 'nombre', 'numero_documento', 'activo']),
                    'telefono' => $r->cliente->telefono,
                ]),
            'clientes' => Cliente::orderBy('nombre')->get(['id', 'nombre', 'activo']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Reunion::create($this->validar($request));

        return back()->with('success', 'Reunión agendada.');
    }

    public function update(Request $request, Reunion $reunion): RedirectResponse
    {
        $reunion->update($this->validar($request, $reunion));

        return back()->with('success', 'Reunión actualizada.');
    }

    public function destroy(Reunion $reunion): RedirectResponse
    {
        $reunion->delete();

        return back()->with('success', 'Reunión eliminada.');
    }

    private function validar(Request $request, ?Reunion $reunion = null): array
    {
        $datos = $request->validate([
            'cliente_id' => ['required', 'exists:cliente,id'],
            'titulo' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'lugar' => ['nullable', 'string', 'max:150'],
            'apuntes' => ['nullable', 'string', 'max:2000'],
        ], [
            'hora_fin.after' => 'La hora de fin debe ser posterior a la de inicio.',
        ], [
            'cliente_id' => 'cliente',
            'titulo' => 'asunto',
            'hora_inicio' => 'hora de inicio',
            'hora_fin' => 'hora de fin',
        ]);

        $cruce = Reunion::whereDate('fecha', $datos['fecha'])
            ->whereTime('hora_inicio', '<', $datos['hora_fin'])
            ->whereTime('hora_fin', '>', $datos['hora_inicio'])
            ->when($reunion, fn ($q) => $q->whereKeyNot($reunion->id))
            ->exists();

        if ($cruce) {
            throw ValidationException::withMessages(['hora_inicio' => 'Ya hay una reunión en ese horario.']);
        }

        return $datos;
    }
}