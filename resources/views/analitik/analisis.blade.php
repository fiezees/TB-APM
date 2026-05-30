@extends('layouts.app')

@section('title', 'Analisis Data')

@section('content')
<div class="space-y-8">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 break-words">Analisis Data & Feature Importance</h1>
        <p class="text-sm sm:text-base text-gray-600 mt-2 break-words">Visualisasi analitik dari model Machine Learning untuk memahami pengaruh variabel cuaca terhadap prediksi hujan ekstrem.</p>
    </div>

    @if($featureImportance && $modelMetadata)
    <!-- Model Info Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 border-t-4 border-t-blue-500 min-w-0 overflow-hidden">
            <h3 class="text-xs font-medium text-gray-500 mb-1">Algoritma</h3>
            <span class="text-sm md:text-lg font-bold text-gray-900 break-words">{{ $modelMetadata['algorithm'] }}</span>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 border-t-4 border-t-indigo-500 min-w-0 overflow-hidden">
            <h3 class="text-xs font-medium text-gray-500 mb-1">Jumlah Trees</h3>
            <span class="text-sm md:text-lg font-bold text-gray-900">{{ $modelMetadata['n_estimators'] }}</span>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 border-t-4 border-t-purple-500 min-w-0 overflow-hidden">
            <h3 class="text-xs font-medium text-gray-500 mb-1">Jumlah Fitur</h3>
            <span class="text-sm md:text-lg font-bold text-gray-900 break-words">{{ $modelMetadata['n_features'] }} Parameter</span>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 border-t-4 border-t-amber-500 min-w-0 overflow-hidden">
            <h3 class="text-xs font-medium text-gray-500 mb-1">Custom Threshold</h3>
            <span class="text-sm md:text-lg font-bold text-gray-900">{{ $modelMetadata['custom_threshold'] * 100 }}%</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Feature Importance Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 overflow-hidden">
            <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-2 break-words">Feature Importance (Real)</h2>
            <p class="text-xs sm:text-sm text-gray-500 mb-6 break-words">Bobot kontribusi setiap parameter cuaca dalam model Random Forest ({{ $modelMetadata['n_estimators'] }} trees).</p>
            <div id="featureImportanceChart" class="w-full" style="min-height: 450px;"></div>
        </div>

        <!-- Feature Importance Pie Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 overflow-hidden">
            <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-2 break-words">Distribusi Kontribusi Fitur</h2>
            <p class="text-xs sm:text-sm text-gray-500 mb-6 break-words">Proporsi pengaruh setiap parameter terhadap keputusan model.</p>
            <div id="featurePieChart" class="w-full" style="min-height: 450px;"></div>
        </div>
    </div>

    <!-- Tabel Detail Feature Importance -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 overflow-hidden">
        <h2 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-4 break-words">Detail Feature Importance</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ranking</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parameter</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Importance (%)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visualisasi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($featureImportance['labels'] as $i => $label)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap text-sm font-bold text-gray-800">#{{ $i + 1 }}</td>
                        <td class="px-4 sm:px-6 py-3 text-sm text-gray-700 break-words whitespace-normal">{{ $label }}</td>
                        <td class="px-4 sm:px-6 py-3 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $featureImportance['data'][$i] }}%</td>
                        <td class="px-6 py-3 whitespace-nowrap">
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="h-2.5 rounded-full {{ $i < 3 ? 'bg-blue-600' : ($i < 6 ? 'bg-blue-400' : 'bg-blue-300') }}" style="width: {{ min($featureImportance['data'][$i] / $featureImportance['data'][0] * 100, 100) }}%"></div>
                            </div>
                        </td>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@if($featureImportance)
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Horizontal Bar Chart
    var optionsFI = {
        series: [{ name: 'Importance (%)', data: @json($featureImportance['data']) }],
        chart: { type: 'bar', height: 450, toolbar: { show: false } },
        plotOptions: {
            bar: { borderRadius: 4, horizontal: true, distributed: true, barHeight: '70%' }
        },
        colors: ['#1E40AF','#2563EB','#3B82F6','#60A5FA','#93C5FD','#3B82F6','#6366F1','#818CF8','#A78BFA','#8B5CF6','#F59E0B','#10B981','#14B8A6'],
        dataLabels: {
            enabled: true,
            textAnchor: 'start',
            style: { colors: ['#fff'], fontSize: '11px', fontWeight: 600 },
            formatter: function(val) { return val + "%" },
            offsetX: 5,
            dropShadow: { enabled: false }
        },
        xaxis: { categories: @json($featureImportance['labels']), max: Math.max(...@json($featureImportance['data'])) + 3 },
        yaxis: { labels: { style: { fontSize: '11px' }, maxWidth: 180 } },
        legend: { show: false },
        tooltip: { y: { formatter: function(val) { return val + '%' } } }
    };
    new ApexCharts(document.querySelector("#featureImportanceChart"), optionsFI).render();

    // Donut Chart
    var optionsPie = {
        series: @json($featureImportance['data']),
        chart: { type: 'donut', height: 450 },
        labels: @json($featureImportance['labels']),
        colors: ['#1E40AF','#2563EB','#3B82F6','#60A5FA','#93C5FD','#6366F1','#818CF8','#A78BFA','#8B5CF6','#F59E0B','#10B981','#14B8A6','#F472B6'],
        plotOptions: { pie: { donut: { size: '55%', labels: { show: true, name: { show: true, fontSize: '11px', formatter: function(val) { return val.length > 16 ? val.substring(0, 16) + '...' : val; } }, value: { show: true, fontSize: '18px', fontWeight: 700 }, total: { show: true, label: 'Total', fontSize: '11px', formatter: function() { return '100%' } } } } } },
        dataLabels: {
            enabled: true,
            style: { fontSize: '10px', fontWeight: 600, colors: ['#fff'] },
            dropShadow: { enabled: false }
        },
        legend: { position: 'bottom', fontSize: '11px', horizontalAlign: 'center' },
        tooltip: { y: { formatter: function(val) { return val + '%' } } }
    };
    new ApexCharts(document.querySelector("#featurePieChart"), optionsPie).render();
});
</script>
@endif
@endpush
