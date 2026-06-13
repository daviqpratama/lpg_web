@extends('layouts.lpg-app')

@section('content')
<div class="card border-2 shadow-sm" style="border-color: #BCBEB6 !important;">
    <div class="card-body p-4 bg-white">
        
        <h2 class="text-center fw-bold border-bottom pb-3 mb-4 text-dark" style="border-width: 3px !important; border-color: #00A651 !important;">
            Penambahan Data Pembelian
        </h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-xmark me-2"></i> {{ session('error') }}
            </div>
        @endif

        <div x-data="{ 
            nik: '', 
            namaPelanggan: '',
            kategoriPelanggan: '',
            maxKuota: 3,
            isValid: null, 
            jumlah: 1, 
            hargaSatuan: {{ $lpg->harga_jual }},
            isLoading: false,
            
            // State Tambahan untuk Autocomplete Nama
            searchNama: '',
            results: [],
            showDropdown: false,

            async aksiCariNama() {
                if (this.searchNama.trim().length < 2) {
                    this.results = [];
                    this.showDropdown = false;
                    return;
                }
                try {
                    let response = await fetch(`{{ route('transaksi.cari-nama') }}?q=${encodeURIComponent(this.searchNama)}`);
                    this.results = await response.json();
                    this.showDropdown = this.results.length > 0;
                } catch (error) {
                    console.error('Gagal memuat rekomendasi nama:', error);
                }
            },

            pilihPelanggan(item) {
                this.nik = item.nik;
                this.searchNama = item.nama_pelanggan;
                this.showDropdown = false;
                // Otomatis jalankan verifikasi setelah NIK terisi
                this.aksiCekNik();
            },
            
            async aksiCekNik() {
                if (this.nik.trim() === '') {
                    Swal.fire('Perhatian', 'Kolom NIK tidak boleh kosong!', 'warning');
                    return;
                }
                
                if (!/^\d+$/.test(this.nik) || this.nik.length !== 16) {
                    this.isValid = false;
                    this.namaPelanggan = '';
                    Swal.fire({
                        icon: 'error',
                        title: 'Format NIK Salah',
                        text: 'NIK harus berupa 16 digit angka!',
                        confirmButtonColor: '#00A651'
                    });
                    return;
                }

                this.isLoading = true;

                try {
                    let response = await fetch('{{ route('transaksi.cek-nik') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=&quot;csrf-token&quot;]').getAttribute('content')
                        },
                        body: JSON.stringify({ nik: this.nik })
                    });

                    let result = await response.json();
                    this.isLoading = false;

                    if (response.ok && result.success) {
                        this.isValid = true;
                        this.namaPelanggan = result.data.nama_pelanggan;
                        this.searchNama = result.data.nama_pelanggan; // Sinkronkan teks di input pencarian
                        this.kategoriPelanggan = result.data.role; 
                        this.maxKuota = result.data.kuota_bulanan;
                        this.jumlah = 1; 
                        Swal.fire('Berhasil', 'KTP Terverifikasi atas nama ' + this.namaPelanggan, 'success');
                    } else {
                        this.isValid = false;
                        this.namaPelanggan = '';
                        this.kategoriPelanggan = '';
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data Tidak Ditemukan',
                            text: result.message,
                            confirmButtonColor: '#FF3B30'
                        });
                    }
                } catch (error) {
                    this.isLoading = false;
                    console.error('Error:', error);
                }
            }
        }">
            
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                
                <div class="d-flex justify-content-between align-items-center mb-4 text-dark">
                    <div>
                        <div class="fw-bold text-uppercase text-secondary small">{{ $lpg->nama_pangkalan }}</div>
                        <div class="text-muted small">Stok Gudang Terkini</div>
                        <div class="fw-bold fs-5 text-primary">{{ $lpg->stok_gudang }} tabung</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ asset('images/GAS_LPG-removebg-preview.png') }}" alt="LPG 3Kg" style="height: 40px; object-fit: contain;">
                        <div>
                            <div class="text-muted small">Harga Jual (HET)</div>
                            <div class="fw-bold text-success">RP {{ number_format($lpg->harga_jual, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4 position-relative" @click.away="showDropdown = false">
                    <label class="form-label fw-bold small mb-2 text-dark">
                        Cari Nama Pelanggan atau Masukkan NIK Manual
                    </label>
                    <div class="input-group input-group-lg">
                        <input 
                            type="text" 
                            x-model="searchNama"
                            @input.debounce.300ms="aksiCariNama()"
                            @focus="if(results.length > 0) showDropdown = true"
                            placeholder="Ketik nama pelanggan..." 
                            class="form-control text-dark fs-6"
                            style="border-color: #BCBEB6;"
                        >
                        
                        <input 
                            type="text" 
                            name="nik"
                            x-model="nik"
                            maxlength="16"
                            placeholder="16 Digit NIK" 
                            class="form-control text-dark fs-6 font-monospace bg-light"
                            :class="isValid === true ? 'border-success border-2' : (isValid === false ? 'border-danger border-2' : '')"
                            style="max-width: 250px; border-color: #BCBEB6;"
                            @input="isValid = null" {{-- Jika user hapus/ubah manual lewat inspect element --}}
                        >
                        
                        <button class="btn btn-primary fw-bold" type="button" @click="aksiCekNik()" :disabled="isLoading" style="background-color: #0056b3;">
                            <span x-show="!isLoading"><i class="fa-solid fa-magnifying-glass me-1"></i> CEK</span>
                            <span x-show="isLoading" class="spinner-border spinner-border-sm" role="status"></span>
                        </button>
                    </div>

                    <div x-show="showDropdown" 
                         class="position-absolute w-100 card shadow-lg" 
                         style="max-height: 250px; overflow-y: auto; z-index: 1050; margin-top: 5px;" 
                         x-transition>
                        <div class="list-group list-group-flush">
                            <template x-for="item in results" :key="item.nik">
                                <button type="button" 
                                        @click="pilihPelanggan(item)" 
                                        class="list-group-item list-group-item-action text-start d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <strong x-text="item.nama_pelanggan" class="text-dark"></strong>
                                        <div class="small text-muted font-monospace" x-text="'NIK: ' + item.nik"></div>
                                    </div>
                                    <span class="badge bg-success small">Pilih</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div x-show="isValid === true" class="alert alert-success d-flex flex-column gap-1 mb-4" x-transition>
                    <div>Pelanggan: <strong x-text="namaPelanggan"></strong></div>
                    <div class="small text-dark">
                        Kategori: <span class="badge text-uppercase" :class="kategoriPelanggan === 'mikro' ? 'bg-warning text-dark' : 'bg-primary'" x-text="kategoriPelanggan"></span> 
                        | Jatah Kuota: <span class="fw-bold" x-text="maxKuota + ' Tabung'"></span>
                    </div>
                </div>

                <div class="p-4 rounded-3 mb-4 transition-all" 
                    :style="isValid !== true ? 'background-color: #EBECEA; border: 1px solid #D1D3CE; opacity: 0.65; pointer-events: none;' : 'background-color: #DCDEDB; border: 1px solid #BCBEB6;'">
                    
                    <div class="text-center mb-4">
                        <label class="form-label fw-bold small text-dark mb-3">
                            Jumlah tabung yang akan dibeli (Batas maksimal: <span x-text="maxKuota"></span>)
                        </label>
                        <div class="d-flex justify-content-center align-items-center gap-3">
                            <button type="button" @click="if(jumlah > 1) jumlah--" class="btn btn-secondary btn-lg fw-bold px-4" style="background-color: #555555; border: none;">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            
                            <input type="hidden" name="jumlah_beli" :value="jumlah">
                            <span class="fs-3 fw-bold text-dark px-3" x-text="jumlah">1</span>
                            
                            <button type="button" @click="if(jumlah < maxKuota) { jumlah++ } else { Swal.fire('Batas Maksimum', 'Maksimal pembelian kategori ' + kategoriPelanggan + ' adalah ' + maxKuota + ' tabung!', 'info') }" class="btn btn-success btn-lg fw-bold px-4" style="background-color: #00A651; border: none;">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white p-3 rounded border" style="border-color: #BCBEB6 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-secondary small">Pembayaran</span>
                            <span class="small text-muted">
                                Total Harga: <span class="fw-bold text-dark fs-5 ms-1" x-text="'RP ' + (hargaSatuan * jumlah).toLocaleString('id-ID')">RP 21.000</span>
                            </span>
                        </div>
                        <input type="text" class="form-control-plaintext fw-bold text-dark fs-6 p-0 ps-1" value="Tunai" readonly>
                    </div>
                </div>

                <button type="submit" :disabled="isValid !== true" class="btn btn-success btn-lg w-100 fw-bold py-3" style="background-color: #00A651; border: none; letter-spacing: 0.5px;">
                    SUBMIT PESANAN
                </button>

            </form>
        </div>

    </div>
</div>
@endsection