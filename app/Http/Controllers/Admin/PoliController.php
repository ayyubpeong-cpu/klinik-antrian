<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Poli;

class PoliController extends Controller
{
    public function index()
    {
        $polis = Poli::all();
        return view('admin.poli.index', compact('polis'));
    }

    public function create()
    {
        return view('admin.poli.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Poli::create([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Poli berhasil ditambahkan');
    }

    public function edit(Poli $poli)
    {
        return view('admin.poli.edit', compact('poli'));
    }

    public function update(Request $request, Poli $poli)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $poli->update([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Poli berhasil diupdate');
    }

    public function destroy(Poli $poli)
    {
        $poli->delete();

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Poli berhasil dihapus');
    }
}
