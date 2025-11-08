<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KunjunganController extends Controller
{
    // Admin & User: Tampilkan kunjungan
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Admin melihat semua kunjungan
            $kunjungan = Kunjungan::with(['pasien', 'dokter'])->latest()->paginate(20);
            return view('admin.kunjungan.index', compact('kunjungan'));
        } else {
            // User melihat kunjungan miliknya saja
            $pasien = Pasien::where('user_id', $user->id)->first();

            if (!$pasien) {
                return redirect()->route('pasien.index')->with('error', 'Anda belum terdaftar sebagai pasien');
            }

            $kunjungan = Kunjungan::with(['dokter'])
                ->where('id_pasien', $pasien->id_pasien)
                ->latest()
                ->paginate(10);

            return view('public.kunjungan.index', compact('kunjungan', 'pasien'));
        }
    }

    // Admin: Form tambah kunjungan
    public function create()
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::all();
        return view('admin.kunjungan.create', compact('pasiens', 'dokters'));
    }

    // Admin & User: Simpan kunjungan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pasien' => 'required|exists:pasien,id_pasien',
            'id_dokter' => 'required|exists:dokter,id_dokter',
            'tanggal_kunjungan' => 'required|date',
            'waktu_kunjungan' => 'nullable',
            'keluhan' => 'required|string',
            'diagnosa' => 'nullable|string',
            'biaya' => 'required|string',
        ]);

        // Bersihkan format rupiah dari biaya
        $biaya = preg_replace('/[^0-9]/', '', $validated['biaya']);
        $validated['biaya'] = $biaya;

        // User biasa hanya bisa membuat kunjungan untuk dirinya sendiri
        if (Auth::user()->role !== 'admin') {
            $pasien = Pasien::where('user_id', Auth::id())->first();

            if (!$pasien || $pasien->id_pasien != $validated['id_pasien']) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk membuat kunjungan ini');
            }
        }

        Kunjungan::create($validated);

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.kunjungan.index')->with('success', 'Kunjungan berhasil ditambahkan');
        } else {
            return redirect()->route('pasien.index')->with('success', 'Kunjungan berhasil dibuat. Silakan datang sesuai jadwal yang ditentukan.');
        }
    }

    // Admin: Form edit kunjungan
    public function edit($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $pasiens = Pasien::all();
        $dokters = Dokter::all();
        return view('admin.kunjungan.edit', compact('kunjungan', 'pasiens', 'dokters'));
    }

    // Admin & User: Update kunjungan
    public function update(Request $request, $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        // User biasa hanya bisa update kunjungan miliknya
        if (Auth::user()->role !== 'admin') {
            $pasien = Pasien::where('user_id', Auth::id())->first();

            if (!$pasien || $kunjungan->id_pasien != $pasien->id_pasien) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengubah kunjungan ini');
            }
        }

        $validated = $request->validate([
            'id_pasien' => 'required|exists:pasien,id_pasien',
            'id_dokter' => 'required|exists:dokter,id_dokter',
            'tanggal_kunjungan' => 'required|date',
            'waktu_kunjungan' => 'nullable',
            'keluhan' => 'required|string',
            'diagnosa' => 'nullable|string',
            'biaya' => 'required|string',
        ]);

        // Bersihkan format rupiah
        $biaya = preg_replace('/[^0-9]/', '', $validated['biaya']);
        $validated['biaya'] = $biaya;

        $kunjungan->update($validated);

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.kunjungan.index')->with('success', 'Kunjungan berhasil diupdate');
        } else {
            return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil diupdate');
        }
    }

    // Admin & User: Hapus kunjungan
    public function destroy($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        // User biasa hanya bisa hapus kunjungan miliknya
        if (Auth::user()->role !== 'admin') {
            $pasien = Pasien::where('user_id', Auth::id())->first();

            if (!$pasien || $kunjungan->id_pasien != $pasien->id_pasien) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus kunjungan ini');
            }
        }

        $kunjungan->delete();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.kunjungan.index')->with('success', 'Kunjungan berhasil dihapus');
        } else {
            return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil dibatalkan');
        }
    }
}
