<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterLpg;
use App\Models\Pangkalan; 
use App\Models\User;
use App\Models\RiwayatPasokan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AgenController extends Controller
{
    public function index() 
    {
        $masterLpg = MasterLpg::orderBy('created_at', 'desc')->get();
        $pangkalanTerdaftar = MasterLpg::pluck('nama_pangkalan')->toArray();

        $pangkalanList = Pangkalan::whereNotIn('nama_pangkalan', $pangkalanTerdaftar)
            ->where('status', 'Aktif') 
            ->orderBy('nama_pangkalan', 'asc')
            ->select('nama_pangkalan')
            ->get();

        $bulanSekarang = Carbon::now()->month;
        $tahunSekarang = Carbon::now()->year;

        foreach ($masterLpg as $item) {
            $totalTerpasokBulanIni = RiwayatPasokan::where('nama_pangkalan', $item->nama_pangkalan)
                ->where('bulan_ke', $bulanSekarang)
                ->where('tahun', $tahunSekarang)
                ->sum('jumlah_pasok');

            $item->sisa_kuota = max(0, $item->kuota_bulanan - $totalTerpasokBulanIni);
            $item->terpasok_bulan_ini = $totalTerpasokBulanIni;
        }

        return view('agen.master_data', compact('masterLpg', 'pangkalanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pangkalan' => 'required|string|max:255',
            'nama_produk'    => 'required|string|max:255',
            'stok_gudang'    => 'required|integer|min:0',
            'kuota_bulanan'  => 'required|integer|min:1', 
            'harga_beli'     => 'required|numeric|min:0',
            'harga_jual'     => 'required|numeric|min:0',
        ]);

        $isDuplicate = MasterLpg::where('nama_pangkalan', $request->nama_pangkalan)->exists();
        if ($isDuplicate) {
            return redirect()->back()->withErrors(['nama_pangkalan' => 'Pangkalan ini sudah memiliki data Master LPG!']);
        }

        DB::beginTransaction();
        try {
            MasterLpg::create($request->all());

            if ($request->stok_gudang > 0) {
                $now = Carbon::now();
                RiwayatPasokan::create([
                    'nama_pangkalan' => $request->nama_pangkalan,
                    'jumlah_pasok' => $request->stok_gudang,
                    'minggu_ke' => min(5, ceil($now->day / 7)), 
                    'bulan_ke' => $now->month,
                    'tahun' => $now->year
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Master data pangkalan baru berhasil didaftarkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mendaftarkan data: ' . $e->getMessage());
        }
    }

    public function suplaiBarang(Request $request)
    {
        $request->validate([
            'id_master' => 'required|integer',
            'jumlah_pasok' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            $masterLpg = MasterLpg::lockForUpdate()->findOrFail($request->id_master);
            
            $now = Carbon::now();
            $bulanSekarang = $now->month;
            $tahunSekarang = $now->year;
            $mingguKe = min(5, ceil($now->day / 7));

            $totalTerpasokBulanIni = RiwayatPasokan::where('nama_pangkalan', $masterLpg->nama_pangkalan)
                ->where('bulan_ke', $bulanSekarang)
                ->where('tahun', $tahunSekarang)
                ->sum('jumlah_pasok');

            $sisaKuotaLama = $masterLpg->kuota_bulanan - $totalTerpasokBulanIni;

            if ($request->jumlah_pasok > $sisaKuotaLama) {
                return redirect()->back()->with('error', 'Gagal Pasok! Jumlah pengiriman (' . $request->jumlah_pasok . ' Tabung) melampaui sisa kuota bulanan pangkalan (' . $sisaKuotaLama . ' Tabung).');
            }

            $masterLpg->stok_gudang += $request->jumlah_pasok;
            $masterLpg->save();

            RiwayatPasokan::create([
                'nama_pangkalan' => $masterLpg->nama_pangkalan,
                'jumlah_pasok' => $request->jumlah_pasok,
                'minggu_ke' => $mingguKe,
                'bulan_ke' => $bulanSekarang,
                'tahun' => $tahunSekarang
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Berhasil menyuplai cicilan ' . $request->jumlah_pasok . ' tabung ke ' . $masterLpg->nama_pangkalan . ' pada Minggu ke-' . $mingguKe . ' bulan ini.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses suplai barang: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk'    => 'required|string|max:255',
            'kuota_bulanan'  => 'required|integer|min:1',
            'harga_beli'     => 'required|numeric|min:0',
            'harga_jual'     => 'required|numeric|min:0',
        ]);

        $masterLpg = MasterLpg::findOrFail($id);
        $masterLpg->update($request->only(['nama_produk', 'kuota_bulanan', 'harga_beli', 'harga_jual']));

        return redirect()->back()->with('success', 'Ketentuan target kuota & harga Master LPG berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $lpg = MasterLpg::findOrFail($id);
        
        DB::beginTransaction();
        try {
            RiwayatPasokan::where('nama_pangkalan', $lpg->nama_pangkalan)->delete();
            $lpg->delete();
            
            DB::commit();
            return redirect()->back()->with('success', 'Data master dan riwayat cicilan pangkalan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function manageUsers() 
    {
        $users = User::all();
        return view('agen.users', compact('users'));
    }

    public function storeUser(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required',
            'password' => 'required|min:8'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Akun berhasil dibuat!');
    }

    public function updateUser(Request $request, $id) 
    {
        $user = User::findOrFail($id);        
        $namaLama = $user->name;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id, 
            'role' => 'required',
        ]);

        $data = $request->only(['name', 'email', 'role']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);

        if ($namaLama !== $request->name) {
            Pangkalan::where('pemilik', $namaLama)->update(['pemilik' => $request->name]);
        }
        
        return redirect()->back()->with('success', 'Akun dan data pangkalan terkait berhasil diperbarui!');
    }

    public function destroyUser($id) 
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Akun berhasil dihapus!');
    }

    public function manageNiks() 
    {
        // Mengambil semua data dari tabel master_niks
        $niks = DB::table('master_niks')->orderBy('created_at', 'desc')->get();
        return view('agen.master_nik', compact('niks'));
    }

    public function storeNik(Request $request) 
    {
        $request->validate([
            'nik' => 'required|numeric|digits:16|unique:master_niks,nik',
            'nama_pelanggan' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'kuota_bulanan' => 'required|integer|min:1',
            'status_subsidi' =>  'required|string|max:255',
        ], [
            'nik.unique' => 'Nomor NIK ini sudah terdaftar di dalam sistem.',
            'nik.digits' => 'Nomor NIK harus tepat berukuran 16 digit angka.',
        ]);

        DB::table('master_niks')->insert([
            'nik' => $request->nik,
            'nama_pelanggan' => $request->nama_pelanggan,
            'role' => $request->role,
            'kuota_bulanan' => $request->kuota_bulanan,
            'status_subsidi' => $request->status_subsidi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Data Master NIK baru berhasil ditambahkan!');
    }

    public function updateNik(Request $request, $id) 
    {
        $request->validate([
            'nik' => 'required|numeric|digits:16|unique:master_niks,nik,' . $id,
            'nama_pelanggan' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'kuota_bulanan' => 'required|integer|min:1',
            'status_subsidi' =>  'required|string|max:255',
        ], [
            'nik.unique' => 'Nomor NIK ini sudah digunakan oleh pelanggan lain.',
            'nik.digits' => 'Nomor NIK harus tepat berukuran 16 digit angka.',
        ]);

        DB::table('master_niks')->where('id', $id)->update([
            'nik' => $request->nik,
            'nama_pelanggan' => $request->nama_pelanggan,
            'role' => $request->role,
            'kuota_bulanan' => $request->kuota_bulanan,
            'status_subsidi' => $request->status_subsidi,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Data Master NIK berhasil diperbarui!');
    }

    public function destroyNik($id) 
    {
        DB::table('master_niks')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data Master NIK berhasil dihapus dari sistem!');
    }
}