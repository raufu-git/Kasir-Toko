@extends('layouts.laporan', ['title' => 'Laporan Harian'])
@section('content')

<h1 class="text-center">Laporan Harian</h1>

<p>Tanggal : {{ date('d/m/Y', strtotime( request()->tanggal )) }}</p>
<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>No. Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Kasir</th>
            <th>Status</th>
            <th>Waktu</th>
            <th>Alasan Batal</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($penjualan as $key => $row)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $row->nomor_transaksi }}</td>
            <td>{{ $row->nama_unik ?? $row->nama_pelanggan }}</td>
            <td>{{ $row->nama_kasir }}</td>
            <td>{{ ucwords($row->status) }}</td>
            <td>{{ date('H:i:s', strtotime($row->tanggal)) }}</td>
            <td>
                @if ($row->status == 'batal')
                    {{ $row->alasan_batal ?? '-' }}
                @else
                    -
                @endif
            </td>
            <td>
                @if ($row->status == 'batal')
                    <span class="text-danger">({{ number_format($row->total, 0, ',', '.') }})</span>
                @else
                    {{ number_format($row->total, 0, ',', '.') }}
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7">
                Jumlah Total
            </th>
            <th>
                {{ number_format($totalKeseluruhan, 0, ',', '.') }}
            </th>
        </tr>
    </tfoot>
</table>
@endsection
