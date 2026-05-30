<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherPredictionController extends Controller
{
    public function hitungPotensiEkstrem(Request $request)
    {
        // 1. Validasi input agar data yang dikirim ke Flask tidak cacat
        $request->validate([
            'TN' => 'required|numeric',
            'TX' => 'required|numeric',
            'TAVG' => 'required|numeric',
            'RH_AVG' => 'required|numeric',
            'SS' => 'required|numeric',
            'FF_X' => 'required|numeric',
            'DDD_X' => 'required|numeric',
            'FF_AVG' => 'required|numeric',
            'DDD_CAR' => 'required', // arah angin dominan
            'RR' => 'required|numeric', // curah hujan hari ini
            'RR_1_Hari_Lalu' => 'required|numeric',
            'RH_AVG_1_Hari_Lalu' => 'required|numeric',
            'TAVG_1_Hari_Lalu' => 'required|numeric',
        ]);

        // 2. Bungkus semua fitur sesuai nama kolom di dataset BMKG kemarin
        $payload = [
            'TN' => (float)$request->TN,
            'TX' => (float)$request->TX,
            'TAVG' => (float)$request->TAVG,
            'RH_AVG' => (float)$request->RH_AVG,
            'SS' => (float)$request->SS,
            'FF_X' => (float)$request->FF_X,
            'DDD_X' => (float)$request->DDD_X,
            'FF_AVG' => (float)$request->FF_AVG,
            'DDD_CAR' => $request->DDD_CAR,
            'RR' => (float)$request->RR,
            'RR_1_Hari_Lalu' => (float)$request->RR_1_Hari_Lalu,
            'RH_AVG_1_Hari_Lalu' => (float)$request->RH_AVG_1_Hari_Lalu,
            'TAVG_1_Hari_Lalu' => (float)$request->TAVG_1_Hari_Lalu,
        ];

        // 3. Tembak ke Pabrik Flask memakai HTTP POST
        // Sesuaikan IP jika dideploy di server berbeda, sementara pakai localhost
        $response = Http::timeout(10)->post('http://127.0.0.1:5000/api/predict-ekstrem', $payload);

        // 4. Ambil respon dan berikan ke user website
        if ($response->successful()) {
            $hasilMl = $response->json();

            // Kamu bisa simpan hasil prediksi ini ke database PostgreSQL kamu terlebih dahulu di sini
            // Misal: Prediksi::create([...]);

            return response()->json([
                'success' => true,
                'data' => [
                    'persentase_risiko' => $hasilMl['probabilitas_ekstrem'] . '%',
                    'kesimpulan' => $hasilMl['potensi_ekstrem_besok'] == 1 ? 'AWAS: Berpotensi Hujan Ekstrem!' : 'Aman: Cuaca Cenderung Normal.'
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mendapatkan data dari mesin Machine Learning.'
        ], 500);
    }
}