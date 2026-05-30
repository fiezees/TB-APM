<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\AnalitikController;
use App\Http\Controllers\WeatherPredictionController;

// Rute Dashboard Utama / Prediksi
Route::get('/', [PrediksiController::class, 'index'])->name('dashboard');
Route::post('/prediksi/manual', [PrediksiController::class, 'predictManual'])->name('prediksi.manual');
Route::post('/prediksi/upload', [PrediksiController::class, 'uploadDataset'])->name('prediksi.upload');
Route::post('/prediksi/what-if', [PrediksiController::class, 'whatIfAnalysis'])->name('prediksi.whatif');

// Rute Evaluasi & Analitik
Route::get('/evaluasi', [AnalitikController::class, 'evaluasi'])->name('evaluasi');
Route::get('/analisis', [AnalitikController::class, 'analisis'])->name('analisis');
Route::post('/weather/predict', [WeatherPredictionController::class, 'hitungPotensiEkstrem']);