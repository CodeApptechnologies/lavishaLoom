<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('db:migrate-mysql', function () {
    $this->comment('Running MySQL migrations...');
    Artisan::call('migrate', ['--force' => true]);
    $this->info(trim(Artisan::output()));

    $this->comment('Copying data from SQLite to MySQL...');

    try {
        $sqlite = DB::connection('sqlite');
        $mysql = DB::connection('mysql');

        // Test connections
        $sqlite->statement('SELECT 1');
        $mysql->statement('SELECT 1');
        
        $this->info('✓ Both database connections working');

        $tables = $sqlite->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        $tableNames = array_map(fn ($row) => $row->name, $tables);

        $this->info('Found '.count($tableNames).' tables in SQLite');

        DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=0');

        $totalRows = 0;
        foreach ($tableNames as $table) {
            if ($table === 'migrations') {
                $this->comment("Skipping migrations table");
                continue;
            }

            if (!Schema::connection('mysql')->hasTable($table)) {
                $this->warn("Skipping missing MySQL table: {$table}");
                continue;
            }

            try {
                $rowsQuery = $sqlite->table($table)->get();
                
                // Convert stdObjects to associative arrays properly
                $rows = $rowsQuery->map(function($row) {
                    if (is_object($row)) {
                        return (array) $row;
                    }
                    return $row;
                })->toArray();
                
                $rowCount = count($rows);

                if ($rowCount === 0) {
                    $this->comment("  → {$table}: no data");
                    continue;
                }

                // Get column names from target MySQL table
                $columns = Schema::connection('mysql')->getColumnListing($table);
                
                // Filter rows to only include columns that exist in MySQL
                $filteredRows = array_map(function($row) use ($columns) {
                    return array_filter($row, function($key) use ($columns) {
                        return in_array($key, $columns);
                    }, ARRAY_FILTER_USE_KEY);
                }, $rows);

                $mysql->table($table)->truncate();
                foreach (array_chunk($filteredRows, 500) as $chunk) {
                    $mysql->table($table)->insert($chunk);
                }

                $this->info("  ✓ {$table}: {$rowCount} rows");
                $totalRows += $rowCount;
            } catch (\Exception $e) {
                $this->error("  ✗ {$table}: " . $e->getMessage());
            }
        }

        DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=1');

        $this->info("SQLite → MySQL migration completed. Total rows: {$totalRows}");
    } catch (\Exception $e) {
        $this->error('Migration failed: ' . $e->getMessage());
        return 1;
    }
})->purpose('Copy all data from SQLite to MySQL database');

Artisan::command('mail:test {email?}', function ($email = null) {
    $email = $email ?: config('mail.from.address');

    try {
        Mail::raw("This is a test email from Lavisha Loom.\n\nIf you receive it, SMTP is working.", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Lavisha Loom SMTP Test Email');
        });

        $this->info("Test email sent to {$email}");
    } catch (\Throwable $e) {
        $this->error('Mail test failed: ' . $e->getMessage());
        return 1;
    }
})->purpose('Send a test email using current SMTP mail settings');
