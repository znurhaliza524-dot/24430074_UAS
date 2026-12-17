@extends('layouts.app')

@section('title', 'Kriteria, Bobot & Kategori SAW')
@section('header', 'Pengaturan Kriteria, Bobot Semester & Kategori SAW')

@section('content')
<div class="card">
    <form method="GET" style="display:flex; gap:10px; align-items:end; flex-wrap:wrap;">
        <div style="min-width: 260px;">
            <label>Pilih Semester Pengaturan Bobot</label>
            <select name="id_semester" onchange="this.form.submit()">
                @foreach($semesters as $sem)
                    <option value="{{ $sem->id_semester }}" @selected($sem->id_semester === $idSemester)>{{ $sem->label }}</option>
                @endforeach
            </select>
        </div>
    </form>
</div>

<div class="grid grid-2">
    <div class="card">
        <h2 class="card-title">Kriteria &amp; Bobot Semester Terpilih</h2>
        <form method="POST" action="{{ route('saw.bobot.store') }}">
            @csrf
            <input type="hidden" name="id_semester" value="{{ $idSemester }}">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Atribut</th>
                            <th style="width:120px;">Bobot (w<sub>j</sub>)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriterias as $k)
                            <tr>
                                <td><strong>{{ $k->kode_kriteria }}</strong></td>
                                <td>{{ $k->nama_kriteria }}</td>
                                <td><span class="badge {{ $k->atribut === 'benefit' ? 'badge-blue' : 'badge-amber' }}">{{ $k->atribut }}</span></td>
                                <td>
                                    <input type="number" step="0.0001" min="0" max="1" name="bobot[{{ $k->id_kriteria }}]" value="{{ $bobotMap[$k->id_kriteria]->bobot ?? 0 }}" required>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:10px; display:flex; justify-content:space-between; align-items:center;">
                <small style="color:var(--muted);">Total bobot saat ini: <strong>{{ number_format($bobotMap->sum('bobot'), 4) }}</strong> (ideal = 1.0000)</small>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Bobot Semester</button>
            </div>
        </form>

        <h3 style="font-size: 14px; margin: 18px 0 8px;">Tambah Kriteria Baru</h3>
        <form method="POST" action="{{ route('saw.kriteria.store') }}" class="grid" style="grid-template-columns: 1fr 2fr 1fr auto; align-items:end;">
            @csrf
            <div class="form-group" style="margin:0;"><label>Kode</label><input type="text" name="kode_kriteria" placeholder="C5" required></div>
            <div class="form-group" style="margin:0;"><label>Nama Kriteria</label><input type="text" name="nama_kriteria" required></div>
            <div class="form-group" style="margin:0;">
                <label>Atribut</label>
                <select name="atribut"><option value="benefit">Benefit</option><option value="cost">Cost</option></select>
            </div>
            <button type="submit" class="btn btn-navy btn-sm">+ Kriteria</button>
        </form>
    </div>

    <div class="card">
        <h2 class="card-title">Ambang Batas Kategori Masalah (V<sub>i</sub>)</h2>
        @foreach($kategoris as $kat)
            <form method="POST" action="{{ route('saw.kategori.update', $kat) }}" style="border:1px solid var(--border); padding:10px; border-radius:8px; margin-bottom:10px;">
                @csrf @method('PUT')
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                    <strong>Kategori: {{ $kat->nama_kategori }}</strong>
                    <button type="submit" class="btn btn-outline btn-sm">Update</button>
                </div>
                <div class="grid" style="grid-template-columns: 1fr 1fr 2fr;">
                    <div><label>Min</label><input type="number" step="0.0001" name="nilai_min" value="{{ $kat->nilai_min }}" required></div>
                    <div><label>Max</label><input type="number" step="0.0001" name="nilai_max" value="{{ $kat->nilai_max }}" required></div>
                    <div><label>Rekomendasi Tindak Lanjut</label><input type="text" name="keterangan_tindak_lanjut" value="{{ $kat->keterangan_tindak_lanjut }}"></div>
                </div>
            </form>
        @endforeach
    </div>
</div>

<div class="card">
    <h2 class="card-title">Daftar Sub-Kriteria &amp; Skala Rating</h2>
    <div class="grid grid-2">
        <div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Kriteria</th><th>Sub-Kriteria</th><th>Keterangan</th><th>Rating</th></tr>
                    </thead>
                    <tbody>
                        @foreach($kriterias as $k)
                            @foreach($k->subKriterias as $sk)
                                <tr>
                                    <td><strong>{{ $k->kode_kriteria }}</strong></td>
                                    <td>{{ $sk->nama_sub_kriteria }}</td>
                                    <td>{{ $sk->range_keterangan ?? '-' }}</td>
                                    <td><strong>{{ $sk->nilai_rating }}</strong></td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div>
            <h3 style="font-size:14px; margin-top:0;">Tambah Sub-Kriteria</h3>
            <form method="POST" action="{{ route('saw.sub.store') }}">
                @csrf
                <div class="form-group">
                    <label>Kriteria Induk</label>
                    <select name="id_kriteria" required>
                        @foreach($kriterias as $k)
                            <option value="{{ $k->id_kriteria }}">{{ $k->kode_kriteria }} — {{ $k->nama_kriteria }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label>Nama Sub-Kriteria</label><input type="text" name="nama_sub_kriteria" required></div>
                <div class="grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="form-group"><label>Range / Keterangan</label><input type="text" name="range_keterangan" placeholder="Misal: >3x"></div>
                    <div class="form-group"><label>Nilai Rating</label><input type="number" step="0.01" min="0.01" name="nilai_rating" required></div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">+ Simpan Sub-Kriteria</button>
            </form>
        </div>
    </div>
</div>
@endsection
