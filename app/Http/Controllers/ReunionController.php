<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Reunion;
use App\Models\Ubicacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ReunionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Agenda/Index', [
            'reuniones' => Reunion::with('cliente:id,nombre,telefono', 'ubicacion')
                ->orderBy('fecha')->orderBy('hora_inicio')->get()
                ->map(fn (Reunion $r) => [
                    ...$r->only('id', 'cliente_id', 'titulo', 'fecha', 'modalidad', 'cobrado', 'monto', 'ubicacion_id', 'lugar', 'apuntes', 'estado', 'motivo'),
                    'hora_inicio' => substr($r->hora_inicio, 0, 5),
                    'hora_fin' => substr($r->hora_fin, 0, 5),
                    'cliente' => $r->cliente->nombre,
                    'telefono' => $r->cliente->telefono,
                    'ubicacion' => $r->ubicacion
                        ? "{$r->ubicacion->distrito}, {$r->ubicacion->provincia}, {$r->ubicacion->region}"
                        : null,
                ]),
            'clientes' => Cliente::orderBy('nombre')->get(['id', 'nombre', 'numero_documento', 'activo']),
            'ubicaciones' => Ubicacion::orderBy('distrito')->get(),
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

    public function cambiarEstado(Request $request, Reunion $reunion): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(['programada', 'realizada', 'anulada'])],
            'motivo' => ['nullable', 'required_if:estado,anulada', 'string', 'max:255'],
        ], [
            'motivo.required_if' => 'Escribe el motivo de la anulación.',
        ]);

        // Al recuperar una anulada, su horario puede estar ocupado
        if ($reunion->estado === 'anulada' && $datos['estado'] !== 'anulada'
            && $this->hayCruce($reunion->fecha, $reunion->hora_inicio, $reunion->hora_fin, $reunion->id)) {
            return back()->with('error', 'Ese horario ya está ocupado por otra reunión.');
        }

        $reunion->update([
            'estado' => $datos['estado'],
            'motivo' => $datos['estado'] === 'programada' ? null : ($datos['motivo'] ?? null),
        ]);

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(Reunion $reunion): RedirectResponse
    {
        $reunion->delete();

        return back()->with('success', 'Reunión eliminada.');
    }

    private function hayCruce(string $fecha, string $inicio, string $fin, ?int $ignorar = null): bool
    {
        return Reunion::whereDate('fecha', $fecha)
            ->where('estado', '!=', 'anulada')
            ->whereTime('hora_inicio', '<', $fin)
            ->whereTime('hora_fin', '>', $inicio)
            ->when($ignorar, fn ($q) => $q->whereKeyNot($ignorar))
            ->exists();
    }

    private function validar(Request $request, ?Reunion $reunion = null): array
    {
        $llevaMonto = $request->input('modalidad') === 'fuera' && $request->boolean('cobrado');

        // Si no corresponde cobro, se descarta lo que haya quedado escrito
        if (! $llevaMonto) {
            $request->merge(['monto' => null]);
        }

        $datos = $request->validate([
            'cliente_id' => ['required', 'exists:cliente,id'],
            'titulo' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'modalidad' => ['required', Rule::in(['virtual', 'estudio', 'fuera'])],
            'cobrado' => ['nullable', 'required_if:modalidad,fuera', 'boolean'],
            'monto' => ['nullable', Rule::requiredIf($llevaMonto), 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            'ubicacion_id' => ['nullable', 'required_if:modalidad,fuera', 'exists:ubicacion,id'],
            'lugar' => ['nullable', 'required_if:modalidad,fuera', 'string', 'max:150'],
            'apuntes' => ['nullable', 'string', 'max:2000'],
        ], [
            'hora_fin.after' => 'La hora de fin debe ser posterior a la de inicio.',
            'cobrado.required_if' => 'Indica si la visita es cobrada.',
            'monto.required' => 'Escribe el monto.',
            'monto.gt' => 'El monto debe ser mayor a cero.',
            'monto.decimal' => 'El monto admite hasta dos decimales.',
            'ubicacion_id.required_if' => 'Elige la ubicación.',
            'lugar.required_if' => 'Escribe la dirección exacta.',
        ], [
            'cliente_id' => 'cliente',
            'titulo' => 'asunto',
            'hora_inicio' => 'hora de inicio',
            'hora_fin' => 'hora de fin',
            'ubicacion_id' => 'ubicación',
            'lugar' => 'dirección',
        ]);

        // Virtual y estudio no llevan cobro ni dirección
        if ($datos['modalidad'] !== 'fuera') {
            $datos = [...$datos, 'cobrado' => null, 'ubicacion_id' => null, 'lugar' => null];
        }

        if ($reunion?->estado !== 'anulada'
            && $this->hayCruce($datos['fecha'], $datos['hora_inicio'], $datos['hora_fin'], $reunion?->id)) {
            throw ValidationException::withMessages(['hora_inicio' => 'Ya hay una reunión en ese horario.']);
        }

        return $datos;
    }
}