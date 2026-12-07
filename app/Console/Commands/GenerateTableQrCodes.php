<?php

namespace App\Console\Commands;
 
use App\Models\Table;
use Illuminate\Console\Command;
 
class GenerateTableQrCodes extends Command
{
    protected $signature   = 'qr:generate {--table= : Nomor meja spesifik (opsional)}';
    protected $description  = 'Generate QR code untuk semua meja atau meja tertentu';
 
    public function handle(): int
    {
        $tables = $this->option('table')
            ? Table::where('number', $this->option('table'))->get()
            : Table::all();
 
        if ($tables->isEmpty()) {
            $this->error('Tidak ada meja ditemukan.');
            return 1;
        }
 
        $bar = $this->output->createProgressBar($tables->count());
        $bar->start();
 
        foreach ($tables as $table) {
            try {
                $table->generateQrCode();
                $this->line(" ✓ QR untuk {$table->name} → " . $table->getMenuUrl());
            } catch (\Exception $e) {
                $this->error(" ✗ Gagal untuk {$table->name}: " . $e->getMessage());
            }
            $bar->advance();
        }
 
        $bar->finish();
        $this->newLine();
        $this->info('✅ QR code berhasil digenerate!');
        $this->info('📁 File tersimpan di: ' . public_path('storage/qrcodes/'));
 
        return 0;
    }
}