<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $users = User::with('pegawai')
            ->when($search, function ($query, $search) {
                return $query->where('username', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
                             ->orWhere('nip', 'like', "%{$search}%");
            })->paginate(10);

        return view('users.index', compact('users', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get employees who do not have a user account yet
        $pegawais = Pegawai::doesntHave('user')->get();
        return view('users.create', compact('pegawais'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'unique:users,username', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email', 'max:255'],
            'nip' => ['nullable', 'string', 'unique:users,nip', 'exists:pegawais,nip'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,user'],
        ]);

        User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'nip' => $validated['nip'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Get employees who do not have a user account, or the one assigned to this user
        $pegawais = Pegawai::doesntHave('user')
            ->orWhere('nip', $user->nip)
            ->get();

        return view('users.edit', compact('user', 'pegawais'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'unique:users,username,' . $user->id, 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id, 'max:255'],
            'nip' => ['nullable', 'string', 'unique:users,nip,' . $user->id . ',id', 'exists:pegawais,nip'],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:admin,user'],
        ]);

        $data = [
            'username' => $validated['username'],
            'email' => $validated['email'],
            'nip' => $validated['nip'],
            'role' => $validated['role'],
        ];

        if ($request->filled('password')) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
