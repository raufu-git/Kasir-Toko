<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sort   = $request->get('sort', 'desc'); // default terbaru duluan

        $pelanggans = Pelanggan::when($search, function ($q, $search) {
                return $q->where(function ($query) use ($search) {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_tlp', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE WHEN UPPER(nama) = 'CUSTOMER' THEN 0 ELSE 1 END") // CUSTOMER selalu di atas
            ->orderBy('id', $sort) // sisanya ikut sort id
            ->paginate();

        if ($search) {
            $pelanggans->appends(['search' => $search]);
        }
        $pelanggans->appends(['sort' => $sort]);

        return view('pelanggan.index', compact('pelanggans', 'sort'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'max:100'],
            'alamat' => ['required', 'max:500'],
            'nomor_tlp' => [
                'required',
                'regex:/^\+?[0-9]{9,14}$/'
            ],
        ], [
            'nomor_tlp.required' => 'Nomor telepon wajib diisi.',
            'nomor_tlp.regex' => 'Nomor telepon harus berupa angka (boleh diawali +) dan panjang 9–14 digit.',
        ]);

        Pelanggan::create($request->all());

         // Simpan alert sukses ke session
        session()->flash('alerts', [[
            'type' => 'success',
            'message' => 'Data pelanggan berhasil dibuat!',
            'duration' => 5000
        ]]);

        return redirect()->route('pelanggan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan)
    {
        abort(404, 'Halaman tidak ditemukan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan)
    {
        if (strtoupper($pelanggan->nama) === 'CUSTOMER') {
            session()->flash('alerts', [[
                'type' => 'warning',
                'message' => 'Data CUSTOMER tidak boleh diedit!',
                'duration' => 5000
            ]]);

            return redirect()->route('pelanggan.index');
        }

        return view('pelanggan.edit', ['pelanggan' => $pelanggan]);
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        if (strtoupper($pelanggan->nama) === 'CUSTOMER') {
            session()->flash('alerts', [[
                'type' => 'warning',
                'message' => 'Data CUSTOMER tidak boleh diubah!',
                'duration' => 5000
            ]]);

            return redirect()->route('pelanggan.index');
        }

        $request->validate([
            'nama' => ['required', 'max:100'],
            'alamat' => ['required', 'max:500'],
            'nomor_tlp' => [
                'required',
                'regex:/^\+?[0-9]{9,14}$/'
            ],
        ]);

        $pelanggan->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'nomor_tlp' => $request->nomor_tlp,
        ]);

        session()->flash('alerts', [[
            'type' => 'success',
            'message' => 'Data pelanggan berhasil diperbarui!',
            'duration' => 5000
        ]]);

        return redirect()->route('pelanggan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        if (strtoupper($pelanggan->nama) === 'CUSTOMER') {
            session()->flash('alerts', [[
                'type' => 'warning',
                'message' => 'Data CUSTOMER tidak boleh dihapus!',
                'duration' => 5000
            ]]);

            return back();
        }

        $pelanggan->delete();

        session()->flash('alerts', [[
            'type' => 'success',
            'message' => 'Data pelanggan berhasil dihapus!',
            'duration' => 5000
        ]]);

        return back();
    }
}
