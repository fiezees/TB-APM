@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Evaluasi Kinerja Model</h1>
        <p class="text-gray-600 mt-2">Metrik performa model klasifikasi berdasarkan data uji terbaru.</p>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <!-- Accuracy -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 border-t-4 border-t-blue-500 group">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Accuracy</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-extrabold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $metrics['accuracy'] }}%</span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Ketepatan prediksi keseluruhan</p>
        </div>
        <!-- Precision -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 border-t-4 border-t-indigo-500 group">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Precision</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-extrabold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $metrics['precision'] }}%</span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Akurasi prediksi ekstrem</p>
        </div>
        <!-- Recall -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 border-t-4 border-t-purple-500 group">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Recall</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-extrabold text-gray-900 group-hover:text-purple-600 transition-colors">{{ $metrics['recall'] }}%</span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Proporsi ekstrem yang dikenali</p>
        </div>
        <!-- F1 Score -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 border-t-4 border-t-green-500 group">
            <h3 class="text-sm font-medium text-gray-500 mb-1">F1-Score</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-extrabold text-gray-900 group-hover:text-green-600 transition-colors">{{ $metrics['f1_score'] }}%</span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Keseimbangan Precision & Recall</p>
        </div>
    </div>

    <!-- Confusion Matrix Heatmap -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8 mt-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Confusion Matrix</h2>
        
        <div class="max-w-2xl mx-auto flex flex-col items-center">
            <!-- Label Atas (Predicted) -->
            <div class="flex w-full mb-2">
                <div class="w-32"></div> <!-- Spacer -->
                <div class="flex-1 flex justify-center text-sm font-semibold text-gray-600">Predicted: Tidak Ekstrem</div>
                <div class="flex-1 flex justify-center text-sm font-semibold text-gray-600">Predicted: Ekstrem</div>
            </div>
            
            <!-- Baris 1: Actual Normal -->
            <div class="flex w-full h-32 mb-2">
                <div class="w-32 flex items-center justify-end pr-4 text-sm font-semibold text-gray-600">Actual: Normal</div>
                <div class="flex-1 bg-blue-100 m-1 rounded flex flex-col items-center justify-center border border-blue-200 shadow-inner">
                    <span class="text-3xl font-bold text-blue-800">{{ $confusionMatrix['tn'] }}</span>
                    <span class="text-xs text-blue-600 mt-1">True Negative</span>
                </div>
                <div class="flex-1 bg-red-50 m-1 rounded flex flex-col items-center justify-center border border-red-100 shadow-inner">
                    <span class="text-3xl font-bold text-red-500">{{ $confusionMatrix['fp'] }}</span>
                    <span class="text-xs text-red-400 mt-1">False Positive</span>
                </div>
            </div>

            <!-- Baris 2: Actual Ekstrem -->
            <div class="flex w-full h-32">
                <div class="w-32 flex items-center justify-end pr-4 text-sm font-semibold text-gray-600">Actual: Ekstrem</div>
                <div class="flex-1 bg-red-50 m-1 rounded flex flex-col items-center justify-center border border-red-100 shadow-inner">
                    <span class="text-3xl font-bold text-red-500">{{ $confusionMatrix['fn'] }}</span>
                    <span class="text-xs text-red-400 mt-1">False Negative</span>
                </div>
                <div class="flex-1 bg-red-100 m-1 rounded flex flex-col items-center justify-center border border-red-200 shadow-inner">
                    <span class="text-3xl font-bold text-red-800">{{ $confusionMatrix['tp'] }}</span>
                    <span class="text-xs text-red-600 mt-1">True Positive</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
