@extends('halaman.layout')

@section('konten')
<div class="container">
    <h4>Daftar Rundown {{ isset($paket) ? 'untuk Paket: ' . $paket->judul : '' }}</h4>

    <div class="mb-3">
        <form action="" method="GET">
            <label for="paketFilter">Pilih Paket:</label>
            <select id="paketFilter" class="form-select" onchange="location = this.value;">
                <option value="#">-- Pilih Paket --</option>
                @foreach(\App\Models\Paket::all() as $p)
                    <option value="{{ route('rundown.paket', $p->id) }}" {{ isset($paket) && $paket->id == $p->id ? 'selected' : '' }}>
                        {{ $p->judul }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if(Auth::user()->level == 'admin')
    <a href="{{ route('rundown.create') }}" class="btn btn-success mb-3">+ Tambah Rundown</a>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Paket</th>
                <th>Hari</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Kegiatan</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rundowns as $item)
            <tr>
                <td>{{ $item->paket->judul }}</td>
                <td>{{ $item->hari }}</td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->jam }}</td>
                <td>{{ $item->kegiatan }}</td>
                <td>{{ $item->keterangan }}</td>
                <td>
                @if(Auth::user()->level == 'admin')     
                    <a href="{{ route('rundown.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('rundown.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Yakin ingin hapus?')" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data rundown.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
