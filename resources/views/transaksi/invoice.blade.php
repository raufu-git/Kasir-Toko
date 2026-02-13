@extends('layouts.main', ['title' => 'Invoice'])
@section('title-content')
<i class="fas fa-file-invoice mr-2"></i>
Invoice
@endsection

@section('content')
<div class="card card-green card-outline">
    <div class="card-header">
        <div class="row">
            <div class="col">
                <p>No. Transaksi : {{ $penjualan->nomor_transaksi }}</p>
                <p>Nama Pelanggan : {{ $namaUnik ?? (isset($pelanggan->nama) ? $pelanggan->nama : '-') }} </p>
                <p>No. Telepon : {{ isset($pelanggan->nomor_tlp) ? $pelanggan->nomor_tlp : '-' }}</p>
                <p>Alamat : {{ isset($pelanggan->alamat) ? $pelanggan->alamat : '-' }}</p>
            </div>
            <div class="col">
                <p>Tgl. Transaksi : {{ date('d/m/Y H:i:s', strtotime($penjualan->tanggal)) }}</p>
                <p>Kasir : {{ $user->name }}</p>
                <p>
                    Status :
                    @if ($penjualan->status == 'selesai')
                     <span class="badge badge-success">Selesai</span>
                    @endif
                    @if ($penjualan->status == 'batal')
                     <span class="badge badge-danger">dibatalkan!</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-bordered">
           <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Harga Awal</th>
                    <th>Diskon</th>
                    <th>Harga</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detailPenjualan as $key => $item)
                <tr class="text-center">
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->jumlah }}x</td>
                    
                    {{-- Harga Awal --}}
                    <td>
                        @if ($item->diskon > 0)
                            <span style="text-decoration: line-through; color: red;">
                                Rp {{ number_format($item->harga_produk, 0, ',', '.') }}
                            </span>
                        @else
                            Rp {{ number_format($item->harga_produk, 0, ',', '.') }}
                        @endif
                    </td>
                    {{-- Diskon --}}
                    <td>
                        @if ($item->diskon > 0)
                            {{ $item->diskon }}%
                        @else
                            -
                        @endif
                    </td>
                    {{-- Harga Setelah Diskon --}}
                    <td>
                        @if ($item->diskon > 0)
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        @else
                            Rp {{ number_format($item->harga_produk, 0, ',', '.') }}
                        @endif
                    </td>

                    {{-- Sub Total --}}
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{-- Alasan batal ditampilkan di bawah tabel --}}
@if($penjualan->status == 'batal')
    <p class="text-muted mt-2">
        <strong>Alasan Pembatalan:</strong> {{ $penjualan->alasan_batal ?? '-' }}
    </p>
@endif
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-6 offset-6 text-right">
                <p>Sub Total : Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</p>
                <p>Pajak 10% : Rp {{ number_format($penjualan->pajak, 0, ',', '.') }}</p>
                <p>Total : Rp {{ number_format($penjualan->total, 0, ',', '.') }}</p>
                <p>Cash : Rp {{ number_format($penjualan->tunai, 0, ',', '.') }}</p>
                <p>Kembalian : Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="card-footer form-inline">
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">Ke Transaksi</a>
        @if ($penjualan->status == 'selesai')
            <button type="button" 
                class="btn btn-danger ml-auto mr-2 btn-batal"
                data-url="{{ route('transaksi.destroy', ['transaksi' => $penjualan->id]) }}">
                Dibatalkan
            </button>
        @endif
        <a target="_blank" href="{{ route('transaksi.cetak', ['transaksi' => $penjualan->id]) }}" 
            class="btn btn-primary @if ($penjualan->status == 'batal') ml-auto @endif">
            <i class="fas fa-print mr-2"></i> Cetak
        </a>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    $(document).on('click', '.btn-batal', function (e) {
        e.preventDefault();

        let url = $(this).data('url');

        Swal.fire({
            title: "Apakah kamu yakin?",
            text: "Masukkan alasan kenapa transaksi ini dibatalkan:",
            input: "text", // pakai input text
            inputPlaceholder: "Contoh: Salah input jumlah barang",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, batalkan!"
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                let alasan = result.value;

                Swal.fire({
                    title: "Berhasil dibatalkan!",
                    text: "Transaksi sudah dibatalkan.",
                    icon: "success",
                    timer: 1500,
                    showConfirmButton: false,
                    willClose: () => {
                        let form = $('<form>', {
                            method: 'POST',
                            action: url
                        }).append(
                            $('<input>', { type: 'hidden', name: '_token', value: $('meta[name="csrf-token"]').attr('content') }),
                            $('<input>', { type: 'hidden', name: '_method', value: 'DELETE' }),
                            $('<input>', { type: 'hidden', name: 'alasan_batal', value: alasan })
                        );

                        $('body').append(form);
                        form.submit();
                    }
                });
            } else if (result.isConfirmed && !result.value) {
                Swal.fire("Alasan wajib diisi!", "", "error");
            }
        });
    });
});

</script>
@endpush


@push('scripts')
<script>
    $(function(){
        $('#yesBatal').click(function(){
            $('#formBatal').submit();
        });
    })
</script>
@endpush