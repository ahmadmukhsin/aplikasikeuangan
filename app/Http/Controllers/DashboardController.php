<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukkan;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // Ambil bulan & tahun sekarang
        $bulanIni = $now->month;
        $tahunIni = $now->year;

        // === PEMASUKAN BULAN INI ===
        $pemasukanBulanIni = Pemasukkan::whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah');

        // === PENGELUARAN BULAN INI ===
        $pengeluaranBulanIni = Pengeluaran::whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah');

        // === SALDO TOTAL (AKUMULASI) ===
        $totalPemasukan = Pemasukkan::sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $sisaSaldo = $totalPemasukan - $totalPengeluaran;

        return view('dashboard', compact(
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'sisaSaldo'
        ));
    }
}
