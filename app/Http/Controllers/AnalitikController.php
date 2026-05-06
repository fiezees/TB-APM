<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnalitikController extends Controller
{
    /**
     * Menampilkan Halaman Evaluasi Kinerja Model
     */
    public function evaluasi()
    {
        // Data Dummy Metrics
        $metrics = [
            'accuracy' => 92,
            'precision' => 89,
            'recall' => 91,
            'f1_score' => 90
        ];

        // Data Dummy Confusion Matrix
        // Format: [ [True Negative, False Positive], [False Negative, True Positive] ]
        $confusionMatrix = [
            'tn' => 450, // True Negative (Tidak Ekstrem diprediksi Tidak Ekstrem)
            'fp' => 45,  // False Positive (Tidak Ekstrem diprediksi Ekstrem)
            'fn' => 30,  // False Negative (Ekstrem diprediksi Tidak Ekstrem)
            'tp' => 320  // True Positive (Ekstrem diprediksi Ekstrem)
        ];

        return view('analitik.evaluasi', compact('metrics', 'confusionMatrix'));
    }

    /**
     * Menampilkan Halaman Analisis Feature Importance & Visualisasi Data
     */
    public function analisis()
    {
        // Data Dummy Feature Importance
        $featureImportance = [
            'labels' => ['Kelembapan', 'Tekanan Udara', 'Suhu', 'Kecepatan Angin'],
            'data' => [45, 25, 20, 10]
        ];

        // Data Dummy Tren Historis (7 Hari Terakhir)
        $trenHistoris = [
            'tanggal' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            'suhu' => [28.5, 29.0, 31.2, 30.5, 27.8, 26.5, 28.0],
            'curah_hujan' => [12, 5, 0, 0, 45, 80, 20] // mm
        ];

        return view('analitik.analisis', compact('featureImportance', 'trenHistoris'));
    }
}
