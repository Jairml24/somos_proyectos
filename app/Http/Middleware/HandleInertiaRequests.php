<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Spatie\Permission\Models\Permission;
use App\Models\Reunion;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user,
                'roles' => fn () => $user ? $user->getRoleNames()->values() : [],
                'permisos' => fn () => $this->permisos($user),
            ],
            'flash' => [
                'success' => fn() => $request->session()->get('success'),
                'error' => fn() => $request->session()->get('error'),
            ],
            'avisos' => fn() => $this->avisos($user),
        ];
    }

    /**
     * Lista de permisos del usuario (el Administrador los tiene todos).
     *
     * @return array<int, string>
     */
    private function permisos($user): array
    {
        if (! $user) {
            return [];
        }

        if ($user->hasRole('Administrador')) {
            return Permission::pluck('name')->values()->all();
        }

        return $user->getAllPermissions()->pluck('name')->values()->all();
    }
    /** Reuniones de hoy (sin terminar) y de mañana. */
    private function avisos($user): array
    {
        if (!$user || !$user->can('agenda.ver')) {
            return [];
        }

        $hoy = now()->toDateString();

        return Reunion::with('cliente:id,nombre')
            ->whereDate('fecha', '>=', $hoy)
            ->whereDate('fecha', '<=', now()->addDay()->toDateString())
            ->where(fn($q) => $q->whereDate('fecha', '>', $hoy)->orWhereTime('hora_fin', '>', now()->format('H:i:s')))
            ->orderBy('fecha')->orderBy('hora_inicio')
            ->get()
            ->map(fn(Reunion $r) => [
                'id' => $r->id,
                'titulo' => $r->titulo,
                'cliente' => $r->cliente->nombre,
                'fecha' => substr((string) $r->fecha, 0, 10),
                'hora_inicio' => substr($r->hora_inicio, 0, 5),
                'hora_fin' => substr($r->hora_fin, 0, 5),
            ])
            ->all();
    }
}
