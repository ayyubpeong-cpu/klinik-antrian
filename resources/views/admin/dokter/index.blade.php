@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Dokter</h1>
<a href="{{ route('admin.dokter.create') }}" class="bg-green-500 px-3 py-1 text-white rounded mb-4 inline-block">Tambah Dokter</a>
<table class="w-full border-collapse border">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-2 py-1">ID</th>
            <th class="border px-2 py-1">Nama Dokter</th>
            <th class="border px-2 py-1">Poli</th>
            <th class="border px-2 py-1">Hari</th>
            <th class="border px-2 py-1">Jam</th>
            <th class="border px-2 py-1">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dokters as $d)
        <tr>
            <td class="border px-2 py-1">{{ $d->id }}</td>
            <td class="border px-2 py-1">{{ $d->name }}</td>
            <td class="border px-2 py-1">{{ $d->poli->name }}</td>
            <td class="border px-2 py-1">{{ $d->schedule_day }}</td>
            <td class="border px-2 py-1">{{ $d->start_time }} - {{ $d->end_time }}</td>
            <td class="border px-2 py-1">
                <a href="{{ route('admin.dokter.edit',$d->id) }}" class="text-blue-600">Edit</a> | 
                <form action="{{ route('admin.dokter.destroy',$d->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="text-red-600">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
