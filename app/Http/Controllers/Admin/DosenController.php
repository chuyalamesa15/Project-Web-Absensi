<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $dosens = Dosen::with('user')
            ->when($request->q, fn($q) => $q->where('nama', 'like', "%{$request->q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.form', ['dosen' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nidn' => 'required|unique:dosens,nidn',
            'nama' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'dosen',
        ]);

        Dosen::create([
            'user_id' => $user->id,
            'nidn' => $data['nidn'],
            'nama' => $data['nama'],
            'no_hp' => $data['no_hp'] ?? null,
        ]);

        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.form', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $data = $request->validate([
            'nidn' => 'required|unique:dosens,nidn,' . $dosen->id,
            'nama' => 'required|string|max:150',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'nullable|min:6',
        ]);

        $dosen->update($data);
        $dosen->user->update([
            'name' => $data['nama'],
            'password' => $data['password'] ? Hash::make($data['password']) : $dosen->user->password,
        ]);

        return redirect()->route('admin.dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->user()->delete();
        $dosen->delete();

        return back()->with('success', 'Data dosen berhasil dihapus.');
    }
}
