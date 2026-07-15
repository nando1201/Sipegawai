<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\JabatanPegawai;
use App\Models\Pegawai;
use App\Models\Jabatan;

class JabatanPegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jabatanPegawais = JabatanPegawai::with(['pegawai', 'jabatan'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('pegawai', function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%");
                })->orWhereHas('jabatan', function ($q) use ($search) {
                    $q->where('nama_jabatan', 'like', "%{$search}%");
                });
            })->paginate(10);

        return view('jabatan_pegawai.index', compact('jabatanPegawais', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pegawais = Pegawai::all();
        $jabatans = Jabatan::all();
        return view('jabatan_pegawai.create', compact('pegawais', 'jabatans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pegawai_nip' => ['required', 'string', 'exists:pegawais,nip'],
            'jabatan_kode' => ['required', 'string', 'exists:jabatans,kode_jabatan'],
            'tanggal_mulai' => ['required', 'date'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        // If status is Aktif, set all other positions of this employee to Nonaktif
        if ($validated['status'] === 'Aktif') {
            JabatanPegawai::where('pegawai_nip', $validated['pegawai_nip'])
                ->update(['status' => 'Nonaktif']);
        }

        JabatanPegawai::create($validated);

        return redirect()->route('jabatan_pegawai.index')
            ->with('success', 'Jabatan pegawai berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JabatanPegawai $jabatanPegawai)
    {
        $pegawais = Pegawai::all();
        $jabatans = Jabatan::all();
        return view('jabatan_pegawai.edit', compact('jabatanPegawai', 'pegawais', 'jabatans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JabatanPegawai $jabatanPegawai)
    {
        $validated = $request->validate([
            'pegawai_nip' => ['required', 'string', 'exists:pegawais,nip'],
            'jabatan_kode' => ['required', 'string', 'exists:jabatans,kode_jabatan'],
            'tanggal_mulai' => ['required', 'date'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        // If status is updated to Aktif, set other positions of this employee to Nonaktif
        if ($validated['status'] === 'Aktif') {
            JabatanPegawai::where('pegawai_nip', $validated['pegawai_nip'])
                ->where('id', '!=', $jabatanPegawai->id)
                ->update(['status' => 'Nonaktif']);
        }

        $jabatanPegawai->update($validated);

        return redirect()->route('jabatan_pegawai.index')
            ->with('success', 'Jabatan pegawai berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JabatanPegawai $jabatanPegawai)
    {
        $jabatanPegawai->delete();

        return redirect()->route('jabatan_pegawai.index')
            ->with('success', 'Jabatan pegawai berhasil dihapus.');
    }
}
