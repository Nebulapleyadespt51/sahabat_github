<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class ScanController extends Controller
{
    public function getLatestReport(): JsonResponse
    {
        // Gunakan path absolut secara langsung
        $filePath = storage_path('app/gitleaks-report.json');

        if (!file_exists($filePath)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Belum ada data scan.'
            ], 404);
        }

        // Baca langsung dari file
        $reportData = json_decode(file_get_contents($filePath), true);

        // --- SISTEM NPC AI (MOCKUP UNTUK FRONTEND) ---
        $aiRecommendation = "⚠️ **Peringatan AI:** Terdeteksi Hardcoded AWS Key di file `web.php` pada baris 10.\n\n" . 
                            "**Cara Memperbaiki:**\n" .
                            "1. Segera hapus string `AKIAIOS...` dari kode Anda.\n" .
                            "2. Masukkan kunci tersebut ke dalam file `.env` sebagai `AWS_ACCESS_KEY_ID=AKIAIOS...`.\n" .
                            "3. Panggil di dalam kode menggunakan fungsi `env('AWS_ACCESS_KEY_ID')`.\n\n" .
                            "*Harap segera lakukan perbaikan sebelum melakukan git push!*";

        return response()->json([
            'status' => 'success',
            'data' => [
                'scanner_results' => $reportData,
                'ai_fix_suggestion' => $aiRecommendation
            ]
        ]);
    }
}
