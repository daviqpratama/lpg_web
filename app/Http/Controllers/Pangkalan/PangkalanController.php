<?php

namespace App\Http\Controllers\Pangkalan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterNik;
use App\Models\MasterLpg;
use App\Models\RiwayatTransaksi;
use App\Models\Pangkalan; // Ditambahkan untuk mencari nama_pangkalan berdasarkan nama pemilik (user log in)
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PangkalanController extends Controller 
{
    /**
     * Mengambil Nama Pangkalan Berdasarkan Pemilik yang Sedang Login.
     * Logika ini diambil pasti dari struktur AgenController Anda: 
     * auth()->user()->name = pemilik pangkalan.
     */
    private function getNamaPangkalanUser()
    {
        $pemilik = auth()->user()->name;

        // Cari nama pangkalan di tabel pangkalans berdasarkan nama pemiliknya
        $pangkalan = Pangkalan::where('pemilik', $pemilik)->first();

        // Jika data pangkalan belum didaftarkan oleh agen di tabel pangkalans, gunakan nama user sementara
        return $pangkalan ? $pangkalan->nama_pangkalan : 'Pangkalan Belum Terdaftar';
    }

    // Halaman Input Transaksi Utama
    public function index()
    {
        $namaPangkalan = $this->getNamaPangkalanUser();

        // Mengambil data master LPG spesifik untuk pangkalan yang sedang login
        $lpg = MasterLpg::where('nama_pangkalan', $namaPangkalan)->first() ?? (object) [
            'nama_pangkalan' => $namaPangkalan,
            'stok_gudang' => 0, 
            'harga_jual' => 21000
        ];

        return view('pangkalan.transakasi', compact('lpg'));
    }

    // Mengambil data agregat stok secara Real-time khusus Pangkalan yang login
    public function monitoringStock()
    {
        $namaPangkalan = $this->getNamaPangkalanUser();

        // Cari master LPG khusus pangkalan ini, sertakan nilai default jika belum diatur
        $lpg = MasterLpg::where('nama_pangkalan', $namaPangkalan)->first() ?? (object) [
            'nama_pangkalan' => $namaPangkalan,
            'stok_gudang' => 0, 
            'harga_beli' => 18000,
            'harga_jual' => 21000
        ];

        // Hitung akumulasi total tabung yang keluar dari riwayat transaksi pangkalan ini
        $totalPenyaluran = RiwayatTransaksi::where('nama_pangkalan', $namaPangkalan)->sum('jumlah_beli');

        // Total Penerimaan Pasokan = Sisa stok saat ini + akumulasi tabung yang sudah terjual
        $totalPenerimaan = $lpg->stok_gudang + $totalPenyaluran;

        // Hitung persentase sisa persediaan di gudang untuk visualisasi grafik/progress bar
        $persenStok = $totalPenerimaan > 0 ? round(($lpg->stok_gudang / $totalPenerimaan) * 100, 1) : 0;

        return view('pangkalan.datalpg', compact('lpg', 'totalPenyaluran', 'totalPenerimaan', 'persenStok'));
    }

    public function cekNik(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|digits:16'
        ]);

        $pelanggan = MasterNik::where('nik', $request->nik)->first();

        if ($pelanggan) {
            return response()->json([
                'success' => true,
                'message' => 'NIK Terdaftar.',
                'data' => [
                    'nama_pelanggan' => $pelanggan->nama_pelanggan,
                    'role'           => $pelanggan->role,
                    'kuota_bulanan'  => $pelanggan->kuota_bulanan
                ]
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'NIK Tidak Terdaftar sebagai penerima LPG bersubsidi!'
        ], 404);
    }

    public function cariNama(Request $request)
    {
        $term = $request->get('q');
        
        // Jika input kosong atau kurang dari 2 karakter, kembalikan array kosong
        if (empty($term) || strlen($term) < 2) {
            return response()->json([]);
        }

        // Cari di MasterNik berdasarkan nama_pelanggan
        $pelanggan = MasterNik::where('nama_pelanggan', 'LIKE', '%' . $term . '%')
            ->select('nik', 'nama_pelanggan')
            ->limit(10) // Batasi 10 hasil saja agar performa cepat
            ->get();

        return response()->json($pelanggan);
    }

    // Eksekusi simpan transaksi dengan mencatat kolom 'nama_pangkalan'
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|digits:16',
            'jumlah_beli' => 'required|integer|min:1'
        ]);

        $namaPangkalan = $this->getNamaPangkalanUser();

        DB::beginTransaction();
        try {
            // Lock data LPG spesifik milik pangkalan ini agar aman dari race condition
            $lpg = MasterLpg::where('nama_pangkalan', $namaPangkalan)->lockForUpdate()->first();
            
            if (!$lpg || $lpg->stok_gudang < $request->jumlah_beli) {
                return redirect()->back()->with('error', 'Stok LPG di pangkalan tidak mencukupi!');
            }

            $pelanggan = MasterNik::where('nik', $request->nik)->first();
            $namaPelanggan = $pelanggan ? $pelanggan->nama_pelanggan : 'Umum/Pembeli';

            // 1. Kurangi stok gudang pangkalan bersangkutan secara real-time
            $lpg->stok_gudang -= $request->jumlah_beli;
            $lpg->save();

            // 2. Simpan rekaman transaksi ke tabel riwayat_transaksis disertai NAMA PANGKALAN
            $totalBayar = $lpg->harga_jual * $request->jumlah_beli;
            RiwayatTransaksi::create([
                'nama_pangkalan' => $namaPangkalan, // Tercatat otomatis sesuai pangkalan yang memproses
                'nik'            => $request->nik,
                'nama_pelanggan' => $namaPelanggan,
                'jumlah_beli'    => $request->jumlah_beli,
                'harga_satuan'   => $lpg->harga_jual,
                'total_bayar'    => $totalBayar
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Transaksi Berhasil! Stok berkurang sebanyak ' . $request->jumlah_beli . ' tabung.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

   public function riwayat(Request $request)
    {
        $namaPangkalan = $this->getNamaPangkalanUser();

        $searchNik = $request->get('nik');
        $searchNama = $request->get('nama'); // Tambahkan ini
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');

        $query = RiwayatTransaksi::where('nama_pangkalan', $namaPangkalan);

        if ($searchNik) {
            $query->where('nik', 'like', '%' . $searchNik . '%');
        }

        // Filter berdasarkan Nama Pelanggan
        if ($searchNama) {
            $query->where('nama_pelanggan', 'like', '%' . $searchNama . '%');
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $riwayat = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('pangkalan.riwayat', compact('riwayat', 'searchNik', 'searchNama', 'startDate', 'endDate'));
    }

    public function dashboard()
    {
        $namaPangkalan = $this->getNamaPangkalanUser();

        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        $lpg = MasterLpg::where('nama_pangkalan', $namaPangkalan)->first();

        $stokSaatIni = $lpg->stok_gudang ?? 0;

        $totalPenyaluran = RiwayatTransaksi::where('nama_pangkalan', $namaPangkalan)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('jumlah_beli');

        $totalTransaksi = RiwayatTransaksi::where('nama_pangkalan', $namaPangkalan)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $totalPendapatan = RiwayatTransaksi::where('nama_pangkalan', $namaPangkalan)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('total_bayar');

        $tren = RiwayatTransaksi::selectRaw('DAY(created_at) as hari, SUM(jumlah_beli) as total')
            ->where('nama_pangkalan', $namaPangkalan)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->groupBy('hari')
            ->orderBy('hari')
            ->get();

        $chart1Categories = [];
        $chart1Data = [];

        foreach ($tren as $item) {
            $chart1Categories[] = $item->hari;
            $chart1Data[] = (int)$item->total;
        }


        $topPelanggan = RiwayatTransaksi::select(
                'nama_pelanggan',
                DB::raw('SUM(jumlah_beli) as total')
            )
            ->where('nama_pangkalan', $namaPangkalan)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->groupBy('nama_pelanggan')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $chart2Categories = [];
        $chart2Data = [];

        foreach ($topPelanggan as $item) {
            $chart2Categories[] = $item->nama_pelanggan;
            $chart2Data[] = (int)$item->total;
        }

        $rolePelanggan = DB::table('riwayat_transaksis')
            ->join('master_niks', 'riwayat_transaksis.nik', '=', 'master_niks.nik')
            ->select(
                'master_niks.role',
                DB::raw('COUNT(*) as total')
            )
            ->where('riwayat_transaksis.nama_pangkalan', $namaPangkalan)
            ->groupBy('master_niks.role')
            ->get();

        $chart3Data = [];

        foreach ($rolePelanggan as $item) {
            $chart3Data[] = [
                'name' => $item->role,
                'y' => (int)$item->total
            ];
        }

        return view('pangkalan.dashboard', compact(
            'stokSaatIni',
            'totalPenyaluran',
            'totalTransaksi',
            'totalPendapatan',
            'chart1Categories',
            'chart1Data',
            'chart2Categories',
            'chart2Data',
            'chart3Data'
        ));
    }
}