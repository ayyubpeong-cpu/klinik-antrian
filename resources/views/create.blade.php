@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">Daftar Antrian</h4>

<div class="card shadow border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('antrian.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Dokter</label>
                <select name="dokter_id" class="form-select">
                    @foreach($dokters as $dokter)
                        <option value="{{ $dokter->id }}">
                            {{ $dokter->name }} – {{ $dokter->poli->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Kunjungan</label>
                <input type="date" name="tanggal" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" rows="3" class="form-control"
                    placeholder="Minimal 10 karakter"></textarea>
            </div>

            <button class="btn btn-primary">Simpan Antrian</button>
        </form>
    </div>
</div>
@endsection
