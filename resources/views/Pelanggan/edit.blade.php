@extends('layouts.main', ['title' => 'Pelanggan'])
@section('title-content')
<i class="fas fa-id-card mr-2"></i> Pelanggan
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="POST" class="card card-blue card-outline" action="{{ route('pelanggan.update', ['pelanggan' => $pelanggan->id]) }}">
            <div class="card-header">
                <h3 class="card-title">Ubah Pelanggan</h3>
            </div>
            <div class="card-body">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" 
                        class="form-control" 
                        id="nama" 
                        name="nama" 
                        value="{{ old('nama', $pelanggan->nama) }}">
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" 
                        @if (strtoupper($pelanggan->nama) === 'CUSTOMER') readonly @endif>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="nomor_tlp">Nomor Telepon</label>
                    <input type="text" 
                        class="form-control" 
                        id="nomor_tlp" 
                        name="nomor_tlp" 
                        value="{{ old('nomor_tlp', $pelanggan->nomor_tlp) }}"
                        @if (strtoupper($pelanggan->nama) === 'CUSTOMER') readonly @endif>
                </div>
            </div>
            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">
                    Update Pelanggan
                </button>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary ml-auto">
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
// Tampilkan alert dari session (server-side)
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
