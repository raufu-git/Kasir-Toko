@extends('layouts.main', ['title' => 'Transaksi'])

@section('title-content')
    <i class="fas fa-cash-register mr-2"></i> Transaksi
@endsection

@section('content')
<div class="row">
    {{-- Sidebar kiri --}}
    <div class="col-lg-4 col-md-5">
        {{-- Form input kode transaksi --}}
        @include('transaksi.form-code')

        {{-- Tabs pencarian --}}
        <div class="card card-green card-outline card-tabs mt-3">
            <div class="card-header p-0 pt-1 border-bottom-0">
                <ul class="nav nav-tabs" id="cari-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="cari-produk-tab" data-toggle="pill" href="#cari-produk" role="tab">
                            <i class="fas fa-box mr-1"></i> Cari Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="cari-pelanggan-tab" data-toggle="pill" href="#cari-pelanggan" role="tab">
                            <i class="fas fa-user mr-1"></i> Cari Pelanggan
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="cari-tabContent">
                    {{-- Tab cari produk --}}
                    <div class="tab-pane fade active show" id="cari-produk" role="tabpanel">
                        @include('transaksi.cari-produk')
                    </div>

                    {{-- Tab cari pelanggan --}}
                    <div class="tab-pane fade" id="cari-pelanggan" role="tabpanel">
                        @include('transaksi.cari-pelanggan')
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian kanan --}}
    <div class="col-lg-8 col-md-7">
        @include('transaksi.form-cart')
    </div>
</div>
@endsection
