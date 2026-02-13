<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;
use App\Models\MasterLayanan;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN UTAMA (AMBIL ANTRIAN)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $layanan = MasterLayanan::where('aktif', 1)->get();
        return view('antrian.index', compact('layanan'));
    }


    /*
    |--------------------------------------------------------------------------
    | AMBIL ANTRIAN (AJAX)
    |--------------------------------------------------------------------------
    */
    public function ambilAjax(Request $request)
    {
        $request->validate([
            'layanan_kode' => 'required|exists:master_layanan,kode'
        ]);

        $kode  = $request->layanan_kode;
        $today = now()->toDateString();

        $antrian = DB::transaction(function () use ($kode, $today) {

            // 🔥 Lock semua antrian hari ini sekali saja
            $queryHariIni = Antrian::whereDate('tanggal', $today)->lockForUpdate();

            // Nomor terakhir berdasarkan layanan
            $lastNomor = (clone $queryHariIni)
                ->where('layanan_kode', $kode)
                ->max('nomor');

            $nomor = $lastNomor ? $lastNomor + 1 : 1;

            // Hitung total hari ini untuk pembagian loket
            $totalHariIni = $queryHariIni->count();

            $jumlahLoket = 5; // 🔥 bisa ubah sesuai kebutuhan
            $loket = ($totalHariIni % $jumlahLoket) + 1;

            return Antrian::create([
                'layanan_kode' => $kode,
                'nomor'        => $nomor,
                'tanggal'      => $today,
                'status'       => 'menunggu',
                'loket'        => $loket
            ]);
        });

        // Simpan ke session perangkat
        session(['antrian_id' => $antrian->id]);

        return response()->json([
            'nomor'   => $antrian->nomor,
            'layanan' => $antrian->layanan_kode,
            'loket'   => $antrian->loket
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | CEK ANTRIAN
    |--------------------------------------------------------------------------
    */
    public function cekForm()
    {
        $id = session('antrian_id');

        if (!$id) {
            return view('antrian.cek', ['data' => null]);
        }

        $data = Antrian::find($id);

        return view('antrian.cek', compact('data'));
    }


    /*
    |--------------------------------------------------------------------------
    | BATALKAN ANTRIAN
    |--------------------------------------------------------------------------
    */
    public function batal($id)
    {
        $antrian = Antrian::find($id);

        if (!$antrian) {
            return back()->with('error', 'Antrian tidak ditemukan.');
        }

        if ($antrian->status === 'dipanggil') {
            return back()->with('error', 'Antrian sudah dipanggil, tidak bisa dibatalkan.');
        }

        $antrian->delete();

        return back()->with('success', 'Antrian berhasil dibatalkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | CEK STATUS AJAX
    |--------------------------------------------------------------------------
    */
    public function cekStatusAjax($id)
    {
        $data = Antrian::find($id);

        if (!$data) {
            return response()->json(null);
        }

        return response()->json([
            'status' => $data->status,
            'loket'  => $data->loket
        ]);
    }
}
