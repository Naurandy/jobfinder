<?php
namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    // menampilkan daftar semua lowongan
    public function index() {
        $lowongans = Lowongan::all();
        // mengirim data ke view lowongan.index
        return view('lowongan.index', compact('lowongans'));
    }

    // menampilkan form tambah lowongan
    public function create() {
        return view('lowongan.create');
    }

    // menyimpan data lowongan baru ke database
    public function store(Request $request){
        // validasi input agar tidak kosong
        $request->validate([
            'posisi' => 'required',
            'perusahaan' => 'required',
            'lokasi_kerja' => 'required'
        ]);

        // menyimpan data ke tabel lowongans
        Lowongan::create($request->all());

        // kembali ke halaman index
        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan');
    }

    // menampilkan detail satu lowongan
    public function show(Lowongan $lowongan){
        return view('lowongan.show', compact('lowongan'));
    }

    // menampilkan form edit lowongan
    public function edit(Lowongan $lowongan){
        return view('lowongan.edit', compact('lowongan'));
    }

    // memperbarui data lowongan
    public function update(Request $request, Lowongan $lowongan){
        // update data berdasarkan input
        $lowongan->update($request->all());

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui');
    }

    // menghapus data lowongan
    public function destroy(Lowongan $lowongan){
        // menghapus data dari database
        $lowongan->delete();

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus');
    }
}
