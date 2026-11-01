<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kampus;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalKampus = Kampus::count();
        $totalPengajuanDiajukan = Pengajuan::where('status', 'diajukan')->count();
        $totalPengajuanDiterima = Pengajuan::where('status', 'diterima')->count();

        return view('admin.dashboard', compact(
            'totalMahasiswa', 'totalKampus', 'totalPengajuanDiajukan', 'totalPengajuanDiterima'
        ));
    }
}