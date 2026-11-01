<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Kampus;
use App\Models\Mahasiswa;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalKampus = Kampus::count();
        $totalBidang = Bidang::count();

        return view('super-admin.dashboard', compact(
            'totalMahasiswa', 'totalAdmin', 'totalKampus', 'totalBidang'
        ));
    }
}
