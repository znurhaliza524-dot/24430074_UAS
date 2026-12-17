@extends('layouts.app')

@section('title', 'Input Penilaian SAW Siswa')
@section('header', 'Input Penilaian Kriteria SAW Siswa Kelas VIII')

@section('content')
<div class="card">
    <form method="GET" class="grid" style="grid-template-columns: 1fr 1.5fr auto; align-items:end;">
        <div class="form-group" style="margin:0;">
            <label>Semester</label>
            <select name="id_semester" onchange="this.form.submit()">
                @foreach($semesters as $sem)
                    <option value="{{ $sem->id_semester }}" @selected($sem->id_semester === $idSemester)>{{ $sem->label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin:0;">
            <label>Pilih Siswa (Alternatif)</label>
            <select name="id_anggota_kelas" onchange="this.form.submit()">
                @foreach($anggotaList as $ag)
                    <option value="{{ $ag->id_anggota_kelas }}" @selected($selectedAnggota?->id_anggota_kelas === $ag->id_anggota_kelas)>
                        {{ $ag->rombonganBelajar->kelas->nama_kelas }} — {{ $ag->siswa->user->name }} (NIS: {{ $ag->siswa->nis }})
                        {{ $ag->penilaianSaws->isNotEmpty() ? '✓ Sudah dinilai' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <a href="{{ route('saw.hasil', ['id_semester' => $idSemester]) }}" class="btn btn-navy btn-sm">Lihat Hasil Perhitungan SAW</a>
    </form>
</div>

@if($selectedAnggota)
    <div class="card" style="max-width: 820px;">
        <h2 class="card-title">
            Penilaian SAW: {{ $selectedAnggota->siswa->user->name }} ({{ $selectedAnggota->rombonganBelajar->kelas->nama_kelas }})
        </h2>
        <form method="POST" action="{{ route('saw.penilaian.store') }}">
            @csrf
            <input type="hidden" name="id_semester" value="{{ $idSemester }}">
            <input type="hidden" name="id_anggota_kelas" value="{{ $selectedAnggota->id_anggota_kelas }}">

            @foreach($kriterias as $k)
                <div class="form-group">
                    <label>{{ $k->kode_kriteria }} — {{ $k->nama_kriteria }} ({{ strtoupper($k->atribut) }})</label>
                    <select name="sub_kriteria[{{ $k->id_kriteria }}]" required>
                        <option value="">-- Pilih Rating Kecocokan --</option>
                        @foreach($k->subKriterias as $sk)
                            <option value="{{ $sk->id_sub_kriteria }}"
                                @selected(($existingScores[$k->id_kriteria]->id_sub_kriteria ?? null) === $sk->id_sub_kriteria)>
                                {{ $sk->nama_sub_kriteria }} ({{ $sk->range_keterangan ?? '-' }}) — Nilai: {{ $sk->nilai_rating }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary">Simpan Penilaian SAW</button>
        </form>
    </div>
@else
    <div class="card">Belum ada data siswa pada semester yang dipilih.</div>
@endif
@endsection
