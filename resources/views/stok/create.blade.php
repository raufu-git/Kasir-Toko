@extends('layouts.main', ['title' => 'Stok'])
@section('title-content')
<i class="fas fa-warehouse mr-2"></i>
Stok
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form action="{{ route('stok.store') }}" method="POST" class="card card-blue card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    Tambah Stok Barang
                </h3>
            </div>
            <div class="card-body">
                @csrf
                <div class="form-group">
                    <label>Nama Produk</label>
                    <div class="input-group">
                        <input type="text" id="namaProduk" name="nama_produk" class="form-control @error('produk_id') is-invalid @enderror" disabled>

                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalCari">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    @error('produk_id')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                    @enderror
                    <input type="hidden" name="produk_id" id="produkId">
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <x-input name="jumlah" type="text" />
                </div>
                <div class="form-group">
                    <label>Nama Suplier</label>
                    <x-input name="nama_suplier" type="text" />
                </div>
            </div>
            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">
                    Simpan Stok
                </button>
                <a href="{{ route('stok.index') }}" class="btn btn-secondary ml-auto">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('modals')
<div class="modal fade" id="modalCari" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cari Produk</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formSearch" method="get" class="input-group">
                    <input type="text" class="form-control" id="search" placeholder="Ketik nama produk...">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>

                <table class="table table-sm table-striped table-hover mt-3" id="tableProduk" style="display:none;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Produk</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="resultProduk"></tbody>
                </table>

                <p class="text-muted mt-2" id="noProduk" style="display:none;">Tidak ada produk yang sesuai</p>
            </div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(function(){
        let typingTimer;
        const inputSearch = $('#search');

        inputSearch.on('keyup', function(){
            clearTimeout(typingTimer);
            let keyword = $(this).val().trim();

            // kasih jeda 400ms biar gak langsung nembak tiap huruf
            typingTimer = setTimeout(() => {
                if(keyword.length >= 1){
                    fetchProduk(keyword);
                } else {
                    $('#resultProduk').html('');
                    $('#tableProduk').hide();
                    $('#noProduk').hide();
                }
            }, 400);
        });
    });

    function fetchProduk(search){
        $('#resultProduk').html('');
        $('#tableProduk').hide();
        $('#noProduk').hide();

        $.getJSON("{{ route('stok.produk') }}?search=" + search, function(result){
            if(result.length){
                $('#tableProduk').show();
                result.forEach((produk, index) => {
                    let row = `<tr>
                        <td>${ index + 1 }</td>
                        <td>${ produk.nama_produk }</td>
                        <td class="text-right">
                            <button type="button" class="btn btn-xs btn-success" onClick="addProduk(${produk.id}, '${produk.nama_produk}')">Add</button>
                        </td>
                    </tr>`;
                    $('#resultProduk').append(row);
                });
            } else {
                $('#noProduk').show();
            }
        });
    }

    function addProduk(id, nama){
        $('#namaProduk').val(nama);
        $('#produkId').val(id);
        $('#modalCari').modal('hide');
    }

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
</script>
@endpush