<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosen;
        $kelasList = $dosen->kelas()->with('mataKuliah')->get();

        return view('dosen.dashboard', compact('kelasList'));
    }
}
