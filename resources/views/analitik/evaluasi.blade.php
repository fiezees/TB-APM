@extends('layouts.app')

@section('title', 'Evaluasi Model')

@section('content')
<div class="space-y-8">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 break-words">Evaluasi Kinerja Model</h1>
        <p class="text-sm sm:text-base text-gray-600 mt-2 break-words">Informasi dan konfigurasi model Machine Learning yang digunakan dalam sistem prediksi.</p>
    </div>

    @if($modelInfo)
    <!-- Model Configuration Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 hover:shadow-md transition-shadow duration-300 border-t-4 border-t-blue-500 group min-w-0 overflow-hidden">
            <h3 class="text-xs sm:text-sm font-medium text-gray-500 mb-1">Algoritma</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-sm sm:text-base md:text-xl font-extrabold text-gray-900 group-hover:text-blue-600 transition-colors break-words">{{ $modelInfo['algorithm'] }}</span>
            </div>
            <p class="text-xs text-gray-400 mt-2 break-words">Ensemble Learning Method</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 hover:shadow-md transition-shadow duration-300 border-t-4 border-t-indigo-500 group min-w-0 overflow-hidden">
            <h3 class="text-xs sm:text-sm font-medium text-gray-500 mb-1">Jumlah Decision Trees</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl md:text-4xl font-extrabold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $modelInfo['n_estimators'] }}</span>
            </div>
            <p class="text-xs text-gray-400 mt-2 break-words">n_estimators (pohon keputusan)</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 hover:shadow-md transition-shadow duration-300 border-t-4 border-t-purple-500 group min-w-0 overflow-hidden">
            <h3 class="text-xs sm:text-sm font-medium text-gray-500 mb-1">Jumlah Fitur Input</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl md:text-4xl font-extrabold text-gray-900 group-hover:text-purple-600 transition-colors">{{ $modelInfo['n_features'] }}</span>
            </div>
            <p class="text-xs text-gray-400 mt-2 break-words">Parameter meteorologi BMKG</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 hover:shadow-md transition-shadow duration-300 border-t-4 border-t-amber-500 group min-w-0 overflow-hidden">
            <h3 class="text-xs sm:text-sm font-medium text-gray-500 mb-1">Custom Threshold</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl md:text-4xl font-extrabold text-gray-900 group-hover:text-amber-600 transition-colors">{{ $modelInfo['threshold'] }}%</span>
            </div>
            <p class="text-xs text-gray-400 mt-2 break-words">Batas klasifikasi ekstrem</p>
        </div>
    </div>

    <!-- Penjelasan Model -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Cara Kerja Model -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 overflow-hidden">
            <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-4 break-words">Cara Kerja Model</h2>
            <div class="space-y-4">
                <div class="flex gap-4 items-start">
                    <div class="bg-blue-100 text-blue-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-bold">1</div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-800 text-sm sm:text-base">Input Data</h3>
                        <p class="text-xs sm:text-sm text-gray-600 break-words">Sistem menerima {{ $modelInfo['n_features'] }} parameter cuaca dari BMKG (suhu, kelembapan, curah hujan, angin, dll).</p>
                    </div>
                </div>
                <div class="flex gap-4 items-start">
                    <div class="bg-indigo-100 text-indigo-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-bold">2</div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-800 text-sm sm:text-base">Proses Prediksi</h3>
                        <p class="text-xs sm:text-sm text-gray-600 break-words">{{ $modelInfo['n_estimators'] }} decision trees memproses data secara paralel dan melakukan voting untuk menentukan probabilitas.</p>
                    </div>
                </div>
                <div class="flex gap-4 items-start">
                    <div class="bg-purple-100 text-purple-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-bold">3</div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-800 text-sm sm:text-base">Hitung Probabilitas</h3>
                        <p class="text-xs sm:text-sm text-gray-600 break-words">Model menghitung probabilitas hujan ekstrem dari 0% hingga 100% berdasarkan consensus semua trees.</p>
                    </div>
                </div>
                <div class="flex gap-4 items-start">
                    <div class="bg-amber-100 text-amber-600 w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-bold">4</div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-800 text-sm sm:text-base">Klasifikasi</h3>
                        <p class="text-xs sm:text-sm text-gray-600 break-words">Jika probabilitas ≥ {{ $modelInfo['threshold'] }}% → <strong class="text-red-600">Ekstrem</strong>. Jika < {{ $modelInfo['threshold'] }}% → <strong class="text-green-600">Tidak Ekstrem</strong>.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tentang Threshold -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 overflow-hidden">
            <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-4 break-words">Tentang Custom Threshold {{ $modelInfo['threshold'] }}%</h2>
            <div class="space-y-4">
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 sm:p-4">
                    <h3 class="font-semibold text-amber-800 mb-2 text-sm sm:text-base">Mengapa bukan 50%?</h3>
                    <p class="text-xs sm:text-sm text-gray-700 break-words">Threshold standar 50% terlalu tinggi untuk kasus peringatan dini cuaca. Banyak kejadian hujan ekstrem yang terlewatkan (False Negative tinggi).</p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 sm:p-4">
                    <h3 class="font-semibold text-blue-800 mb-2 text-sm sm:text-base">Keuntungan Threshold {{ $modelInfo['threshold'] }}%</h3>
                    <ul class="text-xs sm:text-sm text-gray-700 space-y-1 list-disc list-inside">
                        <li>Lebih sensitif mendeteksi potensi hujan ekstrem</li>
                        <li>Recall lebih tinggi — lebih sedikit kejadian yang terlewat</li>
                        <li>Cocok untuk sistem peringatan dini (early warning)</li>
                    </ul>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 sm:p-4">
                    <h3 class="font-semibold text-gray-800 mb-2 text-sm sm:text-base">Trade-off</h3>
                    <p class="text-xs sm:text-sm text-gray-700 break-words">False Positive mungkin lebih tinggi (prediksi ekstrem padahal normal), tapi ini lebih aman dibanding gagal mendeteksi hujan ekstrem yang sebenarnya.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Parameter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 overflow-hidden">
        <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-4 break-words">{{ $modelInfo['n_features'] }} Parameter Input Model</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode BMKG</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Satuan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                    $params = [
                        ['TN', 'Suhu Minimum', '°C'],
                        ['TX', 'Suhu Maksimum', '°C'],
                        ['TAVG', 'Suhu Rata-rata', '°C'],
                        ['RH_AVG', 'Kelembapan Udara Rata-rata', '%'],
                        ['RR', 'Curah Hujan', 'mm'],
                        ['SS', 'Lama Penyinaran Matahari', 'jam'],
                        ['FF_X', 'Kecepatan Angin Maksimum', 'm/s'],
                        ['DDD_X', 'Arah Angin Maksimum', '° (derajat)'],
                        ['FF_AVG', 'Kecepatan Angin Rata-rata', 'm/s'],
                        ['DDD_CAR', 'Arah Angin Dominan', 'Kategori (N/S/E/W/...)'],
                        ['RR_1_Hari_Lalu', 'Curah Hujan Hari Sebelumnya', 'mm'],
                        ['RH_AVG_1_Hari_Lalu', 'Kelembapan Hari Sebelumnya', '%'],
                        ['TAVG_1_Hari_Lalu', 'Suhu Rata-rata Hari Sebelumnya', '°C'],
                    ];
                    @endphp
                    @foreach($params as $i => $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 sm:px-6 py-3 text-sm font-bold text-gray-800">{{ $i + 1 }}</td>
                        <td class="px-4 sm:px-6 py-3 text-sm font-mono text-blue-700 font-semibold break-all">{{ $p[0] }}</td>
                        <td class="px-4 sm:px-6 py-3 text-sm text-gray-700 whitespace-normal break-words">{{ $p[1] }}</td>
                        <td class="px-4 sm:px-6 py-3 text-sm text-gray-500 whitespace-normal break-words">{{ $p[2] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @else
    <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-md">
        <p class="text-red-700 font-medium">⚠️ Gagal mengambil data dari Flask API.</p>
        <p class="text-red-600 text-sm mt-1">Pastikan Flask server berjalan di port 5000 (<code>python app.py</code>).</p>
    </div>
    @endif
</div>
@endsection
