<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Throwable;

class BackupController extends Controller
{
    private const RUTA_MYSQL = 'C:/laragon/bin/mysql/mysql-8.0.30-winx64/bin/';

    public function index()
    {
        $disk = $this->disk();

        $backups = collect($disk->files($this->carpeta()))
            ->filter(fn (string $file) => str_ends_with(strtolower($file), '.zip'))
            ->map(fn (string $file) => [
                'name' => basename($file),
                'size' => $disk->size($file),
                'size_formatted' => $this->formatBytes($disk->size($file)),
                'created_at' => date('d/m/Y H:i:s', $disk->lastModified($file)),
                'timestamp' => $disk->lastModified($file),
            ])
            ->sortByDesc('timestamp')
            ->values();

        $total = $backups->sum('size');

        return Inertia::render('Seguridad/Backups/Index', [
            'backups' => $backups,
            'statistics' => [
                'total' => $backups->count(),
                'total_size' => $total,
                'total_size_formatted' => $this->formatBytes($total),
                'last_backup' => $backups->first()['created_at'] ?? null,
            ],
        ]);
    }

    public function store()
    {
        try {
            config(['database.connections.mysql.dump.dump_binary_path' => self::RUTA_MYSQL]);

            if (Artisan::call('backup:run', ['--only-db' => true]) !== 0) {
                \Log::error('Backup falló', ['salida' => Artisan::output()]);

                return back()->with('error', 'No se pudo generar el backup. Revisa storage/logs/laravel.log.');
            }

            return back()->with('success', 'Backup generado correctamente.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Ocurrió un error al generar el backup.');
        }
    }

    public function download(string $filename)
    {
        $path = $this->rutaExistente($filename);
        abort_if(! $path, 404, 'Backup no encontrado.');

        // Limpia cualquier salida previa que pueda cortar o dañar la descarga
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download($this->disk()->path($path), $filename);
    }

    public function destroy(string $filename)
    {
        $path = $this->rutaExistente($filename);

        if (! $path || ! $this->disk()->delete($path)) {
            return back()->with('error', 'No se pudo eliminar el backup.');
        }

        return back()->with('success', 'Backup eliminado correctamente.');
    }

    private function disk()
    {
        return Storage::disk(config('backup.backup.destination.disks')[0]);
    }

    private function carpeta(): string
    {
        return config('backup.backup.name');
    }

    /** Devuelve la ruta solo si es un ZIP válido que existe. */
    private function rutaExistente(string $filename): ?string
    {
        if (basename($filename) !== $filename || ! str_ends_with(strtolower($filename), '.zip')) {
            return null;
        }

        $path = $this->carpeta().'/'.$filename;

        return $this->disk()->exists($path) ? $path : null;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $unidades = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = min((int) floor(log($bytes, 1024)), count($unidades) - 1);

        return round($bytes / (1024 ** $i), 2).' '.$unidades[$i];
    }
}