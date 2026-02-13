@extends('layouts.main', ['title' => 'Pelanggan'])
@section('title-content')
<i class="fas fa-id-card mr-2"></i> Pelanggan
@endsection

@section('content')
<div class="card card-green card-outline">
    <div class="card-header form-inline">
        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Tambah
        </a>
        <div class="ml-2">
            <a href="{{ route('pelanggan.index', array_merge(request()->all(), ['sort' => $sort === 'asc' ? 'desc' : 'asc'])) }}"
            class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-sort"></i> {{ $sort === 'asc' ? 'Terbaru Dulu' : 'Terlama Dulu' }}
            </a>
        </div>
        <form action="" method="get" class="ml-auto" id="searchForm">
            <div class="input-group">
                <input type="text" class="form-control" name="search" id="searchInput"
                    value="{{ request()->search }}" placeholder="Nama, Nomor Telepon, Alamat">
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
                    <th>Nama</th>
                    <th>Nomor Telepon</th>
                    <th>Alamat</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggans as $key => $pelanggan)
                <tr class="text-center {{ strtoupper($pelanggan->nama) === 'CUSTOMER' ? 'table-warning font-weight-bold' : '' }}">
                    <td>{{ $pelanggans->firstItem() + $key }}</td>
                    <td>{{ $pelanggan->nama }}</td>
                    <td>{{ $pelanggan->nomor_tlp }}</td>
                    <td>{{ $pelanggan->alamat }}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <a href="{{ route('pelanggan.edit', ['pelanggan' => $pelanggan->id]) }}" 
                        class="btn btn-xs text-success p-0 mr-1">
                            <i class="fas fa-edit"></i>
                        </a>

                        @if (strtoupper($pelanggan->nama) !== 'CUSTOMER')
                            <button type="button" data-toggle="modal" data-target="#modalDelete" 
                                data-url="{{ route('pelanggan.destroy', ['pelanggan' => $pelanggan->id]) }}" 
                                class="btn btn-xs text-danger p-0 btn-delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        @else
                            <span class="badge badge-secondary">Default</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada data ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $pelanggans->links('vendor.pagination.bootstrap-4') }}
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
            }, 1000); // tunggu 1 detik setelah berhenti ngetik
        });
    }
</script>
@endpush
