<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $surat->jenis_surat }} — {{ $surat->nomor_surat }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 36px 48px; color: #000; font-size: 13pt; line-height: 1.5; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h2, .kop h3, .kop p { margin: 2px 0; }
        .no-print { margin-bottom: 16px; }
        @media print { .no-print { display: none; } body { margin: 20px; } }
        table.meta td { padding: 2px 6px; vertical-align: top; }
        .ttd { width: 100%; margin-top: 36px; text-align: center; }
    </style>
</head>
<body>
<div class="no-print">
    <button onclick="window.print()" style="padding:8px 14px; cursor:pointer;">Cetak {{ $surat->jenis_surat }}</button>
</div>

<div class="kop">
    <h3>YAYASAN XAVERIUS TANJUNGKARANG</h3>
    <h2>SEKOLAH MENENGAH PERTAMA XAVERIUS METRO</h2>
    <p style="font-size:10pt;">TERAKREDITASI : "PREDIKAT A"</p>
    <p style="font-size:10pt;">Jalan Krakatau 21 Yosorejo, Metro Timur, Kota Metro 34112 • Telp (0725) 42034</p>
</div>

<table class="meta" style="width:100%;">
    <tr>
        <td style="width:110px;">Nomor</td><td>: {{ $surat->nomor_surat }}</td>
        <td style="text-align:right;">Metro, {{ $surat->tanggal_surat->format('d F Y') }}</td>
    </tr>
    <tr><td>Lamp.</td><td>: -</td><td></td></tr>
    <tr><td>Hal</td><td>: <strong>Surat Peringatan ({{ $surat->jenis_surat }})</strong></td><td></td></tr>
</table>

<p>Memberikan <strong>{{ $surat->jenis_surat }}</strong> kepada:</p>

<table class="meta" style="margin-left: 30px;">
    <tr><td style="width:140px;">Nama</td><td>: {{ $surat->detailLaporan->anggotaKelas->siswa->user->name }}</td></tr>
    <tr><td>NIS / NISN</td><td>: {{ $surat->detailLaporan->anggotaKelas->siswa->nis }} / {{ $surat->detailLaporan->anggotaKelas->siswa->nisn }}</td></tr>
    <tr><td>Kelas</td><td>: {{ $surat->detailLaporan->anggotaKelas->rombonganBelajar->kelas->nama_kelas }}</td></tr>
    <tr><td>Asal Sekolah</td><td>: SMP Xaverius Metro</td></tr>
</table>

<p>Karena sudah melakukan permasalahan / pelanggaran tata tertib sekolah yaitu:</p>
<p style="margin-left: 24px;">
    <strong>{{ $surat->detailLaporan->laporan->jenisPermasalahan->nama_permasalahan }}</strong>:
    {{ $surat->detailLaporan->laporan->uraian_kejadian }}
</p>

<p><strong>Arahan Pembinaan:</strong><br>{{ $surat->arahan_pembinaan }}</p>

@if($surat->pernyataan_siswa)
    <p><strong>Pernyataan Siswa:</strong><br><em>"{{ $surat->pernyataan_siswa }}"</em></p>
@endif

<p>Semoga {{ $surat->jenis_surat }} ini menjadi bahan refleksi ananda untuk berubah menjadi lebih baik.</p>

<table class="ttd">
    <tr>
        <td style="width:50%;">
            Mengetahui,<br>Kepala Sekolah<br><br><br><br>
            <u><strong>ROBERTUS BAYU WIBOWO, S.Pd.</strong></u>
        </td>
        <td style="width:50%;">
            Metro, {{ $surat->tanggal_surat->format('d F Y') }}<br>Peserta Didik,<br><br><br><br>
            <u><strong>{{ $surat->detailLaporan->anggotaKelas->siswa->user->name }}</strong></u>
        </td>
    </tr>
    <tr>
        <td style="padding-top:24px;">
            Wali Siswa,<br><br><br><br>
            <u><strong>{{ $surat->detailLaporan->anggotaKelas->siswa->waliSiswa->user->name }}</strong></u>
        </td>
        <td style="padding-top:24px;">
            Guru BK,<br><br><br><br>
            <u><strong>{{ $surat->guruBk->name }}</strong></u>
        </td>
    </tr>
</table>
</body>
</html>
