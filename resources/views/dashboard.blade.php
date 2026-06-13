@extends('layouts.lpg-app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="fa-solid fa-chart-pie text-success me-2"></i>Dashboard Analitik Real-Time
            </h4>
            <small class="text-muted">Monitoring grafik pasokan kuota, sebaran konsumen NIK, dan performa pangkalan resmi</small>
        </div>
        <div class="badge bg-white text-dark shadow-sm px-3 py-2 border rounded-3 fw-semibold">
            <i class="fa-regular fa-calendar text-success me-2"></i>Tahun Berjalan: {{ date('Y') }}
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div id="chartTrenPasokan" style="width:100%; height:350px;"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div id="chartSektorPelanggan" style="width:100%; height:350px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div id="chartTopPangkalan" style="width:100%; height:350px;"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-body p-4">
                    <div id="chartStatusPangkalan" style="width:100%; height:350px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Palet warna custom serasi dengan tema aplikasi Anda
        const colors = ['#6A7E55', '#FF9500', '#4A5568', '#00A651', '#FF3B30'];

        // 1. Chart Volume Pasokan Bulanan (Spline Area)
        Highcharts.chart('chartTrenPasokan', {
            chart: { type: 'areaspline', style: { fontFamily: 'system-ui' } },
            title: { text: 'Tren Volume Alokasi Pasokan Bulanan', align: 'left', style: { fontWeight: 'bold' } },
            xAxis: { categories: {!! json_encode($chart1Categories) !!}, crosshair: true },
            yAxis: { title: { text: 'Jumlah Tabung' } },
            colors: [colors[0]],
            credits: { enabled: false },
            series: [{
                name: 'Volume Suplai',
                data: {!! json_encode($chart1Data) !!},
                fillColor: {
                    linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                    stops: [
                        [0, '#6A7E55'],
                        [1, Highcharts.color('#6A7E55').setOpacity(0).get('rgba')]
                    ]
                }
            }]
        });

        // 2. Chart Persentase Klasifikasi Sektor Pelanggan (Pie)
        Highcharts.chart('chartSektorPelanggan', {
            chart: { type: 'pie' },
            title: { text: 'Sebaran Sektor Target Konsumen NIK', align: 'left', style: { fontWeight: 'bold' } },
            tooltip: { pointFormat: '{series.name}: <b>{point.y} Jiwa ({point.percentage:.1f}%)</b>' },
            colors: colors,
            credits: { enabled: false },
            plotOptions: {
                pie: { allowPointSelect: true, cursor: 'pointer', dataLabels: { enabled: true, format: '{point.name}: {point.percentage:.1f}%' } }
            },
            series: [{ name: 'Total Terdaftar', colorByPoint: true, data: {!! json_encode($chart2Data) !!} }]
        });

        // 3. Chart Top 5 Pangkalan Tertinggi (Bar Horizontal)
        Highcharts.chart('chartTopPangkalan', {
            chart: { type: 'bar' },
            title: { text: '5 Pangkalan Distribusi Tertinggi Bulan Ini', align: 'left', style: { fontWeight: 'bold' } },
            xAxis: { categories: {!! json_encode($chart3Categories) !!} },
            yAxis: { min: 0, title: { text: 'Kuantitas (Tabung)' } },
            colors: [colors[1]],
            credits: { enabled: false },
            series: [{ name: 'Distribusi', data: {!! json_encode($chart3Data) !!} }]
        });

        // 4. Chart Rasio Status Operasional Pangkalan (Donut Chart)
        Highcharts.chart('chartStatusPangkalan', {
            chart: { type: 'pie' },
            title: { text: 'Rasio Status Operasional Pangkalan', align: 'left', style: { fontWeight: 'bold' } },
            tooltip: { pointFormat: 'Total: <b>{point.y} Pangkalan</b>' },
            colors: ['#00A651', '#FF3B30'], 
            credits: { enabled: false },
            plotOptions: { pie: { innerSize: '60%', dataLabels: { enabled: true, format: '{point.name}: {point.y} Unit' } } },
            series: [{ name: 'Status', data: {!! json_encode($chart4Data) !!} }]
        });
    });
</script>
@endpush