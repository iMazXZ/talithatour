@extends('halaman.layout')

@section('konten')
<div class="container">
    <h4>{{ isset($rundown) ? 'Edit' : 'Tambah' }} Rundown</h4>

    <form action="{{ isset($rundown) ? route('rundown.update', $rundown->id) : route('rundown.store') }}" method="POST">
        @csrf
        @if(isset($rundown))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label>Paket</label>
            <select name="paket_id" class="form-control">
                @foreach($pakets as $paket)
                    <option value="{{ $paket->id }}" {{ old('paket_id', $rundown->paket_id ?? '') == $paket->id ? 'selected' : '' }}>
                        {{ $paket->judul }}
                    </option>
                @endforeach
            </select>
        </div>
        
<div class="mb-3">
    <label>Hari</label>
    <input type="text" name="hari" value="{{ old('hari', $rundown->hari ?? '') }}" class="form-control">
</div>


        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $rundown->tanggal ?? '') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jam</label>
            <input type="text" name="jam" value="{{ old('jam', $rundown->jam ?? '') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kegiatan</label>
            <textarea name="kegiatan" class="form-control">{{ old('kegiatan', $rundown->kegiatan ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control">{{ old('keterangan', $rundown->keterangan ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">{{ isset($rundown) ? 'Update' : 'Simpan' }}</button>
        <a href="{{ route('rundown.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
