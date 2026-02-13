<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $search   = $request->search;
        $sort     = $request->get('sort', 'desc'); // default: terbaru duluan
        $kategori = $request->get('kategori');     // ambil kategori dari request

        $produks = Produk::join('kategoris', 'kategoris.id', 'produks.kategori_id')
            ->orderBy('produks.id', $sort)
            ->select('produks.*', 'nama_kategori')
            ->when($search, function ($q, $search) {
                return $q->where(function ($query) use ($search) {
                    $query->where('kode_produk', 'like', "%{$search}%")
                        ->orWhere('nama_produk', 'like', "%{$search}%");
                });
            })
            ->when($kategori && $kategori !== 'all', function ($q) use ($kategori) {
                return $q->where('produks.kategori_id', $kategori);
            })
            ->paginate();

        // biar pagination tetep bawa filter
        if ($search) {
            $produks->appends(['search' => $search]);
        }
        if ($kategori) {
            $produks->appends(['kategori' => $kategori]);
        }
        $produks->appends(['sort' => $sort]);

        // ambil semua kategori buat dropdown
        $kategoris = \App\Models\Kategori::all();

        return view('produk.index', compact('produks', 'sort', 'kategoris', 'kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();  

        $kategoris = [ ['', 'Pilih Kategori'] ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }
        return view('produk.create', [
            'kategoris' => $kategoris
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'diskon' => ['required', 'numeric', 'between:0,100'],
        'kode_produk' => ['required', 'max:250', 'unique:produks'],
        'nama_produk' => ['required', 'max:150'],
        'harga' => ['required', 'numeric'],
        'kategori_id' => ['required', 'exists:kategoris,id']
    ]);

    $harga = $request->harga - ($request->harga * $request->diskon / 100);

    $request->merge([
        'harga_produk' => $request->harga,
        'harga' => $harga
    ]);

    // simpan produk dulu
    $produk = Produk::create($request->all());

    // baru generate QR setelah produk ada
    $data = json_encode([
        'kode_produk' => $produk->kode_produk
    ]);

    $path = 'qr/' . $produk->kode_produk . '.svg';
    Storage::disk('public')->put(
        $path,
        QrCode::format('svg')->size(200)->generate($data)
    );

    session()->flash('alerts', [[
    'type' => 'success',
    'message' => 'Data produk berhasil dibuat!',
    'duration' => 5000
    ]]);

    return redirect()->route('produk.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = [ ['', 'Pilih Kategori'] ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }

        return view('produk.edit', [
            'produk' => $produk,
            'kategoris' => $kategoris
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
    $request->validate([
        'diskon' => ['required', 'numeric', 'between:0,100'],
        'kode_produk' => ['required', 'max:250', 'unique:produks,kode_produk,' . $produk->id],
        'nama_produk' => ['required', 'max:150'],
        'harga' => ['required', 'numeric'],
        'kategori_id' => ['required', 'exists:kategoris,id']
    ]);

    $harga = $request->harga - ($request->harga * $request->diskon / 100);

    $request->merge([
        'harga_produk' => $request->harga,
        'harga' => $harga
    ]);

    $produk->update($request->all());

    // Data QR baru
    $data = json_encode([
        'kode_produk' => $produk->kode_produk
    ]);

    // Simpan QR ke public/qr/{kode_produk}.png (replace kalau sudah ada)
    $path = 'qr/' . $produk->kode_produk . '.svg';
    Storage::disk('public')->put(
        $path,
        QrCode::format('svg')->size(200)->generate($data)
    );

    session()->flash('alerts', [[
    'type' => 'success',
    'message' => 'Data produk berhasil diperbarui!',
    'duration' => 5000
    ]]);

    return redirect()->route('produk.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return back()->with('destroy', 'success');
    }
}
