@extends('layouts.main', ['title' => 'Transaksi'])
@section('title-content')
<i class="fas fa-cash-register mr-2"></i>
 Transaksi
@endsection

@section('content')
@if(session('store') === 'success')
<x-alert type="success">
    <strong>Berhasil dibuat!</strong>Transaksi berhasil dibuat.
</x-alert>
@endif
<div class="card card-lime card-outline">
    <div class="card-header form-inline">
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Buat Transaksi Baru
        </a>

        <div class="ml-2">
            <a href="{{ route('transaksi.index', array_merge(request()->all(), ['sort' => $sort === 'asc' ? 'desc' : 'asc'])) }}"
            class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-sort"></i> {{ $sort === 'asc' ? 'Terbaru Dulu' : 'Terlama Dulu' }}
            </a>
        </div>

        <form action="" method="get" class="ml-auto">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    value="{{ request()->search }}" placeholder="Nomor Transaksi">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Nomor Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                 @foreach ($penjualans as $key => $penjualan)
            <tr class="text-center">
                <td>{{ $penjualans->firstItem() + $key }}</td>
                <td>{{ $penjualan->nomor_transaksi }}</td>
                <td>{{ $penjualan->nama_unik ?? $penjualan->nama_pelanggan }}</td>
                <td>{{ $penjualan->nama_kasir }}</td>
                <td>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                <td>
                    @php 
                    $iconStatus = $penjualan->status == 'selesai' ? 'fas fa-check text-success' : 'fa-times text-danger';
                    @endphp
                    <i class="fas {{ $iconStatus }}"></i>
                </td>
                <td>{{ date('d/m/Y H:i:s', strtotime($penjualan->tanggal)) }}</td>
                <td class="text-right">
                    <a href="{{ route('transaksi.show', ['transaksi' => $penjualan->id,]) }}" class="btn btn-xs btn-success">
                        <i class="fas fa-file-invoice mr-1"></i> Invoice
                    </a>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="card-footer">
        {{ $penjualans->links('vendor.pagination.bootstrap-4') }}
    </div>
</div>
@endsection