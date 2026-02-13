<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use DB;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.form');
    }

   public function harian(Request $request)
    {
        $penjualan = Penjualan::join('users', 'users.id', 'penjualans.user_id')
            ->join('pelanggans', 'pelanggans.id', 'penjualans.pelanggan_id')
            ->whereDate('tanggal', $request->tanggal)
            ->select('penjualans.*', 'pelanggans.nama as nama_pelanggan', 'users.name as nama_kasir')
            ->orderBy('id')
            ->get();

        $totalKeseluruhan = $penjualan
            ->filter(fn($item) => strtolower($item->status) != 'batal')
            ->sum('total');

        return view('laporan.harian', [
            'penjualan' => $penjualan,
            'totalKeseluruhan' => $totalKeseluruhan,
        ]);
    }

    public function bulanan(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $nama_bulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 
        'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $bulanNama = $nama_bulan[$bulan - 1] ?? null;

    // Transaksi sukses tetap seperti sebelumnya
    $penjualan = Penjualan::select(
            DB::raw('COUNT(id) as jumlah_transaksi'),
            DB::raw('SUM(total) as jumlah_total'),
            DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') tgl")
        )
        ->whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->where('status', '!=', 'Batal')
        ->groupBy('tgl')
        ->get();

    // Transaksi batal per transaksi (rinci)
    $penjualanBatal = Penjualan::join('users', 'users.id', 'penjualans.user_id')
        ->join('pelanggans', 'pelanggans.id', 'penjualans.pelanggan_id')
        ->whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->where('status', 'Batal')
        ->select(
            'penjualans.id',
            'penjualans.nomor_transaksi',
            'penjualans.tanggal',
            'penjualans.total',
            'penjualans.alasan_batal',
            'pelanggans.nama as nama_pelanggan',
            'users.name as nama_kasir'
        )
        ->orderBy('tanggal')
        ->get();

    // Total keuangan batal
    $totalBatal = $penjualanBatal->sum('total');

    return view('laporan.bulanan', [
        'bulan' => $bulanNama,
        'tahun' => $tahun,
        'penjualan' => $penjualan,
        'penjualanBatal' => $penjualanBatal,
        'totalBatal' => $totalBatal
    ]);
}

}
