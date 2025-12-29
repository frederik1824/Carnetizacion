<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display a listing of the settings.
     */
    public function index()
    {
        // Group settings by their 'group' column for organized display
        $settings = Setting::all()->groupBy('group');

        // Get Backups
        $disk = \Illuminate\Support\Facades\Storage::disk('local');
        $files = $disk->files('Carnetizacion');
        $backups = [];

        foreach ($files as $file) {
            if (substr($file, -4) == '.zip') {
                $backups[] = [
                    'path' => $file,
                    'name' => basename($file),
                    'size' => $this->humanFilesize($disk->size($file)),
                    'date' => \Carbon\Carbon::createFromTimestamp($disk->lastModified($file))->toDateTimeString(),
                    'timestamp' => $disk->lastModified($file)
                ];
            }
        }

        // Sort by date desc
        usort($backups, function ($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        return view('settings.index', compact('settings', 'backups'));
    }

    private function humanFilesize($bytes, $decimals = 2)
    {
        $sz = 'BKMGTP';
        $factor = floor((strlen($bytes) - 1) / 3);
        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . @$sz[$factor];
    }

    /**
     * Update the specified settings.
     */
    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            $setting = Setting::where('key', $key)->first();

            if ($setting) {
                // Basic validation based on type could be added here
                $setting->update(['value' => $value]);
            }
        }

        return back()->with('success', 'Configuración actualizada correctamente.');
    }

    /**
     * Run a manual backup.
     */
    public function runBackup()
    {
        try {
            \Illuminate\Support\Facades\Artisan::call('backup:run');
            return response()->json(['success' => true, 'message' => 'Respaldo generado correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function downloadBackup(Request $request)
    {
        $path = $request->query('path');
        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
            return \Illuminate\Support\Facades\Storage::disk('local')->download($path);
        }
        return back()->with('error', 'El archivo no existe.');
    }

    public function deleteBackup(Request $request)
    {
        $path = $request->input('path');
        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($path);
            return back()->with('success', 'Respaldo eliminado correctamente.');
        }
        return back()->with('error', 'El archivo no existe.');
    }

    public function restoreBackup(Request $request)
    {
        $path = $request->input('path');
        $disk = \Illuminate\Support\Facades\Storage::disk('local');

        if (!$disk->exists($path)) {
            return response()->json(['success' => false, 'message' => 'El archivo no existe.'], 404);
        }

        try {
            $zip = new \ZipArchive;
            $fullPath = $disk->path($path);
            $extractPath = storage_path('app/temp-restore');

            if ($zip->open($fullPath) === TRUE) {
                $zip->extractTo($extractPath);
                $zip->close();

                // Find .sql file (Spatie dumper format usually in db-dumps/mysql-databaseame.sql)
                // We'll search recursively or check expected path
                $sqlFiles = glob($extractPath . '/db-dumps/*.sql');

                if (empty($sqlFiles)) {
                    // Try root search just in case
                    $sqlFiles = glob($extractPath . '/*.sql');
                }

                if (!empty($sqlFiles)) {
                    $sqlFile = $sqlFiles[0];

                    // Dangerous: Restoration
                    \Illuminate\Support\Facades\DB::disableQueryLog();
                    \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');

                    // Spatie dumps might be large, better to stream or use CLI if possible.
                    // For typical web hosting limits, unprepared might hit memory limit but we use it for simplicity.
                    // A safer way for large files on local is shelling out.
                    // Assuming Laragon windows environment:

                    $username = env('DB_USERNAME');
                    $password = env('DB_PASSWORD');
                    $database = env('DB_DATABASE');
                    $host = env('DB_HOST');
                    $port = env('DB_PORT');

                    // Construct command for MySQL
                    // "mysql" must be in PATH or provide full path. Laragon usually has it.
                    // Important: password handling
                    $command = sprintf(
                        'mysql --user=%s --password=%s --host=%s --port=%s %s < %s',
                        escapeshellarg($username),
                        escapeshellarg($password),
                        escapeshellarg($host),
                        escapeshellarg($port),
                        escapeshellarg($database),
                        escapeshellarg($sqlFile)
                    );

                    // If shell_exec is disabled or fails, fallback to DB::unprepared (might fail on large files)
                    // Let's try DB::unprepared first as it is more portable for Laravel unless file is huge

                    $sql = file_get_contents($sqlFile);
                    \Illuminate\Support\Facades\DB::unprepared($sql);

                    \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

                    // Cleanup
                    \Illuminate\Support\Facades\File::deleteDirectory($extractPath);

                    return response()->json(['success' => true, 'message' => 'Base de datos restaurada correctamente.']);
                } else {
                    \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
                    return response()->json(['success' => false, 'message' => 'No se encontró archivo SQL en el respaldo.'], 422);
                }
            } else {
                return response()->json(['success' => false, 'message' => 'No se pudo abrir el archivo ZIP.'], 500);
            }
        } catch (\Exception $e) {
            if (isset($extractPath))
                \Illuminate\Support\Facades\File::deleteDirectory($extractPath);
            return response()->json(['success' => false, 'message' => 'Error al restaurar: ' . $e->getMessage()], 500);
        }
    }
}
