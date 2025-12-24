<?php
namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class LamaranController extends Controller
{

    public function index() {
        // admin lihat semua lamaran
        if (auth()->user()->role == 'admin') {
            $lamarans = Lamaran::with('lowongan', 'user')->get();
        }
        // pelamar hanya lihat miliknya
        else {
            $lamarans = Lamaran::where('user_id', auth()->id())->get();
        }
        return view('lamaran.index', compact('lamarans'));
    }

    public function create() {
        $lowongans = Lowongan::all();
        return view('lamaran.create', compact('lowongans'));
    }

    public function store(Request $request) {
        $request->validate([
            'lowongan_id' => 'required',
            'deskripsi_lamaran' => 'required',
            'cv_file' => 'required|mimes:pdf,doc,docx',
        ]);

        // upload file CV
        $file = $request->file('cv_file')->store('cv', 'public');
        Lamaran::create([
            'user_id' => auth()->id(),
            'lowongan_id' => $request->lowongan_id,
            'deskripsi_lamaran' => $request->deskripsi_lamaran,
            'cv_file' => $file,
        ]);

        return redirect()->back()->with('success', 'Lamaran berhasil dikirim');
    }

    public function edit(Lamaran $lamaran){
        // pelamar cuma boleh edit lamaran sendiri
        if (auth()->user()->role == 'pelamar' && $lamaran->user_id != auth()->id()) {
            abort(403);
        }

        $lowongans = Lowongan::all();
        return view('lamaran.edit', compact('lamaran', 'lowongans'));
    }

    public function update(Request $request, Lamaran $lamaran){
        if (auth()->user()->role == 'pelamar' && $lamaran->user_id != auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'lowongan_id'       => 'required',
            'deskripsi_lamaran' => 'required',
            'cv_file'           => 'nullable|mimes:pdf,doc,docx',
        ]);

        // kalau upload CV baru
        if ($request->hasFile('cv_file')) {
            $data['cv_file'] = $request->file('cv_file')->store('cv', 'public');
        }

        $lamaran->update($data);

        return redirect()->route('lamaran.index')
            ->with('success', 'Lamaran berhasil diperbarui');
    }

    public function destroy(Lamaran $lamaran){
        // hanya admin
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $lamaran->delete();

        return redirect()->back()
            ->with('success', 'Lamaran berhasil dihapus');
    }

}
