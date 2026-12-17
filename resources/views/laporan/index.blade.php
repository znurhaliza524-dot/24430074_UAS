@extends('layouts.app')

@section('title', 'Daftar Laporan Permasalahan')
@section('header', 'Laporan Permasalahan Siswa')

@section('content')
<div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <form method="GET" style="display:flex; gap:10px; align-items:center;">
        <select name="status" onchange="this.form.submit()" style="width:auto;">
            <option value="">Semua Status</option>
            @foreach(['dilaporkan','dicatat_wali','konfirmasi_bk','diperiksa_bk','pembinaan','selesai'] as $st)
                <option value="{{ $st }}" @selected($statusFilter === $st)>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('laporan.create') }}" class="btn btn-primary">+ Buat Laporan Baru</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Jenis Masalah</th>
                    <th>Siswa Terlibat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $lap)
                    <tr>
                        <td><strong>{{ $lap->kode_laporan }}</strong></td>
                        <td>{{ $lap->tanggal_kejadian->format('d/m/Y') }}</td>
                        <td>{{ $lap->pelapor->name }}<br><small style="color:var(--muted);">{{ $lap->pelapor->role_label }}</small></td>
                        <td>
                            {{ $lap->jenisPermasalahan->nama_permasalahan }}
                            <div style="font-size:11px; color:var(--muted);">Bidang: {{ $lap->jenisPermasalahan->bidang_bk }}</div>
                        </td>
                        <td>
                            @foreach($lap->detailLaporanSiswas as $det)
                                <div style="margin-bottom:2px;">
                                    {{ $det->anggotaKelas->siswa->user->name }}
                                    ({{ $det->anggotaKelas->rombonganBelajar->kelas->nama_kelas }})
                                    <span class="badge {{ $det->peran_siswa === 'pelaku' ? 'badge-red' : ($det->peran_siswa === 'korban' ? 'badge-amber' : 'badge-gray') }}">{{ $det->peran_siswa }}</span>
                                    @if($det->is_kategori_berat)
                                        <span class="badge badge-red">Berat</span>
                                    @endif
                                </div>
                            @endforeach
                        </td>
                        <td><span class="badge badge-blue">{{ str_replace('_', ' ', $lap->status_penanganan) }}</span></td>
                        <td><a href="{{ route('laporan.show', $lap) }}" class="btn btn-outline btn-sm">Kelola / Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada data laporan permasalahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
