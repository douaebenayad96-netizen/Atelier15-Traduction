<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetAutoIncrement extends Command
{
    protected $signature = 'reset:auto-increment {table}';
    protected $description = 'Reset AUTO_INCREMENT for a table';

    public function handle()
    {
        $table = $this->argument('table');
        DB::statement("ALTER TABLE {$table} AUTO_INCREMENT = 1");
        $this->info("AUTO_INCREMENT reset for table: {$table}");
    }
}