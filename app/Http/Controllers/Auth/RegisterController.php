<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'role' => 'required|in:mahasiswa,dosen,admin',
        ]);

        $role = $request->role;

        $rules = [
            'nama' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ];

        if ($role === 'mahasiswa') {
            $rules += [
                'nim' => 'required|unique:mahasiswas,nim',
                'prodi' => 'required|string|max:100',
                'angkatan' => 'required|digits:4',
                'jenis_kelamin' => 'required|in:L,P',
            ];
        } elseif ($role === 'dosen') {
            $rules += [
                'nidn' => 'required|unique:dosens,nidn',
            ];
        }

        $data = $request->validate($rules);

        $user = User::create([
            'name' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
        ]);

        if ($role === 'mahasiswa') {
            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'nama' => $data['nama'],
                'prodi' => $data['prodi'],
                'angkatan' => $data['angkatan'],
                'jenis_kelamin' => $data['jenis_kelamin'],
            ]);
        } elseif ($role === 'dosen') {
            Dosen::create([
                'user_id' => $user->id,
                'nidn' => $data['nidn'],
                'nama' => $data['nama'],
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = match ($role) {
            'admin' => 'admin.dashboard',
            'dosen' => 'dosen.dashboard',
            default => 'mahasiswa.dashboard',
        };

        return redirect()->route($redirect)->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }
}
