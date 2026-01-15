@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Poli</h1>
<form action="{{ route('admin.poli.update',$poli->id) }}" method="POST" class="space-y-4">
    @csrf @method('PUT')
    <div>
        <label class="block mb-1">Nama Poli</label>
        <input type="text" name="name" value="{{ $poli->name }}" class="w-full border px-3 py-2 rounded" required>
    </div>
    <button type="submit" class="bg-blue-600 px-4 py-2 text-white rounded">Update</button>
</form>
@endsection
