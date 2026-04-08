<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ScannerService;

class RunLocalScan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'app:run-local-scan';
    protected $signature = 'scan:local';

    /**
     * The console command description.
     *
     * @var string
     */
    // protected $description = 'Command description';
    protected $description = 'Menjalankan proses scan SAST dan Secret secara lokal';

    /**
     * Execute the console command.
     */
    public function handle(ScannerService $scanner)
    {
        $this->info("Memulai proses scan lokal...");
        
        $hasil = $scanner->runSecretScan();
        
        if ($hasil['status'] === 'vulnerable') {
            $this->error($hasil['message']);
        } else {
            $this->info($hasil['message']);
        }
    }
}
