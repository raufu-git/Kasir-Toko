@extends('layouts.main',['title'=>'Home'])
@section('title-content')
<i class="fas fa-shopping-cart"></i> Home
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="welcome-banner shadow-sm text-center">
            <h4 class="mb-1">Selamat Datang di Aplikasi Kasir</h4>
            <p class="mb-0">Silakan lakukan transaksi atau pilih menu lain di bawah ini</p>
        </div>
    </div>
</div>

{{-- Shortcut banner --}}
<div class="row text-center mb-4">
    <div class="col-md-3 mb-3">
        <a href="{{ route('transaksi.create') }}" class="card bg-success text-white h-100 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center">
                <i class="fas fa-cash-register fa-2x mb-2"></i>
                <span>Transaksi Baru</span>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('produk.index') }}" class="card bg-primary text-white h-100 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center">
                <i class="fas fa-shopping-bag fa-2x mb-2"></i>
                <span>Produk</span>
            </div>
        </a>
    </div>
    @can('admin')
    <div class="col-md-3 mb-3">
        <a href="{{ route('kategori.index') }}" class="card bg-warning text-white h-100 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center">
                <i class="fas fa-tags fa-2x mb-2"></i>
                <span>Kategori</span>
            </div>
        </a>
    </div>
    @endcan
    <div class="col-md-3 mb-3">
        <a href="{{ route('pelanggan.index') }}" class="card bg-info text-white h-100 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center">
                <i class="fas fa-user-friends fa-2x mb-2"></i>
                <span>Pelanggan</span>
            </div>
        </a>
    </div>
    @can('admin')
    <div class="col-md-3 mb-3">
        <a href="{{ route('user.index') }}" class="card bg-danger text-white h-100 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-center">
                <i class="fas fa-user-tie fa-2x mb-2"></i>
                <span>Manajemen User</span>
            </div>
        </a>
    </div>
    @endcan
</div>


{{-- Tetap tampilkan chart atau info lama --}}
<div class="card">
    <div class="card-body">
        <canvas id="MyChart"></canvas>
    </div>
</div>
@endsection


@push('scripts')
<script>
var ctx = document.getElementById('MyChart').getContext('2d');

// Buat gradient background
var gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(54, 162, 235, 0.4)');  
gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');

var myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= $cart['labels'] ?>,
        datasets: [{
            label: "{{ $cart['label'] }}",
            data: <?= $cart['data'] ?>,
            borderColor: 'rgba(54, 162, 235, 1)', // garis biru
            backgroundColor: gradient,            // isi area gradient
            pointBackgroundColor: '#fff',         // titik putih
            pointBorderColor: 'rgba(54, 162, 235, 1)',
            pointHoverRadius: 8,                  // titik membesar saat hover
            pointHoverBackgroundColor: 'yellow',
            borderWidth: 3,
            tension: 0.4, // garis agak melengkung
            fill: true
        }]
    },
    options: {
        interaction: {
        mode: 'nearest',
        intersect: false
    },
    plugins: {
        tooltip: {
            enabled: true,
            backgroundColor: 'rgba(0,0,0,0.7)',
            titleColor: '#fff',
            bodyColor: '#fff',
            padding: 10
        }
    },
    hover: {
        mode: 'dataset',
        animationDuration: 400 // animasi pas hover
    },
        responsive: true,
        legend: {
            labels: {
                fontColor: '#222',
                fontSize: 14,
                fontStyle: 'bold'
            }
        },
        tooltips: {
            callbacks: {
                label: function(tooltipItem) {
                    let val = Number(tooltipItem.yLabel) || 0;
                    return 'Rp ' + val.toLocaleString('id-ID');
                }
            }
        },
        scales: {
            xAxes: [{
                ticks: {
                    fontColor: '#444'
                },
                gridLines: {
                    color: 'rgba(200,200,200,0.2)'
                }
            }],
            yAxes: [{
                ticks: {
                    beginAtZero: true,
                    fontColor: '#444',
                    callback: function(value) {
                        let val = Number(value) || 0;
                        return 'Rp ' + val.toLocaleString('id-ID');
                    }
                },
                gridLines: {
                    color: 'rgba(200,200,200,0.2)'
                }
            }]
        }
    }
});

</script>
@endpush

@push('styles')
<style>
    .welcome-banner {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #fff; /* tetap putih */
        text-shadow: 0 2px 5px rgba(0,0,0,0.6); /* kasih bayangan biar jelas */
        border-radius: 15px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        font-weight: 600;
    }
</style>
@endpush