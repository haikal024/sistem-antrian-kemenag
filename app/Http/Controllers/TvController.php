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
            ->first();

        return view('tv', compact('antrian'));
    }

public function data()
{
    $hariIni = today();

    $current = Antrian::whereDate('tanggal', $hariIni)
        ->where('status', 'dipanggil')
        ->orderBy('id', 'desc') // selalu ambil terbaru
        ->first();

    $loketData = Antrian::whereDate('tanggal', $hariIni)
        ->where('status', 'dipanggil')
        ->select('loket')
        ->selectRaw('MAX(nomor) as nomor')
        ->groupBy('loket')
        ->pluck('nomor', 'loket');

    return response()->json([
        'id' => $current->id ?? null,
        'current' => $current 
            ? $current->layanan_kode . '-' . $current->nomor
            : null,
        'nomor' => $current->nomor ?? null,
        'nama_layanan' => $current->layanan_kode ?? null,
        'loket' => $current->loket ?? null,

        'l1' => $loketData[1] ?? '-',
        'l2' => $loketData[2] ?? '-',
        'l3' => $loketData[3] ?? '-',
        'l4' => $loketData[4] ?? '-',
        'l5' => $loketData[5] ?? '-',
    ]);
}

}