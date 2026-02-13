@extends('layouts.main', ['title' => 'Produk'])
@section('title-content')
<i class="fas fa-shopping-bag mr-2"></i> Produk
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="POST" action="{{ route('produk.store') }}" class="card card-yellow card-outline">
            <div class="card-header">
                <h3 class="card-title">Buat Produk Baru</h3>
            </div>
            <div class="card-body">
                @csrf
                <div class="form-group">
                    <label>Kode Produk</label>
                    <x-input name="kode_produk" type="text" />
                </div>
                <div class="form-group">
                    <label>Nama Produk</label>
                    <x-input name="nama_produk" type="text" />
                </div>
                <div class="form-group">
                    <label>Harga Produk</label>
                    <input type="tel" id="harga_display" class="form-control" placeholder="Rp 0">
                    <input type="hidden" name="harga" id="harga">
                </div>
                <div class="form-group">
                    <label>Diskon</label>
                    <input type="tel" id="diskon_display" class="form-control" placeholder="0%">
                    <input type="hidden" name="diskon" id="diskon">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <x-select name="kategori_id" :options="$kategoris" />
                </div>
            </div>
            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">
                    Simpan Produk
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

// Format Harga
const hargaDisplay = document.getElementById('harga_display');
const harga = document.getElementById('harga');
hargaDisplay.addEventListener('input', function(e) {
    let raw = this.value.replace(/\D/g, '');
    harga.value = raw; 
    this.value = formatRupiah(this.value);
});

// Format Diskon
const diskonDisplay = document.getElementById('diskon_display');
const diskon = document.getElementById('diskon');
diskonDisplay.addEventListener('input', function(e) {
    let raw = this.value.replace(/\D/g, '');
    diskon.value = raw;
    this.value = raw; 
});
</script>
@endpush
