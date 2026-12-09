<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda publik beserta katalog jenis surat aktif.
     */
    public function index(): View
    {
        $jenisSuratList = JenisSurat::where('aktif', true)
            ->orderBy('id_jenis_surat', 'asc')
            ->get();

        return view('home', compact('jenisSuratList'));
    }
}
