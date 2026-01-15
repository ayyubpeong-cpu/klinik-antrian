<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::with('poli')->latest()->get();
        return view('admin.dokter.index', compact('dokters'));
    }

    public function create()
    {
        $polis = Poli::all();
        return view('admin.dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'poli_id'      => 'required|exists:polis,id',
            'schedule_day' => 'required|string',
            'start_time'   => 'required',
            'end_time'     => 'required'
        ]);

        Dokter::create($request->all());

        return redirect()->route('dokter.index')
            ->with('success', 'Dokter berhasil ditambahkan');
    }

    public function edit($id)
    {
        $dokter = Dokter::findOrFail($id);
        $polis  = Poli::all();

        return view('admin.dokter.edit', compact('dokter','polis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'poli_id'      => 'required|exists:polis,id',
            'schedule_day' => 'required|string',
            'start_time'   => 'required',
            'end_time'     => 'required'
        ]);

        Dokter::findOrFail($id)->update($request->all());

        return redirect()->route('dokter.index')
            ->with('success', 'Dokter berhasil diperbarui');
    }

    public function destroy($id)
    {
        Dokter::findOrFail($id)->delete();

        return redirect()->route('dokter.index')
            ->with('success', 'Dokter berhasil dihapus');
    }
}
