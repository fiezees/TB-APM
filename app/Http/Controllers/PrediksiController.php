<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PrediksiController extends Controller
{
    /**
     * URL endpoint Flask ML Model
     */
    private $flaskApiUrl = 'http://127.0.0.1:5000/api/predict-ekstrem';

    /**
     * Menampilkan Halaman Dashboard Utama / Prediksi
     */
    public function index()
    {
        // Mengembalikan view utama dengan layout yang telah dibuat
        return view('prediksi.index');
    }

    /**
     * Memproses input manual 13 parameter BMKG dan mengirim ke Flask ML API
     */
    public function predictManual(Request $request)
    {
        // 1. Validasi 13 fitur BMKG
        $validated = $request->validate([
            'TN'                  => 'required|numeric',
            'TX'                  => 'required|numeric',
            'TAVG'                => 'required|numeric',
            'RH_AVG'              => 'required|numeric',
            'RR'                  => 'required|numeric',
            'SS'                  => 'required|numeric',
            'FF_X'                => 'required|numeric',
            'DDD_X'               => 'required|numeric',
            'FF_AVG'              => 'required|numeric',
            'DDD_CAR'             => 'required|string',
            'RR_1_Hari_Lalu'      => 'required|numeric',
            'RH_AVG_1_Hari_Lalu'  => 'required|numeric',
            'TAVG_1_Hari_Lalu'    => 'required|numeric',
        ]);

        try {
            // 2. Bungkus payload sesuai format yang Flask butuhkan
            $payload = [
                'TN'                  => (float) $validated['TN'],
                'TX'                  => (float) $validated['TX'],
                'TAVG'                => (float) $validated['TAVG'],
                'RH_AVG'              => (float) $validated['RH_AVG'],
                'RR'                  => (float) $validated['RR'],
                'SS'                  => (float) $validated['SS'],
                'FF_X'                => (float) $validated['FF_X'],
                'DDD_X'               => (float) $validated['DDD_X'],
                'FF_AVG'              => (float) $validated['FF_AVG'],
                'DDD_CAR'             => $validated['DDD_CAR'],
                'RR_1_Hari_Lalu'      => (float) $validated['RR_1_Hari_Lalu'],
                'RH_AVG_1_Hari_Lalu'  => (float) $validated['RH_AVG_1_Hari_Lalu'],
                'TAVG_1_Hari_Lalu'    => (float) $validated['TAVG_1_Hari_Lalu'],
            ];

            // 3. Kirim HTTP POST ke Flask ML API
            $response = Http::timeout(10)->post($this->flaskApiUrl, $payload);

            if ($response->successful()) {
                $hasilMl = $response->json();

                $hasil = [
                    'kategori'      => $hasilMl['potensi_ekstrem_besok'] == 1 ? 'Ekstrem' : 'Tidak Ekstrem',
                    'probabilitas'  => $hasilMl['probabilitas_ekstrem'],
                ];

                return back()->with([
                    'success'      => 'Prediksi berhasil dilakukan!',
                    'hasil_manual' => $hasil,
                    'input_data'   => $validated,
                ]);
            }

            return back()->with('error', 'Flask API mengembalikan error: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Flask API Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghubungi server Flask. Pastikan Flask berjalan di port 5000. Error: ' . $e->getMessage());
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
     * Memproses What-If Analysis via AJAX — mengirim ke Flask ML API secara real-time
     */
    public function whatIfAnalysis(Request $request)
    {
        $validated = $request->validate([
            'TN'                  => 'required|numeric',
            'TX'                  => 'required|numeric',
            'TAVG'                => 'required|numeric',
            'RH_AVG'              => 'required|numeric',
            'RR'                  => 'required|numeric',
            'SS'                  => 'required|numeric',
            'FF_X'                => 'required|numeric',
            'DDD_X'               => 'required|numeric',
            'FF_AVG'              => 'required|numeric',
            'DDD_CAR'             => 'required|string',
            'RR_1_Hari_Lalu'      => 'required|numeric',
            'RH_AVG_1_Hari_Lalu'  => 'required|numeric',
            'TAVG_1_Hari_Lalu'    => 'required|numeric',
        ]);

        try {
            $payload = [
                'TN'                  => (float) $validated['TN'],
                'TX'                  => (float) $validated['TX'],
                'TAVG'                => (float) $validated['TAVG'],
                'RH_AVG'              => (float) $validated['RH_AVG'],
                'RR'                  => (float) $validated['RR'],
                'SS'                  => (float) $validated['SS'],
                'FF_X'                => (float) $validated['FF_X'],
                'DDD_X'               => (float) $validated['DDD_X'],
                'FF_AVG'              => (float) $validated['FF_AVG'],
                'DDD_CAR'             => $validated['DDD_CAR'],
                'RR_1_Hari_Lalu'      => (float) $validated['RR_1_Hari_Lalu'],
                'RH_AVG_1_Hari_Lalu'  => (float) $validated['RH_AVG_1_Hari_Lalu'],
                'TAVG_1_Hari_Lalu'    => (float) $validated['TAVG_1_Hari_Lalu'],
            ];

            $response = Http::timeout(10)->post($this->flaskApiUrl, $payload);

            if ($response->successful()) {
                $hasilMl = $response->json();
                $probabilitas = $hasilMl['probabilitas_ekstrem'];
                $kategori = $hasilMl['potensi_ekstrem_besok'] == 1 ? 'Ekstrem' : 'Tidak Ekstrem';

                return response()->json([
                    'status' => 'success',
                    'data' => [
                        'kategori'        => $kategori,
                        'probabilitas'    => round($probabilitas, 2),
                        'indikator_warna' => $probabilitas >= 10 ? 'text-red-600' : 'text-green-600',
                        'bg_warna'        => $probabilitas >= 10 ? 'bg-red-50' : 'bg-green-50',
                    ]
                ]);
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'Flask API error: ' . $response->body()
            ], 500);

        } catch (\Exception $e) {
            Log::error('What-If Flask API Error: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghubungi Flask: ' . $e->getMessage()
            ], 500);
        }
    }
}
