<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\InformasiRT;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Statistik
        $totalPengajuan = Surat::where('user_id', $userId)->count();

        $sedangDiproses = Surat::where('user_id', $userId)
            ->whereIn('status', ['pending', 'proses'])
            ->count();

        $selesai = Surat::where('user_id', $userId)
            ->where('status', 'selesai')
            ->count();

        // List surat
        $surats = Surat::where('user_id', $userId)->latest()->get();

        // 🔔 INFORMASI RT
        $informasi = InformasiRT::latest()->take(5)->get();

        // ❗ SATU RETURN SAJA
        return view('user.dashboard', compact(
            'surats',
            'totalPengajuan',
            'sedangDiproses',
            'selesai',
            'informasi'
        ));
    }
}
