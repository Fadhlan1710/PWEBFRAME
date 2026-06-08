<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class IotController extends Controller
{
    // Fungsi untuk menampilkan halaman Dashboard utama
    public function index()
    {
        // Ambil 1 data terbaru untuk Indikator Card atas
        $latest = DB::table('sensor_logs')->latest()->first();

        // Ambil 10 data terbaru untuk Tabel Riwayat bawah
        $logs = DB::table('sensor_logs')->latest()->take(10)->get();

        // Arahkan ke file resources/views/products/index.blade.php
        return view('products.index', compact('latest', 'logs'));
    }

    // Fungsi untuk menerima kiriman data dari ESP32
    public function simpanData(Request $request)
    {
        // 1. Ambil Data Sensor
        $suhu = $request->suhu;
        $kelembapan = $request->kelembapan_tanah;

        // 2. JALANKAN LOGIKA FUZZY (SIMULASI)
        
        // A. Fuzzifikasi Kelembapan (Sederhana)
        $uKering = ($kelembapan <= 50) ? (50 - $kelembapan) / 50 : 0;
        $uLembap = ($kelembapan > 30 && $kelembapan < 70) ? 0.5 : 0; // Contoh statis dulu
        
        // B. Aturan (Rule Evaluation) - Kita ambil contoh 2 aturan saja biar simpel
        // Rule 1: IF Kering AND Panas THEN Lama (90 detik)
        $skor_r1 = min($uKering, 0.8); // Angka 0.8 anggap saja skor suhu panas
        $z1 = 90;

        // Rule 2: IF Lembap AND Panas THEN Sebentar (30 detik)
        $skor_r2 = min($uLembap, 0.8);
        $z2 = 30;

        // C. Defuzzifikasi (Sugeno)
        $total_skor = $skor_r1 + $skor_r2;
        if ($total_skor > 0) {
            $durasi_final = (($skor_r1 * $z1) + ($skor_r2 * $z2)) / $total_skor;
        } else {
            $durasi_final = 0;
        }

        // 3. Simpan ke Database
        DB::table('sensor_logs')->insert([
            'suhu' => $suhu,
            'kelembapan_tanah' => $kelembapan,
            'status_pompa' => ($durasi_final > 0) ? 'ON' : 'OFF',
            'durasi_fuzzy' => round($durasi_final),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'success', 'durasi' => $durasi_final], 200);
    }

    // Fungsi Simulasi Fuzzifikasi Kelembapan Tanah
    private function hitungFuzzyKelembapan($kelembapan)
    {
        $uKering = 0;
        $uLembap = 0;
        $uBasah = 0;

        // 1. Hitung Keanggotaan Kering
        if ($kelembapan <= 30) {
            $uKering = 1;
        } elseif ($kelembapan > 30 && $kelembapan < 50) {
            $uKering = (50 - $kelembapan) / (50 - 30);
        } else {
            $uKering = 0;
        }

        // 2. Hitung Keanggotaan Lembap
        if ($kelembapan > 30 && $kelembapan <= 50) {
            $uLembap = ($kelembapan - 30) / (50 - 30);
        } elseif ($kelembapan > 50 && $kelembapan < 70) {
            $uLembap = (70 - $kelembapan) / (70 - 50);
        } else {
            $uLembap = 0;
        }

        // 3. Hitung Keanggotaan Basah
        if ($kelembapan >= 70) {
            $uBasah = 1;
        } elseif ($kelembapan > 60 && $kelembapan < 70) {
            $uBasah = ($kelembapan - 60) / (70 - 60);
        } else {
            $uBasah = 0;
        }

        // Kembalikan hasil rangkuman nilai keanggotaan
        return [
            'kering' => $uKering,
            'lembap' => $uLembap,
            'basah'  => $uBasah
        ];
    }
} // <--- Kurung kurawal penutup class yang benar ada di paling akhir file!