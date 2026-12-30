<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Storage;

class EmpresaController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Empresa/Index', ['empresa' => Empresa::first()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        $empresa = Empresa::firstOrNew();
        $empresa->fill($datos);

        $anteriores = [];

        // logo y representante_foto no están en $fillable: solo cambian aquí
        foreach (['logo', 'representante_foto'] as $campo) {
            if ($request->hasFile($campo)) {
                $anteriores[] = $empresa->$campo;
                $empresa->$campo = $request->file($campo)->store('empresa', 'public');
            } elseif ($request->boolean("quitar_$campo")) {
                $anteriores[] = $empresa->$campo;
                $empresa->$campo = null;
            }
        }

        $empresa->save();
        Storage::disk('public')->delete(array_filter($anteriores));

        return back()->with('success', 'Datos de la empresa guardados.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'ruc' => ['required', 'digits:11'],
            'razon_social' => ['required', 'string', 'max:200'],
            'nombre_comercial' => ['nullable', 'string', 'max:200'],
            'direccion' => ['required', 'string', 'max:255'],
            'distrito' => ['required', 'string', 'max:100'],
            'provincia' => ['required', 'string', 'max:100'],
            'departamento' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'digits:9'],
            'email' => ['nullable', 'email', 'max:255'],
            'web' => ['nullable', 'string', 'max:255'],
            'representante_dni' => ['required', 'digits:8'],
            'representante_nombre' => ['required', 'string', 'max:200'],
            'representante_cargo' => ['required', 'string', 'max:100'],
            'partida_registral' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'representante_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}