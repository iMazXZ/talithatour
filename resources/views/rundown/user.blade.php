@extends('halaman.layout')

@section('konten')
<div class="container">
    <h4 class="mb-4">Jadwal Perjalanan Umrah</h4>

    {{-- Dropdown Pilih Paket --}}
    <div class="mb-3">
        <form action="" method="GET">
            <label for="paketFilter" class="form-label">Pilih Paket:</label>
            <select id="paketFilter" class="form-select" onchange="location = this.value;">
                <option value="#">-- Pilih Paket --</option>
                @foreach(\App\Models\Paket::all() as $p)
                    <option value="{{ route('rundown.userpaket', $p->id) }}" 
                        {{ isset($paket) && $paket->id == $p->id ? 'selected' : '' }}>
                        {{ $p->judul }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Tampilkan Rundown Jika Paket Terpilih --}}
    @if(isset($paket))
        <div class="mb-3">
            <h5 class="mb-2">Rundown untuk Paket: <strong>{{ $paket->judul }}</strong></h5>
            <a href="{{ route('rundown.download', $paket->id) }}" class="btn btn-sm btn-success">
                <i class="bi bi-download"></i> Unduh PDF
            </a>
        </div>

        @if($rundowns->isEmpty())
            <p class="text-muted">Belum ada rundown tersedia untuk paket ini.</p>
        @else
            <table class="table table-striped table-bordered mt-3">
                <thead class="table-light">
                    <tr>
                        <th>Hari</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Kegiatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rundowns as $r)
                        <tr>
                            <td>{{ $r->hari }}</td>
                            <td>{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('l, d M Y') }}</td>
                            <td>{{ $r->jam }}</td>
                            <td>{{ $r->kegiatan }}</td>
                            <td>{{ $r->keterangan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif
</div>
@endsection
