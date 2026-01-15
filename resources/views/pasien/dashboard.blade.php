@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dashboard Pasien</h1>
<p class="mb-4">Halo, {{ auth()->user()->name }} | Role: {{ strtoupper(auth()->user()->role) }}</p>

<div class="grid grid-cols-2 gap-6">
    <!-- Form Pendaftaran Antrian Baru -->
    <div class="bg-white p-6 rounded shadow">
        <h2 class="font-bold text-xl mb-4">Daftar Antrian Baru</h2>
        <form action="{{ route('pasien.antrian.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label>Dokter</label>
                <select name="dokter_id" class="border px-2 py-1 w-full" required>
                    @foreach(\App\Models\Dokter::all() as $dokter)
                        <option value="{{ $dokter->id }}">{{ $dokter->name }} ({{ $dokter->poli->name }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal" class="border px-2 py-1 w-full" required>
            </div>
            <div>
                <label>Keluhan (min 10 karakter)</label>
                <textarea name="keluhan" class="border px-2 py-1 w-full" minlength="10" required></textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Daftar Antrian</button>
        </form>
    </div>

    <!-- Riwayat Antrian -->
    <div class="bg-white p-6 rounded shadow">
        <h2 class="font-bold text-xl mb-4">Riwayat Antrian</h2>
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
                @foreach(\App\Models\Antrian::where('user_id', auth()->id())->get() as $antrian)
                    <tr>
                        <td class="border px-2 py-1">{{ $antrian->dokter->name }}</td>
                        <td class="border px-2 py-1">{{ $antrian->tanggal }}</td>
                        <td class="border px-2 py-1">{{ $antrian->nomor }}</td>
                        <td class="border px-2 py-1">{{ $antrian->status }}</td>
                        <td class="border px-2 py-1">
                            @if($antrian->status == 'WAITING')
                                <form action="{{ route('pasien.antrian.cancel', $antrian->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-red-500 text-white px-2 py-1 rounded">Cancel</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
