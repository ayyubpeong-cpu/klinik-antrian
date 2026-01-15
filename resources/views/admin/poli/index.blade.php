@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Poli</h1>
<a href="{{ route('admin.poli.create') }}" class="bg-green-500 px-3 py-1 text-white rounded mb-4 inline-block">Tambah Poli</a>
<table class="w-full border-collapse border">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-2 py-1">ID</th>
            <th class="border px-2 py-1">Nama Poli</th>
            <th class="border px-2 py-1">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($polis as $p)
        <tr>
            <td class="border px-2 py-1">{{ $p->id }}</td>
            <td class="border px-2 py-1">{{ $p->name }}</td>
            <td class="border px-2 py-1">
                <a href="{{ route('admin.poli.edit',$p->id) }}" class="text-blue-600">Edit</a> | 
                <form action="{{ route('admin.poli.destroy',$p->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="text-red-600">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
