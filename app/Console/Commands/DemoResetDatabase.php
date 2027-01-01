<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Console\ConfirmableTrait;
use Illuminate\Support\Facades\DB;

class DemoResetDatabase extends Command
{
    use ConfirmableTrait;

    protected $signature = 'demo:reset-db {--force : Force execution in production}';
    protected $description = 'Restore the public demo catalog from its SQLite snapshot';

    public function handle(): int
    {
        if (! $this->confirmToProceed()) return self::FAILURE;
        if (DB::getDefaultConnection() !== 'sqlite') {
            $this->error('Demo reset requires SQLite.');
            return self::FAILURE;
        }
        $source = database_path('demo.sqlite');
        $target = config('database.connections.sqlite.database');
        if (! is_file($source) || ! is_string($target) || $target === '' || $target === ':memory:') {
            $this->error('SQLite snapshot or target path is missing.');
            return self::FAILURE;
        }
        DB::disconnect('sqlite');
        if (! is_dir(dirname($target)) && ! mkdir(dirname($target), 0775, true)) {
            $this->error('Cannot create SQLite data directory.');
            return self::FAILURE;
        }
        $temporary = $target.'.tmp';
        if (! copy($source, $temporary) || ! rename($temporary, $target)) {
            @unlink($temporary);
            $this->error('Cannot restore SQLite snapshot.');
            return self::FAILURE;
        }
        $this->info('Demo SQLite database restored.');
        return self::SUCCESS;
    }
}
