<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateDatabaseCommand extends Command
{
    protected $signature = 'db:create';
    protected $description = 'Create database if not exists';

    public function handle()
    {
        $databaseName = 'payroll_joki';
        
        try {
            DB::statement("CREATE DATABASE IF NOT EXISTS `$databaseName`");
            $this->info("Database '$databaseName' berhasil dibuat!");
        } catch (\Exception $e) {
            $this->error("Gagal membuat database: " . $e->getMessage());
        }
    }
}