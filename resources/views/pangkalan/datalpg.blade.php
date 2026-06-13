@extends('layouts.lpg-app')

@section('content')
<div class="card border-2 shadow-sm" style="border-color: #BCBEB6 !important;">
    <div class="card-body p-4 bg-white">

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="d-flex align-items-center justify-content-between p-3 rounded border text-dark" style="background-color: #DCDEDB; border-color: #BCBEB6 !important;">
                    <div class="d-flex flex-column">
                        <span class="text-secondary small fw-bold mb-1">Total Penerimaan</span>
                        <span class="fs-4 fw-bold text-dark">{{ number_format($totalPenerimaan, 0, ',', '.') }} Tabung</span>
                    </div>
                    <img src="{{ asset('images/GAS_LPG-removebg-preview.png') }}" alt="LPG Icon" style="height: 55px; object-fit: contain;">
                </div>
            </div>

            <div class="col-md-6">
                <div class="d-flex align-items-center justify-content-between p-3 rounded border text-dark" style="background-color: #DCDEDB; border-color: #BCBEB6 !important;">
                    <div class="d-flex flex-column">
                        <span class="text-secondary small fw-bold mb-1">Total Penyaluran</span>
                        <span class="fs-4 fw-bold text-dark">{{ number_format($totalPenyaluran, 0, ',', '.') }} Tabung</span>
                    </div>
                    <img src="{{ asset('images/GAS_LPG-removebg-preview.png') }}" alt="LPG Icon" style="height: 55px; object-fit: contain;">
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center p-3 rounded text-white fw-bold fs-5 mb-4 shadow-sm" style="background-color: #FF9500;">
            <span>Stok Tabung per {{ now()->translatedFormat('d M Y') }}</span>
            <span>{{ number_format($lpg->stok_gudang, 0, ',', '.') }} Tabung</span>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-sm-6 col-md-4">
                <div class="d-flex flex-column align-items-center text-center p-4 rounded border h-100 text-dark" style="background-color: #DCDEDB; border-color: #BCBEB6 !important;">
                    <img src="{{ asset('images/GAS_LPG-removebg-preview.png') }}" alt="LPG 3Kg" class="mb-3" style="height: 130px; object-fit: contain;">
                    <span class="fs-5 fw-bold text-secondary mb-1">Harga Beli</span>
                    <span class="fs-4 fw-black text-dark">RP {{ number_format($lpg->harga_beli ?? 18000, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="col-sm-6 col-md-4">
                <div class="d-flex flex-column align-items-center text-center p-4 rounded border h-100 text-dark" style="background-color: #DCDEDB; border-color: #BCBEB6 !important;">
                    <img src="{{ asset('images/GAS_LPG-removebg-preview.png') }}" alt="LPG 3Kg" class="mb-3" style="height: 130px; object-fit: contain;">
                    <span class="fs-5 fw-bold text-secondary mb-1">Harga Jual</span>
                    <span class="fs-4 fw-black text-dark">RP {{ number_format($lpg->harga_jual, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection