@extends('layouts.app')

@section('content')
<div class="space-y-8" x-data="whatIfAnalyzer()">
    
    <!-- 1. HALAMAN DASHBOARD UTAMA (Ringkasan Sistem) -->
    <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Klasifikasi Potensi Curah Hujan Ekstrem</h1>
            <p class="text-lg text-gray-600 mb-6">
                Sistem prediksi berbasis Machine Learning (Apache Spark) untuk memprediksi potensi curah hujan ekstrem di Kota Padang berdasarkan data meteorologi.
            </p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-left">
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <div class="text-blue-500 font-bold text-xl mb-1"><svg class="w-6 h-6 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div>
                    <h3 class="font-semibold text-gray-800">Suhu</h3>
                    <p class="text-sm text-gray-500">Dalam Derajat Celcius (°C)</p>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <div class="text-blue-500 font-bold text-xl mb-1"><svg class="w-6 h-6 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg></div>
                    <h3 class="font-semibold text-gray-800">Kelembapan</h3>
                    <p class="text-sm text-gray-500">Persentase uap air (%)</p>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <div class="text-blue-500 font-bold text-xl mb-1"><svg class="w-6 h-6 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg></div>
                    <h3 class="font-semibold text-gray-800">Tekanan Udara</h3>
                    <p class="text-sm text-gray-500">Hektopaskal (hPa)</p>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <div class="text-blue-500 font-bold text-xl mb-1"><svg class="w-6 h-6 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg></div>
                    <h3 class="font-semibold text-gray-800">Kecepatan Angin</h3>
                    <p class="text-sm text-gray-500">Meter per detik (m/s)</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Grid Layout untuk Fitur-Fitur -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Kolom Kiri: Input Manual & Upload -->
        <div class="space-y-8">
            
            <!-- 2. FITUR INPUT MANUAL & PREDIKSI -->
            <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Prediksi Manual</h2>
                
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md">
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                        <div class="mt-2 text-sm text-gray-800">
                            Kategori: <strong class="text-lg">{{ session('hasil_manual')['kategori'] }}</strong><br>
                            Probabilitas Hujan Ekstrem: <strong>{{ session('hasil_manual')['probabilitas'] }}%</strong>
                        </div>
                    </div>
                @endif

                <form action="{{ route('prediksi.manual') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Input Suhu -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Suhu (°C)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                                <input type="number" step="0.1" name="suhu" value="{{ old('suhu', session('input_data.suhu', '')) }}" required class="pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-2 border">
                            </div>
                        </div>
                        <!-- Input Kelembapan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kelembapan (%)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                                </div>
                                <input type="number" step="0.1" name="kelembapan" value="{{ old('kelembapan', session('input_data.kelembapan', '')) }}" required class="pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-2 border">
                            </div>
                        </div>
                        <!-- Input Tekanan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tekanan (hPa)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                </div>
                                <input type="number" step="0.1" name="tekanan" value="{{ old('tekanan', session('input_data.tekanan', '')) }}" required class="pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-2 border">
                            </div>
                        </div>
                        <!-- Input Angin -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Angin (m/s)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </div>
                                <input type="number" step="0.1" name="angin" value="{{ old('angin', session('input_data.angin', '')) }}" required class="pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-4 py-2 border">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-md transition-colors shadow-sm flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Prediksi Sekarang
                    </button>
                </form>
            </section>

            <!-- 3. FITUR UPLOAD DATASET (CSV) DENGAN ZONA DRAG & DROP -->
            <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Batch Processing (Upload CSV)</h2>
                
                @if(session('upload_success'))
                    <div class="mb-4 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded relative text-sm">
                        {{ session('upload_success') }}
                    </div>
                @endif

                <form action="{{ route('prediksi.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <!-- Drag and Drop File Zone -->
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-blue-500 transition-colors bg-gray-50 group cursor-pointer relative" onclick="document.getElementById('file-upload').click()">
                            <div class="space-y-2 text-center pointer-events-none">
                                <div class="bg-blue-100 text-blue-600 w-12 h-12 rounded-full flex items-center justify-center mx-auto group-hover:scale-110 transition-transform">
                                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                </div>
                                <div class="text-sm text-gray-600">
                                    <span class="font-semibold text-blue-600">Klik untuk upload</span> atau drag and drop file Anda di sini
                                </div>
                                <p class="text-xs text-gray-500">File CSV hingga 5MB</p>
                            </div>
                            <input id="file-upload" name="file_csv" type="file" class="hidden" accept=".csv" required 
                                   onchange="document.getElementById('file-name').textContent = this.files[0]?.name || 'Tidak ada file yang dipilih'">
                        </div>
                        <p id="file-name" class="text-sm text-center text-gray-500 mt-2 font-medium"></p>
                    </div>
                    <button type="submit" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-medium py-2.5 px-4 rounded-md transition-colors shadow-sm flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                        Proses Batch Data
                    </button>
                </form>
            </section>

        </div>

        <!-- Kolom Kanan: What-If Analysis -->
        <div class="space-y-8 h-full">
            
            <!-- 4. FITUR UNGGULAN: WHAT-IF ANALYSIS (SIMULATOR) -->
            <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-full flex flex-col">
                <div class="flex items-center justify-between mb-4 border-b pb-2">
                    <h2 class="text-xl font-bold text-gray-800">Simulator (What-If Analysis)</h2>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                        Live Preview
                    </span>
                </div>
                
                <p class="text-sm text-gray-600 mb-6">
                    Geser slider untuk melihat perubahan probabilitas menggunakan Radial Gauge Chart secara real-time.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 flex-grow">
                    <!-- Input Sliders -->
                    <div class="space-y-6">
                        <!-- Slider Suhu -->
                        <div>
                            <div class="flex justify-between mb-1">
                                <label class="text-sm font-medium text-gray-700">Suhu (°C)</label>
                                <span class="text-sm font-bold text-blue-600" x-text="params.suhu"></span>
                            </div>
                            <input type="range" min="20" max="40" step="0.5" x-model="params.suhu" @input.debounce.200ms="fetchPrediction()" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>

                        <!-- Slider Kelembapan -->
                        <div>
                            <div class="flex justify-between mb-1">
                                <label class="text-sm font-medium text-gray-700">Kelembapan (%)</label>
                                <span class="text-sm font-bold text-blue-600" x-text="params.kelembapan"></span>
                            </div>
                            <input type="range" min="40" max="100" step="1" x-model="params.kelembapan" @input.debounce.200ms="fetchPrediction()" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>

                        <!-- Slider Tekanan Udara -->
                        <div>
                            <div class="flex justify-between mb-1">
                                <label class="text-sm font-medium text-gray-700">Tekanan (hPa)</label>
                                <span class="text-sm font-bold text-blue-600" x-text="params.tekanan"></span>
                            </div>
                            <input type="range" min="990" max="1020" step="1" x-model="params.tekanan" @input.debounce.200ms="fetchPrediction()" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>

                        <!-- Slider Kecepatan Angin -->
                        <div>
                            <div class="flex justify-between mb-1">
                                <label class="text-sm font-medium text-gray-700">Angin (m/s)</label>
                                <span class="text-sm font-bold text-blue-600" x-text="params.angin"></span>
                            </div>
                            <input type="range" min="0" max="25" step="0.5" x-model="params.angin" @input.debounce.200ms="fetchPrediction()" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>
                    </div>

                    <!-- Live Result Gauge Chart -->
                    <div class="relative flex flex-col items-center justify-center bg-gray-50 rounded-xl border border-gray-100 p-4 transition-colors" :class="result.bg_warna || ''">
                        <!-- Loading Overlay -->
                        <div x-show="loading" class="absolute inset-0 bg-white bg-opacity-70 flex items-center justify-center z-10 transition-opacity rounded-xl">
                            <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>

                        <!-- ApexCharts Target Element -->
                        <div id="probGaugeChart" class="w-full flex justify-center -mt-4"></div>
                        
                        <div class="text-center mt-[-20px]">
                            <h3 class="text-2xl font-extrabold transition-colors duration-300" :class="result.indikator_warna || 'text-gray-800'" x-text="result.kategori || 'Menunggu...'"></h3>
                            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider font-semibold">Prediksi Sistem</p>
                        </div>
                    </div>
                </div>

            </section>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('whatIfAnalyzer', () => ({
            params: {
                suhu: 28,
                kelembapan: 75,
                tekanan: 1010,
                angin: 5
            },
            result: {
                kategori: 'Menghitung...',
                probabilitas: 0,
                indikator_warna: '',
                bg_warna: ''
            },
            loading: false,
            chart: null,
            
            init() {
                // Inisialisasi Gauge Chart
                var options = {
                    series: [0], // Default value
                    chart: {
                        type: 'radialBar',
                        height: 300,
                        offsetY: -10,
                        sparkline: { enabled: true }
                    },
                    plotOptions: {
                        radialBar: {
                            startAngle: -90,
                            endAngle: 90,
                            track: {
                                background: "#e7e7e7",
                                strokeWidth: '97%',
                                margin: 5, // margin is in pixels
                                dropShadow: {
                                    enabled: true,
                                    top: 2,
                                    left: 0,
                                    color: '#999',
                                    opacity: 1,
                                    blur: 2
                                }
                            },
                            dataLabels: {
                                name: { show: false },
                                value: {
                                    offsetY: -2,
                                    fontSize: '32px',
                                    fontWeight: 'bold',
                                    formatter: function (val) {
                                        return val + "%";
                                    }
                                }
                            }
                        }
                    },
                    grid: { padding: { top: -10 } },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shade: 'light',
                            shadeIntensity: 0.4,
                            inverseColors: false,
                            opacityFrom: 1,
                            opacityTo: 1,
                            stops: [0, 50, 53, 91]
                        },
                    },
                    colors: ['#3B82F6'] // Akan diubah dinamis
                };

                this.chart = new ApexCharts(document.querySelector("#probGaugeChart"), options);
                this.chart.render();

                // Fetch awal saat halaman dimuat
                this.fetchPrediction();
            },

            async fetchPrediction() {
                this.loading = true;
                
                try {
                    const response = await fetch('{{ route("prediksi.whatif") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(this.params)
                    });
                    
                    const res = await response.json();
                    
                    if(res.status === 'success') {
                        this.result = res.data;
                        
                        // Update the chart
                        let color = res.data.probabilitas >= 60 ? '#EF4444' : '#10B981'; // Merah jika ekstrem, hijau jika tidak
                        this.chart.updateOptions({
                            colors: [color]
                        });
                        this.chart.updateSeries([res.data.probabilitas]);
                    }
                } catch (error) {
                    console.error("Gagal mengambil data simulasi", error);
                } finally {
                    this.loading = false;
                }
            }
        }))
    })
</script>
@endpush
