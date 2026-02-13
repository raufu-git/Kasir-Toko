<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faktur Pembayaran</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            display: flex;
            justify-content: center; /* bikin ke tengah */
            align-items: flex-start;
            width: 100%;
        }

        .invoice {
            width: 72mm;
            padding: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .center { text-align: center; }
        .right { text-align: right; }
        hr { border-top: 1px solid #8c8b8b; margin: 4px 0; }

        @page {
            size: 72mm auto;   /* Lebar fix, tinggi menyesuaikan isi */
            margin: 0;         
        }

        @media print {
            body {
                margin: 0;
            }
            .wrapper {
                justify-content: center; /* pas print tetap ke tengah */
            }
            .invoice {
                width: 72mm;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="wrapper">
        <div class="invoice">
            <h3 class="center">{{ config('app.name') }}</h3>
            <p class="center">
                Jl. Raya Padaherang Km.1, Desa Padaherang <br>
                Kec. Padaherang - Kab. Pangandaran
            </p>
            <hr>
            <p>
                Kode Transaksi : {{ $penjualan->nomor_transaksi }} <br>
                Tanggal : {{ date('d/m/Y H:i:s', strtotime($penjualan->tanggal)) }} <br>
                Pelanggan : {{ $penjualan->nama_unik ?? $pelanggan->nama }} <br>
                Kasir : {{ $user->name }}
            </p>
            <hr>
            <table>
                @foreach ($detailPenjualan as $row)
                    <tr>
                        <td>
                            {{ $row->jumlah }}x {{ $row->nama_produk }}
                            @if ($row->diskon > 0)
                                <br>
                                <small>
                                    <s>Rp {{ number_format($row->harga_produk, 0, ',', '.') }}</s>
                                    - diskon {{ number_format($row->diskon, 0, ',', '.') }} %
                                </small>
                            @endif
                        </td>
                        <td class="right">
                            Rp {{ number_format($row->subtotal, 0, ',', '.') }} <br>
                            <small>- Rp {{ number_format(($row->harga_produk * $row->jumlah * $row->diskon / 100), 0, ',', '.') }}</small>
                        </td>
                    </tr>
                @endforeach
            </table>
            <hr>
            <p class="right">
                Sub Total : Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }} <br>
                Pajak PPN(10%) : Rp {{ number_format($penjualan->pajak, 0, ',', '.') }} <br>
                Total : Rp {{ number_format($penjualan->total, 0, ',', '.') }} <br>
                Tunai : Rp {{ number_format($penjualan->tunai, 0, ',', '.') }} <br>
                Kembalian : Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}
            </p>
            <h3 class="center">Terima Kasih</h3>
        </div>
    </div>
</body>
</html>
