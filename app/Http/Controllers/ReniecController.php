<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReniecController extends Controller
{
    public function buscar(Request $request, string $dni): JsonResponse
    {
        abort_unless($request->user()->canAny([
            'clientes.crear', 'clientes.editar',
            'proveedores.crear', 'proveedores.editar',
            'profesionales.crear', 'profesionales.editar',
        ]), 403);

        $persona = DB::table('reniec')
            ->where('le', $dni)
            ->first(['nombre', 'ape_pat', 'ape_mat']);

        abort_if(! $persona, 404);

        return response()->json([
            'nombre' => trim(preg_replace('/\s+/', ' ', "{$persona->nombre} {$persona->ape_pat} {$persona->ape_mat}")),
        ]);
    }
}