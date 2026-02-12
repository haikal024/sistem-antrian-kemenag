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
            'layanan_kode' => 'required'
        ]);

        $kode = $request->layanan_kode;
        $today = date('Y-m-d');

        $result = DB::transaction(function () use ($kode, $today) {

            $lastNomor = Antrian::where('layanan_kode', $kode)
                ->whereDate('tanggal', $today)
                ->lockForUpdate()
                ->max('nomor');

            $nomor = $lastNomor ? $lastNomor + 1 : 1;

            $totalHariIni = Antrian::whereDate('tanggal', $today)
                ->lockForUpdate()
                ->count();

            $loket = ($totalHariIni % 5) + 1;

            $antrian = Antrian::create([
                'layanan_kode' => $kode,
                'nomor'        => $nomor,
                'tanggal'      => $today,
                'status'       => 'menunggu',
                'loket'        => $loket
            ]);

            return $antrian;
        });

        // 🔥 SIMPAN ID KE SESSION PERANGKAT INI
        session(['antrian_id' => $result->id]);

        return response()->json([
            'nomor'   => $result->nomor,
            'layanan' => $result->layanan_kode,
            'loket'   => $result->loket
        ]);
    }



    /*
    |--------------------------------------------------------------------------
    | CEK ANTRIAN (GET ?nomor=)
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

    public function cekStatusAjax($id)
    {
        $data = \App\Models\Antrian::find($id);

        if (!$data) {
            return response()->json(null);
        }

        return response()->json([
            'status' => $data->status,
            'loket'  => $data->loket
        ]);
    }
}
