<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;

class AdminController extends Controller
{
    // ================= HALAMAN PILIH LOKET =================
    public function panggilPage()
    {
        return view('admin.panggil');
    }

    // ================= HALAMAN PER LOKET =================
    public function loketPage($loket)
    {
        $data = Antrian::where('status', 'menunggu')
            ->where('tanggal', date('Y-m-d'))
            ->where('loket', $loket)
            ->orderBy('nomor', 'asc')
            ->get();

        return view('admin.loket', compact('data', 'loket'));
    }

    public function loketData($loket)
    {
        $data = \App\Models\Antrian::where('loket', $loket)
            ->where('status', 'menunggu')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json($data);
    }

    // ================= AKSI PANGGIL =================
 public function panggilAksi($id)
{
    $antrian = Antrian::find($id);

    if (!$antrian) {
        return back();
    }

    // ❌ JANGAN reset ke selesai
    // ❌ JANGAN update status lain

    // Cukup ubah yang ini jadi dipanggil
    $antrian->status = 'dipanggil';
    $antrian->save();

    return back();
}





    // ================= RESET HARI INI =================
    public function resetHariIni()
    {
        Antrian::where('tanggal', date('Y-m-d'))->delete();

        return back()->with('reset', 'Antrian hari ini berhasil direset');
    }

    // ================= REKAP BULANAN =================
public function rekapBulanan()
{
    $rekap = Antrian::join('master_layanan', 'antrian.layanan_kode', '=', 'master_layanan.kode')
        ->selectRaw('master_layanan.lengkap as nama_layanan, COUNT(antrian.id) as total')
        ->whereBetween('antrian.tanggal', [
            date('Y-m-01'),
            date('Y-m-t')
        ])
        ->groupBy('master_layanan.lengkap')
        ->orderBy('master_layanan.lengkap')
        ->get();

    return view('admin.rekap', compact('rekap'));
}

}
