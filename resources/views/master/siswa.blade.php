@extends('layouts.app')

@section('title', 'Data Siswa & Wali Siswa')
@section('header', 'Data Siswa Kelas VIII & Wali Siswa')

@section('content')
<div class="card">
    <form method="GET" style="display:flex; gap:10px; align-items:end; flex-wrap:wrap;">
        <div style="min-width: 260px;">
            <label>Filter Semester</label>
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
        <h2 class="card-title">Daftar Siswa Kelas VIII ({{ $anggotaList->count() }})</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIS / NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Wali Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggotaList as $ag)
                        <tr>
                            <td>{{ $ag->siswa->nis }}<br><small style="color:var(--muted);">{{ $ag->siswa->nisn }}</small></td>
                            <td>
                                <strong>{{ $ag->siswa->user->name }}</strong>
                                <div style="font-size:11px; color:var(--muted);">{{ $ag->siswa->user->email }} ({{ $ag->siswa->jenis_kelamin }})</div>
                            </td>
                            <td><span class="badge badge-blue">{{ $ag->rombonganBelajar->kelas->nama_kelas }}</span></td>
                            <td>
                                {{ $ag->siswa->waliSiswa->user->name }}
                                <div style="font-size:11px; color:var(--muted);">{{ $ag->siswa->waliSiswa->hubungan }} • {{ $ag->siswa->waliSiswa->user->no_hp }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada siswa pada semester ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Tambah Siswa &amp; Akun Wali Siswa Baru</h2>
        <form method="POST" action="{{ route('master.siswa.store') }}">
            @csrf
            <div class="grid" style="grid-template-columns: 1fr 1fr;">
                <div class="form-group">
                    <label>Nama Lengkap Siswa</label>
                    <input type="text" name="nama_siswa" required>
                </div>
                <div class="form-group">
                    <label>Email Login Siswa</label>
                    <input type="email" name="email_siswa" required>
                </div>
                <div class="form-group">
                    <label>NIS</label>
                    <input type="text" name="nis" required>
                </div>
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" name="nisn" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kelas (Rombel)</label>
                    <select name="id_rombongan_belajar" required>
                        @foreach($rombels as $rb)
                            <option value="{{ $rb->id_rombongan_belajar }}">{{ $rb->kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>No. HP Siswa</label>
                <input type="text" name="no_hp_siswa">
            </div>
            <hr style="border:none; border-top:1px solid var(--border); margin:12px 0;">
            <div class="grid" style="grid-template-columns: 1fr 1fr;">
                <div class="form-group">
                    <label>Nama Orang Tua / Wali Siswa</label>
                    <input type="text" name="nama_wali" required>
                </div>
                <div class="form-group">
                    <label>Email Login Wali Siswa</label>
                    <input type="email" name="email_wali" required>
                </div>
                <div class="form-group">
                    <label>No. HP Wali (Telepon / WA)</label>
                    <input type="text" name="no_hp_wali" required>
                </div>
                <div class="form-group">
                    <label>Hubungan</label>
                    <select name="hubungan">
                        <option value="Ayah">Ayah</option>
                        <option value="Ibu">Ibu</option>
                        <option value="Wali">Wali</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Siswa &amp; Wali</button>
        </form>
    </div>
</div>
@endsection
