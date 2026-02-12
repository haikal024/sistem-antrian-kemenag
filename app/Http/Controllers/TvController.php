<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TvController extends Controller
{
    public function index()
    {
        $hariIni = date('Y-m-d');

        $antrian = Antrian::where('status', 'dipanggil')
            ->whereDate('tanggal', $hariIni)
            ->latest('id')
            ->first();

        return view('tv', compact('antrian'));
    }

    public function data()
    {
        $hariIni = date('Y-m-d');

        $current = DB::table('antrian')
            ->join('master_layanan', 'antrian.layanan_kode', '=', 'master_layanan.kode')
            ->where('antrian.status', 'dipanggil')
            ->whereDate('antrian.tanggal', $hariIni)
            ->select(
                'antrian.nomor',
                'antrian.loket',
                'antrian.layanan_kode',
                'master_layanan.singkat as nama_layanan' // ⬅ GANTI DI SINI
            )
            ->orderByDesc('antrian.id')
            ->first();

        $loketData = Antrian::where('status', 'dipanggil')
            ->whereDate('tanggal', $hariIni)
            ->select('loket')
            ->selectRaw('MAX(nomor) as nomor')
            ->groupBy('loket')
            ->pluck('nomor', 'loket');

        return response()->json([
            'current' => $current
                ? $current->layanan_kode . '-' . $current->nomor
                : '---',

            'nama_layanan' => $current->nama_layanan ?? '',
            'nomor' => $current->nomor ?? '',
            'loket' => $current->loket ?? '-',

            'l1' => $loketData[1] ?? '-',
            'l2' => $loketData[2] ?? '-',
            'l3' => $loketData[3] ?? '-',
            'l4' => $loketData[4] ?? '-',
            'l5' => $loketData[5] ?? '-',
        ]);
    }
}
