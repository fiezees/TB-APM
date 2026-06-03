@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8" x-data="whatIfAnalyzer()">

    <!-- HEADER -->
    <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 md:p-8 overflow-hidden">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 mb-3 md:mb-4 break-words">Klasifikasi Potensi Curah Hujan Ekstrem</h1>
            <p class="text-sm sm:text-base md:text-lg text-gray-600 mb-4 md:mb-6 break-words">Sistem prediksi berbasis Machine Learning untuk memprediksi potensi curah hujan ekstrem di Kota Padang berdasarkan 13 parameter meteorologi BMKG.</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 text-left">
                <div class="bg-blue-50 p-3 md:p-4 rounded-lg border border-blue-100 min-w-0">
                    <div class="text-blue-500 font-bold text-lg md:text-xl mb-1">🌡️</div>
                    <h3 class="font-semibold text-gray-800 text-sm md:text-base truncate">Suhu</h3>
                    <p class="text-xs md:text-sm text-gray-500 break-words">Min, Max, Rata-rata (°C)</p>
                </div>
                <div class="bg-blue-50 p-3 md:p-4 rounded-lg border border-blue-100 min-w-0">
                    <div class="text-blue-500 font-bold text-lg md:text-xl mb-1">💧</div>
                    <h3 class="font-semibold text-gray-800 text-sm md:text-base truncate">Kelembapan</h3>
                    <p class="text-xs md:text-sm text-gray-500 break-words">Persentase uap air (%)</p>
                </div>
                <div class="bg-blue-50 p-3 md:p-4 rounded-lg border border-blue-100 min-w-0">
                    <div class="text-blue-500 font-bold text-lg md:text-xl mb-1">🌧️</div>
                    <h3 class="font-semibold text-gray-800 text-sm md:text-base truncate">Curah Hujan</h3>
                    <p class="text-xs md:text-sm text-gray-500 break-words">Milimeter (mm)</p>
                </div>
                <div class="bg-blue-50 p-3 md:p-4 rounded-lg border border-blue-100 min-w-0">
                    <div class="text-blue-500 font-bold text-lg md:text-xl mb-1">💨</div>
                    <h3 class="font-semibold text-gray-800 text-sm md:text-base truncate">Angin</h3>
                    <p class="text-xs md:text-sm text-gray-500 break-words">Kecepatan & Arah</p>
                </div>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-8">
        <!-- KOLOM KIRI: INPUT MANUAL & UPLOAD -->
        <div class="space-y-8">

            <!-- PREDIKSI MANUAL -->
            <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 overflow-hidden">
                <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-4 border-b pb-2 break-words">Prediksi Manual (13 Parameter BMKG)</h2>

                @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md">
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    <div class="mt-2 text-sm text-gray-800">
                        Kategori: <strong class="text-lg {{ session('hasil_manual')['kategori'] == 'Ekstrem' ? 'text-red-600' : 'text-green-600' }}">{{ session('hasil_manual')['kategori'] }}</strong><br>
                        Probabilitas Hujan Ekstrem: <strong>{{ session('hasil_manual')['probabilitas'] }}%</strong>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md">
                    <p class="text-red-700 font-medium">{{ session('error') }}</p>
                </div>
                @endif

                <form action="{{ route('prediksi.manual') }}" method="POST" class="space-y-4">
                    @csrf
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-2">Parameter Suhu</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Suhu Min /<br> TN (°C)</label>
                            <input type="number" step="0.1" name="TN" value="{{ old('TN', session('input_data.TN', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Suhu Max / <br> TX (°C)</label>
                            <input type="number" step="0.1" name="TX" value="{{ old('TX', session('input_data.TX', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Suhu Rata-rata / TAVG (°C)</label>
                            <input type="number" step="0.1" name="TAVG" value="{{ old('TAVG', session('input_data.TAVG', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                    </div>

                    <p class=" text-xs text-gray-500 font-semibold uppercase tracking-wider mb-2 mt-4">Parameter Cuaca</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Kelembapan /<br> RH_AVG (%)</label>
                            <input type="number" step="0.1" name="RH_AVG" value="{{ old('RH_AVG', session('input_data.RH_AVG', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Curah Hujan /<br> RR (mm)</label>
                            <input type="number" step="0.1" name="RR" value="{{ old('RR', session('input_data.RR', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Lama Penyinaran /<br> SS (jam)</label>
                            <input type="number" step="0.1" name="SS" value="{{ old('SS', session('input_data.SS', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                    </div>

                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-2 mt-4">Parameter Angin</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Kec. Angin Maks / FF_X (m/s)</label>
                            <input type="number" step="0.1" name="FF_X" value="{{ old('FF_X', session('input_data.FF_X', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Arah Angin Maks / DDD_X (°)</label>
                            <input type="number" step="0.1" name="DDD_X" value="{{ old('DDD_X', session('input_data.DDD_X', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Kec. Angin Rata-rata / FF_AVG (m/s)</label>
                            <input type="number" step="0.1" name="FF_AVG" value="{{ old('FF_AVG', session('input_data.FF_AVG', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Arah Angin Dominan / DDD_CAR</label>
                            <select name="DDD_CAR" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                                <option value="">-- Pilih --</option>
                                @foreach(['C','E','N','NE','NW','S','SE','SW','W'] as $dir)
                                <option value="{{ $dir }}" {{ old('DDD_CAR', session('input_data.DDD_CAR')) == $dir ? 'selected' : '' }}>{{ $dir }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-2 mt-4">Data Hari Sebelumnya</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Curah Hujan<br> Kemarin (mm)</label>
                            <input type="number" step="0.1" name="RR_1_Hari_Lalu" value="{{ old('RR_1_Hari_Lalu', session('input_data.RR_1_Hari_Lalu', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Kelembapan<br> Kemarin (%)</label>
                            <input type="number" step="0.1" name="RH_AVG_1_Hari_Lalu" value="{{ old('RH_AVG_1_Hari_Lalu', session('input_data.RH_AVG_1_Hari_Lalu', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 break-words">Suhu Rata-rata<br> Kemarin (°C)</label>
                            <input type="number" step="0.1" name="TAVG_1_Hari_Lalu" value="{{ old('TAVG_1_Hari_Lalu', session('input_data.TAVG_1_Hari_Lalu', '')) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-md transition-colors shadow-sm flex justify-center items-center gap-2 mt-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Prediksi Sekarang
                    </button>
                </form>
            </section>

        </div>

        <!-- KOLOM KANAN: WHAT-IF ANALYSIS -->
        <div class="space-y-8 h-full">
            <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 h-full flex flex-col overflow-hidden">
                <div class="flex items-center justify-between mb-4 border-b pb-2 gap-2">
                    <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 break-words min-w-0">Simulator (What-If Analysis)</h2>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded flex items-center gap-1 shrink-0">
                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span> Live ML
                    </span>
                </div>
                <p class="text-sm text-gray-600 mb-4">Geser slider untuk melihat prediksi ML secara real-time via Flask API.</p>

                <div class="space-y-4 flex-grow">
                    <!-- Sliders untuk 5 parameter utama -->
                    <div class="space-y-3">
                        <template x-for="s in sliders" :key="s.key">
                            <div>
                                <div class="flex justify-between mb-1">
                                    <label class="text-sm font-medium text-gray-700" x-text="s.label"></label>
                                    <span class="text-sm font-bold text-blue-600" x-text="params[s.key]"></span>
                                </div>
                                <input type="range" :min="s.min" :max="s.max" :step="s.step" x-model="params[s.key]" @input.debounce.300ms="fetchPrediction()" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                            </div>
                        </template>
                    </div>

                    <!-- Parameter Lanjutan (8 lainnya) - juga pakai slider -->
                    <details class="mt-2">
                        <summary class="text-sm font-semibold text-gray-600 cursor-pointer hover:text-blue-600">Parameter Lanjutan (8 lainnya)</summary>
                        <div class="space-y-3 mt-3">
                            <template x-for="s in advancedSliders" :key="s.key">
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <label class="text-xs font-medium text-gray-700" x-text="s.label"></label>
                                        <span class="text-xs font-bold text-blue-600" x-text="params[s.key]"></span>
                                    </div>
                                    <input type="range" :min="s.min" :max="s.max" :step="s.step" x-model="params[s.key]" @input.debounce.300ms="fetchPrediction()" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                                </div>
                            </template>
                            <!-- DDD_CAR tetap select karena berupa pilihan teks -->
                            <div>
                                <div class="flex justify-between mb-1">
                                    <label class="text-xs font-medium text-gray-700">Arah Angin Dominan / DDD_CAR</label>
                                    <span class="text-xs font-bold text-blue-600" x-text="params.DDD_CAR"></span>
                                </div>
                                <select x-model="params.DDD_CAR" @change="fetchPrediction()" class="w-full rounded-md border-gray-300 shadow-sm px-2 py-1.5 border text-xs">
                                    <template x-for="o in ['C','E','N','NE','NW','S','SE','SW','W']" :key="o">
                                        <option :value="o" x-text="o"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                    </details>

                    <!-- Gauge Chart -->
                    <div class="relative flex flex-col items-center justify-center bg-gray-50 rounded-xl border border-gray-100 p-4 transition-colors mt-4" :class="result.bg_warna || ''">
                        <div x-show="loading" class="absolute inset-0 bg-white bg-opacity-70 flex items-center justify-center z-10 rounded-xl">
                            <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        <div x-show="apiError" class="text-center text-red-500 text-sm py-4">
                            <p>⚠️ <span x-text="apiError"></span></p>
                        </div>
                        <div id="probGaugeChart" class="w-full flex justify-center -mt-4"></div>
                        <div class="text-center mt-2">
                            <h3 class="text-2xl font-extrabold transition-colors duration-300" :class="result.indikator_warna || 'text-gray-800'" x-text="result.kategori || 'Menunggu...'"></h3>
                            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-semibold">Prediksi Model ML</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

            <!-- UPLOAD CSV -->
            <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 overflow-hidden">
                <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-4 border-b pb-2 break-words">Batch Processing (Upload CSV)</h2>

                @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded relative text-sm">{{ session('error') }}</div>
                @endif

                @if(session('upload_success'))
                <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded relative text-sm">{{ session('upload_success') }}</div>
                @endif

                <form action="{{ route('prediksi.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-blue-500 transition-colors bg-gray-50 cursor-pointer" onclick="document.getElementById('file-upload').click()">
                        <div class="space-y-2 text-center pointer-events-none">
                            <div class="bg-blue-100 text-blue-600 w-12 h-12 rounded-full flex items-center justify-center mx-auto">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                            </div>
                            <div class="text-sm text-gray-600"><span class="font-semibold text-blue-600">Klik untuk upload</span> atau drag and drop</div>
                            <p class="text-xs text-gray-500">File CSV hingga 5MB (maks. 500 baris)</p>
                        </div>
                        <input id="file-upload" name="file_csv" type="file" class="hidden" accept=".csv" required onchange="document.getElementById('file-name').textContent = this.files[0]?.name || ''">
                    </div>
                    <p id="file-name" class="text-sm text-center text-gray-500 mt-2 font-medium"></p>
                    <button type="submit" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-medium py-2.5 px-4 rounded-md transition-colors shadow-sm">Proses Batch Data</button>
                </form>

                <!-- Format CSV Guide -->
                <details class="mt-4">
                    <summary class="text-sm font-semibold text-gray-600 cursor-pointer hover:text-blue-600">📋 Format CSV yang Diterima</summary>
                    <div class="mt-2 bg-gray-50 rounded-lg p-3 border border-gray-200">
                        <p class="text-xs text-gray-500 mb-2">Header CSV harus memiliki 13 kolom berikut (case-sensitive):</p>
                        <code class="text-xs bg-white px-2 py-1 rounded border block overflow-x-auto whitespace-nowrap">TN,TX,TAVG,RH_AVG,RR,SS,FF_X,DDD_X,FF_AVG,DDD_CAR,RR_1_Hari_Lalu,RH_AVG_1_Hari_Lalu,TAVG_1_Hari_Lalu</code>
                        <p class="text-xs text-gray-500 mt-2">Contoh baris data:</p>
                        <code class="text-xs bg-white px-2 py-1 rounded border block overflow-x-auto whitespace-nowrap">23.5,32.1,27.8,82,15.3,5.2,7.5,180,4.2,N,10.5,78,27.0</code>
                    </div>
                </details>

                <!-- Batch Results -->
                @if(session('batch_results'))
                <div class="mt-6 space-y-4">
                    <!-- Summary Cards -->
                    @php $summary = session('batch_summary'); @endphp
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-blue-50 rounded-lg p-3 text-center border border-blue-100">
                            <p class="text-2xl font-bold text-blue-700">{{ $summary['total'] }}</p>
                            <p class="text-xs text-blue-600 font-medium">Total Data</p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-3 text-center border border-red-100">
                            <p class="text-2xl font-bold text-red-700">{{ $summary['ekstrem'] }}</p>
                            <p class="text-xs text-red-600 font-medium">Ekstrem</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-3 text-center border border-green-100">
                            <p class="text-2xl font-bold text-green-700">{{ $summary['tidak_ekstrem'] }}</p>
                            <p class="text-xs text-green-600 font-medium">Tidak Ekstrem</p>
                        </div>
                    </div>

                    <!-- Results Table -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <div class="flex items-center justify-between bg-gray-50 px-4 py-2 border-b border-gray-200">
                            <h3 class="text-sm font-bold text-gray-700">Hasil Prediksi Detail</h3>
                            <button onclick="downloadBatchCSV()" class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md transition-colors flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Download CSV
                            </button>
                        </div>
                        <div class="max-h-96 overflow-auto">
                            <table class="w-full text-xs" id="batchResultsTable">
                                <thead class="bg-gray-50 sticky top-0">
                                    <tr>
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 border-b">#</th>
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 border-b">TN</th>
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 border-b">TX</th>
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 border-b">RH_AVG</th>
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 border-b">RR</th>
                                        <th class="px-3 py-2 text-left font-semibold text-gray-600 border-b">DDD_CAR</th>
                                        <th class="px-3 py-2 text-center font-semibold text-gray-600 border-b">Probabilitas</th>
                                        <th class="px-3 py-2 text-center font-semibold text-gray-600 border-b">Kategori</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach(session('batch_results') as $result)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 py-2 text-gray-500">{{ $result['row'] }}</td>
                                        <td class="px-3 py-2">{{ $result['input']['TN'] ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ $result['input']['TX'] ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ $result['input']['RH_AVG'] ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ $result['input']['RR'] ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ $result['input']['DDD_CAR'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center font-semibold">{{ $result['probabilitas'] }}%</td>
                                        <td class="px-3 py-2 text-center">
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $result['kategori'] === 'Ekstrem' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                {{ $result['kategori'] }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('whatIfAnalyzer', () => ({
        params: {
            TN: 0, TX: 0, TAVG: 0, RH_AVG: 0, RR: 0,
            SS: 0, FF_X: 0, DDD_X: 0, FF_AVG: 0, DDD_CAR: 'C',
            RR_1_Hari_Lalu: 0, RH_AVG_1_Hari_Lalu: 0, TAVG_1_Hari_Lalu: 0
        },
        sliders: [
            { key: 'TN', label: 'Suhu Min / TN (°C)', min: 0, max: 30, step: 0.1 },
            { key: 'TX', label: 'Suhu Max / TX (°C)', min: 0, max: 40, step: 0.1 },
            { key: 'RH_AVG', label: 'Kelembapan / RH_AVG (%)', min: 0, max: 100, step: 0.1 },
            { key: 'RR', label: 'Curah Hujan / RR (mm)', min: 0, max: 150, step: 0.1 },
            { key: 'FF_X', label: 'Kec. Angin Maks / FF_X (m/s)', min: 0, max: 30, step: 0.1 }
        ],
        advancedSliders: [
            { key: 'TAVG', label: 'Suhu Rata-rata / TAVG (°C)', min: 0, max: 35, step: 0.1 },
            { key: 'SS', label: 'Lama Penyinaran / SS (jam)', min: 0, max: 12, step: 0.1 },
            { key: 'DDD_X', label: 'Arah Angin Maks / DDD_X (°)', min: 0, max: 360, step: 0.1 },
            { key: 'FF_AVG', label: 'Kec. Angin Rata-rata / FF_AVG (m/s)', min: 0, max: 15, step: 0.1 },
            { key: 'RR_1_Hari_Lalu', label: 'Curah Hujan Kemarin (mm)', min: 0, max: 150, step: 0.1 },
            { key: 'RH_AVG_1_Hari_Lalu', label: 'Kelembapan Kemarin (%)', min: 0, max: 100, step: 0.1 },
            { key: 'TAVG_1_Hari_Lalu', label: 'Suhu Rata-rata Kemarin (°C)', min: 0, max: 35, step: 0.1 }
        ],
        result: { kategori: 'Menghitung...', probabilitas: 0, indikator_warna: '', bg_warna: '' },
        loading: false,
        apiError: '',
        chart: null,

        init() {
            var options = {
                series: [0],
                chart: { type: 'radialBar', height: 280, offsetY: -10, sparkline: { enabled: true } },
                plotOptions: {
                    radialBar: {
                        startAngle: -90, endAngle: 90,
                        track: { background: "#e7e7e7", strokeWidth: '97%', margin: 5, dropShadow: { enabled: true, top: 2, left: 0, color: '#999', opacity: 1, blur: 2 } },
                        dataLabels: { name: { show: false }, value: { offsetY: -2, fontSize: '32px', fontWeight: 'bold', formatter: val => val + "%" } }
                    }
                },
                grid: { padding: { top: -10 } },
                fill: { type: 'gradient', gradient: { shade: 'light', shadeIntensity: 0.4, inverseColors: false, opacityFrom: 1, opacityTo: 1, stops: [0, 50, 53, 91] } },
                colors: ['#3B82F6']
            };
            this.chart = new ApexCharts(document.querySelector("#probGaugeChart"), options);
            this.chart.render();
            this.fetchPrediction();
        },

        async fetchPrediction() {
            this.loading = true;
            this.apiError = '';
            try {
                // Cast semua parameter numerik ke Number agar tidak dikirim sebagai string
                const numericPayload = {};
                for (const [key, value] of Object.entries(this.params)) {
                    numericPayload[key] = key === 'DDD_CAR' ? value : Number(value);
                }
                const response = await fetch('{{ route("prediksi.whatif") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                    body: JSON.stringify(numericPayload)
                });
                const res = await response.json();
                if (res.status === 'success') {
                    this.result = res.data;
                    let color = res.data.probabilitas >= 10 ? '#EF4444' : '#10B981';
                    this.chart.updateOptions({ colors: [color] });
                    this.chart.updateSeries([Math.min(res.data.probabilitas, 100)]);
                } else {
                    this.apiError = res.message || 'Terjadi kesalahan';
                }
            } catch (error) {
                this.apiError = 'Gagal menghubungi server. Pastikan Flask berjalan.';
                console.error("Error:", error);
            } finally {
                this.loading = false;
            }
        }
    }))
})

// Fungsi download hasil batch ke CSV
function downloadBatchCSV() {
    const table = document.getElementById('batchResultsTable');
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        cols.forEach(col => rowData.push('"' + col.innerText.trim().replace(/"/g, '""') + '"'));
        csv.push(rowData.join(','));
    });

    const csvContent = csv.join('\n');
    const blob = new Blob(['\ufeff' + csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', 'hasil_batch_prediksi_' + new Date().toISOString().slice(0,10) + '.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}
</script>
@endpush
