<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class BackupController extends Controller
{
    private string $disk = 'public';
    private string $folder = 'backups';

    public function index() {
        $settings = $this->settings();
        $backups = collect();
        if (Storage::disk($this->disk)->exists($this->folder)) {
            $files = Storage::disk($this->disk)->files($this->folder);
            $grouped = [];
            foreach ($files as $path) { $name = basename($path); if (!preg_match('/^backup_(\d{4}_\d{2}_\d{2}_\d{6})\.(sql|json)$/i', $name, $m)) continue; $stamp = $m[1]; $ext = strtolower($m[2]); if (!isset($grouped[$stamp])) $grouped[$stamp] = ['stamp' => $stamp, 'sql' => null, 'json' => null, 'size' => 0, 'modified' => null]; $full = $this->folder . '/' . $name; $size = Storage::disk($this->disk)->size($full); $mtime = Storage::disk($this->disk)->lastModified($full); $grouped[$stamp][$ext] = $name; $grouped[$stamp]['size'] += $size; if ($mtime > ($grouped[$stamp]['modified'] ?? 0)) $grouped[$stamp]['modified'] = $mtime; }
            $backups = collect($grouped)->map(function ($row) { return (object) ['stamp' => $row['stamp'], 'label' => $this->formatStamp($row['stamp']), 'sql' => $row['sql'], 'json' => $row['json'], 'size_human' => $this->humanFileSize($row['size']), 'size_bytes' => $row['size'], 'modified' => $row['modified'] ? date('Y-m-d H:i:s', $row['modified']) : null]; })->sortByDesc('stamp')->values();
        }
        $diskUsed = 0; if (Storage::disk($this->disk)->exists($this->folder)) { foreach (Storage::disk($this->disk)->allFiles($this->folder) as $f) $diskUsed += Storage::disk($this->disk)->size($f); }
        $diskInfo = (object) ['used' => $this->humanFileSize($diskUsed), 'used_bytes' => $diskUsed, 'free' => $this->humanFileSize(@disk_free_space(base_path()) ?: 0), 'total' => $this->humanFileSize(@disk_total_space(base_path()) ?: 0), 'backup_count' => $backups->count()];
        return view('admin.backup', compact('settings', 'backups', 'diskInfo'));
    }

    public function create() {
        $stamp = now()->format('Y_m_d_His');
        $sqlName = "backup_{$stamp}.sql";
        $jsonName = "backup_{$stamp}.json";
        Storage::disk($this->disk)->makeDirectory($this->folder);
        $tables = $this->getAllTables();
        $sqlLines = [];
        $jsonPayload = ['generated_at' => now()->toDateTimeString(), 'application' => config('app.name', 'BuildHome BD'), 'tables' => []];
        foreach ($tables as $table) {
            $createSql = $this->getCreateTableSql($table);
            if ($createSql) { $sqlLines[] = "-- Table: {$table}"; $sqlLines[] = "DROP TABLE IF EXISTS `{$table}`;"; $sqlLines[] = $createSql . ';'; $sqlLines[] = ''; }
            $rows = DB::table($table)->get();
            $jsonPayload['tables'][$table] = ['schema' => $createSql, 'rows' => $rows];
            if ($rows->isNotEmpty()) { $sqlLines[] = "-- Data for table: {$table}"; foreach ($rows as $row) $sqlLines[] = $this->buildInsertStatement($table, (array) $row); $sqlLines[] = ''; }
        }
        $sqlContent = implode("\n", $sqlLines);
        Storage::disk($this->disk)->put("{$this->folder}/{$sqlName}", $sqlContent);
        Storage::disk($this->disk)->put("{$this->folder}/{$jsonName}", json_encode($jsonPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return redirect()->route('admin.backup')->with('success', "Backup created successfully: {$sqlName} + {$jsonName}");
    }

    public function download($filename) {
        $filename = basename($filename);
        $path = "{$this->folder}/{$filename}";
        if (!Storage::disk($this->disk)->exists($path)) return back()->withErrors(['backup' => 'The requested backup file does not exist.']);
        $mime = $this->mimeFor($filename);
        $contents = Storage::disk($this->disk)->get($path);
        return response($contents, 200, ['Content-Type' => $mime, 'Content-Disposition' => 'attachment; filename="' . $filename . '"', 'Content-Length' => strlen($contents)]);
    }

    public function restore(Request $request) {
        $request->validate(['filename' => ['required', 'string']]);
        $filename = basename($request->input('filename'));
        $path = "{$this->folder}/{$filename}";
        if (!Storage::disk($this->disk)->exists($path)) return back()->withErrors(['backup' => 'Backup file not found.']);
        $contents = Storage::disk($this->disk)->get($path);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $statementsRun = 0; $tablesRestored = 0;
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        try {
            if ($ext === 'json') {
                $payload = json_decode($contents, true);
                if (!isset($payload['tables'])) throw new \Exception('Invalid JSON backup file.');
                foreach ($payload['tables'] as $tableName => $info) {
                    if (!Schema::hasTable($tableName)) { if (!empty($info['schema'])) DB::statement($info['schema']); else continue; }
                    DB::table($tableName)->truncate();
                    foreach (($info['rows'] ?? []) as $row) { DB::table($tableName)->insert((array) $row); $statementsRun++; }
                    $tablesRestored++;
                }
            } else {
                $statements = preg_split('/;\s*[\r\n]+/', $contents);
                foreach ($statements as $stmt) { $stmt = trim($stmt); if ($stmt === '' || str_starts_with($stmt, '--')) continue; DB::statement($stmt); $statementsRun++; }
                $tablesRestored = count($this->getAllTables());
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            return redirect()->route('admin.backup')->with('success', "Restore complete. {$tablesRestored} tables, {$statementsRun} statements executed.");
        } catch (\Throwable $e) { DB::statement('SET FOREIGN_KEY_CHECKS=1'); return back()->withErrors(['backup' => 'Restore failed: ' . $e->getMessage()]); }
    }

    public function delete($filename) {
        $filename = basename($filename);
        $path = "{$this->folder}/{$filename}";
        if (Storage::disk($this->disk)->exists($path)) { Storage::disk($this->disk)->delete($path); return back()->with('success', "Deleted {$filename}."); }
        return back()->withErrors(['backup' => 'Backup file not found.']);
    }

    private function getAllTables(): array {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') return array_map('current', DB::select("SHOW TABLES"));
        if ($driver === 'sqlite') return array_map('current', DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"));
        if ($driver === 'pgsql') return array_map('current', DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'"));
        return [];
    }

    private function getCreateTableSql(string $table): ?string {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') { $rows = DB::select("SHOW CREATE TABLE `{$table}`"); if (!empty($rows)) { $first = (array) $rows[0]; return $first['Create Table'] ?? null; } }
        if ($driver === 'sqlite') { $rows = DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name=?", [$table]); if (!empty($rows)) return $rows[0]->sql ?? null; }
        return null;
    }

    private function buildInsertStatement(string $table, array $row): string {
        $columns = array_map(fn($c) => "`{$c}`", array_keys($row));
        $values = array_map(function ($v) { if ($v === null) return 'NULL'; if (is_numeric($v)) return $v; return "'" . str_replace("'", "''", (string) $v) . "'"; }, array_values($row));
        return "INSERT INTO `{$table}` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");";
    }

    private function formatStamp(string $stamp): string {
        if (preg_match('/(\d{4})_(\d{2})_(\d{2})_(\d{2})(\d{2})(\d{2})/', $stamp, $m)) return "{$m[1]}-{$m[2]}-{$m[3]} {$m[4]}:{$m[5]}:{$m[6]}";
        return $stamp;
    }

    private function humanFileSize(int $bytes): string {
        if ($bytes <= 0) return '0 B';
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes, 1024));
        return round($bytes / pow(1024, $i), 2) . ' ' . $units[$i];
    }

    private function mimeFor(string $filename): string {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return match ($ext) { 'json' => 'application/json', 'sql' => 'application/sql', default => 'application/octet-stream' };
    }
}
