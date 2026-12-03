<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuans = $mahasiswa?->pengajuans()->with('bidang')->latest()->get();

        return view('mahasiswa.dashboard', compact('mahasiswa', 'pengajuans'));
    }
}