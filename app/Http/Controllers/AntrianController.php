<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;

class AntrianController extends Controller
{
    public function create()
    {
        return view('antrian.create');
    }

    public function store(Request $request)
    {
        $last = Antrian::max('nomor');
        $nomor = $last ? $last + 1 : 1;

        $antrian = Antrian::create([
            'nomor' => $nomor,
            'user_id' => auth()->id(),
            'status' => 'Menunggu'
        ]);

        return redirect()->route('antrian.create')->with('nomor', $antrian->nomor);
    }
}
