<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Produk;
use Cart;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::name($request->user()->id);

        $cart->applyTax([
            'id' => 1,
            'rate' => 10,
            'title' => 'Pajak PPN 10%'
        ]);

        return $cart->getDetails()->toJson();
    }

    public function store(Request $request)
{
    // Ambil mentah, lalu bersihin
    $raw = $request->input('kode_produk', '');
    $kode = trim($raw);

    // Jika ada format URL, ambil segmen terakhir
    if (strpos($kode, 'http') === 0 || strpos($kode, '/') !== false) {
        $parts = explode('/', $kode);
        $kode = trim(end($parts));
    }

    // Jika format ada dash seperti "TOKO1-1001", ambil bagian terakhir
    if (strpos($kode, '-') !== false) {
        $parts = explode('-', $kode);
        $kode = trim(end($parts));
    }

    // Hilangkan whitespace dan karakter non-alphanumeric kecuali - dan _
    $kode = preg_replace('/[^A-Za-z0-9\-_]/', '', $kode);

    // Masukkan kembali ke request supaya rule exists bekerja terhadap nilai yang sudah dibersihkan
    $request->merge(['kode_produk' => $kode]);

    // Validasi: pastikan ngecek kolom kode_produk (tidak ada spasi setelah koma!)
    $validator = \Validator::make($request->all(), [
        'kode_produk' => ['required', 'exists:produks,kode_produk'],
    ]);

    if ($validator->fails()) {
        // Kembalikan error 422 agar frontend bisa menampilkan pesan validasi
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // Ambil produk setelah yakin valid
    $produk = Produk::where('kode_produk', $kode)->first();

    if (!$produk) {
        // Safety: jika tidak ditemukan return 404
        return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
    }

    // Tambah ke cart
    $cart = Cart::name($request->user()->id);
    $cart->addItem([
        'id' => $produk->id,
        'title' => $produk->nama_produk,
        'quantity' => 1,
        'price' => $produk->harga,
        'options' => [
            'diskon' => $produk->diskon,
            'harga_produk' => $produk->harga_produk,
        ],
    ]);

    return response()->json(['message' => 'Berhasil ditambahkan.']);
}



    public function update(Request $request, $hash)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1']
        ]);

        $cart = Cart::name($request->user()->id);
        $item = $cart->getItem($hash);

        if (!$item) {
            return abort(404);
        }

        $cart->updateItem($item->getHash(), [
            'quantity' => $request->quantity
        ]);

        return response()->json(['message' => 'Berhasil diupdate.']);
    }


    public function destroy(Request $request, $hash)
    {
        $cart = Cart::name($request->user()->id);
        $cart->removeItem($hash);
        return response()->json(['message' => 'Berhasil dihapus.']);
    }

    public function clear(Request $request)
    {
        $cart = Cart::name($request->user()->id);
        $cart->destroy();

        return back();
    }
}
