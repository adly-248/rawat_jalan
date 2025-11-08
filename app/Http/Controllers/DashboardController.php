<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalPasien = Pasien::count();
        $totalDokter = Dokter::count();
        $totalKunjungan = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', Carbon::today())->count();

        // Kunjungan terbaru (5 terakhir)
        $recentKunjungan = Kunjungan::with(['pasien', 'dokter'])
            ->latest('tanggal_kunjungan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPasien',
            'totalDokter',
            'totalKunjungan',
            'kunjunganHariIni',
            'recentKunjungan'
        ));
    }

    public function userDashboard()
    {
        $user = Auth::user();
        $pasien = Pasien::where('user_id', $user->id)->first();
        $jumlahKunjungan = $pasien ? Kunjungan::where('id_pasien', $pasien->id_pasien)->count() : 0;
        $kunjunganTerbaru = $pasien ? Kunjungan::where('id_pasien', $pasien->id_pasien)->latest()->first() : null;
        $totalDokter = Dokter::count();

        return view('public.dashboard', compact(
            'pasien',
            'jumlahKunjungan',
            'kunjunganTerbaru',
            'totalDokter'
        ));
    }
}
