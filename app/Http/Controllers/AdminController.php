<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Antrian;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard() {
        return view('admin.dashboard');
    }

    // ==================== CRUD POLI ====================
    public function poliIndex() {
        $polis = Poli::all();
        return view('admin.poli.index', compact('polis'));
    }

    public function poliCreate() {
        return view('admin.poli.create');
    }

    public function poliStore(Request $request) {
        $request->validate(['name'=>'required']);
        Poli::create($request->all());
        return redirect()->route('admin.poli.index')->with('success','Poli berhasil ditambahkan');
    }

    public function poliEdit(Poli $poli) {
        return view('admin.poli.edit', compact('poli'));
    }

    public function poliUpdate(Request $request, Poli $poli) {
        $request->validate(['name'=>'required']);
        $poli->update($request->all());
        return redirect()->route('admin.poli.index')->with('success','Poli berhasil diupdate');
    }

    public function poliDestroy(Poli $poli) {
        $poli->delete();
        return redirect()->route('admin.poli.index')->with('success','Poli berhasil dihapus');
    }

    // ==================== CRUD DOKTER ====================
    public function dokterIndex() {
        $dokters = Dokter::with('poli')->get();
        $polis = Poli::all();
        return view('admin.dokter.index', compact('dokters','polis'));
    }

    public function dokterCreate() {
        $polis = Poli::all();
        return view('admin.dokter.create', compact('polis'));
    }

    public function dokterStore(Request $request) {
        $request->validate([
            'name'=>'required',
            'poli_id'=>'required|exists:polis,id',
            'schedule_day'=>'required',
            'start_time'=>'required',
            'end_time'=>'required'
        ]);
        Dokter::create($request->all());
        return redirect()->route('admin.dokter.index')->with('success','Dokter berhasil ditambahkan');
    }

    public function dokterEdit(Dokter $dokter) {
        $polis = Poli::all();
        return view('admin.dokter.edit', compact('dokter','polis'));
    }

    public function dokterUpdate(Request $request, Dokter $dokter) {
        $request->validate([
            'name'=>'required',
            'poli_id'=>'required|exists:polis,id',
            'schedule_day'=>'required',
            'start_time'=>'required',
            'end_time'=>'required'
        ]);
        $dokter->update($request->all());
        return redirect()->route('admin.dokter.index')->with('success','Dokter berhasil diupdate');
    }

    public function dokterDestroy(Dokter $dokter) {
        $dokter->delete();
        return redirect()->route('admin.dokter.index')->with('success','Dokter berhasil dihapus');
    }

    // ==================== ANTRIAN ====================
    public function antrianIndex() {
        $antrians = Antrian::with(['user','dokter'])
            ->orderBy('tanggal')
            ->orderBy('nomor')
            ->get();

        return view('admin.antrian.index', compact('antrians'));
    }

    public function updateStatus(Request $request, Antrian $antrian) {
        $request->validate(['status'=>'required|in:WAITING,CALLED,DONE,CANCELED']);
        $antrian->update(['status'=>$request->status]);
        return redirect()->back()->with('success','Status berhasil diupdate');
    }

    public function panggilBerikutnya(Request $request) {
        $antrian = Antrian::where('status','WAITING')
            ->orderBy('tanggal')
            ->orderBy('nomor')
            ->first();

        if($antrian){
            $antrian->update(['status'=>'CALLED']);

            // ✅ TAMBAHAN BARU (TANPA MERUBAH LOGIKA LAMA)
            session([
                'panggilan_suara' => [
                    'nomor' => $antrian->nomor,
                    'nama' => $antrian->user->name,
                    'dokter' => $antrian->dokter->name,
                ]
            ]);

            return redirect()->back()
                ->with('success','Nomor '.$antrian->nomor.' dipanggil');
        }

        return redirect()->back()->with('error','Tidak ada antrian yang menunggu');
    }
}
