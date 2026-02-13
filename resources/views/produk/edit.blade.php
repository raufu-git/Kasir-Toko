@extends('layouts.main', ['title' => 'Produk'])
@section('title-content')
<i class="fas fa-shopping-bag mr-2"></i> Produk
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="POST" action="{{ route('produk.update', ['produk' => $produk->id]) }}" class="card card-yellow card-outline">
            <div class="card-header">
                <h3 class="card-title">Ubah Produk</h3>
            </div>
            <div class="card-body">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Kode Produk</label>
                    <x-input name="kode_produk" type="text" :value="$produk->kode_produk"/>
                </div>
                <div class="form-group">
                    <label>Nama Produk</label>
                    <x-input name="nama_produk" type="text" :value="$produk->nama_produk"/>
                </div>
                <div class="form-group">
                    <label>Harga Produk</label>
                    <input type="text" class="form-control" id="harga_display"
                           value="{{ 'Rp ' . number_format($produk->harga_produk, 0, ',', '.') }}">
                    <input type="hidden" name="harga" id="harga" value="{{ $produk->harga_produk }}">
                </div>
                <div class="form-group">
                    <label>Diskon (%)</label>
                    <input type="text" class="form-control" id="diskon_display" value="{{ $produk->diskon }}">
                    <input type="hidden" name="diskon" id="diskon" value="{{ $produk->diskon }}">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <x-select name="kategori_id" :options="$kategoris" :value="$produk->kategori_id"/>
                </div>
            </div>
            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">
                    Update Produk
                </button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary ml-auto">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
@if(session('alerts'))
    let alerts = @json(session('alerts'));
    alerts.forEach(alert => {
        Swal.fire({
            icon: alert.type,
            title: alert.message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: alert.duration || 3000,
            timerProgressBar: true
        });
    });
@endif

// ====== Format Rupiah ======
function formatRupiah(angka) {
    let number_string = angka.replace(/[^,\d]/g, '');
    let split = number_string.split(',');
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
    return rupiah ? 'Rp ' + rupiah : '';
}

// Harga
const hargaDisplay = document.getElementById('harga_display');
const harga = document.getElementById('harga');
if (hargaDisplay) {
    hargaDisplay.addEventListener('input', function() {
        let raw = this.value.replace(/\D/g, '');
        harga.value = raw;
        this.value = formatRupiah(this.value);
    });
}

// Diskon
const diskonDisplay = document.getElementById('diskon_display');
const diskon = document.getElementById('diskon');
if (diskonDisplay) {
    diskonDisplay.addEventListener('input', function() {
        let raw = this.value.replace(/\D/g, '');
        diskon.value = raw;
        this.value = raw;
    });
}
</script>
@endpush
