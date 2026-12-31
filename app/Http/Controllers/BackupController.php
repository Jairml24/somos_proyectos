<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Throwable;

class BackupController extends Controller
{
    /**
     * Disco donde se almacenan los backups.
     */
    private function disk()
    {
        return Storage::disk('local');
    }

    /**
     * Directorio utilizado por Spatie.
     */
    private function backupDirectory(): string
    {
        return config('backup.backup.name');
    }

    /**
     * Mostrar historial de backups.
     */
    public function index()
    {
        $disk = $this->disk();
        $directory = $this->backupDirectory();

        $backups = [];

        if ($disk->exists($directory)) {
            foreach ($disk->files($directory) as $file) {
                if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'zip') {
                    continue;
                }

                $backups[] = [
                    'name' => basename($file),
                    'size' => $disk->size($file),
                    'size_formatted' => $this->formatBytes($disk->size($file)),
                    'created_at' => date(
                        'd/m/Y H:i:s',
                        $disk->lastModified($file)
                    ),
                    'timestamp' => $disk->lastModified($file),
                ];
            }
        }

        usort($backups, function ($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        $totalSize = array_sum(array_column($backups, 'size'));

        return Inertia::render('Seguridad/Backups/Index', [
            'backups' => $backups,
            'statistics' => [
                'total' => count($backups),
                'total_size' => $totalSize,
                'total_size_formatted' => $this->formatBytes($totalSize),
                'last_backup' => $backups[0]['created_at'] ?? null,
            ],
        ]);
    }

    /**
     * Generar backup manual de la base de datos.
     */
    public function store()
    {
        try {
            $exitCode = Artisan::call('backup:run', [
                '--only-db' => true,
            ]);

            $output = Artisan::output();

            if ($exitCode !== 0) {
                return back()->with(
                    'error',
                    'No se pudo generar el backup. ' . trim($output)
                );
            }

            return back()->with(
                'success',
                'Backup de la base de datos generado correctamente.'
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Ocurrió un error al generar el backup: ' . $e->getMessage()
            );
        }
    }

    /**
     * Descargar un backup.
     */
    public function download(string $filename)
    {
        $path = $this->getBackupPath($filename);

        if (!$path || !$this->disk()->exists($path)) {
            abort(404, 'Backup no encontrado.');
        }

        return $this->disk()->download($path, $filename);
    }

    /**
     * Eliminar un backup.
     */
    public function destroy(string $filename)
    {
        $path = $this->getBackupPath($filename);

        if (!$path || !$this->disk()->exists($path)) {
            return back()->with(
                'error',
                'El backup solicitado no existe.'
            );
        }

        try {
            $this->disk()->delete($path);

            return back()->with(
                'success',
                'Backup eliminado correctamente.'
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'No se pudo eliminar el backup.'
            );
        }
    }

    /**
     * Validar el nombre y obtener la ruta de un backup.
     */
    private function getBackupPath(string $filename): ?string
    {
        // Solo se permiten nombres de archivos ZIP.
        if (
            $filename === '' ||
            basename($filename) !== $filename ||
            strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== 'zip'
        ) {
            return null;
        }

        return $this->backupDirectory() . '/' . $filename;
    }

    /**
     * Convertir bytes a una unidad legible.
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes === 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $index = (int) floor(log($bytes, 1024));
        $index = min($index, count($units) - 1);

        return round($bytes / (1024 ** $index), 2)
            . ' ' . $units[$index];
    }
}
