@extends('layouts.main', ['title' => 'Produk'])
@section('title-content')
<i class="fas fa-shopping-bag mr-2"></i> Produk
@endsection

@section('content')
<div class="card card-red card-outline">
    <div class="card-header form-inline">
        <a href="{{ route('produk.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Tambah Produk
        </a>

        <div class="ml-2">
            <a href="{{ route('produk.index', array_merge(request()->all(), ['sort' => $sort === 'asc' ? 'desc' : 'asc'])) }}"
            class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-sort"></i> {{ $sort === 'asc' ? 'Terbaru Dulu' : 'Terlama Dulu' }}
            </a>
        </div>

        <div class="ml-2">
            <form action="{{ route('produk.index') }}" method="get" class="form-inline">
                {{-- biar search & sort gak ilang pas ganti kategori --}}
                <input type="hidden" name="search" value="{{ request()->search }}">
                <input type="hidden" name="sort" value="{{ $sort }}">

                <select name="kategori" class="form-control" onchange="this.form.submit()">
                    <option value="all" {{ ($kategori == 'all' || !$kategori) ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ $kategori == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>


        <form action="" method="get" class="ml-auto" id="searchForm">
            <div class="input-group">
                <input type="text" class="form-control" name="search" id="searchInput"
                    value="{{ request()->search }}" placeholder="Kode, Nama Produk">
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
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Diskon</th>
                    <th>Harga Diskon</th>
                    <th>Stok</th>
                    <th>QR Code</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $key => $produk)
                <tr class="text-center">
                    <td>{{ $produks->firstItem() + $key }}</td>
                    <td>{{ $produk->kode_produk }}</td>
                    <td>{{ $produk->nama_produk }}</td>
                    <td>{{ $produk->nama_kategori }}</td>
                    <td>Rp {{ number_format($produk->harga_produk, 0, ',', '.') }}</td>
                    <td>{{ $produk->diskon }}%</td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $produk->stok }}</td>
<td>
    <div class="qr-wrapper">
        <img src="{{ asset('storage/qr/' . $produk->kode_produk . '.svg') }}" 
             alt="QR {{ $produk->kode_produk }}" width="50" class="qr-img">
        <button type="button" class="btn btn-sm btn-primary qr-download" 
                onclick="downloadQR('{{ asset('storage/qr/' . $produk->kode_produk . '.svg') }}', 'QR-{{ $produk->kode_produk }}')">
            <i class="fas fa-download"></i>
        </button>
    </div>
</td>

                    <td class="d-flex justify-content-center gap-2">
                        <a href="{{ route('produk.edit', ['produk' => $produk->id]) }}" 
                        class="btn btn-xs text-success p-0 mb-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" data-toggle="modal" data-target="#modalDelete"
                            data-url="{{ route('produk.destroy', ['produk' => $produk->id]) }}"
                            class="btn btn-xs text-danger p-0 btn-delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">Tidak ada data ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $produks->links('vendor.pagination.bootstrap-4') }}
    </div>
</div>
@endsection

@push('modals')
<x-modal-delete />
@endpush    

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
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
<script>
function downloadQR(svgUrl, filename) {
    fetch(svgUrl)
        .then(res => res.text())
        .then(svgText => {
            const svg = new Blob([svgText], { type: "image/svg+xml;charset=utf-8" });
            const url = URL.createObjectURL(svg);

            const img = new Image();
            img.onload = function () {
                const canvas = document.createElement("canvas");
                canvas.width = img.width;
                canvas.height = img.height;
                const ctx = canvas.getContext("2d");
                ctx.drawImage(img, 0, 0);
                URL.revokeObjectURL(url);

                const pngUrl = canvas.toDataURL("image/png");
                const a = document.createElement("a");
                a.href = pngUrl;
                a.download = filename + ".png";
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            };
            img.src = url;
        });
}
</script>
@endpush