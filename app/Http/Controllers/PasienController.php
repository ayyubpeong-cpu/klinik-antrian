<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;
use App\Models\Antrian;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PasienController extends Controller
{
    public function dashboard() {
        return view('pasien.dashboard');
    }

    // Lihat antrian user
    public function antrianIndex() {
        $antrians = Antrian::with('dokter')->where('user_id', Auth::id())->orderBy('tanggal','desc')->get();
        return view('pasien.antrian.index', compact('antrians'));
    }

    // Daftar antrian
    public function daftarAntrian(Request $request) {
        $request->validate([
            'dokter_id'=>'required|exists:dokters,id',
            'tanggal'=>'required|date|after_or_equal:today',
            'keluhan'=>'required|min:10'
        ]);

        $dokter_id = $request->dokter_id;
        $tanggal = $request->tanggal;

        // Cek max 20
        $count = Antrian::where('dokter_id',$dokter_id)->where('tanggal',$tanggal)->count();
        if($count >= 20) return redirect()->back()->with('error','Antrian sudah penuh untuk dokter ini pada tanggal ini');

        // Cek duplicate user
        $exists = Antrian::where('user_id',Auth::id())->where('dokter_id',$dokter_id)->where('tanggal',$tanggal)->exists();
        if($exists) return redirect()->back()->with('error','Anda sudah mendaftar ke dokter ini pada tanggal ini');

        // Nomor otomatis
        $nomor = $count + 1;

        Antrian::create([
            'user_id'=>Auth::id(),
            'dokter_id'=>$dokter_id,
            'tanggal'=>$tanggal,
            'keluhan'=>$request->keluhan,
            'nomor'=>$nomor,
            'status'=>'WAITING'
        ]);

        return redirect()->back()->with('success','Berhasil mendaftar antrian, nomor '.$nomor);
    }

    // Cancel antrian
    public function cancelAntrian(Antrian $antrian) {
        if($antrian->user_id !== Auth::id()) abort(403);
        if($antrian->status !== 'WAITING') return redirect()->back()->with('error','Hanya bisa membatalkan antrian yang WAITING');
        $antrian->update(['status'=>'CANCELED']);
        return redirect()->back()->with('success','Antrian berhasil dibatalkan');
    }
}
