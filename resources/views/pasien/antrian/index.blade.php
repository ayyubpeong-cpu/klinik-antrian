@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Antrian Saya</h1>

<h2 class="font-bold mb-2">Daftar Antrian Baru</h2>
<form action="{{ route('pasien.antrian.store') }}" method="POST" class="space-y-2 mb-6">
    @csrf
    <div>
        <label>Dokter</label>
        <select name="dokter_id" class="border px-2 py-1 w-full">
            @foreach(\App\Models\Dokter::all() as $d)
            <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->poli->name }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="border px-2 py-1 w-full" required>
    </div>
    <div>
        <label>Keluhan</label>
        <textarea name="keluhan" class="border px-2 py-1 w-full" required></textarea>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Daftar Antrian</button>
</form>

<h2 class="font-bold mb-2">Riwayat Antrian</h2>
<table class="w-full border-collapse border">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-2 py-1">Dokter</th>
            <th class="border px-2 py-1">Tanggal</th>
            <th class="border px-2 py-1">Nomor</th>
            <th class="border px-2 py-1">Status</th>
            <th class="border px-2 py-1">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($antrians as $a)
        <tr>
            <td class="border px-2 py-1">{{ $a->dokter->name }}</td>
            <td class="border px-2 py-1">{{ $a->tanggal }}</td>
            <td class="border px-2 py-1">{{ $a->nomor }}</td>
            <td class="border px-2 py-1">{{ $a->status }}</td>
            <td class="border px-2 py-1">
                @if($a->status=='WAITING')
                <form action="{{ route('pasien.antrian.cancel',$a->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 px-2 py-1 rounded text-white">Cancel</button>
                </form>
                @else
                -
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
