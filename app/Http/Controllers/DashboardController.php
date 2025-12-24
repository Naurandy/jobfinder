<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lowongan; 
use App\Models\Lamaran; 
use App\Models\User;    

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'admin') {
            return view('admin.dashboard');
        }

        // Ambil data untuk pelamar
        $totalLowongan  = \App\Models\Lowongan::count();
        $totalLamaran   = \App\Models\Lamaran::where('user_id', auth()->id())->count();
        $lamaranTerbaru = \App\Models\Lamaran::where('user_id', auth()->id())
            ->with('lowongan')
            ->latest()
            ->take(5)
            ->get();

        return view('pelamar.dashboard', compact('totalLowongan', 'totalLamaran', 'lamaranTerbaru'));
    }
}
