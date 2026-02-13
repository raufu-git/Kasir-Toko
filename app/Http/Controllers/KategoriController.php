<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sort   = $request->get('sort', 'desc'); // default terbaru duluan

        $kategoris = Kategori::orderBy('id', $sort)
            ->when($search, fn($q, $search) => 
                $q->where('nama_kategori', 'like', "%{$search}%")
            )
            ->paginate();

        if ($search) {
            $kategoris->appends(['search' => $search]);
        }
        $kategoris->appends(['sort' => $sort]);

        return view('kategori.index', compact('kategoris', 'sort'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'nama_kategori' => ['required', 'max:100'],
         ]);

         Kategori::create($request->all());

         return redirect()->route('kategori.index')->with('store', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        abort(404); 
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit(Kategori $kategori)
     {
         return view('kategori.edit', [
            'kategori' => $kategori
        ]);
     }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => ['required', 'max:100'],
        ]);

        $kategori->update($request->all());
        
        session()->flash('alerts', [[
            'type' => 'success',
            'message' => 'Data kategori berhasil diperbarui!',
            'duration' => 5000
        ]]);

            
        return redirect()->route('kategori.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return back()->with('destroy', 'success');
    }
}
