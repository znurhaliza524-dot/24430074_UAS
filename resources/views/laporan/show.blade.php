@extends('layouts.app')

@section('title', 'Detail Laporan ' . $laporan->kode_laporan)
@section('header', 'Detail Laporan: ' . $laporan->kode_laporan)

@section('content')
<div class="grid grid-2">
    <div class="card">
        <h2 class="card-title">Informasi Kejadian</h2>
        <table>
            <tr><th style="width:35%;">Kode Laporan</th><td><strong>{{ $laporan->kode_laporan }}</strong></td></tr>
            <tr><th>Tanggal Kejadian</th><td>{{ $laporan->tanggal_kejadian->format('d F Y') }}</td></tr>
            <tr><th>Pelapor</th><td>{{ $laporan->pelapor->name }} ({{ $laporan->pelapor->role_label }})</td></tr>
            <tr><th>Jenis &amp; Bidang</th><td>{{ $laporan->jenisPermasalahan->nama_permasalahan }} <span class="badge badge-blue">{{ $laporan->jenisPermasalahan->bidang_bk }}</span></td></tr>
            <tr><th>Status Penanganan</th><td><span class="badge badge-amber">{{ str_replace('_', ' ', $laporan->status_penanganan) }}</span></td></tr>
            <tr><th>Uraian</th><td>{{ $laporan->uraian_kejadian }}</td></tr>
            <tr><th>Kronologi</th><td>{{ $laporan->kronologi ?? '-' }}</td></tr>
            <tr><th>Dampak</th><td>{{ $laporan->dampak ?? '-' }}</td></tr>
        </table>
    </div>

    <div class="card">
        <h2 class="card-title">Riwayat Penanganan &amp; Konfirmasi (Wali Kelas ↔ Guru BK)</h2>
        <div class="table-wrap" style="max-height: 230px; overflow-y:auto;">
            <table>
                <thead>
                    <tr><th>Waktu</th><th>Aktor</th><th>Status</th><th>Catatan</th></tr>
                </thead>
                <tbody>
                    @foreach($laporan->riwayatPenanganans as $r)
                        <tr>
                            <td>{{ $r->waktu_aksi->format('d/m/Y H:i') }}</td>
                            <td>{{ $r->user->name }}<br><small style="color:var(--muted);">{{ $r->user->role_label }}</small></td>
                            <td><span class="badge badge-blue">{{ str_replace('_', ' ', $r->status_penanganan) }}</span></td>
                            <td>{{ $r->catatan_konfirmasi }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(auth()->user()->hasRole(['guru_bk', 'wali_kelas']))
            <form method="POST" action="{{ route('laporan.status.update', $laporan) }}" style="margin-top: 12px; border-top:1px solid var(--border); padding-top:12px;">
                @csrf
                <div class="grid" style="grid-template-columns: 1fr 2fr;">
                    <div class="form-group">
                        <label>Ubah Status Penanganan</label>
                        <select name="status_penanganan">
                            @foreach(['dilaporkan','dicatat_wali','konfirmasi_bk','diperiksa_bk','pembinaan','selesai'] as $st)
                                <option value="{{ $st }}" @selected($laporan->status_penanganan === $st)>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Catatan Konfirmasi / Tindak Lanjut</label>
                        <input type="text" name="catatan_konfirmasi" required placeholder="Misal: Konfirmasi jumlah kejadian dengan Wali Kelas...">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Status &amp; Catat Riwayat</button>
            </form>
        @endif
    </div>
</div>

@if(auth()->user()->hasRole(['guru_bk', 'wali_kelas']))
    <div class="card">
        <h2 class="card-title">Tambahkan Siswa Terlibat pada Kasus Ini</h2>
        <form method="POST" action="{{ route('laporan.detail.store', $laporan) }}" class="grid" style="grid-template-columns: 2fr 1fr 2fr auto; align-items:end;">
            @csrf
            <div class="form-group" style="margin:0;">
                <label>Siswa Kelas VIII</label>
                <select name="id_anggota_kelas" required>
                    @foreach($anggotaList as $ag)
                        <option value="{{ $ag->id_anggota_kelas }}">{{ $ag->rombonganBelajar->kelas->nama_kelas }} — {{ $ag->siswa->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;">
                <label>Peran</label>
                <select name="peran_siswa">
                    <option value="pelaku">Pelaku</option>
                    <option value="korban">Korban</option>
                    <option value="saksi">Saksi</option>
                </select>
            </div>
            <div class="form-group" style="margin:0;">
                <label>Catatan Awal</label>
                <input type="text" name="catatan_klarifikasi" placeholder="Opsional">
            </div>
            <button type="submit" class="btn btn-navy btn-sm">+ Tambah Siswa</button>
        </form>
    </div>
@endif

@foreach($laporan->detailLaporanSiswas as $det)
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-bottom:12px;">
            <div>
                <strong style="font-size:15px; color:var(--navy);">
                    {{ $det->anggotaKelas->siswa->user->name }}
                    ({{ $det->anggotaKelas->rombonganBelajar->kelas->nama_kelas }})
                </strong>
                <span class="badge {{ $det->peran_siswa === 'pelaku' ? 'badge-red' : ($det->peran_siswa === 'korban' ? 'badge-amber' : 'badge-gray') }}">{{ $det->peran_siswa }}</span>
                @if($det->is_kategori_berat)
                    <span class="badge badge-red">Kategori Berat</span>
                @endif
                <div style="font-size:12px; color:var(--muted);">
                    NIS: {{ $det->anggotaKelas->siswa->nis }} • Wali Siswa: {{ $det->anggotaKelas->siswa->waliSiswa->user->name }} ({{ $det->anggotaKelas->siswa->waliSiswa->user->no_hp }})
                </div>
            </div>
        </div>

        @if(auth()->user()->role === 'guru_bk')
            <form method="POST" action="{{ route('detail.update', $det) }}" style="margin-bottom:14px; background:#F8FAFC; padding:10px; border-radius:8px;">
                @csrf @method('PUT')
                <div class="grid" style="grid-template-columns: 1fr 2fr auto auto; align-items:end; gap:10px;">
                    <div>
                        <label>Peran Siswa</label>
                        <select name="peran_siswa">
                            @foreach(['pelaku','korban','saksi'] as $p)
                                <option value="{{ $p }}" @selected($det->peran_siswa === $p)>{{ ucfirst($p) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Catatan Klarifikasi BK</label>
                        <input type="text" name="catatan_klarifikasi" value="{{ $det->catatan_klarifikasi }}">
                    </div>
                    <label style="display:flex; align-items:center; gap:6px; margin-bottom:8px;">
                        <input type="checkbox" name="is_kategori_berat" value="1" @checked($det->is_kategori_berat) style="width:auto;"> Kategori Berat
                    </label>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Klarifikasi</button>
                </div>
            </form>
        @else
            <p style="margin-top:0;"><strong>Catatan Klarifikasi BK:</strong> {{ $det->catatan_klarifikasi ?? 'Belum ada catatan klarifikasi.' }}</p>
        @endif

        <div class="grid grid-2">
            <div>
                <h4 style="margin:0 0 8px; color:var(--navy);">Riwayat Pembinaan &amp; Layanan BK</h4>
                @forelse($det->pembinaans as $p)
                    <div style="border:1px solid var(--border); padding:9px; border-radius:6px; margin-bottom:8px;">
                        <div><strong>{{ $p->jenis_layanan }}</strong> ({{ $p->tanggal_pembinaan->format('d/m/Y') }})</div>
                        <div style="font-size:12px;">{{ $p->uraian_penyelesaian }}</div>
                        @if($p->perkembangan)
                            <div style="font-size:12px; color:var(--green);">Perkembangan: {{ $p->perkembangan }}</div>
                        @endif
                    </div>
                @empty
                    <div style="font-size:12px; color:var(--muted);">Belum ada catatan pembinaan.</div>
                @endforelse

                @if(auth()->user()->role === 'guru_bk')
                    <form method="POST" action="{{ route('pembinaan.store', $det) }}" style="margin-top:10px;">
                        @csrf
                        <div class="grid" style="grid-template-columns: 1fr 1fr;">
                            <div class="form-group">
                                <label>Tanggal Pembinaan</label>
                                <input type="date" name="tanggal_pembinaan" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="form-group">
                                <label>Jenis Layanan</label>
                                <input type="text" name="jenis_layanan" value="Konseling Pribadi" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Uraian Penyelesaian</label>
                            <textarea name="uraian_penyelesaian" rows="2" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Perkembangan Siswa</label>
                            <input type="text" name="perkembangan">
                        </div>
                        <label style="display:flex; align-items:center; gap:6px; margin-bottom:8px;">
                            <input type="checkbox" name="tampilkan_ke_wali" value="1" checked style="width:auto;"> Tampilkan ke Wali Siswa
                        </label>
                        <button type="submit" class="btn btn-success btn-sm">+ Simpan Pembinaan</button>
                    </form>
                @endif
            </div>

            <div>
                <h4 style="margin:0 0 8px; color:var(--navy);">Surat Panggilan &amp; Surat Peringatan (SP1–SP3)</h4>
                @foreach($det->suratPanggilans as $spg)
                    <div style="border:1px solid #BFDBFE; background:#EFF6FF; padding:9px; border-radius:6px; margin-bottom:8px;">
                        <div><strong>Surat Panggilan: {{ $spg->nomor_surat }}</strong></div>
                        <div style="font-size:12px;">Jadwal: {{ $spg->jadwal_pertemuan->format('d/m/Y H:i') }} di {{ $spg->tempat_pertemuan }}</div>
                        <div style="font-size:12px;">
                            Kehadiran: <span class="badge badge-blue">{{ $spg->status_kehadiran }}</span>
                            • Diterima Wali: {{ $spg->tanggal_diterima_wali ? $spg->tanggal_diterima_wali->format('d/m/Y H:i') : 'Belum dikonfirmasi' }}
                        </div>
                        @if(auth()->user()->role === 'guru_bk')
                            <div style="margin-top:6px; display:flex; gap:6px; align-items:center;">
                                <a href="{{ route('surat-panggilan.cetak', $spg) }}" target="_blank" class="btn btn-outline btn-sm">Cetak Surat</a>
                                <form method="POST" action="{{ route('surat-panggilan.kehadiran', $spg) }}" style="display:flex; gap:4px;">
                                    @csrf
                                    <select name="status_kehadiran" style="width:auto; padding:4px;">
                                        @foreach(['dijadwalkan','hadir','tidak_hadir'] as $kh)
                                            <option value="{{ $kh }}" @selected($spg->status_kehadiran === $kh)>{{ ucfirst(str_replace('_',' ',$kh)) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary btn-sm" type="submit">Update</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach

                @foreach($det->suratPeringatans as $spr)
                    <div style="border:1px solid #FECACA; background:#FEF2F2; padding:9px; border-radius:6px; margin-bottom:8px;">
                        <div><strong>{{ $spr->jenis_surat }}: {{ $spr->nomor_surat }}</strong> ({{ $spr->tanggal_surat->format('d/m/Y') }})</div>
                        <div style="font-size:12px;">Arahan: {{ $spr->arahan_pembinaan }}</div>
                        <div style="font-size:12px;">
                            Status: <span class="badge badge-red">{{ str_replace('_', ' ', $spr->status_penyampaian) }}</span>
                            • Diterima Wali: {{ $spr->tanggal_diterima_wali ? $spr->tanggal_diterima_wali->format('d/m/Y H:i') : 'Belum dikonfirmasi' }}
                        </div>
                        @if(auth()->user()->role === 'guru_bk')
                            <div style="margin-top:6px;">
                                <a href="{{ route('surat-peringatan.cetak', $spr) }}" target="_blank" class="btn btn-outline btn-sm">Cetak {{ $spr->jenis_surat }}</a>
                            </div>
                        @endif
                    </div>
                @endforeach

                @if(auth()->user()->role === 'guru_bk')
                    <details style="margin-top:8px;">
                        <summary style="cursor:pointer; font-weight:600; color:var(--blue);">+ Terbitkan Surat Panggilan Wali Siswa</summary>
                        <form method="POST" action="{{ route('surat-panggilan.store', $det) }}" style="margin-top:8px;">
                            @csrf
                            <div class="grid" style="grid-template-columns: 1fr 1fr;">
                                <div class="form-group"><label>Nomor Surat</label><input type="text" name="nomor_surat" placeholder="015/SU/SMP.XM/XI-2026" required></div>
                                <div class="form-group"><label>Tanggal Surat</label><input type="date" name="tanggal_surat" value="{{ date('Y-m-d') }}" required></div>
                                <div class="form-group"><label>Jadwal Pertemuan</label><input type="datetime-local" name="jadwal_pertemuan" required></div>
                                <div class="form-group"><label>Tempat</label><input type="text" name="tempat_pertemuan" value="Ruang BK SMP Xaverius Metro" required></div>
                            </div>
                            <div class="form-group"><label>Tujuan Pemanggilan</label><input type="text" name="tujuan_pemanggilan" required></div>
                            <button type="submit" class="btn btn-primary btn-sm">Terbitkan Surat Panggilan</button>
                        </form>
                    </details>

                    <details style="margin-top:8px;">
                        <summary style="cursor:pointer; font-weight:600; color:var(--red);">+ Terbitkan Teguran / SP1 / SP2 / SP3</summary>
                        <form method="POST" action="{{ route('surat-peringatan.store', $det) }}" style="margin-top:8px;">
                            @csrf
                            <div class="grid" style="grid-template-columns: 1fr 1fr 1fr;">
                                <div class="form-group"><label>Nomor Surat</label><input type="text" name="nomor_surat" placeholder="421/125/SP/SMP.XM/XI-2026" required></div>
                                <div class="form-group"><label>Tanggal Surat</label><input type="date" name="tanggal_surat" value="{{ date('Y-m-d') }}" required></div>
                                <div class="form-group">
                                    <label>Jenis Surat</label>
                                    <select name="jenis_surat">
                                        <option value="Teguran">Teguran</option>
                                        <option value="SP1">SP1</option>
                                        <option value="SP2">SP2</option>
                                        <option value="SP3">SP3</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group"><label>Arahan Pembinaan</label><textarea name="arahan_pembinaan" rows="2" required></textarea></div>
                            <div class="form-group"><label>Pernyataan Siswa</label><input type="text" name="pernyataan_siswa" placeholder="Opsional"></div>
                            <button type="submit" class="btn btn-danger btn-sm">Terbitkan Surat Peringatan</button>
                        </form>
                    </details>
                @endif
            </div>
        </div>
    </div>
@endforeach
@endsection
