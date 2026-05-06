<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PrediksiController extends Controller
{
    /**
     * Menampilkan Halaman Dashboard Utama / Prediksi
     */
    public function index()
    {
        // Mengembalikan view utama dengan layout yang telah dibuat
        return view('prediksi.index');
    }

    /**
     * Memproses input manual dan mengirim ke external API
     */
    public function predictManual(Request $request)
    {
        // 1. Validasi input dari user
        $validated = $request->validate([
            'suhu'      => 'required|numeric',
            'kelembapan'=> 'required|numeric',
            'tekanan'   => 'required|numeric',
            'angin'     => 'required|numeric',
        ]);

        try {
            // 2. Simulasi pemanggilan HTTP POST ke external API (Apache Spark/Python)
            // Menggunakan timeout agar tidak hang jika API mati
            /* 
            // Kode asli jika API sudah tersedia:
            $response = Http::timeout(10)->post('http://api-spark-dummy.local/predict', [
                'suhu' => $validated['suhu'],
                'kelembapan' => $validated['kelembapan'],
                'tekanan' => $validated['tekanan'],
                'angin' => $validated['angin']
            ]);
            
            if ($response->successful()) {
                $hasil = $response->json();
            }
            */

            // DUMMY RESPONSE (Mocking hasil prediksi)
            // Asumsi probabilitas dihitung secara dummy dari kombinasi nilai
            $probabilitas = min(100, max(0, ($validated['suhu'] * 1.5) + ($validated['kelembapan'] * 0.5) - ($validated['tekanan'] * 0.05) + ($validated['angin'] * 2)));
            $kategori = $probabilitas >= 60 ? 'Ekstrem' : 'Tidak Ekstrem';

            $hasil = [
                'kategori' => $kategori,
                'probabilitas' => round($probabilitas, 2)
            ];

            // 3. Mengembalikan response dengan membawa data hasil prediksi
            return back()->with([
                'success' => 'Prediksi berhasil dilakukan!',
                'hasil_manual' => $hasil,
                'input_data' => $validated
            ]);

        } catch (\Exception $e) {
            // Mencatat error jika API bermasalah
            Log::error('API Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghubungi server prediksi. Silakan coba lagi.');
        }
    }

    /**
     * Menerima upload file CSV untuk pemrosesan batch dummy
     */
    public function uploadDataset(Request $request)
    {
        // 1. Validasi file agar hanya menerima csv
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:5120', // Maks 5MB
        ]);

        if ($request->hasFile('file_csv')) {
            $file = $request->file('file_csv');
            
            // 2. Membaca isi file secara sederhana (hanya membaca baris pertama/header untuk contoh)
            if (($handle = fopen($file->getRealPath(), "r")) !== FALSE) {
                $header = fgetcsv($handle, 1000, ",");
                fclose($handle);
                
                // Cek apakah header sesuai ekspektasi (opsional)
                // Contoh: if($header[0] !== 'suhu') ...
            }

            // 3. Mengembalikan pesan sukses (Simulasi data siap diproses massal)
            return back()->with('upload_success', 'File ' . $file->getClientOriginalName() . ' berhasil diunggah. Data sedang diproses di latar belakang secara massal (Batch Processing).');
        }

        return back()->with('error', 'Tidak ada file yang diunggah.');
    }

    /**
     * Memproses What-If Analysis via AJAX
     */
    public function whatIfAnalysis(Request $request)
    {
        // Pastikan request berupa JSON / AJAX
        $validated = $request->validate([
            'suhu'      => 'required|numeric',
            'kelembapan'=> 'required|numeric',
            'tekanan'   => 'required|numeric',
            'angin'     => 'required|numeric',
        ]);

        // Simulasi hitung probabilitas dummy secara real-time
        // Dalam kasus nyata, di sini menembak API Spark yang sama seperti predictManual
        $probabilitas = min(100, max(0, ($validated['suhu'] * 1.5) + ($validated['kelembapan'] * 0.5) - ($validated['tekanan'] * 0.05) + ($validated['angin'] * 2)));
        $kategori = $probabilitas >= 60 ? 'Ekstrem' : 'Tidak Ekstrem';

        // Mengembalikan response JSON untuk di-parse oleh JS di Frontend
        return response()->json([
            'status' => 'success',
            'data' => [
                'kategori' => $kategori,
                'probabilitas' => round($probabilitas, 2),
                'indikator_warna' => $probabilitas >= 60 ? 'text-red-600' : 'text-green-600',
                'bg_warna' => $probabilitas >= 60 ? 'bg-red-100' : 'bg-green-100'
            ]
        ]);
    }
}
