<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnalitikController extends Controller
{
    private $flaskApiUrl = 'http://127.0.0.1:5000';

    /**
     * Menampilkan Halaman Evaluasi Kinerja Model
     * Data metrics diambil dari model ML yang sebenarnya
     */
    public function evaluasi()
    {
        try {
            $response = Http::timeout(10)->get($this->flaskApiUrl . '/api/model-info');

            if ($response->successful()) {
                $data = $response->json();
                $meta = $data['model_metadata'];

                $modelInfo = [
                    'algorithm'     => $meta['algorithm'],
                    'n_estimators'  => $meta['n_estimators'],
                    'n_features'    => $meta['n_features'],
                    'threshold'     => $meta['custom_threshold'] * 100,
                ];
            } else {
                $modelInfo = null;
            }
        } catch (\Exception $e) {
            Log::error('Flask model-info error: ' . $e->getMessage());
            $modelInfo = null;
        }

        return view('analitik.evaluasi', compact('modelInfo'));
    }

    /**
     * Menampilkan Halaman Analisis Feature Importance & Visualisasi Data
     * Data feature importance diambil langsung dari Random Forest model
     */
    public function analisis()
    {
        try {
            $response = Http::timeout(10)->get($this->flaskApiUrl . '/api/model-info');

            if ($response->successful()) {
                $data = $response->json();
                $fi = $data['feature_importance'];

                $featureImportance = [
                    'labels' => $fi['labels'],
                    'data'   => $fi['values'],
                ];

                $modelMetadata = $data['model_metadata'];
            } else {
                $featureImportance = null;
                $modelMetadata = null;
            }
        } catch (\Exception $e) {
            Log::error('Flask model-info error: ' . $e->getMessage());
            $featureImportance = null;
            $modelMetadata = null;
        }

        return view('analitik.analisis', compact('featureImportance', 'modelMetadata'));
    }
}
