<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;
use App\Models\Antrian;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $dokters = Dokter::all();

        $antrians = Antrian::with(['user', 'dokter'])
            ->orderBy('nomor_antrian')
            ->get();

        $userAntrians = Antrian::with('dokter')
            ->where('user_id', Auth::id())
            ->orderByDesc('tanggal_kunjungan')
            ->get();

        return view('dashboard', compact('dokters', 'antrians', 'userAntrians'));
    }
}
