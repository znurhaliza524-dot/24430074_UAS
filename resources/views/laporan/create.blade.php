@extends('layouts.app')

@section('title', 'Buat Laporan Permasalahan')
@section('header', 'Buat Laporan Bullying / Pelanggaran Baru')

@section('content')
<div class="card" style="max-width: 820px;">
    <h2 class="card-title">Formulir Pelaporan Permasalahan Siswa ({{ $semesterAktif?->label }})</h2>
    <form method="POST" action="{{ route('laporan.store') }}">
        @csrf
        <div class="grid grid-2">
            <div class="form-group">
                <label>Jenis Permasalahan</label>
                <select name="id_jenis_permasalahan" required>
                    @foreach($jenisList as $j)
                        <option value="{{ $j->id_jenis_permasalahan }}">[{{ $j->kode_masalah }}] {{ $j->nama_permasalahan }} ({{ $j->bidang_bk }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Kejadian</label>
                <input type="date" name="tanggal_kejadian" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Uraian Singkat Kejadian</label>
            <textarea name="uraian_kejadian" rows="2" required placeholder="Jelaskan inti permasalahan yang terjadi..."></textarea>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label>Kronologi Kejadian</label>
                <textarea name="kronologi" rows="3" placeholder="Urutan kejadian..."></textarea>
            </div>
            <div class="form-group">
                <label>Dampak yang Ditimbulkan</label>
                <textarea name="dampak" rows="3" placeholder="Dampak terhadap korban / kelas..."></textarea>
            </div>
        </div>

        <div style="margin-top: 10px; margin-bottom: 12px;">
            <label>Siswa yang Terlibat (Bisa lebih dari 1 siswa: Pelaku / Korban / Saksi)</label>
            <div id="siswa-rows">
                <div class="grid" style="grid-template-columns: 2fr 1fr auto; gap: 8px; margin-bottom: 8px;">
                    <select name="id_anggota_kelas[]" required>
                        @foreach($anggotaList as $ag)
                            <option value="{{ $ag->id_anggota_kelas }}">
                                {{ $ag->rombonganBelajar->kelas->nama_kelas }} — {{ $ag->siswa->user->name }} (NIS: {{ $ag->siswa->nis }})
                            </option>
                        @endforeach
                    </select>
                    <select name="peran_siswa[]" required>
                        <option value="pelaku">Pelaku</option>
                        <option value="korban">Korban</option>
                        <option value="saksi">Saksi</option>
                    </select>
                    <button type="button" class="btn btn-outline btn-sm" onclick="addSiswaRow()">+ Tambah</button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Laporan</button>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline">Batal</a>
    </form>
</div>

<script>
function addSiswaRow() {
    const container = document.getElementById('siswa-rows');
    const first = container.firstElementChild.cloneNode(true);
    const btn = first.querySelector('button');
    btn.textContent = 'Hapus';
    btn.onclick = function() { first.remove(); };
    container.appendChild(first);
}
</script>
@endsection
