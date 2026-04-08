<?php

namespace App\Services;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;

class ScannerService
{
    public function runSecretScan()
    {
        // 1. Tentukan path absolut ke gitleaks.exe dan target foldernya
        $gitleaksPath = base_path('bin/gitleaks.exe');
        $targetDir = base_path();
        
        // 2. Tentukan di mana hasil file JSON-nya akan disimpan
        $reportPath = storage_path('app/gitleaks-report.json');

        Log::info("Memulai proses Gitleaks scan...");

        // 3. Merakit command CLI (menggunakan command 'dir' sesuai dokumentasi Gitleaks v8)
        $command = "\"{$gitleaksPath}\" dir \"{$targetDir}\" --report-format json --report-path \"{$reportPath}\"";
        
        // 4. Eksekusi prosesnya!
        $result = Process::run($command);

        // 5. Cek Exit Code (0 = Aman, 1 = Leaks ditemukan)
        if ($result->exitCode() === 0) {
            Log::info("Scan Gitleaks selesai: AMAN");
            return ["status" => "secure", "message" => "Tidak ada secret yang bocor."];
        } elseif ($result->exitCode() === 1) {
            Log::warning("Scan Gitleaks selesai: BAHAYA! Secret terdeteksi.");
            // Nanti kita bisa baca isi file json-nya di sini buat dikirim ke Frontend
            return ["status" => "vulnerable", "message" => "Secret ditemukan! Cek storage/app/gitleaks-report.json"];
        } else {
            Log::error("Gitleaks error: " . $result->errorOutput());
            return ["status" => "error", "message" => "Gagal menjalankan scanner."];
        }
    }
}