@extends('layouts.app')

@section('title', 'Pantauan Anak & Surat — Wali Siswa')
@section('header', 'Portal Wali Siswa — Pantauan Pembinaan & Surat Resmi')

@section('content')
<div class="card">
    <h2 class="card-title">Status Klasifikasi Permasalahan Anak</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Semester</th>
                    <th>Kategori</th>
                    <th>Catatan Guru BK</th>
                </tr>
            </thead>
            <tbody>
                @forelse($klasifikasiAnak as $kl)
                    @php
                        $kat = $kl->kategoriMasalah->nama_kategori;
                        $badge = $kat === 'Tinggi' ? 'badge-red' : ($kat === 'Sedang' ? 'badge-amber' : 'badge-green');
                    @endphp
                    <tr>
                        <td><strong>{{ $kl->anggotaKelas->siswa->user->name }}</strong></td>
                        <td>{{ $kl->anggotaKelas->rombonganBelajar->kelas->nama_kelas }}</td>
                        <td>{{ $kl->anggotaKelas->rombonganBelajar->semester->label }}</td>
                        <td><span class="badge {{ $badge }}">{{ $kat }}</span></td>
                        <td>{{ $kl->catatan_bk ?? $kl->kategoriMasalah->keterangan_tindak_lanjut }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada penetapan klasifikasi permasalahan untuk putra/putri Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@forelse($detailKasus as $det)
    <div class="card">
        <div style="border-bottom:1px solid var(--border); padding-bottom:8px; margin-bottom:12px;">
            <strong style="color:var(--navy); font-size:15px;">
                {{ $det->anggotaKelas->siswa->user->name }} ({{ $det->anggotaKelas->rombonganBelajar->kelas->nama_kelas }})
            </strong>
            — Kode Kasus: <strong>{{ $det->laporan->kode_laporan }}</strong>
            <span class="badge badge-blue">{{ str_replace('_', ' ', $det->laporan->status_penanganan) }}</span>
            <div style="font-size:12px; color:var(--muted); margin-top:4px;">
                {{ $det->laporan->jenisPermasalahan->nama_permasalahan }} ({{ $det->laporan->tanggal_kejadian->format('d/m/Y') }}) — {{ $det->laporan->uraian_kejadian }}
            </div>
        </div>

        <div class="grid grid-2">
            <div>
                <h4 style="margin:0 0 8px; color:var(--navy);">Catatan Pembinaan dari Guru BK</h4>
                @forelse($det->pembinaans as $p)
                    <div style="border:1px solid var(--border); padding:9px; border-radius:6px; margin-bottom:8px;">
                        <div><strong>{{ $p->jenis_layanan }}</strong> ({{ $p->tanggal_pembinaan->format('d/m/Y') }})</div>
                        <div style="font-size:12px;">{{ $p->uraian_penyelesaian }}</div>
                        @if($p->perkembangan)
                            <div style="font-size:12px; color:var(--green);">Perkembangan: {{ $p->perkembangan }}</div>
                        @endif
                    </div>
                @empty
                    <div style="font-size:12px; color:var(--muted);">Belum ada catatan pembinaan yang dibagikan.</div>
                @endforelse
            </div>

            <div>
                <h4 style="margin:0 0 8px; color:var(--navy);">Surat Panggilan &amp; Surat Peringatan</h4>
                @foreach($det->suratPanggilans as $spg)
                    <div style="border:1px solid #BFDBFE; background:#EFF6FF; padding:10px; border-radius:6px; margin-bottom:8px;">
                        <div><strong>Surat Panggilan ({{ $spg->nomor_surat }})</strong></div>
                        <div style="font-size:12px;">Jadwal: {{ $spg->jadwal_pertemuan->format('d/m/Y H:i') }} • Tempat: {{ $spg->tempat_pertemuan }}</div>
                        <div style="font-size:12px; margin-bottom:6px;">Tujuan: {{ $spg->tujuan_pemanggilan }}</div>
                        <div style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                            <a href="{{ route('surat-panggilan.cetak', $spg) }}" target="_blank" class="btn btn-outline btn-sm">Lihat / Cetak Surat</a>
                            @if(!$spg->tanggal_diterima_wali)
                                <form method="POST" action="{{ route('wali.panggilan.terima', $spg) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Terima Surat</button>
                                </form>
                            @else
                                <span class="badge badge-green">Diterima: {{ $spg->tanggal_diterima_wali->format('d/m/Y H:i') }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach

                @foreach($det->suratPeringatans as $spr)
                    <div style="border:1px solid #FECACA; background:#FEF2F2; padding:10px; border-radius:6px; margin-bottom:8px;">
                        <div><strong>{{ $spr->jenis_surat }} ({{ $spr->nomor_surat }})</strong></div>
                        <div style="font-size:12px; margin-bottom:6px;">Arahan: {{ $spr->arahan_pembinaan }}</div>
                        <div style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                            <a href="{{ route('surat-peringatan.cetak', $spr) }}" target="_blank" class="btn btn-outline btn-sm">Lihat / Cetak {{ $spr->jenis_surat }}</a>
                            @if($spr->status_penyampaian !== 'diterima_wali')
                                <form method="POST" action="{{ route('wali.peringatan.terima', $spr) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Konfirmasi Terima {{ $spr->jenis_surat }}</button>
                                </form>
                            @else
                                <span class="badge badge-green">Diterima: {{ $spr->tanggal_diterima_wali?->format('d/m/Y H:i') }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if($det->suratPanggilans->isEmpty() && $det->suratPeringatans->isEmpty())
                    <div style="font-size:12px; color:var(--muted);">Tidak ada surat panggilan atau surat peringatan.</div>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="card">Tidak ada catatan permasalahan untuk putra/putri Anda.</div>
@endforelse
@endsection
