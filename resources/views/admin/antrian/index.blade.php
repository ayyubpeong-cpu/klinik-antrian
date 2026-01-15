@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Antrian</h1>

<form action="{{ route('admin.antrian.panggilBerikutnya') }}" method="POST">
    @csrf
    <button type="submit" class="bg-yellow-500 px-3 py-1 rounded text-white mb-4">
        Panggil Berikutnya
    </button>
</form>

<table class="w-full border-collapse border">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-2 py-1">ID</th>
            <th class="border px-2 py-1">User</th>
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
            <td class="border px-2 py-1">{{ $a->id }}</td>
            <td class="border px-2 py-1">{{ $a->user->name }}</td>
            <td class="border px-2 py-1">{{ $a->dokter->name }}</td>
            <td class="border px-2 py-1">{{ $a->tanggal }}</td>
            <td class="border px-2 py-1">{{ $a->nomor }}</td>
            <td class="border px-2 py-1">{{ $a->status }}</td>
            <td class="border px-2 py-1">
                <form action="{{ route('admin.antrian.updateStatus',$a->id) }}" method="POST" class="inline">
                    @csrf
                    <select name="status" class="border px-1 py-1">
                        <option value="WAITING" {{ $a->status=='WAITING'?'selected':'' }}>WAITING</option>
                        <option value="CALLED" {{ $a->status=='CALLED'?'selected':'' }}>CALLED</option>
                        <option value="DONE" {{ $a->status=='DONE'?'selected':'' }}>DONE</option>
                        <option value="CANCELED" {{ $a->status=='CANCELED'?'selected':'' }}>CANCELED</option>
                    </select>
                    <button type="submit" class="bg-blue-600 px-2 py-1 text-white rounded">
                        Update
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

{{-- ================= TAMBAHAN SUARA (TIDAK MENGUBAH TAMPILAN) ================= --}}
@if(session()->has('panggilan_suara'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const data = @json(session('panggilan_suara'));

    if (!data) return;

    const text =
        'Nomor antrian ' + data.nomor +
        ', atas nama ' + data.nama +
        ', silakan menuju ' + data.dokter;

    const suara = new SpeechSynthesisUtterance(text);
    suara.lang = 'id-ID';
    suara.rate = 0.9;
    suara.pitch = 1;
    suara.volume = 1;

    window.speechSynthesis.cancel();
    window.speechSynthesis.speak(suara);
});
</script>
@endif
