<?php

namespace App\Http\Controllers\Admin;

use App\Models\Antrian;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function create()
    {
        return view('antrian.create');
    }

    public function store(Request $request)
    {
        $last = Antrian::max('nomor') ?? 0;

        Antrian::create([
            'nomor' => $last + 1,
            'nama'  => $request->nama,
            'hp'    => $request->hp,
            'poli'  => $request->poli,
        ]);

        return redirect()->route('dashboard')
            ->with('success', '🎉 Antrian berhasil diambil!');
    }
}