<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Jabatan;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jabatans = Jabatan::when($search, function ($query, $search) {
            return $query->where('kode_jabatan', 'like', "%{$search}%")
                         ->orWhere('nama_jabatan', 'like', "%{$search}%");
        })->paginate(10);

        return view('jabatan.index', compact('jabatans', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jabatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_jabatan' => ['required', 'string', 'unique:jabatans,kode_jabatan', 'max:50'],
            'nama_jabatan' => ['required', 'string', 'max:255'],
            'gaji_jabatan' => ['required', 'numeric', 'min:0'],
        ]);

        Jabatan::create($validated);

        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.edit', compact('jabatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jabatan $jabatan)
    {
        $validated = $request->validate([
            'nama_jabatan' => ['required', 'string', 'max:255'],
            'gaji_jabatan' => ['required', 'numeric', 'min:0'],
        ]);

        $jabatan->update($validated);

        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();

        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil dihapus.');
    }
}
