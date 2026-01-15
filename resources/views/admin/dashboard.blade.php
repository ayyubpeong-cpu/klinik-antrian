@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>
<div class="grid grid-cols-3 gap-4">
    <a href="{{ route('admin.poli.index') }}" class="bg-white p-4 rounded shadow hover:bg-blue-50">Manage Poli</a>
    <a href="{{ route('admin.dokter.index') }}" class="bg-white p-4 rounded shadow hover:bg-blue-50">Manage Dokter</a>
    <a href="{{ route('admin.antrian.index') }}" class="bg-white p-4 rounded shadow hover:bg-blue-50">Manage Antrian</a>
</div>
@endsection
