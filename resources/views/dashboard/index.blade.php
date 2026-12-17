@extends('layouts.app')

@section('title', 'Dashboard — SPK BK SMP Xaverius Metro')
@section('header', 'Dashboard Sistem')

@section('content')
<div class="card" style="background: linear-gradient(90deg, #1B365D, #2B6CB0); color: #fff; border: none;">
    <div style="font-size: 16px; font-weight: 700;">Selamat datang, {{ $user->name }} ({{ $user->role_label }})</div>
    <div style="font-size: 13px; opacity: .9; margin-top: 4px;">
        Semester Aktif: <strong>{{ $semesterAktif?->label ?? 'Belum diatur' }}</strong> — SMP Xaverius Metro (Fokus Kelas VIII)
    </div>
</div>

@if($user->role === 'guru_bk')
    <div class="grid grid-4" style="margin-bottom: 18px;">
        <div class="stat-box">
            <div class="stat-label">Siswa Kelas VIII Terdaftar</div>
            <div class="stat-val">{{ $totalSiswa }}</div>
        </div>
        <div class="stat-box" style="border-left-color: #D97706;">
            <div class="stat-label">Laporan Aktif / Proses</div>
            <div class="stat-val">{{ $laporanAktif }} / {{ $totalLaporan }}</div>
        </div>
        <div class="stat-box" style="border-left-color: #B91C1C;">
            <div class="stat-label">Siswa Kategori Berat</div>
            <div class="stat-val">{{ $kasusBerat }}</div>
        </div>
        <div class="stat-box" style="border-left-color: #15803D;">
            <div class="stat-label">Sudah Ditetapkan Klasifikasi</div>
            <div class="stat-val">{{ $klasifikasiCounts->sum() }}</div>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <h2 class="card-title">Peringkat Teratas Perhitungan SAW (Semester Aktif)</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Nilai V<sub>i</sub></th>
                            <th>Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(collect($sawResult['rows'])->where('has_score', true)->take(6) as $row)
                            @php
                                $kat = $row['rekomendasi_kategori']?->nama_kategori ?? '-';
                                $badge = $kat === 'Tinggi' ? 'badge-red' : ($kat === 'Sedang' ? 'badge-amber' : 'badge-green');
                            @endphp
                            <tr>
                                <td><strong>#{{ $row['peringkat'] }}</strong></td>
                                <td>{{ $row['anggota']->siswa->user->name }}</td>
                                <td>{{ $row['anggota']->rombonganBelajar->kelas->nama_kelas }}</td>
                                <td><strong>{{ number_format($row['total_preferensi'], 4) }}</strong></td>
                                <td><span class="badge {{ $badge }}">{{ $kat }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Belum ada penilaian SAW pada semester ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 10px;">
                <a href="{{ route('saw.hasil') }}" class="btn btn-primary btn-sm">Lihat Matriks Lengkap &amp; Tetapkan Klasifikasi</a>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title">Laporan Permasalahan Terbaru</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLaporan as $lap)
                            <tr>
                                <td><strong>{{ $lap->kode_laporan }}</strong></td>
                                <td>{{ $lap->tanggal_kejadian->format('d/m/Y') }}</td>
                                <td>{{ $lap->jenisPermasalahan->nama_permasalahan }}</td>
                                <td><span class="badge badge-blue">{{ str_replace('_', ' ', $lap->status_penanganan) }}</span></td>
                                <td><a href="{{ route('laporan.show', $lap) }}" class="btn btn-outline btn-sm">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Belum ada laporan masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@elseif($user->role === 'wali_kelas')
    <div class="grid grid-2">
        <div class="card">
            <h2 class="card-title">Laporan Terkait Kelas Ampuan ({{ $totalSiswaKelas }} Siswa)</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLaporan as $lap)
                            <tr>
                                <td><strong>{{ $lap->kode_laporan }}</strong></td>
                                <td>{{ $lap->jenisPermasalahan->nama_permasalahan }}</td>
                                <td><span class="badge badge-blue">{{ str_replace('_', ' ', $lap->status_penanganan) }}</span></td>
                                <td><a href="{{ route('laporan.show', $lap) }}" class="btn btn-outline btn-sm">Kelola</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Tidak ada laporan di kelas Anda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 10px;">
                <a href="{{ route('laporan.create') }}" class="btn btn-primary btn-sm">+ Catat Laporan Baru</a>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title">Hasil Klasifikasi Siswa Kelas Anda</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Kategori</th>
                            <th>Catatan BK</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($klasifikasiKelas as $kl)
                            @php
                                $kat = $kl->kategoriMasalah->nama_kategori;
                                $badge = $kat === 'Tinggi' ? 'badge-red' : ($kat === 'Sedang' ? 'badge-amber' : 'badge-green');
                            @endphp
                            <tr>
                                <td>{{ $kl->anggotaKelas->siswa->user->name }}</td>
                                <td>{{ $kl->anggotaKelas->rombonganBelajar->kelas->nama_kelas }}</td>
                                <td><span class="badge {{ $badge }}">{{ $kat }}</span></td>
                                <td>{{ $kl->catatan_bk ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada penetapan klasifikasi BK di kelas Anda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@elseif($user->role === 'wali_siswa')
    <div class="card">
        <h2 class="card-title">Ringkasan Klasifikasi &amp; Layanan BK Putra/Putri Anda</h2>
        <p style="margin-top: 0;">Silakan buka menu <strong>Pantauan Anak &amp; Surat</strong> untuk melihat rincian pembinaan, jadwal surat panggilan, serta konfirmasi penerimaan surat resmi.</p>
        <a href="{{ route('wali.index') }}" class="btn btn-primary">Buka Pantauan Anak &amp; Surat</a>
    </div>
@else
    <div class="card">
        <h2 class="card-title">Laporan Permasalahan Saya</h2>
        <div style="margin-bottom: 12px;">
            <a href="{{ route('laporan.create') }}" class="btn btn-primary">+ Laporkan Kejadian Bullying / Pelanggaran</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Jenis Masalah</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanSaya as $lap)
                        <tr>
                            <td><strong>{{ $lap->kode_laporan }}</strong></td>
                            <td>{{ $lap->tanggal_kejadian->format('d/m/Y') }}</td>
                            <td>{{ $lap->jenisPermasalahan->nama_permasalahan }}</td>
                            <td><span class="badge badge-blue">{{ str_replace('_', ' ', $lap->status_penanganan) }}</span></td>
                            <td><a href="{{ route('laporan.show', $lap) }}" class="btn btn-outline btn-sm">Lihat</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada laporan yang dibuat atau melibatkan Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
