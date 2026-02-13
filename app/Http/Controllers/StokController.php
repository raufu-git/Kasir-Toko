<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Stok;
use Illuminate\Http\Request;

class StokController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sort   = $request->get('sort', 'desc'); // default: terbaru duluan

        $stoks = Stok::join('produks', 'produks.id', 'stoks.produk_id')
            ->select('stoks.*', 'nama_produk')
            ->orderBy('stoks.id', $sort)
            ->when($search, function ($q, $search) {
                return $q->where('tanggal', 'like', "%{$search}%");
            })
            ->paginate();

        if ($search) {
            $stoks->appends(['search' => $search]);
        }
        $stoks->appends(['sort' => $sort]);

        return view('stok.index', compact('stoks', 'sort'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stok.create');
    }

    public function produk(Request $request)
    {
         $produks = Produk::select('id', 'nama_produk')
        ->where('nama_produk', 'like', "%{$request->search}%")
        ->take(15)
        ->orderBy('nama_produk')
        ->get();

        return response()->json($produks);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'produk_id' => ['required', 'exists:produks,id'],
        'jumlah' => ['required', 'numeric'],
        'nama_suplier' => ['required', 'max:150']
        ], [], [
            'produk_id' => 'Nama Produk'
        ]);

        $request->merge([
            'tanggal' => date('Y-m-d')
        ]);

        Stok::create($request->all());
        $produk = Produk::find($request->produk_id);
        $produk->update([
            'stok' => $produk->stok + $request->jumlah
        ]); 
        
        session()->flash('alerts', [[
        'type' => 'success',
        'message' => 'Data Stok Produk berhasil dibuat!',
        'duration' => 5000
        ]]);

    return redirect()->route('stok.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Stok $stok)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stok $stok)
    {
        $stok->load('produk'); // supaya bisa akses nama_produk
        return view('stok.edit', compact('stok'));
    }

    public function update(Request $request, Stok $stok)
    {
        $request->validate([
            'produk_id' => ['required', 'exists:produks,id'],
            'jumlah' => ['required', 'numeric'],
            'nama_suplier' => ['required', 'max:150']
        ], [], [
            'produk_id' => 'Nama Produk'
        ]);

        // Ambil produk terkait
        $produk = Produk::find($stok->produk_id);

        // Kembalikan stok produk dulu (karena stok lama mau diubah)
        $produk->update([
            'stok' => $produk->stok - $stok->jumlah
        ]);

        // Update data stok
        $stok->update([
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'nama_suplier' => $request->nama_suplier,
            'tanggal_update'=> now()->toDateString(),
        ]);

        // Tambahkan stok produk sesuai jumlah baru
        $produkBaru = Produk::find($request->produk_id);
        $produkBaru->update([
            'stok' => $produkBaru->stok + $request->jumlah
        ]);

        session()->flash('alerts', [[
            'type' => 'success',
            'message' => 'Data Stok Produk berhasil diupdate!',
            'duration' => 5000
        ]]);

        return redirect()->route('stok.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stok $stok)
    {
        $produk = Produk::find($stok->produk_id);
        $produk->update([
            'stok' => $produk->stok - $stok->jumlah
        ]);

        $stok->delete();

        return redirect()->route('stok.index')->with('destroy', 'success');
    }
}
