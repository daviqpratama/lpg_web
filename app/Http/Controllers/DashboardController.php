<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanSekarang = Carbon::now()->month;
        $tahunSekarang = Carbon::now()->year;

        // CHART 1: Tren Distribusi Pasokan Bulanan
        $trenPasokan = DB::table('riwayat_pasokans')
            ->select('bulan_ke', DB::raw('SUM(jumlah_pasok) as total'))
            ->where('tahun', $tahunSekarang)
            ->groupBy('bulan_ke')
            ->orderBy('bulan_ke', 'asc')
            ->get();

        $bulanIndo = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $chart1Categories = [];
        $chart1Data = [];
        foreach ($trenPasokan as $tp) {
            $chart1Categories[] = $bulanIndo[$tp->bulan_ke] ?? 'Bulan ' . $tp->bulan_ke;
            $chart1Data[] = (int) $tp->total;
        }

        // CHART 2: Proporsi Klasifikasi Sektor NIK Pelanggan
        $sektorPelanggan = DB::table('master_niks')
            ->select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')
            ->get();

        $chart2Data = [];
        foreach ($sektorPelanggan as $sp) {
            $chart2Data[] = [
                'name' => $sp->role,
                'y' => (int) $sp->total
            ];
        }

        // CHART 3: Top 5 Pangkalan Distribusi Terbanyak
        $topPangkalan = DB::table('riwayat_pasokans')
            ->select('nama_pangkalan', DB::raw('SUM(jumlah_pasok) as total'))
            ->where('bulan_ke', $bulanSekarang)
            ->where('tahun', $tahunSekarang)
            ->groupBy('nama_pangkalan')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        $chart3Categories = [];
        $chart3Data = [];
        foreach ($topPangkalan as $top) {
            $chart3Categories[] = $top->nama_pangkalan;
            $chart3Data[] = (int) $top->total;
        }

        // CHART 4: Status Operasional Pangkalan
        $statusPangkalan = DB::table('pangkalans')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $chart4Data = [];
        foreach ($statusPangkalan as $st) {
            $chart4Data[] = [
                'name' => $st->status,
                'y' => (int) $st->total
            ];
        }

        return view('dashboard', compact(
            'chart1Categories', 'chart1Data', 
            'chart2Data', 
            'chart3Categories', 'chart3Data', 
            'chart4Data'
        ));
    }
}