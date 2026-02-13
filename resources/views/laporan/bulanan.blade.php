@extends('layouts.laporan', ['title' => 'Laporan Bulanan'])
@section('content')

<h1 class="text-center">Laporan Bulanan</h1>

{{-- tabel transaksi sukses --}}
<h3 class="mt-4">Transaksi Sukses</h3>
<p>Bulan : {{ $bulan }} {{ request()->tahun }}</p>
<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jumlah Transaksi</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($penjualan as $key => $row)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $row->tgl }}</td>
            <td>{{ $row->jumlah_transaksi }}</td>
            <td>{{ number_format($row->jumlah_total, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Jumlah Total</th>
            <th>{{ number_format($penjualan->sum('jumlah_total'), 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

{{-- tabel transaksi batal --}}
<h3 class="mt-4">Transaksi Batal</h3>
<p>Bulan : {{ $bulan }} {{ request()->tahun }}</p>
<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Transaksi</th>
            <th>Tanggal</th>
            <th>Nama Pelanggan</th>
            <th>Kasir</th>
            <th>Alasan Batal</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($penjualanBatal as $key => $row)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $row->nomor_transaksi }}</td>
            <td>{{ date('d/m/Y H:i:s', strtotime($row->tanggal)) }}</td>
            <td>{{ $row->nama_unik ?? $row->nama_pelanggan }}</td>
            <td>{{ $row->nama_kasir }}</td>
            <td>{{ $row->alasan_batal ?? '-' }}</td>
            <td class="text-danger">({{ number_format($row->total, 0, ',', '.') }})</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Tidak ada transaksi batal</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6">Jumlah Total Batal</th>
            <th class="text-danger">({{ number_format($totalBatal, 0, ',', '.') }})</th>
        </tr>
    </tfoot>
</table>

@endsection