<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DokterController extends Controller
{
    // Admin & User: Tampilkan daftar dokter
    public function index()
    {
        // Gunakan paginate, bukan get()
        $dokter = Dokter::latest()->paginate(10);

        if (Auth::user()->role === 'admin') {
            return view('admin.dokter.index', compact('dokter'));
        } else {
            return view('public.dokter.index', compact('dokter'));
        }
    }

    // Admin: Form tambah dokter
    public function create()
    {
        return view('admin.dokter.create');
    }

    // Admin: Simpan dokter baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_str' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:150',
            'no_telp' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'jadwal_praktek' => 'required|string|max:100',
        ]);

        Dokter::create($validated);

        return redirect()->route('admin.dokter.index')->with('success', 'Dokter berhasil ditambahkan');
    }

    // Admin: Form edit dokter
    public function edit($id)
    {
        $dokter = Dokter::findOrFail($id);
        return view('admin.dokter.edit', compact('dokter'));
    }

    // Admin: Update dokter
    public function update(Request $request, $id)
    {
        $dokter = Dokter::findOrFail($id);

        $validated = $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_str' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:150',
            'no_telp' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'jadwal_praktek' => 'required|string|max:100',
        ]);

        $dokter->update($validated);

        return redirect()->route('admin.dokter.index')->with('success', 'Dokter berhasil diupdate');
    }

    // Admin: Hapus dokter
    public function destroy($id)
    {
        $dokter = Dokter::findOrFail($id);

        // Cek apakah dokter masih memiliki kunjungan
        if ($dokter->kunjungan()->count() > 0) {
            return redirect()->route('admin.dokter.index')
                ->with('error', 'Dokter tidak dapat dihapus karena masih memiliki riwayat kunjungan');
        }

        $dokter->delete();

        return redirect()->route('admin.dokter.index')->with('success', 'Dokter berhasil dihapus');
    }
}
