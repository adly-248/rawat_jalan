<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PasienController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Admin: tampilkan semua pasien
            $dokter = Dokter::all();
            $pasien = Pasien::latest()->get();
            return view('admin.pasien.index', compact('pasien', 'dokter'));
        } else {
            // User: cek apakah sudah terdaftar sebagai pasien
            $pasien = Pasien::where('user_id', $user->id)->first();
            $dokter = Dokter::all();

            return view('public.pasien.index', compact('pasien', 'dokter'));
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_ktp' => 'required|string|max:20|unique:pasien,no_ktp',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
        ]);

        $user = Auth::user();

        if ($user->role === 'admin') {
            // Admin bisa menambah pasien tanpa user_id
            Pasien::create($validated);
            return redirect()->route('admin.pasien.index')->with('success', 'Pasien berhasil ditambahkan');
        } else {
            // User biasa: cek apakah sudah pernah mendaftar
            $existingPasien = Pasien::where('user_id', $user->id)->first();

            if ($existingPasien) {
                return redirect()->back()->with('error', 'Anda sudah terdaftar sebagai pasien');
            }

            // Tambahkan user_id saat user mendaftar
            $validated['user_id'] = $user->id;
            Pasien::create($validated);

            return redirect()->route('pasien.index')->with('success', 'Pendaftaran berhasil!');
        }
    }

    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_ktp' => 'required|string|max:20|unique:pasien,no_ktp,' . $id . ',id_pasien',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
        ]);

        $pasien->update($validated);

        return redirect()->route('admin.pasien.index')->with('success', 'Pasien berhasil diupdate');
    }

    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->delete();

        return redirect()->route('admin.pasien.index')->with('success', 'Pasien berhasil dihapus');
    }
}
