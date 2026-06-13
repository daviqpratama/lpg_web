@extends('layouts.lpg-app')

@section('content')
<div class="container-fluid py-4">

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>Stok LPG</h6>
                    <h3>{{ number_format($stokSaatIni) }}</h3>
                    <small>Tabung tersedia</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>Penyaluran Bulan Ini</h6>
                    <h3>{{ number_format($totalPenyaluran) }}</h3>
                    <small>Tabung</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>Total Transaksi</h6>
                    <h3>{{ number_format($totalTransaksi) }}</h3>
                    <small>Transaksi</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6>Pendapatan Bulan Ini</h6>
                    <h3>Rp {{ number_format($totalPendapatan,0,',','.') }}</h3>
                    <small>Total Penjualan</small>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    Tren Penyaluran Harian
                </div>
                <div class="card-body">
                    <div id="chartTren"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    Distribusi Role Pelanggan
                </div>
                <div class="card-body">
                    <div id="chartRole"></div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    Top 5 Pelanggan
                </div>
                <div class="card-body">
                    <div id="chartTop"></div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>

Highcharts.chart('chartTren', {
    chart: {
        type: 'line'
    },
    title: {
        text: null
    },
    xAxis: {
        categories: @json($chart1Categories)
    },
    series: [{
        name: 'Tabung',
        data: @json($chart1Data)
    }]
});

Highcharts.chart('chartTop', {
    chart: {
        type: 'column'
    },
    title: {
        text: null
    },
    xAxis: {
        categories: @json($chart2Categories)
    },
    series: [{
        name: 'Tabung',
        data: @json($chart2Data)
    }]
});

Highcharts.chart('chartRole', {
    chart: {
        type: 'pie'
    },
    title: {
        text: null
    },
    series: [{
        name: 'Jumlah',
        data: @json($chart3Data)
    }]
});

</script>
@endpush