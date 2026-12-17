@extends('layouts.app')

@section('title', 'Perhitungan & Hasil Klasifikasi SAW')
@section('header', 'Perhitungan Metode SAW & Klasifikasi Tingkat Permasalahan')

@section('content')
<div class="card" style="display:flex; justify-content:space-between; align-items:end; flex-wrap:wrap; gap:12px;">
    <form method="GET" style="min-width:260px;">
        <label>Pilih Semester</label>
        <select name="id_semester" onchange="this.form.submit()">
            @foreach($semesters as $sem)
                <option value="{{ $sem->id_semester }}" @selected($sem->id_semester === $idSemester)>{{ $sem->label }}</option>
            @endforeach
        </select>
    </form>
    <div style="font-size:12px; color:var(--muted);">
        Total Bobot Kriteria Semester: <strong>{{ number_format($sawResult['total_bobot'], 4) }}</strong>
        • Dihitung dari tabel <code>penilaian_saws</code> &amp; View <code>v_perhitungan_saw</code>
    </div>
</div>

{{-- 1. Matriks Keputusan X --}}
<div class="card">
    <h2 class="card-title">Tahap 1 — Matriks Keputusan (X<sub>ij</sub>)</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Alternatif (Siswa)</th>
                    <th>Kelas</th>
                    @foreach($sawResult['kriterias'] as $bk)
                        <th>{{ $bk->kriteria->kode_kriteria }}<br><small>w={{ number_format($bk->bobot, 2) }}</small></th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse(collect($sawResult['rows'])->where('has_score', true) as $row)
                    <tr>
                        <td><strong>{{ $row['anggota']->siswa->user->name }}</strong></td>
                        <td>{{ $row['anggota']->rombonganBelajar->kelas->nama_kelas }}</td>
                        @foreach($sawResult['kriterias'] as $bk)
                            <td>{{ $row['nilai_input'][$bk->id_kriteria] ?? 0 }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="10">Belum ada penilaian siswa pada semester ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 2. Matriks Normalisasi R --}}
<div class="card">
    <h2 class="card-title">Tahap 2 — Matriks Normalisasi (R<sub>ij</sub>)</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Alternatif (Siswa)</th>
                    @foreach($sawResult['kriterias'] as $bk)
                        <th>{{ $bk->kriteria->kode_kriteria }} ({{ $bk->kriteria->atribut }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse(collect($sawResult['rows'])->where('has_score', true) as $row)
                    <tr>
                        <td><strong>{{ $row['anggota']->siswa->user->name }}</strong></td>
                        @foreach($sawResult['kriterias'] as $bk)
                            <td>{{ number_format($row['nilai_normal'][$bk->id_kriteria] ?? 0, 4) }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="10">Belum ada data normalisasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 3. Nilai Preferensi Vi, Ranking & Penetapan Klasifikasi --}}
<div class="card">
    <h2 class="card-title">Tahap 3 — Nilai Preferensi (V<sub>i</sub>), Peringkat &amp; Penetapan Klasifikasi Resmi</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Total V<sub>i</sub></th>
                    <th>Rekomendasi Sistem</th>
                    <th>Klasifikasi Resmi BK</th>
                    <th>Tetapkan / Simpan Keputusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse(collect($sawResult['rows'])->where('has_score', true) as $row)
                    @php
                        $rek = $row['rekomendasi_kategori'];
                        $rekNama = $rek?->nama_kategori ?? '-';
                        $rekBadge = $rekNama === 'Tinggi' ? 'badge-red' : ($rekNama === 'Sedang' ? 'badge-amber' : 'badge-green');

                        $resmi = $row['klasifikasi_resmi'];
                        $resmiNama = $resmi?->kategoriMasalah->nama_kategori;
                        $resmiBadge = $resmiNama === 'Tinggi' ? 'badge-red' : ($resmiNama === 'Sedang' ? 'badge-amber' : 'badge-green');
                    @endphp
                    <tr>
                        <td><strong>#{{ $row['peringkat'] }}</strong></td>
                        <td><strong>{{ $row['anggota']->siswa->user->name }}</strong><br><small style="color:var(--muted);">NIS: {{ $row['anggota']->siswa->nis }}</small></td>
                        <td>{{ $row['anggota']->rombonganBelajar->kelas->nama_kelas }}</td>
                        <td><strong>{{ number_format($row['total_preferensi'], 4) }}</strong></td>
                        <td><span class="badge {{ $rekBadge }}">{{ $rekNama }}</span></td>
                        <td>
                            @if($resmi)
                                <span class="badge {{ $resmiBadge }}">{{ $resmiNama }}</span>
                                <div style="font-size:11px; color:var(--muted);">{{ $resmi->tanggal_penetapan->format('d/m/Y') }}</div>
                            @else
                                <span class="badge badge-gray">Belum Ditetapkan</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('saw.klasifikasi.store') }}" style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                                @csrf
                                <input type="hidden" name="id_semester" value="{{ $idSemester }}">
                                <input type="hidden" name="id_anggota_kelas" value="{{ $row['anggota']->id_anggota_kelas }}">
                                <select name="id_kategori_masalah" style="width:auto; padding:5px;">
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->id_kategori_masalah }}"
                                            @selected(($resmi?->id_kategori_masalah ?? $rek?->id_kategori_masalah) === $kat->id_kategori_masalah)>
                                            {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="text" name="catatan_bk" value="{{ $resmi?->catatan_bk }}" placeholder="Catatan BK..." style="width:150px; padding:5px;">
                                <button type="submit" class="btn btn-primary btn-sm">Tetapkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada hasil perhitungan SAW.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 4. Output SQL View v_perhitungan_saw --}}
<div class="card">
    <details>
        <summary style="cursor:pointer; font-weight:700; color:var(--navy);">Lihat Rincian Langsung dari MySQL View: <code>v_perhitungan_saw</code> ({{ $viewRows->count() }} baris)</summary>
        <div class="table-wrap" style="margin-top:12px;">
            <table>
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kriteria</th>
                        <th>Sub-Kriteria</th>
                        <th>Input (x<sub>ij</sub>)</th>
                        <th>Normalisasi (r<sub>ij</sub>)</th>
                        <th>Bobot (w<sub>j</sub>)</th>
                        <th>Terbobot (w<sub>j</sub> &times; r<sub>ij</sub>)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($viewRows as $vr)
                        <tr>
                            <td>{{ $vr->nama_siswa }}</td>
                            <td><strong>{{ $vr->kode_kriteria }}</strong></td>
                            <td>{{ $vr->nama_sub_kriteria }}</td>
                            <td>{{ $vr->nilai_input }}</td>
                            <td>{{ $vr->nilai_normalisasi }}</td>
                            <td>{{ $vr->bobot }}</td>
                            <td><strong>{{ $vr->nilai_terbobot }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>
</div>
@endsection
