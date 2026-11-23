<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

/**
 * DatabaseBackup — creates a mysqldump of the application database and
 * stores it in storage/app/backups/, keeping only the last N copies.
 *
 * Schedule: php artisan madar:db-backup
 * Run daily via: php artisan schedule:run  (registered in bootstrap/app.php)
 *
 * Usage:
 *   php artisan madar:db-backup           # create a backup now
 *   php artisan madar:db-backup --keep=14 # keep 14 backups (default: 7)
 *   php artisan madar:db-backup --dry-run # list what would be pruned
 */
final class DatabaseBackup extends Command
{
    protected $signature = 'madar:db-backup
                            {--keep=7 : How many backup files to retain}
                            {--dry-run : Show what would happen without writing anything}';

    protected $description = 'Dump the application database to storage/app/backups/ and prune old copies';

    public function handle(): int
    {
        $db       = config('database.connections.' . config('database.default'));
        $host     = $db['host']     ?? '127.0.0.1';
        $port     = $db['port']     ?? 3306;
        $database = $db['database'] ?? '';
        $username = $db['username'] ?? '';
        $password = $db['password'] ?? '';

        if (! $database || ! $username) {
            $this->error('Database configuration is incomplete — aborting backup.');
            return self::FAILURE;
        }

        $backupDir = storage_path('app/backups');
        if (! File::isDirectory($backupDir)) {
            File::makeDirectory($backupDir, 0750, true);
        }

        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename  = "madar_backup_{$timestamp}.sql.gz";
        $filepath  = $backupDir . DIRECTORY_SEPARATOR . $filename;

        $mysqldump = $this->findMysqldump();
        if (! $mysqldump) {
            $this->error('mysqldump executable not found. Add its directory to PATH.');
            return self::FAILURE;
        }

        if ($this->option('dry-run')) {
            $this->info("[dry-run] Would create: {$filepath}");
            $this->pruneOldBackups($backupDir, (int) $this->option('keep'), dryRun: true);
            return self::SUCCESS;
        }

        // Build the dump command — password via env var to avoid shell history exposure
        $env  = "MYSQL_PWD=" . escapeshellarg($password);
        $cmd  = "{$env} {$mysqldump} --host=" . escapeshellarg($host)
              . " --port=" . (int) $port
              . " --user=" . escapeshellarg($username)
              . " --single-transaction --quick --lock-tables=false"
              . " --skip-comments"
              . " " . escapeshellarg($database)
              . " | gzip > " . escapeshellarg($filepath)
              . " 2>&1";

        // On Windows mysqldump and gzip must be in PATH (XAMPP ships both)
        if (PHP_OS_FAMILY === 'Windows') {
            $env  = "set \"MYSQL_PWD={$password}\" && ";
            $cmd  = $env . escapeshellarg($mysqldump)
                  . " --host=" . escapeshellarg($host)
                  . " --port=" . (int) $port
                  . " --user=" . escapeshellarg($username)
                  . " --single-transaction --quick --lock-tables=false"
                  . " --skip-comments"
                  . " " . escapeshellarg($database)
                  . " > " . escapeshellarg(str_replace('.gz', '', $filepath))
                  . " 2>&1";
        }

        $this->info("Creating backup: {$filename}");
        exec($cmd, $output, $exitCode);

        if ($exitCode !== 0) {
            $detail = implode("\n", $output);
            $this->error("mysqldump failed (exit {$exitCode}): {$detail}");
            Log::error('madar:db-backup failed', ['exit' => $exitCode, 'output' => $output]);
            return self::FAILURE;
        }

        // On Windows use uncompressed file — gzip not guaranteed
        $actualFile = PHP_OS_FAMILY === 'Windows'
            ? str_replace('.gz', '', $filepath)
            : $filepath;

        $size = file_exists($actualFile) ? round(filesize($actualFile) / 1024, 1) . ' KB' : '?';
        $this->info("✅ Backup saved: " . basename($actualFile) . " ({$size})");
        Log::info('madar:db-backup succeeded', ['file' => basename($actualFile), 'size' => $size]);

        $this->pruneOldBackups($backupDir, (int) $this->option('keep'));

        return self::SUCCESS;
    }

    private function findMysqldump(): ?string
    {
        // Try XAMPP location first (Windows), then standard PATH locations
        $candidates = [
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
        ];

        foreach ($candidates as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        // Last resort: rely on PATH
        exec('which mysqldump 2>/dev/null', $out);
        if (! empty($out[0])) {
            return trim($out[0]);
        }

        // Windows — check if on PATH
        exec('where mysqldump 2>nul', $out2);
        if (! empty($out2[0])) {
            return trim($out2[0]);
        }

        return null;
    }

    private function pruneOldBackups(string $dir, int $keep, bool $dryRun = false): void
    {
        $files = collect(File::files($dir))
            ->filter(fn ($f) => str_starts_with($f->getFilename(), 'madar_backup_'))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->values();

        $toDelete = $files->slice($keep);

        if ($toDelete->isEmpty()) {
            return;
        }

        foreach ($toDelete as $file) {
            if ($dryRun) {
                $this->line("[dry-run] Would delete: {$file->getFilename()}");
            } else {
                File::delete($file->getPathname());
                $this->line("🗑  Pruned old backup: {$file->getFilename()}");
            }
        }
    }
}
