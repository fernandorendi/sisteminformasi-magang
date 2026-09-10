<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;

class PesanController extends Controller
{
    public function index()
    {
        $pesans = Pesan::with('mahasiswa.user')->latest()->paginate(15);

        return view('admin.pesan.index', compact('pesans'));
    }
}