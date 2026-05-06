@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Analisis Data & Feature Importance</h1>
        <p class="text-gray-600 mt-2">Visualisasi analitik untuk memahami pengaruh variabel cuaca terhadap prediksi hujan ekstrem.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Feature Importance Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-2">Feature Importance</h2>
            <p class="text-sm text-gray-500 mb-6">Bobot masing-masing parameter meteorologi dalam model Machine Learning.</p>
            <div id="featureImportanceChart" class="w-full" style="min-height: 350px;"></div>
        </div>

        <!-- Tren Historis Line Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-2">Tren Fluktuasi Suhu vs Hujan</h2>
            <p class="text-sm text-gray-500 mb-6">Data historis 7 hari terakhir di Kota Padang.</p>
            <div id="trenHistorisChart" class="w-full" style="min-height: 350px;"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Horizontal Bar Chart (Feature Importance)
        var optionsFI = {
            series: [{
                name: 'Importance (%)',
                data: @json($featureImportance['data'])
            }],
            chart: {
                type: 'bar',
                height: 350,
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                    distributed: true, // Untuk warna berbeda per bar
                    dataLabels: { position: 'bottom' }
                }
            },
            colors: ['#3B82F6', '#8B5CF6', '#F59E0B', '#10B981'],
            dataLabels: {
                enabled: true,
                textAnchor: 'start',
                style: { colors: ['#fff'] },
                formatter: function (val, opt) {
                    return opt.w.globals.labels[opt.dataPointIndex] + ":  " + val + "%"
                },
                offsetX: 0
            },
            xaxis: {
                categories: @json($featureImportance['labels']),
                max: 100
            },
            legend: { show: false }
        };

        var chartFI = new ApexCharts(document.querySelector("#featureImportanceChart"), optionsFI);
        chartFI.render();

        // 2. Line Chart (Tren Historis)
        var optionsTren = {
            series: [
                {
                    name: 'Suhu (°C)',
                    type: 'line',
                    data: @json($trenHistoris['suhu'])
                }, 
                {
                    name: 'Curah Hujan (mm)',
                    type: 'area',
                    data: @json($trenHistoris['curah_hujan'])
                }
            ],
            chart: {
                height: 350,
                type: 'line',
                toolbar: { show: false }
            },
            stroke: {
                curve: 'smooth',
                width: [3, 2]
            },
            colors: ['#F59E0B', '#3B82F6'], // Orange for temp, Blue for rain
            fill: {
                type: ['solid', 'gradient'],
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 100]
                }
            },
            labels: @json($trenHistoris['tanggal']),
            markers: { size: 4 },
            yaxis: [
                {
                    title: { text: 'Suhu (°C)' },
                    min: 20, max: 40
                },
                {
                    opposite: true,
                    title: { text: 'Curah Hujan (mm)' }
                }
            ],
            tooltip: {
                shared: true,
                intersect: false,
            }
        };

        var chartTren = new ApexCharts(document.querySelector("#trenHistorisChart"), optionsTren);
        chartTren.render();
    });
</script>
@endpush
