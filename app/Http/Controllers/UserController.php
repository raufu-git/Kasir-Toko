<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $sort   = $request->get('sort', 'desc'); // default terbaru duluan

        $users = User::orderBy('id', $sort)
            ->when($search, function ($q, $search) {
                return $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
            })
            ->paginate();

        if ($search) {
            $users->appends(['search' => $search]);
        }
        $users->appends(['sort' => $sort]);

        return view('user.index', compact('users', 'sort'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:100', 'unique:users'],
            'role' => ['required', 'string', 'in:admin,petugas'],
            'profile_photo' => 'nullable|image|max:2048', // optional
            'password' => [
                'required',
                'string',
                'min:8',
                'max:100',
                'confirmed',            // harus ada password_confirmation
                'regex:/[a-z]/',        // huruf kecil
                'regex:/[A-Z]/',        // huruf besar
                'regex:/[0-9]/',        // angka
                'regex:/[@$!%*#?&]/',   // simbol
            ],
        ]);

        // Upload foto profil jika ada
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Hash password
        $data['password'] = bcrypt($data['password']);

        // Simpan user
        User::create($data);

        // Flash message sukses
        session()->flash('alerts', [[
            'type' => 'success',
            'message' => 'Data user berhasil dibuat!',
            'duration' => 5000
        ]]);

        return redirect()->route('user.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        abort('404');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('user.edit', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'=>['required', 'max:100'],
            'username'=>['required', 'max:100', 'unique:users,username,' . $user->id],
            'role'=>['required', 'in:admin,petugas'],
            'password'=>['nullable', 'max:100', 'confirmed'],
        ]);

        if ($request->password_baru) {
            $request->merge([
                'password' => bcrypt($request->password_baru),
            ]);
            $user->update($request->all());
        } else {
            $user->update($request->only('name', 'username', 'role'));
        }

            session()->flash('alerts', [[
            'type' => 'success',
            'message' => 'Data user berhasil diupdate!',
            'duration' => 5000
        ]]);

        return redirect()->route('user.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

            session()->flash('alerts', [[
            'type' => 'success',
            'message' => 'Data user berhasil dihapus!',
            'duration' => 5000
        ]]);
        return back();
    }
}
