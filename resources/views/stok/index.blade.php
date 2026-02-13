@extends('layouts.main', ['title' => 'Stok'])
@section('title-content')
<i class="fas fa-warehouse mr-2"></i>
Stok
@endsection

@section('content')
<div class="card card-blue card-outline">
    <div class="card-header form-inline">
        <a href="{{ route('stok.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Tambah Stok
        </a>

        <div class="ml-2">
            <a href="{{ route('stok.index', array_merge(request()->all(), ['sort' => $sort === 'asc' ? 'desc' : 'asc'])) }}"
            class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-sort"></i> {{ $sort === 'asc' ? 'Terbaru Dulu' : 'Terlama Dulu' }}
            </a>
        </div>

        <form action="" method="get" class="ml-auto" id="searchForm">
            <div class="input-group">
                <input type="date" name="search" class="form-control" id="searchInput"
                    value="{{ request()->search }}" placeholder="Tanggal">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-stried table-hover">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>Nama Suplier</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Update</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stoks as $key => $stok)
                <tr class="text-center">
                    <td>{{ $stoks->firstItem() + $key }}</td>
                    <td>{{ $stok->nama_produk }}</td>
                    <td>{{ $stok->jumlah }}</td>
                    <td>{{ $stok->nama_suplier }}</td>
                    <td>{{ $stok->tanggal }}</td>
                    <td>{{ $stok->tanggal_update ?? '-'}}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <a href="{{ route('stok.edit', ['stok' => $stok->id]) }}" 
                        class="btn btn-xs text-success p-0 mb-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" data-toggle="modal" data-target="#modalDelete"
                            data-url="{{ route('stok.destroy', ['stok' => $stok->id]) }}"
                            class="btn btn-xs text-danger p-0 btn-delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Tidak ada data ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $stoks->links('vendor.pagination.bootstrap-4') }}
    </div>
</div>
@endsection

@push('modals')
<x-modal-delete />
@endpush

@push('scripts')
<script>
    let typingTimer;
    const input = document.getElementById('searchInput');
    const form = document.getElementById('searchForm');

    if (input && form) {
        input.addEventListener('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                form.submit();
            }, 3000); // tunggu 3 detik setelah berhenti ngetik
        });
    }
</script>
@endpush