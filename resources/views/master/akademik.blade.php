@extends('layouts.app')

@section('title', 'Semester & Wali Kelas')
@section('header', 'Master Data Semester, Kelas & Rombongan Belajar')

@section('content')
<div class="grid grid-2">
    <div class="card">
        <h2 class="card-title">Daftar Semester</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($semesters as $sem)
                        <tr>
                            <td><strong>{{ $sem->label }}</strong></td>
                            <td>
                                @if($sem->is_active)
                                    <span class="badge badge-green">Aktif</span>
                                @else
                                    <span class="badge badge-gray">Arsip</span>
                                @endif
                            </td>
                            <td>
                                @if(!$sem->is_active)
                                    <form method="POST" action="{{ route('master.semester.activate', $sem) }}">
                                        @csrf
                                        <button class="btn btn-outline btn-sm" type="submit">Aktifkan</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h3 style="font-size: 14px; margin: 18px 0 8px;">Tambah Semester Baru</h3>
        <form method="POST" action="{{ route('master.semester.store') }}">
            @csrf
            <div class="grid" style="grid-template-columns: 1fr 1fr 1fr;">
                <div class="form-group">
                    <label>Tahun Mulai</label>
                    <input type="number" name="tahun_mulai" value="2026" required>
                </div>
                <div class="form-group">
                    <label>Tahun Selesai</label>
                    <input type="number" name="tahun_selesai" value="2027" required>
                </div>
                <div class="form-group">
                    <label>Semester</label>
                    <select name="semester">
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>
            </div>
            <label style="display:flex; align-items:center; gap:6px; margin-bottom:10px;">
                <input type="checkbox" name="is_active" value="1" style="width:auto;"> Jadikan semester aktif
            </label>
            <button type="submit" class="btn btn-primary btn-sm">Simpan Semester</button>
        </form>
    </div>

    <div class="card">
        <h2 class="card-title">Rombongan Belajar &amp; Wali Kelas</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Semester</th>
                        <th>Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rombels as $rb)
                        <tr>
                            <td>{{ $rb->semester->label }}</td>
                            <td><strong>{{ $rb->kelas->nama_kelas }}</strong></td>
                            <td>{{ $rb->waliKelas->name }}</td>
                            <td>{{ $rb->anggota_kelas_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h3 style="font-size: 14px; margin: 18px 0 8px;">Atur Wali Kelas per Semester</h3>
        <form method="POST" action="{{ route('master.rombel.store') }}">
            @csrf
            <div class="form-group">
                <label>Semester</label>
                <select name="id_semester" required>
                    @foreach($semesters as $sem)
                        <option value="{{ $sem->id_semester }}" @selected($sem->is_active)>{{ $sem->label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <select name="id_kelas" required>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Wali Kelas</label>
                <select name="id_wali_kelas" required>
                    @foreach($waliKelasUsers as $wk)
                        <option value="{{ $wk->id_user }}">{{ $wk->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Simpan Rombel</button>
        </form>
    </div>
</div>
@endsection
