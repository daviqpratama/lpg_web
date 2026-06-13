<?php
namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pangkalan;
use App\Models\RiwayatTransaksi;
use App\Models\MasterLpg;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PangkalanController extends Controller
{
    public function index()
    {
        $pangkalan = Pangkalan::orderBy('created_at', 'desc')->get();
        
        // Ambil list nama pemilik, buang whitespace kosong (jika ada)
        $pemilikTerdaftar = Pangkalan::pluck('pemilik')
                            ->map(fn($item) => trim($item))
                            ->toArray();

        // Ambil user yang namanya benar-benar belum terdaftar sebagai pemilik pangkalan
        $users = User::where('role', 'pangkalan')
            ->whereNotIn('name', $pemilikTerdaftar)
            ->orderBy('name', 'asc')
            ->select('name') // Hanya mengambil kolom name
            ->get();

        return view('agen.pangkalan', compact('pangkalan', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pangkalan' => 'required|string|max:255',
            'pemilik'        => 'required|string|max:255',
            'alamat'         => 'required|string',
            'no_telp'        => 'required|string|max:20',
            'status'         => 'required|in:Aktif,Tidak Aktif',
        ]);

        Pangkalan::create($request->all());

        return redirect()->back()->with('success', 'Data pangkalan baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pangkalan' => 'required|string|max:255',
            'pemilik'        => 'required|string|max:255',
            'alamat'         => 'required|string',
            'no_telp'        => 'required|string|max:15',
            'status'         => 'required|in:Aktif,Tidak Aktif',
        ]);

        $pangkalan = Pangkalan::findOrFail($id);
        $namaPangkalanLama = $pangkalan->nama_pangkalan; 

        DB::transaction(function () use ($request, $pangkalan, $namaPangkalanLama) {
            // 1. Update data profil pangkalan
            $pangkalan->update($request->all());

            // 2. OTOMATIS SINKRON: Jika nama pangkalan berubah, update nama di tabel master_lpgs
            if ($namaPangkalanLama !== $request->nama_pangkalan) {
                MasterLpg::where('nama_pangkalan', $namaPangkalanLama)
                    ->update([
                        'nama_pangkalan' => $request->nama_pangkalan
                    ]);
            }
        });

        return redirect()->back()->with('success', 'Data pangkalan dan data Master LPG terkait berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pangkalan = Pangkalan::findOrFail($id);
        $pangkalan->delete();

        return redirect()->back()->with('success', 'Data pangkalan berhasil dihapus dari sistem!');
    }

    public function riwayat(Request $request)
    {
        // 1. Ambil semua list pangkalan untuk dropdown filter
        $listPangkalan = Pangkalan::orderBy('nama_pangkalan', 'asc')->get();

        // 2. Tangkap filter dari request (default: harian & pangkalan kosong/semua)
        $filterGroup = $request->get('group_by', 'daily'); // opsi: daily, weekly, monthly, yearly
        $filterPangkalan = $request->get('pangkalan_id'); 
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Base Query
        $query = RiwayatTransaksi::query();

        // Filter berdasarkan Pangkalan jika dipilih
        if ($filterPangkalan) {
            // Asumsi di tabel riwayat_transaksi ada pangkalan_id atau nama_pangkalan. 
            // Sesuaikan dengan struktur tabelmu. Jika pakai nama:
            $pangkalanNama = Pangkalan::find($filterPangkalan)?->nama_pangkalan;
            if ($pangkalanNama) {
                $query->where('nama_pangkalan', $pangkalanNama);
            }
        }

        // Filter Rentang Tanggal
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // 3. Proses Grouping Berdasarkan Konsep "Terbaik Sedunia"
        if ($filterGroup == 'weekly') {
            $query->select(
                'nama_pangkalan',
                DB::raw("YEAR(created_at) as tahun"),
                DB::raw("WEEK(created_at, 1) as periode_ke"), // Angka minggu ke-X dalam tahun
                DB::raw("MIN(created_at) as tanggal_sampel"), // Perwakilan tanggal untuk display
                DB::raw("SUM(jumlah_beli) as total_jumlah_beli"),
                DB::raw("AVG(harga_satuan) as avg_harga_satuan"),
                DB::raw("SUM(total_bayar) as total_pendapatan"),
                DB::raw("COUNT(id) as total_transaksi")
            )
            ->groupBy('nama_pangkalan', DB::raw("YEAR(created_at)"), DB::raw("WEEK(created_at, 1)"));

        } elseif ($filterGroup == 'monthly') {
            $query->select(
                'nama_pangkalan',
                DB::raw("YEAR(created_at) as tahun"),
                DB::raw("MONTH(created_at) as periode_ke"), // Bulan ke-X
                DB::raw("MIN(created_at) as tanggal_sampel"),
                DB::raw("SUM(jumlah_beli) as total_jumlah_beli"),
                DB::raw("AVG(harga_satuan) as avg_harga_satuan"),
                DB::raw("SUM(total_bayar) as total_pendapatan"),
                DB::raw("COUNT(id) as total_transaksi")
            )
            ->groupBy('nama_pangkalan', DB::raw("YEAR(created_at)"), DB::raw("MONTH(created_at)"));

        } elseif ($filterGroup == 'yearly') {
            $query->select(
                'nama_pangkalan',
                DB::raw("YEAR(created_at) as tahun"),
                DB::raw("MIN(created_at) as tanggal_sampel"),
                DB::raw("SUM(jumlah_beli) as total_jumlah_beli"),
                DB::raw("AVG(harga_satuan) as avg_harga_satuan"),
                DB::raw("SUM(total_bayar) as total_pendapatan"),
                DB::raw("COUNT(id) as total_transaksi")
            )
            ->groupBy('nama_pangkalan', DB::raw("YEAR(created_at)"));

        } else {
            // DEFAULT: Daily (Kembali ke detail per baris transaksi asli kamu)
            $query->select('*', 'created_at as tanggal_sampel');
        }

        // Sorting hasil akhir (Terbaru di atas)
        $riwayat = $query->orderBy('tanggal_sampel', 'desc')->get();

        return view('agen.riwayat', compact('riwayat', 'listPangkalan', 'filterGroup', 'filterPangkalan', 'startDate', 'endDate'));
    }

    public function riwayatPasokan(Request $request)
    {
        // 1. Siapkan master data pangkalan & tahun untuk opsi filter di view
        $listPangkalan = Pangkalan::orderBy('nama_pangkalan', 'asc')->get();
        
        $listTahun = DB::table('riwayat_pasokans')
            ->select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        // 2. Ambil nilai filter dari request query string
        $filterPangkalan = $request->get('pangkalan'); // Filter berdasarkan nama_pangkalan
        $filterTahun = $request->get('tahun');
        $filterBulan = $request->get('bulan');

        // 3. Bangun query matriks mingguan langsung dari database (High Performance)
        $query = DB::table('riwayat_pasokans')
            ->select(
                'nama_pangkalan',
                'tahun',
                'bulan_ke',
                DB::raw("SUM(CASE WHEN minggu_ke = 1 THEN jumlah_pasok ELSE 0 END) as w1"),
                DB::raw("SUM(CASE WHEN minggu_ke = 2 THEN jumlah_pasok ELSE 0 END) as w2"),
                DB::raw("SUM(CASE WHEN minggu_ke = 3 THEN jumlah_pasok ELSE 0 END) as w3"),
                DB::raw("SUM(CASE WHEN minggu_ke = 4 THEN jumlah_pasok ELSE 0 END) as w4"),
                DB::raw("SUM(CASE WHEN minggu_ke = 5 THEN jumlah_pasok ELSE 0 END) as w5"),
                DB::raw("SUM(jumlah_pasok) as total_bulan")
            );

        // Kumpulan Filter Kondisional
        if ($filterPangkalan) {
            $query->where('nama_pangkalan', $filterPangkalan);
        }
        if ($filterTahun) {
            $query->where('tahun', $filterTahun);
        }
        if ($filterBulan) {
            $query->where('bulan_ke', $filterBulan);
        }

        // Grouping dan urutkan data terbaru
        $riwayatPasokan = $query->groupBy('nama_pangkalan', 'tahun', 'bulan_ke')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan_ke', 'desc')
            ->orderBy('nama_pangkalan', 'asc')
            ->get();

        // Helper konversi angka bulan ke teks Indonesia
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // Mengembalikan data beserta status filternya agar select option tetap terpilih (old value)
        return view('agen.riwayat_pasokan', compact(
            'riwayatPasokan', 
            'bulanIndo', 
            'listPangkalan', 
            'listTahun',
            'filterPangkalan',
            'filterTahun',
            'filterBulan'
        ));
    }
}