@extends('layouts.app')

@section('title', 'Jenis Permasalahan')
@section('header', 'Master Jenis Permasalahan Siswa')

@section('content')
<div class="grid grid-2">
    <div class="card">
        <h2 class="card-title">Daftar Jenis Permasalahan</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Permasalahan</th>
                        <th>Bidang BK</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jenisList as $j)
                        <tr>
                            <td><strong>{{ $j->kode_masalah }}</strong></td>
                            <td>
                                {{ $j->nama_permasalahan }}
                                <div style="font-size:11px; color:var(--muted);">{{ $j->deskripsi }}</div>
                            </td>
                            <td><span class="badge badge-blue">{{ $j->bidang_bk }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Tambah Jenis Permasalahan</h2>
        <form method="POST" action="{{ route('master.jenis.store') }}">
            @csrf
            <div class="form-group">
                <label>Kode Masalah</label>
                <input type="text" name="kode_masalah" placeholder="Contoh: M06" required>
            </div>
            <div class="form-group">
                <label>Nama Permasalahan</label>
                <input type="text" name="nama_permasalahan" required>
            </div>
            <div class="form-group">
                <label>Bidang BK</label>
                <select name="bidang_bk">
                    <option value="Pribadi">Pribadi</option>
                    <option value="Sosial">Sosial</option>
                    <option value="Belajar">Belajar</option>
                    <option value="Karier">Karier</option>
                </select>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Jenis Permasalahan</button>
        </form>
    </div>
</div>
@endsection
